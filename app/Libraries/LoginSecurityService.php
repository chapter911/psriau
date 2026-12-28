<?php

namespace App\Libraries;

use App\Models\IpAccessRuleModel;

class LoginSecurityService
{
    public const MAX_ATTEMPTS_WINDOW = 5;
    public const LOCKOUT_SECONDS = 900; // 15 menit penuh (hard lockout)
    public const CAPTCHA_THRESHOLD = 2; // Muncul CAPTCHA setelah 2x gagal (percobaan ke-3 dst)
    public const AUTOBAN_24H_THRESHOLD = 10; // >= 10x gagal dalam 24 jam -> ban 24 jam
    public const AUTOBAN_PERM_THRESHOLD = 15; // >= 15x gagal dalam 24 jam -> ban permanen
    public const SQLI_AUTOBAN_THRESHOLD = 2; // >= 2x payload berbahaya -> auto-ban 24 jam

    public function isValidAlphanumericUsername(string $username): bool
    {
        return $username !== '' && preg_match('/^[a-zA-Z0-9]+$/', $username) === 1;
    }

    public function sanitizeAlphanumeric(string $input): string
    {
        return (string) preg_replace('/[^a-zA-Z0-9]/', '', $input);
    }

    public function hasSuspiciousPayload(string $input): bool
    {
        if ($input === '') {
            return false;
        }

        $patterns = [
            '/\/\*|\*\//',
            '/--/',
            '/0x[0-9a-f]+/i',
            '/\b(union|select|insert|update|delete|drop|sleep|benchmark|waitfor)\b/i',
            '/[\'"`;<>()=]/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $input) === 1) {
                return true;
            }
        }

        return false;
    }

    public function checkAccess(string $ip): array
    {
        $ip = trim($ip);
        $whitelisted = $this->isWhitelisted($ip);

        if ($whitelisted) {
            return [
                'allowed'         => true,
                'reason'          => null,
                'message'         => null,
                'retry_after'     => 0,
                'whitelisted'     => true,
                'require_captcha' => false,
                'failed_attempts' => 0,
                'block_rule'      => null,
            ];
        }

        $blockRule = $this->getActiveBlockRule($ip);
        if ($blockRule !== null) {
            $expiresText = ! empty($blockRule['expires_at'])
                ? ' hingga ' . date('d/m/Y H:i', strtotime((string) $blockRule['expires_at']))
                : ' secara permanen';

            return [
                'allowed'         => false,
                'reason'          => 'blocked_ip',
                'message'         => "Akses login dari IP Anda ({$ip}) telah diblokir{$expiresText}. Hubungi administrator jika Anda merasa ini keliru.",
                'retry_after'     => ! empty($blockRule['expires_at']) ? max(1, strtotime((string) $blockRule['expires_at']) - time()) : 86400,
                'whitelisted'     => false,
                'require_captcha' => false,
                'failed_attempts' => (int) ($blockRule['blocked_hits'] ?? 0),
                'block_rule'      => $blockRule,
            ];
        }

        $now = time();
        $lockUntil = (int) ($this->cacheGet($this->key('lock_until', $ip)) ?? 0);
        if ($lockUntil > $now) {
            $seconds = $lockUntil - $now;
            $minutes = (int) ceil($seconds / 60);

            return [
                'allowed'         => false,
                'reason'          => 'rate_limited',
                'message'         => "Terlalu banyak percobaan login gagal dari IP Anda ({$ip}). Silakan tunggu {$minutes} menit ({$seconds} detik) sebelum mencoba kembali.",
                'retry_after'     => $seconds,
                'whitelisted'     => false,
                'require_captcha' => true,
                'failed_attempts' => self::MAX_ATTEMPTS_WINDOW,
                'block_rule'      => null,
            ];
        }

        $failCount = (int) ($this->cacheGet($this->key('fail_count', $ip)) ?? 0);

        return [
            'allowed'         => true,
            'reason'          => null,
            'message'         => null,
            'retry_after'     => 0,
            'whitelisted'     => false,
            'require_captcha' => $failCount >= self::CAPTCHA_THRESHOLD,
            'failed_attempts' => $failCount,
            'block_rule'      => null,
        ];
    }

    public function recordFailure(string $ip, string $failureReason = '', string $rawInput = ''): array
    {
        $ip = trim($ip);
        if ($ip === '' || $this->isWhitelisted($ip)) {
            return [
                'locked'          => false,
                'auto_banned'     => false,
                'require_captcha' => false,
                'fail_count'      => 0,
                'strike_24h'      => 0,
                'retry_after'     => 0,
            ];
        }

        $failCount = (int) ($this->cacheGet($this->key('fail_count', $ip)) ?? 0) + 1;
        $this->cacheSave($this->key('fail_count', $ip), $failCount, self::LOCKOUT_SECONDS);

        $strike24h = (int) ($this->cacheGet($this->key('strike_24h', $ip)) ?? 0) + 1;
        $this->cacheSave($this->key('strike_24h', $ip), $strike24h, 86400);

        $autoBanned = false;
        $locked = false;
        $retryAfter = 0;

        // Deteksi payload berbahaya / SQL injection
        if ($this->hasSuspiciousPayload($rawInput)) {
            $sqliHits = (int) ($this->cacheGet($this->key('sqli_hits', $ip)) ?? 0) + 1;
            $this->cacheSave($this->key('sqli_hits', $ip), $sqliHits, 86400);

            if ($sqliHits >= self::SQLI_AUTOBAN_THRESHOLD) {
                $this->blockIp(
                    $ip,
                    'Auto-Ban: Terdeteksi karakter/payload berbahaya berulang pada form login.',
                    date('Y-m-d H:i:s', time() + 86400),
                    null,
                    'System Auto-Ban',
                    'auto'
                );
                $autoBanned = true;
            }
        }

        if (! $autoBanned) {
            if ($strike24h >= self::AUTOBAN_PERM_THRESHOLD) {
                $this->blockIp(
                    $ip,
                    'Auto-Ban Permanen: Percobaan login gagal mencapai ' . $strike24h . 'x dalam 24 jam.',
                    null,
                    null,
                    'System Auto-Ban',
                    'auto'
                );
                $autoBanned = true;
            } elseif ($strike24h >= self::AUTOBAN_24H_THRESHOLD) {
                $this->blockIp(
                    $ip,
                    'Auto-Ban 24 Jam: Percobaan login gagal mencapai ' . $strike24h . 'x dalam 24 jam.',
                    date('Y-m-d H:i:s', time() + 86400),
                    null,
                    'System Auto-Ban',
                    'auto'
                );
                $autoBanned = true;
            } elseif ($failCount >= self::MAX_ATTEMPTS_WINDOW) {
                $lockUntil = time() + self::LOCKOUT_SECONDS;
                $this->cacheSave($this->key('lock_until', $ip), $lockUntil, self::LOCKOUT_SECONDS);
                $this->cacheDelete($this->key('fail_count', $ip));
                $locked = true;
                $retryAfter = self::LOCKOUT_SECONDS;
            }
        }

        return [
            'locked'          => $locked,
            'auto_banned'     => $autoBanned,
            'require_captcha' => $failCount >= self::CAPTCHA_THRESHOLD || $locked || $autoBanned,
            'fail_count'      => $failCount,
            'strike_24h'      => $strike24h,
            'retry_after'     => $retryAfter,
        ];
    }

    public function recordSuccess(string $ip): void
    {
        $ip = trim($ip);
        if ($ip === '') {
            return;
        }

        $this->cacheDelete($this->key('fail_count', $ip));
        $this->cacheDelete($this->key('lock_until', $ip));
        $this->cacheDelete($this->key('sqli_hits', $ip));
    }

    public function incrementBlockedHits(int $ruleId): void
    {
        if ($ruleId <= 0 || ! $this->tableReady()) {
            return;
        }

        try {
            db_connect()->table('ip_access_rules')
                ->where('id', $ruleId)
                ->set('blocked_hits', 'blocked_hits + 1', false)
                ->set('updated_at', date('Y-m-d H:i:s'))
                ->update();
        } catch (\Throwable $e) {
            // Abaikan error statistik hit
        }
    }

    public function isWhitelisted(string $ip): bool
    {
        $rule = $this->getRuleByIpAndType($ip, 'whitelist');
        return $rule !== null;
    }

    public function getActiveBlockRule(string $ip): ?array
    {
        return $this->getRuleByIpAndType($ip, 'block');
    }

    public function getRuleStatusMapForIps(array $ips): array
    {
        $ips = array_values(array_unique(array_filter(array_map('trim', $ips), static fn ($ip) => $ip !== '')));
        if ($ips === [] || ! $this->tableReady()) {
            return [];
        }

        try {
            $now = date('Y-m-d H:i:s');
            $rows = (new IpAccessRuleModel())
                ->whereIn('ip_address', $ips)
                ->groupStart()
                ->where('expires_at', null)
                ->orWhere('expires_at >', $now)
                ->groupEnd()
                ->findAll();

            $map = [];
            foreach ($rows as $row) {
                $map[(string) $row['ip_address']] = $row;
            }
            return $map;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function blockIp(
        string $ip,
        string $reason = '',
        ?string $expiresAt = null,
        ?int $adminId = null,
        ?string $adminName = null,
        string $source = 'manual'
    ): bool {
        $ip = trim($ip);
        if (filter_var($ip, FILTER_VALIDATE_IP) === false || ! $this->tableReady()) {
            return false;
        }

        $model = new IpAccessRuleModel();
        $existing = $model->where('ip_address', $ip)->first();
        $data = [
            'ip_address'      => $ip,
            'rule_type'       => 'block',
            'source'          => $source === 'auto' ? 'auto' : 'manual',
            'reason'          => mb_substr(trim($reason) !== '' ? trim($reason) : 'Diblokir oleh administrator', 0, 255),
            'expires_at'      => $expiresAt,
            'created_by'      => $adminId,
            'created_by_name' => $adminName,
        ];

        if ($existing) {
            return (bool) $model->update((int) $existing['id'], $data);
        }

        $data['blocked_hits'] = 0;
        return (bool) $model->insert($data);
    }

    public function whitelistIp(
        string $ip,
        string $reason = '',
        ?int $adminId = null,
        ?string $adminName = null
    ): bool {
        $ip = trim($ip);
        if (filter_var($ip, FILTER_VALIDATE_IP) === false || ! $this->tableReady()) {
            return false;
        }

        // Bersihkan lock/fail cache ketika IP masuk whitelist
        $this->recordSuccess($ip);
        $this->cacheDelete($this->key('strike_24h', $ip));

        $model = new IpAccessRuleModel();
        $existing = $model->where('ip_address', $ip)->first();
        $data = [
            'ip_address'      => $ip,
            'rule_type'       => 'whitelist',
            'source'          => 'manual',
            'reason'          => mb_substr(trim($reason) !== '' ? trim($reason) : 'IP terpercaya (Whitelist)', 0, 255),
            'expires_at'      => null,
            'created_by'      => $adminId,
            'created_by_name' => $adminName,
        ];

        if ($existing) {
            return (bool) $model->update((int) $existing['id'], $data);
        }

        $data['blocked_hits'] = 0;
        return (bool) $model->insert($data);
    }

    public function removeRuleByIp(string $ip): bool
    {
        $ip = trim($ip);
        if ($ip === '' || ! $this->tableReady()) {
            return false;
        }

        $this->recordSuccess($ip);
        $this->cacheDelete($this->key('strike_24h', $ip));

        return (bool) (new IpAccessRuleModel())->where('ip_address', $ip)->delete();
    }

    public function removeRuleById(int $id): bool
    {
        if ($id <= 0 || ! $this->tableReady()) {
            return false;
        }

        $model = new IpAccessRuleModel();
        $row = $model->find($id);
        if (! is_array($row)) {
            return false;
        }

        $ip = (string) ($row['ip_address'] ?? '');
        if ($ip !== '') {
            $this->recordSuccess($ip);
            $this->cacheDelete($this->key('strike_24h', $ip));
        }

        return (bool) $model->delete($id);
    }

    public function getTurnstileSiteKey(): string
    {
        return trim((string) (env('TURNSTILE_SITE_KEY') ?? ''));
    }

    public function getTurnstileSecretKey(): string
    {
        return trim((string) (env('TURNSTILE_SECRET_KEY') ?? ''));
    }

    public function isTurnstileConfigured(): bool
    {
        return $this->getTurnstileSiteKey() !== '' && $this->getTurnstileSecretKey() !== '';
    }

    public function verifyTurnstile(string $token, string $ip): bool
    {
        $token = trim($token);
        $secret = $this->getTurnstileSecretKey();
        if ($token === '' || $secret === '') {
            return false;
        }

        try {
            $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
            if ($ch === false) {
                return false;
            }
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 8,
                CURLOPT_POSTFIELDS     => http_build_query([
                    'secret'   => $secret,
                    'response' => $token,
                    'remoteip' => $ip,
                ]),
            ]);
            $response = curl_exec($ch);
            curl_close($ch);

            if (! is_string($response) || $response === '') {
                return false;
            }

            $decoded = json_decode($response, true);
            return is_array($decoded) && ($decoded['success'] ?? false) === true;
        } catch (\Throwable $e) {
            log_message('error', 'Turnstile verify error: ' . $e->getMessage());
            return false;
        }
    }

    public function generateMathCaptcha(): array
    {
        $a = random_int(2, 15);
        $b = random_int(1, 12);
        $answer = (string) ($a + $b);

        session()->set('login_captcha_answer', $answer);
        session()->set('login_captcha_expires', time() + 600);

        return [
            'question' => "{$a} + {$b} = ?",
        ];
    }

    public function verifyMathCaptcha(string $userAnswer): bool
    {
        $expected = (string) (session()->get('login_captcha_answer') ?? '');
        $expires = (int) (session()->get('login_captcha_expires') ?? 0);

        session()->remove('login_captcha_answer');
        session()->remove('login_captcha_expires');

        if ($expected === '' || $expires < time()) {
            return false;
        }

        return hash_equals($expected, trim($userAnswer));
    }

    public function tableReady(): bool
    {
        try {
            return db_connect()->tableExists('ip_access_rules');
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function getRuleByIpAndType(string $ip, string $type): ?array
    {
        $ip = trim($ip);
        if ($ip === '' || ! $this->tableReady()) {
            return null;
        }

        try {
            $model = new IpAccessRuleModel();
            $row = $model
                ->where('ip_address', $ip)
                ->where('rule_type', $type)
                ->first();

            if (! is_array($row)) {
                return null;
            }

            if (! empty($row['expires_at']) && strtotime((string) $row['expires_at']) <= time()) {
                $model->delete((int) $row['id']);
                return null;
            }

            return $row;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function key(string $prefix, string $ip): string
    {
        return 'login_sec_' . $prefix . '_' . md5($ip);
    }

    private function cacheGet(string $key): mixed
    {
        try {
            return cache()->get($key);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function cacheSave(string $key, mixed $value, int $ttl): void
    {
        try {
            cache()->save($key, $value, $ttl);
        } catch (\Throwable $e) {
            // Abaikan kegagalan cache
        }
    }

    private function cacheDelete(string $key): void
    {
        try {
            cache()->delete($key);
        } catch (\Throwable $e) {
            // Abaikan kegagalan cache
        }
    }
}

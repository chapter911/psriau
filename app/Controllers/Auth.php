<?php

namespace App\Controllers;

use App\Libraries\LoginSecurityService;
use App\Models\LoginHistoryModel;
use App\Models\MstPegawaiModel;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function loginForm()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/admin');
        }

        $security = new LoginSecurityService();
        $ip = (string) ($this->request->getIPAddress() ?? '');
        $access = $security->checkAccess($ip);
        $requireCaptcha = (bool) ($access['require_captcha'] ?? false);
        $turnstileSiteKey = $security->isTurnstileConfigured() ? $security->getTurnstileSiteKey() : '';
        $captchaQuestion = '';
        if ($requireCaptcha && $turnstileSiteKey === '') {
            $captchaQuestion = $security->generateMathCaptcha()['question'];
        }

        return view('public/login', [
            'ip_blocked'         => (! $access['allowed'] && ($access['reason'] ?? '') === 'blocked_ip'),
            'ip_block_message'   => (string) ($access['message'] ?? ''),
            'require_captcha'    => $requireCaptcha,
            'turnstile_site_key' => $turnstileSiteKey,
            'captcha_question'   => $captchaQuestion,
        ]);
    }

    public function login()
    {
        $usernameRaw = (string) $this->request->getPost('username');
        $usernameInput = trim($usernameRaw);
        $context = $this->buildLoginContext($usernameInput);

        $security = new LoginSecurityService();
        $ip = (string) ($this->request->getIPAddress() ?? '');
        $access = $security->checkAccess($ip);

        // 1. Cek apakah IP diblokir permanen/sementara atau sedang dalam masa Hard Lockout
        if (! $access['allowed']) {
            if (($access['reason'] ?? '') === 'blocked_ip' && ! empty($access['block_rule']['id'])) {
                $security->incrementBlockedHits((int) $access['block_rule']['id']);
            }

            return redirect()->to('/masuk')->with('error', (string) ($access['message'] ?? 'Akses login ditolak sementara.'));
        }

        // 2. Verifikasi CAPTCHA / Turnstile jika sudah >= 2x gagal
        if (! empty($access['require_captcha'])) {
            $captchaValid = false;
            if ($security->isTurnstileConfigured()) {
                $turnstileToken = (string) $this->request->getPost('cf-turnstile-response');
                $captchaValid = $security->verifyTurnstile($turnstileToken, $ip);
            } else {
                $captchaAnswer = (string) $this->request->getPost('captcha_answer');
                $captchaValid = $security->verifyMathCaptcha($captchaAnswer);
            }

            if (! $captchaValid) {
                $secResult = $security->recordFailure($ip, 'captcha_failed', $usernameRaw);
                $this->logLoginAttempt(false, 'captcha_failed', $context, null);

                $msg = ! empty($secResult['auto_banned'])
                    ? 'IP Anda diblokir karena terlalu banyak percobaan gagal.'
                    : 'Verifikasi keamanan (CAPTCHA) gagal atau belum diselesaikan. Silakan coba lagi.';

                return redirect()->to('/masuk')->with('error', $msg);
            }
        }

        // 3. Validasi input wajib diisi
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            $security->recordFailure($ip, 'validation_failed', $usernameRaw);
            $this->logLoginAttempt(false, 'validation_failed', $context, null);
            return redirect()->back()->withInput()->with('error', 'Username dan password wajib diisi.');
        }

        // 4. Validasi ketat: Username / NIP hanya boleh huruf dan angka (tanpa spasi / karakter spesial)
        if (! $security->isValidAlphanumericUsername($usernameInput)) {
            $secResult = $security->recordFailure($ip, 'invalid_characters', $usernameRaw);
            $this->logLoginAttempt(false, 'invalid_characters', $context, null);

            $msg = ! empty($secResult['auto_banned'])
                ? 'IP Anda diblokir karena terdeteksi input karakter tidak valid berulang.'
                : 'Username / NIP hanya boleh berisi huruf dan angka (tanpa spasi atau karakter spesial).';

            return redirect()->to('/masuk')->with('error', $msg);
        }

        $user = (new UserModel())->where('username', $usernameInput)->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            $secResult = $security->recordFailure($ip, 'invalid_credentials', $usernameRaw);
            $this->logLoginAttempt(false, 'invalid_credentials', $context, is_array($user) ? $user : null);

            $msg = 'Kredensial tidak valid.';
            if (! empty($secResult['auto_banned'])) {
                $msg = 'Kredensial tidak valid. IP Anda diblokir sementara karena terlalu banyak percobaan gagal.';
            } elseif (! empty($secResult['locked'])) {
                $msg = 'Kredensial tidak valid. IP Anda dikunci selama 15 menit karena mencapai batas 5x percobaan gagal.';
            }

            return redirect()->back()->withInput()->with('error', $msg);
        }

        if ((int) ($user['is_active'] ?? 1) !== 1) {
            $security->recordFailure($ip, 'inactive_account', $usernameRaw);
            $this->logLoginAttempt(false, 'inactive_account', $context, $user);
            return redirect()->back()->withInput()->with('error', 'Akun Anda nonaktif. Hubungi administrator untuk aktivasi.');
        }

        if ((int) ($user['akses_web'] ?? 1) !== 1) {
            $security->recordFailure($ip, 'no_web_access', $usernameRaw);
            $this->logLoginAttempt(false, 'no_web_access', $context, $user);
            return redirect()->back()->withInput()->with('error', 'Akun Anda tidak memiliki akses ke platform Web.');
        }

        // Reset hitungan gagal jika login berhasil
        $security->recordSuccess($ip);

        session()->set([
            'isLoggedIn' => true,
            'userId'     => $user['id'],
            'username'   => $user['username'],
            'fullName'   => $user['full_name'],
            'role'       => $user['role'] ?? 'editor',
        ]);

        $rawPassword = (string) $this->request->getPost('password');
        if ($this->shouldShowPasswordChangeWarning($user, $rawPassword)) {
            session()->setFlashdata('password_warning', [
                'title' => 'Segera Ganti Password',
                'text' => 'Anda masih menggunakan password default/lemah. Silakan segera ganti password untuk keamanan akun.',
                'changePasswordUrl' => site_url('/admin/password'),
            ]);
        }

        $this->logLoginAttempt(true, null, $context, $user);

        return redirect()->to('/admin')->with('message', 'Selamat datang, ' . $user['full_name'] . '.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/')->with('message', 'Anda telah keluar dari sistem.');
    }

    private function buildLoginContext(string $usernameInput): array
    {
        return [
            'username_input' => $usernameInput,
            'ip_address' => (string) ($this->request->getIPAddress() ?? ''),
            'user_agent' => substr((string) $this->request->getUserAgent(), 0, 255),
            'http_method' => strtoupper((string) $this->request->getMethod()),
            'request_path' => trim((string) $this->request->getUri()->getPath(), '/'),
            'referer' => substr((string) ($this->request->getServer('HTTP_REFERER') ?? ''), 0, 255),
            'session_id' => substr((string) session_id(), 0, 128),
            'request_payload' => [
                'username' => $usernameInput,
                'password_provided' => trim((string) $this->request->getPost('password')) !== '',
            ],
            'server_context' => [
                'host' => (string) ($this->request->getServer('HTTP_HOST') ?? ''),
                'forwarded_for' => (string) ($this->request->getServer('HTTP_X_FORWARDED_FOR') ?? ''),
                'forwarded_proto' => (string) ($this->request->getServer('HTTP_X_FORWARDED_PROTO') ?? ''),
                'remote_port' => (string) ($this->request->getServer('REMOTE_PORT') ?? ''),
            ],
        ];
    }

    private function logLoginAttempt(bool $isSuccess, ?string $failureReason, array $context, ?array $user): void
    {
        try {
            $db = db_connect();
            if (! $db->tableExists('login_histories')) {
                return;
            }

            (new LoginHistoryModel())->insert([
                'attempted_at' => date('Y-m-d H:i:s'),
                'is_success' => $isSuccess ? 1 : 0,
                'failure_reason' => $failureReason,
                'username_input' => (string) ($context['username_input'] ?? ''),
                'user_id' => is_array($user) ? (int) ($user['id'] ?? 0) : null,
                'full_name' => is_array($user) ? (string) ($user['full_name'] ?? '') : null,
                'role' => is_array($user) ? (string) ($user['role'] ?? '') : null,
                'account_active' => is_array($user) ? (int) ($user['is_active'] ?? 0) : null,
                'ip_address' => (string) ($context['ip_address'] ?? ''),
                'user_agent' => (string) ($context['user_agent'] ?? ''),
                'http_method' => (string) ($context['http_method'] ?? ''),
                'request_path' => (string) ($context['request_path'] ?? ''),
                'referer' => (string) ($context['referer'] ?? ''),
                'session_id' => (string) ($context['session_id'] ?? ''),
                'request_payload_json' => json_encode($context['request_payload'] ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'server_context_json' => json_encode($context['server_context'] ?? [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Logging must not break authentication flow.
        }
    }

    private function shouldShowPasswordChangeWarning(array $user, string $rawPassword): bool
    {
        $username = trim((string) ($user['username'] ?? ''));
        if ($username === '' || $rawPassword === '') {
            return false;
        }

        if (hash_equals(strtolower($username), strtolower($rawPassword))) {
            return true;
        }

        $nip = $this->resolveUserNip($user, $username);
        if ($nip !== null && $nip !== '' && hash_equals(strtolower($nip), strtolower($rawPassword))) {
            return true;
        }

        return false;
    }

    private function resolveUserNip(array $user, string $username): ?string
    {
        try {
            $db = db_connect();
            if (! $db->tableExists('mst_pegawai')) {
                return null;
            }

            $pegawaiModel = new MstPegawaiModel();
            $pegawaiId = (int) ($user['pegawai_id'] ?? 0);
            if ($pegawaiId > 0) {
                $pegawaiById = $pegawaiModel->select('nip, nama')->find($pegawaiId);
                if (is_array($pegawaiById)) {
                    return trim((string) ($pegawaiById['nip'] ?? '')) ?: null;
                }
            }

            $pegawai = $pegawaiModel
                ->select('nip, nama')
                ->groupStart()
                    ->where('LOWER(nip)', strtolower($username))
                    ->orWhere('LOWER(nama)', strtolower((string) ($user['full_name'] ?? '')))
                ->groupEnd()
                ->orderBy('id', 'ASC')
                ->first();

            return trim((string) ($pegawai['nip'] ?? '')) ?: null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}

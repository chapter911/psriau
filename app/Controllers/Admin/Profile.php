<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MstJabatanModel;
use App\Models\MstPegawaiModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\Files\UploadedFile;

class Profile extends BaseController
{
    private const MAX_PHOTO_WIDTH = 600;
    private const MAX_PHOTO_HEIGHT = 800;
    private const TARGET_MAX_BYTES = 153600; // 150 KB

    public function index()
    {
        $userId = (int) session()->get('userId');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! is_array($user)) {
            return redirect()->to('/admin')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $pegawai = $this->resolveLinkedPegawai($user);
        $currentFoto = $this->resolveCurrentFoto($user, $pegawai);
        $jabatanOptions = $this->resolveJabatanOptions();

        return view('admin/profile/index', [
            'title'                       => 'Profil Saya',
            'user'                        => $user,
            'pegawai'                     => $pegawai,
            'currentFoto'                 => $currentFoto,
            'jabatanUtamaOptions'         => $jabatanOptions['utama'],
            'jabatanPerbendaharaanOptions'=> $jabatanOptions['perbendaharaan'],
            'eselonOptions'               => ['Eselon I', 'Eselon II', 'Eselon III', 'Eselon IV', 'Non Eselon'],
            'golonganOptions'             => ['I/a', 'I/b', 'I/c', 'I/d', 'II/a', 'II/b', 'II/c', 'II/d', 'III/a', 'III/b', 'III/c', 'III/d', 'IV/a', 'IV/b', 'IV/c', 'IV/d', 'IV/e'],
        ]);
    }

    public function update()
    {
        $userId = (int) session()->get('userId');
        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! is_array($user)) {
            return redirect()->to('/admin')->with('error', 'Data pengguna tidak ditemukan.');
        }

        $pegawai = $this->resolveLinkedPegawai($user);

        $rules = [
            'full_name'                    => 'required|min_length[2]|max_length[120]',
            'email'                        => 'permit_empty|valid_email|max_length[150]',
            'jabatan_utama_input'          => 'permit_empty|max_length[150]',
            'jabatan_perbendaharaan_input' => 'permit_empty|max_length[150]',
            'eselon'                       => 'permit_empty|max_length[50]',
            'golongan'                     => 'permit_empty|max_length[50]',
        ];

        $messages = [
            'full_name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 2 karakter.',
                'max_length' => 'Nama lengkap maksimal 120 karakter.',
            ],
            'email' => [
                'valid_email' => 'Format email tidak valid.',
                'max_length'  => 'Email maksimal 150 karakter.',
            ],
            'eselon' => [
                'max_length' => 'Eselon maksimal 50 karakter.',
            ],
            'golongan' => [
                'max_length' => 'Golongan maksimal 50 karakter.',
            ],
        ];

        $fotoFile = $this->request->getFile('foto');
        $hasNewFoto = $fotoFile instanceof UploadedFile && $fotoFile->getError() !== UPLOAD_ERR_NO_FILE;

        if ($hasNewFoto) {
            if (! $fotoFile->isValid()) {
                return redirect()->back()->withInput()->with('error', 'Gagal mengunggah foto: ' . $fotoFile->getErrorString());
            }

            $rules['foto'] = 'is_image[foto]|max_size[foto,5120]|mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]';
            $messages['foto'] = [
                'is_image' => 'File yang diunggah harus berupa gambar.',
                'max_size' => 'Ukuran file foto maksimal 5 MB sebelum diperkecil.',
                'mime_in'  => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            ];
        }

        if (! $this->validate($rules, $messages)) {
            $firstError = (string) (reset($this->validator->getErrors()) ?: 'Validasi profil gagal.');
            return redirect()->back()->withInput()->with('error', $firstError);
        }

        $fullName = trim((string) $this->request->getPost('full_name'));
        $email = trim((string) $this->request->getPost('email'));
        $email = $email === '' ? null : $email;
        $eselon = trim((string) $this->request->getPost('eselon'));
        $eselon = $eselon === '' ? null : $eselon;
        $golongan = trim((string) $this->request->getPost('golongan'));
        $golongan = $golongan === '' ? null : $golongan;
        $jabatanUtamaInput = trim((string) $this->request->getPost('jabatan_utama_input'));
        $jabatanPerbendaharaanInput = trim((string) $this->request->getPost('jabatan_perbendaharaan_input'));
        $removeFoto = (int) $this->request->getPost('remove_foto') === 1;

        $oldFoto = $this->resolveCurrentFoto($user, $pegawai);
        $newFoto = $oldFoto;
        $compressedInfo = null;

        if ($removeFoto && ! $hasNewFoto) {
            $newFoto = null;
        } elseif ($hasNewFoto) {
            $uploadResult = $this->processFormalPhotoUpload($fotoFile);
            if (! $uploadResult['ok']) {
                return redirect()->back()->withInput()->with('error', $uploadResult['message']);
            }
            $newFoto = $uploadResult['path'];
            $compressedInfo = $uploadResult['size_kb'];
        }

        $db = db_connect();
        $db->transStart();

        $userUpdate = [
            'full_name' => $fullName,
        ];

        if ($db->fieldExists('foto', 'users')) {
            $userUpdate['foto'] = $newFoto;
        }
        if ($db->fieldExists('pegawai_id', 'users') && is_array($pegawai) && empty($user['pegawai_id'])) {
            $userUpdate['pegawai_id'] = (int) $pegawai['id'];
        }

        $userModel->update($userId, $userUpdate);

        if (is_array($pegawai) && ! empty($pegawai['id']) && $db->tableExists('mst_pegawai')) {
            $actorName = $fullName !== '' ? $fullName : (string) ($user['username'] ?? 'user');
            $jabatanUtamaId = $this->resolveOrCreateJabatanId($jabatanUtamaInput, 'fungsional', $actorName);
            $jabatanPerbendaharaanId = $this->resolveOrCreateJabatanId($jabatanPerbendaharaanInput, 'perbendaharaan', $actorName);

            $pegawaiModel = new MstPegawaiModel();
            $pegawaiUpdate = [
                'nama'                      => $fullName,
                'email'                     => $email,
                'jabatan_utama_id'          => $jabatanUtamaId,
                'jabatan_perbendaharaan_id' => $jabatanPerbendaharaanId,
                'eselon'                    => $eselon,
                'golongan'                  => $golongan,
                'foto'                      => $newFoto,
                'updated_by'                => $actorName,
                'updated_date'              => date('Y-m-d H:i:s'),
            ];
            $pegawaiModel->update((int) $pegawai['id'], $pegawaiUpdate);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            if ($hasNewFoto && $newFoto !== null && $newFoto !== $oldFoto) {
                $this->deleteFotoFile($newFoto);
            }
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan perubahan profil.');
        }

        if ($oldFoto !== null && $oldFoto !== '' && $oldFoto !== $newFoto) {
            $this->deleteFotoFile($oldFoto);
        }

        session()->set('fullName', $fullName);

        $successMessage = 'Profil Anda berhasil diperbarui.';
        if ($compressedInfo !== null) {
            $successMessage .= ' Foto formal telah diperkecil otomatis menjadi ' . $compressedInfo . ' KB.';
        } elseif ($removeFoto && ! $hasNewFoto) {
            $successMessage .= ' Foto formal telah dihapus.';
        }

        return redirect()->to('/admin/profil')->with('success', $successMessage);
    }

    private function resolveLinkedPegawai(array $user): ?array
    {
        $db = db_connect();
        if (! $db->tableExists('mst_pegawai')) {
            return null;
        }

        $builder = $db->table('mst_pegawai p')
            ->select('p.*');

        if ($db->tableExists('mst_jabatan')) {
            $builder->select('ju.jabatan AS jabatan_utama, jp.jabatan AS jabatan_perbendaharaan')
                ->join('mst_jabatan ju', 'ju.id = p.jabatan_utama_id', 'left')
                ->join('mst_jabatan jp', 'jp.id = p.jabatan_perbendaharaan_id', 'left');
        }

        $pegawaiId = (int) ($user['pegawai_id'] ?? 0);
        if ($pegawaiId > 0) {
            $row = $builder->where('p.id', $pegawaiId)->get()->getRowArray();
            if (is_array($row)) {
                return $row;
            }
        }

        $username = strtolower(trim((string) ($user['username'] ?? '')));
        $fullName = strtolower(trim((string) ($user['full_name'] ?? '')));
        if ($username === '' && $fullName === '') {
            return null;
        }

        $fallbackBuilder = $db->table('mst_pegawai p')->select('p.*');
        if ($db->tableExists('mst_jabatan')) {
            $fallbackBuilder->select('ju.jabatan AS jabatan_utama, jp.jabatan AS jabatan_perbendaharaan')
                ->join('mst_jabatan ju', 'ju.id = p.jabatan_utama_id', 'left')
                ->join('mst_jabatan jp', 'jp.id = p.jabatan_perbendaharaan_id', 'left');
        }

        $fallbackBuilder->groupStart();
        if ($username !== '') {
            $fallbackBuilder->where('LOWER(TRIM(p.nip))', $username);
        }
        if ($fullName !== '') {
            $username !== ''
                ? $fallbackBuilder->orWhere('LOWER(TRIM(p.nama))', $fullName)
                : $fallbackBuilder->where('LOWER(TRIM(p.nama))', $fullName);
        }
        $fallbackBuilder->groupEnd();

        $row = $fallbackBuilder->orderBy('p.id', 'ASC')->get()->getRowArray();
        return is_array($row) ? $row : null;
    }

    private function resolveCurrentFoto(array $user, ?array $pegawai): ?string
    {
        $pegawaiFoto = trim((string) ($pegawai['foto'] ?? ''));
        if ($pegawaiFoto !== '') {
            return $pegawaiFoto;
        }

        $userFoto = trim((string) ($user['foto'] ?? ''));
        return $userFoto !== '' ? $userFoto : null;
    }

    /**
     * Resize and compress formal photo to max 600x800 px and <= 150 KB JPEG.
     *
     * @return array{ok:bool, path?:string, size_kb?:int, message?:string}
     */
    private function processFormalPhotoUpload(UploadedFile $file): array
    {
        $subDir = 'uploads/pegawai';
        $uploadDir = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $subDir);
        if (! is_dir($uploadDir) && ! @mkdir($uploadDir, 0775, true)) {
            return ['ok' => false, 'message' => 'Direktori upload foto tidak dapat dibuat.'];
        }

        $tmpPath = $file->getTempName();
        if (! is_file($tmpPath)) {
            return ['ok' => false, 'message' => 'File sementara upload tidak ditemukan.'];
        }

        if (! extension_loaded('gd')) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName, true);
            $destPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;
            $sizeKb = is_file($destPath) ? (int) max(1, round(filesize($destPath) / 1024)) : 0;
            return ['ok' => true, 'path' => $subDir . '/' . $newName, 'size_kb' => $sizeKb];
        }

        $imageInfo = @getimagesize($tmpPath);
        if (! is_array($imageInfo) || empty($imageInfo[0]) || empty($imageInfo[1])) {
            return ['ok' => false, 'message' => 'File gambar tidak valid atau rusak.'];
        }

        $srcWidth = (int) $imageInfo[0];
        $srcHeight = (int) $imageInfo[1];
        $imageType = (int) ($imageInfo[2] ?? 0);

        $srcImage = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($tmpPath),
            IMAGETYPE_PNG  => @imagecreatefrompng($tmpPath),
            IMAGETYPE_GIF  => @imagecreatefromgif($tmpPath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($tmpPath) : false,
            default        => false,
        };

        if (! $srcImage) {
            return ['ok' => false, 'message' => 'Format gambar tidak didukung untuk diproses.'];
        }

        if ($imageType === IMAGETYPE_JPEG && function_exists('exif_read_data')) {
            $exif = @exif_read_data($tmpPath);
            $orientation = (int) ($exif['Orientation'] ?? 1);
            $rotated = match ($orientation) {
                3 => @imagerotate($srcImage, 180, 0),
                6 => @imagerotate($srcImage, -90, 0),
                8 => @imagerotate($srcImage, 90, 0),
                default => false,
            };
            if ($rotated) {
                imagedestroy($srcImage);
                $srcImage = $rotated;
                $srcWidth = imagesx($srcImage);
                $srcHeight = imagesy($srcImage);
            }
        }

        $scale = min(
            self::MAX_PHOTO_WIDTH / max(1, $srcWidth),
            self::MAX_PHOTO_HEIGHT / max(1, $srcHeight),
            1.0
        );

        $targetWidth = max(1, (int) round($srcWidth * $scale));
        $targetHeight = max(1, (int) round($srcHeight * $scale));

        $targetImage = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $targetImage) {
            imagedestroy($srcImage);
            return ['ok' => false, 'message' => 'Gagal memproses dimensi gambar.'];
        }

        $white = imagecolorallocate($targetImage, 255, 255, 255);
        imagefill($targetImage, 0, 0, $white);
        imagecopyresampled($targetImage, $srcImage, 0, 0, 0, 0, $targetWidth, $targetHeight, $srcWidth, $srcHeight);
        imagedestroy($srcImage);

        $newName = bin2hex(random_bytes(16)) . '.jpg';
        $destPath = $uploadDir . DIRECTORY_SEPARATOR . $newName;

        $saved = false;
        foreach ([82, 72, 62, 52] as $quality) {
            $saved = @imagejpeg($targetImage, $destPath, $quality);
            if ($saved && is_file($destPath) && filesize($destPath) <= self::TARGET_MAX_BYTES) {
                break;
            }
        }

        imagedestroy($targetImage);

        if (! $saved || ! is_file($destPath)) {
            return ['ok' => false, 'message' => 'Gagal menyimpan file foto formal yang telah diperkecil.'];
        }

        $sizeKb = (int) max(1, round(filesize($destPath) / 1024));

        return [
            'ok'      => true,
            'path'    => $subDir . '/' . $newName,
            'size_kb' => $sizeKb,
        ];
    }

    private function deleteFotoFile(string $relativePath): void
    {
        $relativePath = ltrim(str_replace('..', '', $relativePath), '/');
        if ($relativePath === '' || strpos($relativePath, 'uploads/pegawai/') !== 0) {
            return;
        }

        $absolutePath = rtrim(FCPATH, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        if (is_file($absolutePath)) {
            @unlink($absolutePath);
        }
    }

    /**
     * @return array{utama: array<int, array{id:int, label:string}>, perbendaharaan: array<int, array{id:int, label:string}>}
     */
    private function resolveJabatanOptions(): array
    {
        $db = db_connect();
        if (! $db->tableExists('mst_jabatan')) {
            return ['utama' => [], 'perbendaharaan' => []];
        }

        $rows = (new MstJabatanModel())
            ->orderBy('jabatan', 'ASC')
            ->findAll();

        $utama = [];
        $perbendaharaan = [];

        foreach ($rows as $row) {
            $id = (int) ($row['id'] ?? 0);
            $label = trim((string) ($row['jabatan'] ?? ''));
            $jenis = strtolower(trim((string) ($row['jenis_jabatan'] ?? '')));
            $isActive = (int) ($row['is_active'] ?? 1) === 1;

            if ($id <= 0 || $label === '' || ! $isActive) {
                continue;
            }

            if (in_array($jenis, ['fungsional', 'pelaksana'], true)) {
                $utama[] = ['id' => $id, 'label' => $label];
            }

            if ($jenis === 'perbendaharaan') {
                $perbendaharaan[] = ['id' => $id, 'label' => $label];
            }
        }

        return [
            'utama'          => $utama,
            'perbendaharaan' => $perbendaharaan,
        ];
    }

    private function resolveOrCreateJabatanId(string $input, string $defaultJenis, string $actorName): ?int
    {
        $value = trim($input);
        if ($value === '') {
            return null;
        }

        $db = db_connect();
        if (! $db->tableExists('mst_jabatan')) {
            return null;
        }

        $jabatanModel = new MstJabatanModel();

        if (ctype_digit($value)) {
            $existingById = $jabatanModel->find((int) $value);
            if (is_array($existingById) && ! empty($existingById['id'])) {
                return (int) $existingById['id'];
            }
        }

        $builder = $db->table('mst_jabatan')
            ->select('id')
            ->where('LOWER(TRIM(jabatan))', strtolower($value));

        if ($defaultJenis === 'perbendaharaan') {
            $builder->where('LOWER(TRIM(jenis_jabatan))', 'perbendaharaan');
        } else {
            $builder->whereIn('LOWER(TRIM(jenis_jabatan))', ['fungsional', 'pelaksana']);
        }

        $existingByName = $builder->orderBy('id', 'ASC')->get()->getRowArray();
        if (is_array($existingByName) && ! empty($existingByName['id'])) {
            return (int) $existingByName['id'];
        }

        $jabatanModel->insert([
            'jabatan'       => $value,
            'jenis_jabatan' => $defaultJenis,
            'is_active'     => 1,
            'created_by'    => $actorName,
            'created_date'  => date('Y-m-d H:i:s'),
        ]);

        $newId = (int) $jabatanModel->getInsertID();
        return $newId > 0 ? $newId : null;
    }
}

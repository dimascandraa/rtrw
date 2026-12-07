<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/middleware/auth.php';
require_once dirname(__DIR__) . '/helpers/response.php';
require_once dirname(__DIR__) . '/services/PasswordResetDelivery.php';

function registerAccount(PDO $connection): void
{
    $body = jsonRequestBody();
    $nameInput = $body['name'] ?? null;
    $emailInput = $body['email'] ?? '';
    $phoneInput = $body['phone'] ?? null;
    $password = $body['password'] ?? '';
    $familyMembersInput = $body['familyMembers'] ?? '';

    if (!is_string($nameInput) || !is_string($emailInput) || !is_string($phoneInput)
        || !is_string($password)) {
        jsonError(422, 'validation_error', 'Format data pendaftaran tidak valid.');
    }
    $name = trim($nameInput);
    $email = strtolower(trim($emailInput));
    $phone = trim($phoneInput);
    if (!is_string($familyMembersInput) || strlen(trim($familyMembersInput)) > 2000) {
        jsonError(422, 'validation_error', 'Daftar anggota keluarga maksimal 2000 karakter.');
    }
    $familyMembers = trim($familyMembersInput);
    $familyMembersJson = $familyMembers === '' ? null : json_encode($familyMembers, JSON_UNESCAPED_UNICODE);
    if ($name === '' || strlen($name) > 150
        || $phone === ''
        || ($email !== '' && (strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false))
        || strlen($phone) > 20 || strlen($password) < 8 || strlen($password) > 255) {
        jsonError(422, 'validation_error', 'Nama, email atau telepon yang valid, dan kata sandi minimal 8 karakter wajib diisi.');
    }

    $duplicate = $connection->prepare(
        'SELECT id FROM pengguna
        WHERE ((:email_check <> \'\' AND email = :email) OR (:phone_check <> \'\' AND telepon = :phone))
        LIMIT 1'
    );
    $duplicate->execute([
        'email_check' => $email,
        'email' => $email,
        'phone_check' => $phone,
        'phone' => $phone,
    ]);
    if ($duplicate->fetchColumn() !== false) {
        jsonError(409, 'account_exists', 'Email atau nomor telepon sudah terdaftar.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO pengguna (nama, email, telepon, hash_kata_sandi, status, anggota_keluarga_json)
            VALUES (:name, :email, :phone, :password_hash, \'menunggu_verifikasi\', :family_members)'
        );
        $insert->execute([
            'name' => $name,
            'email' => $email === '' ? null : $email,
            'phone' => $phone === '' ? null : $phone,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'family_members' => $familyMembersJson,
        ]);
        $userId = (int) $connection->lastInsertId();
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:user_id, \'registrasi\', \'pengguna\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'user_id' => $userId,
            'record_id' => $userId,
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess([
        'message' => 'Pendaftaran berhasil. Akun menunggu persetujuan pengurus RT/RW atau admin.',
        'status' => 'menunggu_verifikasi',
    ], 201);
}

function updateAccountProfile(PDO $connection): void
{
    $user = authenticatedUser($connection);
    $body = jsonRequestBody();
    $nameInput = $body['name'] ?? null;
    $emailInput = $body['email'] ?? '';
    $phoneInput = $body['phone'] ?? '';
    if (!is_string($nameInput) || !is_string($emailInput) || !is_string($phoneInput)) {
        jsonError(422, 'validation_error', 'Format data profil tidak valid.');
    }
    $name = trim($nameInput);
    $email = strtolower(trim($emailInput));
    $phone = trim($phoneInput);

    if ($name === '' || strlen($name) > 150
        || ($email !== '' && (strlen($email) > 150 || filter_var($email, FILTER_VALIDATE_EMAIL) === false))
        || strlen($phone) > 20) {
        jsonError(422, 'validation_error', 'Nama wajib diisi. Periksa format email dan nomor telepon.');
    }
    if ($email === '' && $phone === '') {
        jsonError(422, 'validation_error', 'Email atau nomor telepon harus tetap tersedia untuk masuk.');
    }

    $duplicate = $connection->prepare(
        'SELECT id FROM pengguna
        WHERE id <> :user_id
          AND ((:email_check <> \'\' AND email = :email) OR (:phone_check <> \'\' AND telepon = :phone))
        LIMIT 1'
    );
    $duplicate->execute([
        'user_id' => $user['id'],
        'email_check' => $email,
        'email' => $email,
        'phone_check' => $phone,
        'phone' => $phone,
    ]);
    if ($duplicate->fetchColumn() !== false) {
        jsonError(409, 'account_exists', 'Email atau nomor telepon sudah digunakan akun lain.');
    }

    $update = $connection->prepare(
        'UPDATE pengguna
        SET nama = :name, email = :email, telepon = :phone,
            email_terverifikasi_pada = :email_verified_at,
            telepon_terverifikasi_pada = :phone_verified_at
        WHERE id = :user_id'
    );
    $connection->beginTransaction();
    try {
        $verification = $connection->prepare(
            'SELECT email, telepon, email_terverifikasi_pada, telepon_terverifikasi_pada
            FROM pengguna WHERE id = :user_id FOR UPDATE'
        );
        $verification->execute(['user_id' => $user['id']]);
        $previousProfile = $verification->fetch();
        if ($previousProfile === false) {
            $connection->rollBack();
            jsonError(404, 'account_not_found', 'Akun tidak ditemukan.');
        }
        $update->execute([
            'name' => $name,
            'email' => $email === '' ? null : $email,
            'phone' => $phone === '' ? null : $phone,
            'email_verified_at' => $previousProfile['email'] === ($email === '' ? null : $email)
                ? $previousProfile['email_terverifikasi_pada'] : null,
            'phone_verified_at' => $previousProfile['telepon'] === ($phone === '' ? null : $phone)
                ? $previousProfile['telepon_terverifikasi_pada'] : null,
            'user_id' => $user['id'],
        ]);
        writeAccountAudit($connection, $user, 'ubah_profil');
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    $user['name'] = $name;
    $user['email'] = $email === '' ? null : $email;
    $user['phone'] = $phone === '' ? null : $phone;
    jsonSuccess(['user' => publicUser($connection, $user)]);
}

function changeAccountPassword(PDO $connection): void
{
    $user = authenticatedUser($connection);
    $body = jsonRequestBody();
    $currentPassword = $body['currentPassword'] ?? '';
    $newPassword = $body['newPassword'] ?? '';
    if (!is_string($currentPassword) || !is_string($newPassword)
        || $currentPassword === '' || strlen($newPassword) < 8 || strlen($newPassword) > 255) {
        jsonError(422, 'validation_error', 'Kata sandi saat ini wajib diisi dan kata sandi baru minimal 8 karakter.');
    }

    $passwordQuery = $connection->prepare('SELECT hash_kata_sandi FROM pengguna WHERE id = :user_id');
    $passwordQuery->execute(['user_id' => $user['id']]);
    $passwordHash = $passwordQuery->fetchColumn();
    if (!is_string($passwordHash) || !password_verify($currentPassword, $passwordHash)) {
        jsonError(422, 'invalid_password', 'Kata sandi saat ini tidak sesuai.');
    }

    $connection->beginTransaction();
    try {
        $updatePassword = $connection->prepare(
            'UPDATE pengguna SET hash_kata_sandi = :password_hash WHERE id = :user_id'
        );
        $updatePassword->execute([
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'user_id' => $user['id'],
        ]);
        $revokeOtherSessions = $connection->prepare(
            'UPDATE sesi_pengguna
            SET dicabut_pada = NOW()
            WHERE id_pengguna = :user_id AND id <> :session_id AND dicabut_pada IS NULL'
        );
        $revokeOtherSessions->execute([
            'user_id' => $user['id'],
            'session_id' => $user['session_id'],
        ]);
        writeAccountAudit($connection, $user, 'ubah_kata_sandi');
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Kata sandi berhasil diperbarui.']);
}

function requestPasswordReset(PDO $connection): void
{
    $body = jsonRequestBody();
    $identityInput = $body['identity'] ?? null;
    $channel = $body['channel'] ?? '';
    if (!is_string($identityInput) || !is_string($channel)
        || !in_array($channel, ['email', 'whatsapp'], true)) {
        jsonError(422, 'validation_error', 'Masukkan email atau nomor WhatsApp yang valid dan pilih kanal pengiriman.');
    }
    $identity = trim($identityInput);
    if ($identity === '' || strlen($identity) > 150) {
        jsonError(422, 'validation_error', 'Masukkan email atau nomor WhatsApp yang valid dan pilih kanal pengiriman.');
    }
    if ($channel === 'email' && filter_var($identity, FILTER_VALIDATE_EMAIL) === false) {
        jsonError(422, 'validation_error', 'Alamat email tidak valid.');
    }
    if ($channel === 'email') {
        $identity = strtolower($identity);
    }

    $deliveryConfiguration = passwordResetConfiguration($channel);
    $connection->beginTransaction();
    try {
        $accountQuery = $channel === 'email'
            ? $connection->prepare(
                'SELECT id, email AS destination FROM pengguna
                WHERE email = :identity AND status = \'aktif\' AND dihapus_pada IS NULL
                LIMIT 1 FOR UPDATE'
            )
            : $connection->prepare(
                'SELECT id, telepon AS destination FROM pengguna
                WHERE telepon = :identity AND status = \'aktif\' AND dihapus_pada IS NULL
                LIMIT 1 FOR UPDATE'
            );
        $accountQuery->execute(['identity' => $identity]);
        $account = $accountQuery->fetch();
        if ($account === false) {
            $connection->rollBack();
            jsonSuccess([
                'message' => 'Jika kontak cocok dengan akun aktif, tautan penggantian kata sandi akan dikirim.',
            ], 202);
        }

        $rateLimit = $connection->prepare(
            'SELECT COUNT(*) FROM kode_verifikasi
            WHERE id_pengguna = :user_id AND tujuan = \'reset_sandi\'
              AND dibuat_pada >= DATE_SUB(NOW(), INTERVAL 1 HOUR)'
        );
        $rateLimit->execute(['user_id' => $account['id']]);
        if ((int) $rateLimit->fetchColumn() >= 5) {
            $connection->rollBack();
            jsonSuccess([
                'message' => 'Jika kontak cocok dengan akun aktif, tautan penggantian kata sandi akan dikirim.',
            ], 202);
        }

        $token = bin2hex(random_bytes(32));
        $databaseChannel = $channel === 'email' ? 'email' : 'telepon';
        $invalidatePrevious = $connection->prepare(
            'UPDATE kode_verifikasi SET digunakan_pada = NOW()
            WHERE id_pengguna = :user_id AND tujuan = \'reset_sandi\' AND digunakan_pada IS NULL'
        );
        $invalidatePrevious->execute(['user_id' => $account['id']]);

        $insertToken = $connection->prepare(
            'INSERT INTO kode_verifikasi
                (id_pengguna, tujuan, kanal, hash_kode, kedaluwarsa_pada)
            VALUES (:user_id, \'reset_sandi\', :channel, :token_hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
        );
        $insertToken->execute([
            'user_id' => $account['id'],
            'channel' => $databaseChannel,
            'token_hash' => hash('sha256', $token),
        ]);
        $verificationId = (int) $connection->lastInsertId();
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    $resetUrl = rtrim($deliveryConfiguration['public_url'], '/')
        . '/#reset-password=' . rawurlencode($token);
    try {
        sendPasswordResetLink($channel, (string) $account['destination'], $resetUrl);
    } catch (Throwable $exception) {
        $invalidateToken = $connection->prepare(
            'UPDATE kode_verifikasi SET digunakan_pada = NOW() WHERE id = :verification_id'
        );
        $invalidateToken->execute(['verification_id' => $verificationId]);
        $deliveryError = str_replace(
            [(string) $account['destination'], $resetUrl],
            '[redacted]',
            $exception->getMessage()
        );
        error_log('Password reset delivery failed: ' . $deliveryError);
        jsonError(503, 'password_reset_delivery_failed', 'Tautan gagal dikirim. Periksa konfigurasi layanan pengiriman atau coba lagi nanti.');
    }

    jsonSuccess([
        'message' => 'Jika kontak cocok dengan akun aktif, tautan penggantian kata sandi akan dikirim.',
    ], 202);
}

function completePasswordReset(PDO $connection): void
{
    $body = jsonRequestBody();
    $token = $body['token'] ?? '';
    $newPassword = $body['newPassword'] ?? '';
    if (!is_string($token) || !preg_match('/\A[a-f0-9]{64}\z/', $token)
        || !is_string($newPassword) || strlen($newPassword) < 8 || strlen($newPassword) > 255) {
        jsonError(422, 'validation_error', 'Tautan tidak valid atau kata sandi baru harus minimal 8 karakter.');
    }

    $connection->beginTransaction();
    try {
        $tokenQuery = $connection->prepare(
            'SELECT v.id, v.id_pengguna
            FROM kode_verifikasi v
            INNER JOIN pengguna u ON u.id = v.id_pengguna
            WHERE v.hash_kode = :token_hash AND v.tujuan = \'reset_sandi\'
              AND v.digunakan_pada IS NULL AND v.kedaluwarsa_pada > NOW()
              AND u.status = \'aktif\' AND u.dihapus_pada IS NULL
            LIMIT 1 FOR UPDATE'
        );
        $tokenQuery->execute(['token_hash' => hash('sha256', $token)]);
        $verification = $tokenQuery->fetch();
        if ($verification === false) {
            $connection->rollBack();
            jsonError(422, 'invalid_reset_token', 'Tautan penggantian kata sandi tidak valid atau sudah kedaluwarsa. Minta tautan baru.');
        }

        $updatePassword = $connection->prepare(
            'UPDATE pengguna SET hash_kata_sandi = :password_hash WHERE id = :user_id'
        );
        $updatePassword->execute([
            'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
            'user_id' => $verification['id_pengguna'],
        ]);
        $invalidateTokens = $connection->prepare(
            'UPDATE kode_verifikasi SET digunakan_pada = NOW()
            WHERE id_pengguna = :user_id AND tujuan = \'reset_sandi\' AND digunakan_pada IS NULL'
        );
        $invalidateTokens->execute(['user_id' => $verification['id_pengguna']]);
        $revokeSessions = $connection->prepare(
            'UPDATE sesi_pengguna SET dicabut_pada = NOW()
            WHERE id_pengguna = :user_id AND dicabut_pada IS NULL'
        );
        $revokeSessions->execute(['user_id' => $verification['id_pengguna']]);
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:user_id, \'reset_kata_sandi\', \'pengguna\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'user_id' => $verification['id_pengguna'],
            'record_id' => $verification['id_pengguna'],
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Kata sandi berhasil diganti. Silakan masuk kembali.']);
}

function revokeSession(PDO $connection, array $user, int $sessionId): void
{
    if ($sessionId < 1 || $sessionId === (int) $user['session_id']) {
        jsonError(422, 'invalid_session', 'Pilih sesi lain untuk dicabut. Sesi aktif dapat diakhiri melalui tombol Keluar.');
    }

    $connection->beginTransaction();
    try {
        $session = $connection->prepare(
            'SELECT id FROM sesi_pengguna
            WHERE id = :session_id AND id_pengguna = :user_id
              AND dicabut_pada IS NULL
              AND (kedaluwarsa_pada IS NULL OR kedaluwarsa_pada > NOW())
            FOR UPDATE'
        );
        $session->execute([
            'session_id' => $sessionId,
            'user_id' => (int) $user['id'],
        ]);
        if ($session->fetchColumn() === false) {
            $connection->rollBack();
            jsonError(404, 'session_not_found', 'Sesi aktif tidak ditemukan pada akun Anda.');
        }

        $revoke = $connection->prepare(
            'UPDATE sesi_pengguna SET dicabut_pada = NOW()
            WHERE id = :session_id AND id_pengguna = :user_id AND dicabut_pada IS NULL'
        );
        $revoke->execute([
            'session_id' => $sessionId,
            'user_id' => (int) $user['id'],
        ]);
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:organization_id, :user_id, \'cabut_sesi\', \'sesi_pengguna\', :session_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'organization_id' => $user['organization_id'],
            'user_id' => (int) $user['id'],
            'session_id' => $sessionId,
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Sesi perangkat berhasil dicabut.']);
}

function pendingRegistrations(PDO $connection, array $user): void
{
    requireRegistrationApprover($user);

    $query = 'SELECT u.id, u.nama, u.email, u.telepon, u.anggota_keluarga_json, u.dibuat_pada,
            w.id AS id_warga, w.nama_lengkap AS nama_warga,
            rt.nomor_rt, rw.nomor_rw
        FROM pengguna u
        LEFT JOIN warga w ON (
            (u.id_warga IS NOT NULL AND w.id = u.id_warga)
            OR (u.id_warga IS NULL AND w.telepon = u.telepon)
        ) AND w.status = \'aktif\' AND w.dihapus_pada IS NULL
        LEFT JOIN keluarga k ON k.id = w.id_keluarga AND k.dihapus_pada IS NULL
        LEFT JOIN rt ON rt.id = k.id_rt
        LEFT JOIN rw ON rw.id = rt.id_rw
        WHERE u.status = \'menunggu_verifikasi\' AND u.dihapus_pada IS NULL';
    $parameters = [];
    if ($user['role_code'] !== 'super_admin') {
        $query .= ' AND w.id_organisasi = :organization_id';
        $parameters['organization_id'] = (int) $user['organization_id'];
        if ($user['role_code'] === 'ketua_rt') {
            $query .= ' AND rt.id = :rt_id';
            $parameters['rt_id'] = (int) $user['rt_id'];
        } elseif ($user['rw_id'] !== null) {
            $query .= ' AND rw.id = :rw_id';
            $parameters['rw_id'] = (int) $user['rw_id'];
        }
    }
    $query .= ' ORDER BY u.dibuat_pada DESC LIMIT 100';
    $statement = $connection->prepare($query);
    $statement->execute($parameters);
    jsonSuccess(['items' => $statement->fetchAll()]);
}

function approveRegistration(PDO $connection, array $user, int $registrationId): void
{
    requireRegistrationApprover($user);
    if ($registrationId < 1) {
        jsonError(422, 'validation_error', 'ID pendaftaran tidak valid.');
    }

    $connection->beginTransaction();
    try {
        $accountQuery = $connection->prepare(
            'SELECT id, id_warga, nama, telepon FROM pengguna
            WHERE id = :registration_id AND status = \'menunggu_verifikasi\'
              AND dihapus_pada IS NULL FOR UPDATE'
        );
        $accountQuery->execute(['registration_id' => $registrationId]);
        $account = $accountQuery->fetch();
        if ($account === false || ($account['id_warga'] === null && $account['telepon'] === null)) {
            $connection->rollBack();
            jsonError(404, 'registration_not_found', 'Pendaftaran tidak ditemukan atau belum terhubung ke data warga.');
        }

        $residentQuery = 'SELECT w.id, w.id_organisasi, k.id_rt, rt.id_rw
            FROM warga w
            INNER JOIN keluarga k ON k.id = w.id_keluarga
            INNER JOIN rt ON rt.id = k.id_rt
            WHERE ((:linked_resident_id IS NOT NULL AND w.id = :linked_resident_id_match)
                OR (:linked_resident_id_null IS NULL AND w.telepon = :phone))
              AND w.status = \'aktif\'
              AND w.dihapus_pada IS NULL AND k.dihapus_pada IS NULL';
        $residentParameters = [
            'linked_resident_id' => $account['id_warga'],
            'linked_resident_id_match' => $account['id_warga'],
            'linked_resident_id_null' => $account['id_warga'],
            'phone' => $account['telepon'],
        ];
        if ($user['role_code'] !== 'super_admin') {
            $residentQuery .= ' AND w.id_organisasi = :organization_id';
            $residentParameters['organization_id'] = (int) $user['organization_id'];
            if ($user['role_code'] === 'ketua_rt') {
                $residentQuery .= ' AND rt.id = :rt_id';
                $residentParameters['rt_id'] = (int) $user['rt_id'];
            } elseif ($user['rw_id'] !== null) {
                $residentQuery .= ' AND rt.id_rw = :rw_id';
                $residentParameters['rw_id'] = (int) $user['rw_id'];
            }
        }
        $residentQuery .= ' LIMIT 1 FOR UPDATE';
        $residentStatement = $connection->prepare($residentQuery);
        $residentStatement->execute($residentParameters);
        $resident = $residentStatement->fetch();
        if ($resident === false) {
            $connection->rollBack();
            jsonError(422, 'resident_not_found', 'Nomor telepon pendaftar belum cocok dengan data warga aktif di wilayah Anda. Perbarui data warga lalu coba lagi.');
        }

        $existingAccount = $connection->prepare(
            'SELECT id FROM pengguna
            WHERE id_warga = :resident_id AND id <> :registration_id
            LIMIT 1'
        );
        $existingAccount->execute([
            'resident_id' => $resident['id'],
            'registration_id' => $registrationId,
        ]);
        if ($existingAccount->fetchColumn() !== false) {
            $connection->rollBack();
            jsonError(409, 'resident_account_exists', 'Data warga tersebut sudah terhubung ke akun lain.');
        }

        $residentRole = $connection->prepare('SELECT id FROM peran WHERE kode = \'warga\' LIMIT 1');
        $residentRole->execute();
        $roleId = $residentRole->fetchColumn();
        if ($roleId === false) {
            throw new RuntimeException('The warga role is not configured.');
        }

        $activate = $connection->prepare(
            'UPDATE pengguna SET id_warga = :resident_id, status = \'aktif\'
            WHERE id = :user_id AND status = \'menunggu_verifikasi\''
        );
        $activate->execute(['resident_id' => $resident['id'], 'user_id' => $registrationId]);
        $assignment = $connection->prepare(
            'INSERT INTO penugasan_pengguna (id_pengguna, id_peran, id_organisasi, id_rw, id_rt, aktif, mulai_pada)
            VALUES (:user_id, :role_id, :organization_id, :rw_id, :rt_id, 1, CURDATE())'
        );
        $assignment->execute([
            'user_id' => $registrationId,
            'role_id' => (int) $roleId,
            'organization_id' => (int) $resident['id_organisasi'],
            'rw_id' => (int) $resident['id_rw'],
            'rt_id' => (int) $resident['id_rt'],
        ]);
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:organization_id, :actor_id, \'setujui_registrasi\', \'pengguna\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'organization_id' => (int) $resident['id_organisasi'],
            'actor_id' => $user['id'],
            'record_id' => $registrationId,
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Pendaftaran disetujui. Akun aktif sebagai Warga.']);
}

function rejectRegistration(PDO $connection, array $user, int $registrationId): void
{
    requireRegistrationApprover($user);
    if ($registrationId < 1) {
        jsonError(422, 'validation_error', 'ID pendaftaran tidak valid.');
    }

    $connection->beginTransaction();
    try {
        $accountQuery = $connection->prepare(
            'SELECT id, id_warga, telepon FROM pengguna
            WHERE id = :registration_id AND status = \'menunggu_verifikasi\'
              AND dihapus_pada IS NULL FOR UPDATE'
        );
        $accountQuery->execute(['registration_id' => $registrationId]);
        $account = $accountQuery->fetch();
        if ($account === false) {
            $connection->rollBack();
            jsonError(404, 'registration_not_found', 'Pendaftaran tidak ditemukan atau sudah diproses.');
        }

        $organizationId = null;
        if ($user['role_code'] !== 'super_admin') {
            $residentQuery = 'SELECT w.id_organisasi FROM warga w
                INNER JOIN keluarga k ON k.id = w.id_keluarga
                INNER JOIN rt ON rt.id = k.id_rt
                WHERE ((:resident_id IS NOT NULL AND w.id = :resident_id_match)
                    OR (:resident_id_null IS NULL AND w.telepon = :phone))
                  AND w.status = \'aktif\' AND w.dihapus_pada IS NULL
                  AND k.dihapus_pada IS NULL AND w.id_organisasi = :organization_id';
            $parameters = [
                'resident_id' => $account['id_warga'],
                'resident_id_match' => $account['id_warga'],
                'resident_id_null' => $account['id_warga'],
                'phone' => $account['telepon'],
                'organization_id' => (int) $user['organization_id'],
            ];
            if ($user['role_code'] === 'ketua_rt') {
                $residentQuery .= ' AND rt.id = :rt_id';
                $parameters['rt_id'] = (int) $user['rt_id'];
            } elseif ($user['rw_id'] !== null) {
                $residentQuery .= ' AND rt.id_rw = :rw_id';
                $parameters['rw_id'] = (int) $user['rw_id'];
            }
            $residentStatement = $connection->prepare($residentQuery . ' LIMIT 1 FOR UPDATE');
            $residentStatement->execute($parameters);
            $resident = $residentStatement->fetch();
            if ($resident === false) {
                $connection->rollBack();
                jsonError(404, 'registration_not_found', 'Pendaftaran tidak ditemukan di wilayah Anda.');
            }
            $organizationId = (int) $resident['id_organisasi'];
        }

        $reject = $connection->prepare(
            'UPDATE pengguna SET status = \'nonaktif\'
            WHERE id = :registration_id AND status = \'menunggu_verifikasi\''
        );
        $reject->execute(['registration_id' => $registrationId]);
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:organization_id, :actor_id, \'tolak_registrasi\', \'pengguna\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'organization_id' => $organizationId,
            'actor_id' => (int) $user['id'],
            'record_id' => $registrationId,
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Pendaftaran ditolak dan akun dinonaktifkan.']);
}

function updateUserAssignment(PDO $connection, array $user, int $targetUserId): void
{
    requirePermission($connection, $user, 'pengguna.update');
    if ($targetUserId < 1 || $targetUserId === (int) $user['id']) {
        jsonError(422, 'invalid_assignment_target', 'Pilih akun lain yang akan diubah perannya.');
    }

    $body = jsonRequestBody();
    $roleId = filter_var($body['roleId'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $rtId = isset($body['rtId']) && $body['rtId'] !== ''
        ? filter_var($body['rtId'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : null;
    $rwId = isset($body['rwId']) && $body['rwId'] !== ''
        ? filter_var($body['rwId'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : null;
    if ($roleId === false || $rtId === false || $rwId === false) {
        jsonError(422, 'validation_error', 'Peran atau wilayah tidak valid.');
    }

    $roleQuery = $connection->prepare('SELECT id, kode FROM peran WHERE id = :role_id LIMIT 1');
    $roleQuery->execute(['role_id' => $roleId]);
    $role = $roleQuery->fetch();
    if ($role === false) {
        jsonError(422, 'invalid_role', 'Peran tidak ditemukan.');
    }
    if ($user['role_code'] !== 'super_admin'
        && in_array($role['kode'], ['super_admin', 'admin_rw'], true)) {
        jsonError(403, 'role_escalation_denied', 'Admin RW tidak dapat menetapkan peran Super Admin atau Admin RW.');
    }

    $connection->beginTransaction();
    try {
        $targetQuery = $connection->prepare(
            'SELECT id, id_warga, status FROM pengguna
            WHERE id = :user_id AND status = \'aktif\' AND dihapus_pada IS NULL
            FOR UPDATE'
        );
        $targetQuery->execute(['user_id' => $targetUserId]);
        $target = $targetQuery->fetch();
        if ($target === false) {
            $connection->rollBack();
            jsonError(404, 'account_not_found', 'Akun aktif tidak ditemukan.');
        }

        $assignments = $connection->prepare(
            'SELECT id, id_organisasi FROM penugasan_pengguna
            WHERE id_pengguna = :user_id AND aktif = 1 FOR UPDATE'
        );
        $assignments->execute(['user_id' => $targetUserId]);
        $activeAssignments = $assignments->fetchAll();
        if ($user['role_code'] !== 'super_admin') {
            if ($user['organization_id'] === null || $activeAssignments === []
                || count(array_filter($activeAssignments, static function (array $assignment) use ($user): bool {
                    return (int) $assignment['id_organisasi'] !== (int) $user['organization_id'];
                })) > 0) {
                $connection->rollBack();
                jsonError(403, 'assignment_outside_organization', 'Akun berada di luar organisasi yang dapat Anda kelola.');
            }
        }

        $organizationId = $user['role_code'] === 'super_admin'
            ? (isset($body['organizationId']) && $body['organizationId'] !== ''
                ? filter_var($body['organizationId'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
                : null)
            : (int) $user['organization_id'];
        if ($organizationId === false) {
            jsonError(422, 'validation_error', 'Organisasi tidak valid.');
        }
        if ($role['kode'] === 'super_admin') {
            if ($user['role_code'] !== 'super_admin' || $organizationId !== null || $rtId !== null || $rwId !== null) {
                $connection->rollBack();
                jsonError(422, 'invalid_assignment', 'Super Admin harus bersifat lintas organisasi.');
            }
        } elseif ($organizationId === null) {
            jsonError(422, 'organization_required', 'Pilih organisasi untuk peran ini.');
        }

        if ($role['kode'] === 'warga') {
            if ($target['id_warga'] === null) {
                jsonError(422, 'resident_profile_required', 'Peran Warga memerlukan akun yang terhubung ke data warga.');
            }
            $residentQuery = $connection->prepare(
                'SELECT w.id_organisasi, rt.id_rw, rt.id AS id_rt
                FROM warga w
                INNER JOIN keluarga k ON k.id = w.id_keluarga
                INNER JOIN rt ON rt.id = k.id_rt
                WHERE w.id = :resident_id AND w.status = \'aktif\'
                  AND w.dihapus_pada IS NULL AND k.dihapus_pada IS NULL
                  AND w.id_organisasi = :organization_id'
            );
            $residentQuery->execute([
                'resident_id' => (int) $target['id_warga'],
                'organization_id' => (int) $organizationId,
            ]);
            $resident = $residentQuery->fetch();
            if ($resident === false) {
                jsonError(422, 'resident_profile_required', 'Data warga aktif tidak cocok dengan organisasi tujuan.');
            }
            $rwId = (int) $resident['id_rw'];
            $rtId = (int) $resident['id_rt'];
        } elseif ($role['kode'] === 'ketua_rt') {
            if ($rtId === null) {
                jsonError(422, 'region_required', 'Pilih RT untuk peran Ketua RT.');
            }
            $region = $connection->prepare(
                'SELECT id_rw FROM rt WHERE id = :rt_id AND id_organisasi = :organization_id AND dihapus_pada IS NULL'
            );
            $region->execute(['rt_id' => $rtId, 'organization_id' => $organizationId]);
            $regionRw = $region->fetchColumn();
            if ($regionRw === false) {
                jsonError(422, 'invalid_region', 'RT tidak tersedia dalam organisasi tujuan.');
            }
            $rwId = (int) $regionRw;
        } elseif ($role['kode'] === 'ketua_rw') {
            if ($rwId === null) {
                jsonError(422, 'region_required', 'Pilih RW untuk peran Ketua RW.');
            }
            $region = $connection->prepare(
                'SELECT id FROM rw WHERE id = :rw_id AND id_organisasi = :organization_id AND dihapus_pada IS NULL'
            );
            $region->execute(['rw_id' => $rwId, 'organization_id' => $organizationId]);
            if ($region->fetchColumn() === false) {
                jsonError(422, 'invalid_region', 'RW tidak tersedia dalam organisasi tujuan.');
            }
            $rtId = null;
        } else {
            $rwId = null;
            $rtId = null;
        }

        if ($activeAssignments !== []) {
            $deactivate = $connection->prepare(
                'UPDATE penugasan_pengguna
                SET aktif = 0, selesai_pada = CURDATE()
                WHERE id_pengguna = :user_id AND aktif = 1'
            );
            $deactivate->execute(['user_id' => $targetUserId]);
        }
        $insert = $connection->prepare(
            'INSERT INTO penugasan_pengguna
                (id_pengguna, id_peran, id_organisasi, id_rw, id_rt, aktif, mulai_pada)
            VALUES (:user_id, :role_id, :organization_id, :rw_id, :rt_id, 1, CURDATE())'
        );
        $insert->execute([
            'user_id' => $targetUserId,
            'role_id' => (int) $role['id'],
            'organization_id' => $organizationId,
            'rw_id' => $rwId,
            'rt_id' => $rtId,
        ]);
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:organization_id, :actor_id, \'ubah_penugasan_pengguna\', \'pengguna\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'organization_id' => $organizationId,
            'actor_id' => (int) $user['id'],
            'record_id' => $targetUserId,
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Peran dan penugasan wilayah berhasil diperbarui.']);
}

function requireRegistrationApprover(array $user): void
{
    if (!in_array($user['role_code'], ['super_admin', 'admin_rw', 'ketua_rw', 'ketua_rt'], true)) {
        jsonError(403, 'forbidden', 'Hanya admin, Ketua RW, atau Ketua RT yang dapat memverifikasi pendaftaran.');
    }
    if ($user['role_code'] !== 'super_admin' && $user['organization_id'] === null) {
        jsonError(403, 'organization_required', 'Akun pengurus belum terhubung ke organisasi.');
    }
}

function writeAccountAudit(PDO $connection, array $user, string $action): void
{
    $audit = $connection->prepare(
        'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
        VALUES (:organization_id, :user_id, :action, \'pengguna\', :record_id, :ip_address, :user_agent)'
    );
    $audit->execute([
        'organization_id' => $user['organization_id'],
        'user_id' => $user['id'],
        'action' => $action,
        'record_id' => $user['id'],
        'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
        'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    ]);
}

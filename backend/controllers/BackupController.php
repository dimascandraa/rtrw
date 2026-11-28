<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/middleware/auth.php';
require_once dirname(__DIR__) . '/helpers/response.php';

class BackupOperationException extends RuntimeException
{
}

class BackupRestoreException extends RuntimeException
{
}

function requireSuperAdmin(array $user): void
{
    if ($user['role_code'] !== 'super_admin') {
        jsonError(403, 'forbidden', 'Fitur backup dan pemulihan hanya tersedia untuk Super Admin.');
    }
}

function backupEncryptionKey(): string
{
    if (!function_exists('openssl_encrypt') || !function_exists('openssl_decrypt')) {
        throw new RuntimeException('The PHP openssl extension is required for encrypted backups.');
    }
    $configuredKey = getenv('BACKUP_ENCRYPTION_KEY');
    if (!is_string($configuredKey) || preg_match('/\A[a-f0-9]{64}\z/i', $configuredKey) !== 1) {
        throw new RuntimeException('BACKUP_ENCRYPTION_KEY must be a 64-character hexadecimal key.');
    }

    return hex2bin($configuredKey);
}

function backupTableNames(PDO $connection): array
{
    $statement = $connection->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'");
    $tables = [];
    foreach ($statement->fetchAll(PDO::FETCH_NUM) as $row) {
        $table = (string) $row[0];
        if ($table !== 'cadangan_data' && $table !== 'jadwal_cadangan') {
            $tables[] = $table;
        }
    }
    sort($tables, SORT_STRING);

    return $tables;
}

function quoteBackupIdentifier(string $identifier): string
{
    if (preg_match('/\A[a-zA-Z0-9_]+\z/', $identifier) !== 1) {
        throw new RuntimeException('Database returned an invalid table or column name.');
    }

    return '`' . $identifier . '`';
}

function encryptBackupPayload(string $payload): string
{
    $nonce = random_bytes(12);
    $tag = '';
    $ciphertext = openssl_encrypt(
        $payload,
        'aes-256-gcm',
        backupEncryptionKey(),
        OPENSSL_RAW_DATA,
        $nonce,
        $tag
    );
    if (!is_string($ciphertext) || strlen($tag) !== 16) {
        throw new RuntimeException('Unable to encrypt the backup payload.');
    }

    return 'RTB1' . $nonce . $tag . $ciphertext;
}

function decryptBackupPayload(string $encryptedPayload): string
{
    if (substr($encryptedPayload, 0, 4) !== 'RTB1' || strlen($encryptedPayload) < 32) {
        throw new RuntimeException('Format file backup tidak dikenali.');
    }

    $plaintext = openssl_decrypt(
        substr($encryptedPayload, 32),
        'aes-256-gcm',
        backupEncryptionKey(),
        OPENSSL_RAW_DATA,
        substr($encryptedPayload, 4, 12),
        substr($encryptedPayload, 16, 16)
    );
    if (!is_string($plaintext)) {
        throw new RuntimeException('File backup tidak dapat dibuka. Periksa kunci enkripsi.');
    }

    return $plaintext;
}

function backupFilePath(string $relativePath): string
{
    if (preg_match('/\A[0-9]{14}-[a-f0-9]{16}\.json\.enc\z/', $relativePath) !== 1) {
        throw new RuntimeException('Lokasi file backup tidak valid.');
    }

    return dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR
        . 'backups' . DIRECTORY_SEPARATOR . $relativePath;
}

function createFullBackup(PDO $connection, ?int $creatorId): array
{
    $record = $connection->prepare(
        'INSERT INTO cadangan_data (id_organisasi, path_berkas, jenis_cadangan, status, terenkripsi, dibuat_oleh)
         VALUES (NULL, :path, \'penuh\', \'berjalan\', 1, :creator_id)'
    );
    $record->execute([
        'path' => 'pending',
        'creator_id' => $creatorId,
    ]);
    $backupId = (int) $connection->lastInsertId();
    $relativePath = date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.json.enc';
    $path = backupFilePath($relativePath);
    $temporaryPath = $path . '.tmp';

    try {
        $connection->beginTransaction();
        $tables = backupTableNames($connection);
        $tableData = [];
        foreach ($tables as $table) {
            $query = $connection->query('SELECT * FROM ' . quoteBackupIdentifier($table));
            $tableData[$table] = $query->fetchAll(PDO::FETCH_ASSOC);
        }
        $connection->commit();

        $payload = json_encode([
            'format' => 1,
            'createdAt' => date(DATE_ATOM),
            'tables' => $tableData,
        ], JSON_THROW_ON_ERROR);
        $encryptedPayload = encryptBackupPayload($payload);
        $directory = dirname($path);
        if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Direktori backup privat tidak dapat dibuat.');
        }
        if (file_put_contents($temporaryPath, $encryptedPayload, LOCK_EX) === false
            || !rename($temporaryPath, $path)) {
            throw new RuntimeException('File backup tidak dapat disimpan.');
        }

        $update = $connection->prepare(
            'UPDATE cadangan_data
             SET path_berkas = :path, status = \'berhasil\', ukuran = :size, selesai_pada = NOW()
             WHERE id = :id'
        );
        $update->execute([
            'path' => $relativePath,
            'size' => strlen($encryptedPayload),
            'id' => $backupId,
        ]);

        return [
            'id' => $backupId,
            'size' => strlen($encryptedPayload),
            'createdAt' => date(DATE_ATOM),
        ];
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if (is_file($temporaryPath)) {
            unlink($temporaryPath);
        }
        if (is_file($path)) {
            unlink($path);
        }
        error_log('Sistem RT/RW backup creation failed: ' . $exception->getMessage());
        $failed = $connection->prepare(
            'UPDATE cadangan_data
             SET path_berkas = \'failed\', status = \'gagal\', selesai_pada = NOW()
             WHERE id = :id'
        );
        $failed->execute(['id' => $backupId]);
        throw new BackupOperationException('Backup gagal dibuat.', 0, $exception);
    }
}

function backupSchedule(PDO $connection): void
{
    requireSuperAdmin(authenticatedUser($connection));
    $statement = $connection->query(
        'SELECT aktif, frekuensi, waktu, hari_dalam_minggu, terakhir_dijalankan_pada
         FROM jadwal_cadangan WHERE id = 1'
    );
    $schedule = $statement->fetch();
    if ($schedule === false) {
        jsonSuccess([
            'enabled' => false,
            'frequency' => 'harian',
            'time' => '02:00',
            'weekday' => 1,
            'lastRunAt' => null,
        ]);
    }

    jsonSuccess([
        'enabled' => (bool) $schedule['aktif'],
        'frequency' => $schedule['frekuensi'],
        'time' => substr((string) $schedule['waktu'], 0, 5),
        'weekday' => (int) $schedule['hari_dalam_minggu'],
        'lastRunAt' => $schedule['terakhir_dijalankan_pada'],
    ]);
}

function updateBackupSchedule(PDO $connection, array $user): void
{
    requireSuperAdmin($user);
    $body = json_decode(file_get_contents('php://input') ?: '', true);
    if (!is_array($body)) {
        jsonError(400, 'invalid_json', 'Isi permintaan harus berupa JSON yang valid.');
    }

    $frequency = $body['frequency'] ?? null;
    $time = $body['time'] ?? null;
    $weekday = filter_var($body['weekday'] ?? null, FILTER_VALIDATE_INT);
    $enabled = $body['enabled'] ?? null;
    if (!in_array($frequency, ['harian', 'mingguan'], true)
        || !is_string($time)
        || preg_match('/\A(?:[01][0-9]|2[0-3]):[0-5][0-9]\z/', $time) !== 1
        || $weekday === false
        || $weekday < 1 || $weekday > 7
        || !is_bool($enabled)) {
        jsonError(422, 'validation_error', 'Jadwal backup tidak valid.');
    }
    if ($enabled) {
        backupEncryptionKey();
    }

    $connection->beginTransaction();
    try {
        $statement = $connection->prepare(
            'INSERT INTO jadwal_cadangan (id, aktif, frekuensi, waktu, hari_dalam_minggu)
             VALUES (1, :enabled, :frequency, :time, :weekday)
             ON DUPLICATE KEY UPDATE aktif = VALUES(aktif), frekuensi = VALUES(frekuensi),
                 waktu = VALUES(waktu), hari_dalam_minggu = VALUES(hari_dalam_minggu)'
        );
        $statement->execute([
            'enabled' => $enabled ? 1 : 0,
            'frequency' => $frequency,
            'time' => $time . ':00',
            'weekday' => $weekday,
        ]);
        $audit = $connection->prepare(
            'INSERT INTO log_audit
                (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
             VALUES (NULL, :user_id, \'ubah_jadwal_backup\', \'jadwal_cadangan\', 1, :ip_address, :user_agent)'
        );
        $audit->execute([
            'user_id' => (int) $user['id'],
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : null,
        ]);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Jadwal backup berhasil disimpan.']);
}

function runBackupNow(PDO $connection, array $user): void
{
    requireSuperAdmin($user);
    set_time_limit(300);
    $backup = createFullBackup($connection, (int) $user['id']);
    $audit = $connection->prepare(
        'INSERT INTO log_audit
            (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
         VALUES (NULL, :user_id, \'backup\', \'cadangan_data\', :record_id, :ip_address, :user_agent)'
    );
    $audit->execute([
        'user_id' => (int) $user['id'],
        'record_id' => $backup['id'],
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : null,
    ]);

    jsonSuccess(['backup' => $backup], 201);
}

function listBackups(PDO $connection, array $user): void
{
    requireSuperAdmin($user);
    $records = $connection->query(
        'SELECT id, jenis_cadangan, status, ukuran, dibuat_pada, path_berkas
         FROM cadangan_data WHERE status = \'berhasil\' AND terenkripsi = 1 AND jenis_cadangan = \'penuh\'
         ORDER BY dibuat_pada DESC LIMIT 100'
    )->fetchAll();
    $items = [];
    foreach ($records as $record) {
        $relativePath = (string) $record['path_berkas'];
        if (preg_match('/\A[0-9]{14}-[a-f0-9]{16}\.json\.enc\z/', $relativePath) !== 1
            || !is_readable(backupFilePath($relativePath))) {
            continue;
        }
        unset($record['path_berkas']);
        $items[] = $record;
    }

    jsonSuccess(['items' => $items]);
}

function findSuccessfulBackup(PDO $connection, int $backupId): array
{
    $statement = $connection->prepare(
        'SELECT id, path_berkas, ukuran, dibuat_pada
         FROM cadangan_data
         WHERE id = :id AND status = \'berhasil\' AND terenkripsi = 1 AND jenis_cadangan = \'penuh\''
    );
    $statement->execute(['id' => $backupId]);
    $backup = $statement->fetch();
    if ($backup === false) {
        jsonError(404, 'backup_not_found', 'Backup berhasil tidak ditemukan.');
    }

    return $backup;
}

function downloadBackup(PDO $connection, array $user, int $backupId): void
{
    requireSuperAdmin($user);
    $backup = findSuccessfulBackup($connection, $backupId);
    $path = backupFilePath((string) $backup['path_berkas']);
    if (!is_file($path) || !is_readable($path)) {
        jsonError(404, 'backup_file_not_found', 'File backup tidak ditemukan pada penyimpanan privat.');
    }
    $size = filesize($path);
    if ($size === false) {
        jsonError(500, 'backup_read_failed', 'Ukuran file backup tidak dapat dibaca.');
    }

    header('Content-Type: application/octet-stream');
    header('Content-Length: ' . $size);
    header('Content-Disposition: attachment; filename="rtrw-backup-' . $backupId . '.json.enc"');
    header('Cache-Control: no-store');
    readfile($path);
    exit;
}

function restoreBackup(PDO $connection, array $user, int $backupId): void
{
    requireSuperAdmin($user);
    set_time_limit(300);
    $body = jsonRequestBody();
    if (($body['confirmation'] ?? null) !== 'PULIHKAN DATABASE') {
        jsonError(422, 'confirmation_required', 'Kirim konfirmasi PULIHKAN DATABASE untuk melanjutkan.');
    }
    $backup = findSuccessfulBackup($connection, $backupId);
    $path = backupFilePath((string) $backup['path_berkas']);
    if (!is_file($path) || !is_readable($path)) {
        jsonError(404, 'backup_file_not_found', 'File backup tidak ditemukan pada penyimpanan privat.');
    }

    $encryptedPayload = file_get_contents($path);
    if (!is_string($encryptedPayload)) {
        jsonError(500, 'backup_read_failed', 'File backup tidak dapat dibaca.');
    }
    try {
        $payload = json_decode(decryptBackupPayload($encryptedPayload), true, 512, JSON_THROW_ON_ERROR);
    } catch (JsonException $exception) {
        jsonError(422, 'invalid_backup', 'Isi file backup tidak valid.');
    }
    if (!is_array($payload) || ($payload['format'] ?? null) !== 1 || !is_array($payload['tables'] ?? null)) {
        jsonError(422, 'invalid_backup', 'Isi file backup tidak valid.');
    }

    $currentTables = backupTableNames($connection);
    $backupTables = array_keys($payload['tables']);
    sort($backupTables, SORT_STRING);
    if ($currentTables !== $backupTables) {
        jsonError(409, 'backup_schema_mismatch', 'Struktur database berbeda dari backup ini; pemulihan dibatalkan.');
    }

    createFullBackup($connection, (int) $user['id']);
    $connection->exec('SET FOREIGN_KEY_CHECKS = 0');
    try {
        $connection->beginTransaction();
        foreach ($currentTables as $table) {
            $connection->exec('DELETE FROM ' . quoteBackupIdentifier($table));
        }
        foreach ($currentTables as $table) {
            $rows = $payload['tables'][$table];
            if (!is_array($rows)) {
                throw new RuntimeException('Isi tabel backup tidak valid.');
            }
            foreach ($rows as $row) {
                if (!is_array($row) || $row === []) {
                    throw new RuntimeException('Baris data backup tidak valid.');
                }
                $columns = array_keys($row);
                $columnSql = implode(', ', array_map('quoteBackupIdentifier', $columns));
                $placeholders = implode(', ', array_fill(0, count($columns), '?'));
                $insert = $connection->prepare(
                    'INSERT INTO ' . quoteBackupIdentifier($table)
                    . ' (' . $columnSql . ') VALUES (' . $placeholders . ')'
                );
                $insert->execute(array_values($row));
            }
        }
        $connection->exec(
            'UPDATE cadangan_data c
             LEFT JOIN organisasi o ON o.id = c.id_organisasi
             SET c.id_organisasi = NULL
             WHERE c.id_organisasi IS NOT NULL AND o.id IS NULL'
        );
        $connection->exec(
            'UPDATE cadangan_data c
             LEFT JOIN pengguna u ON u.id = c.dibuat_oleh
             SET c.dibuat_oleh = NULL
             WHERE c.dibuat_oleh IS NOT NULL AND u.id IS NULL'
        );
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        error_log('Sistem RT/RW backup restore failed: ' . $exception->getMessage());
        throw new BackupRestoreException('Pemulihan gagal; perubahan dibatalkan.', 0, $exception);
    } finally {
        $connection->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    $restoredUser = $connection->prepare('SELECT id FROM pengguna WHERE id = :user_id');
    $restoredUser->execute(['user_id' => (int) $user['id']]);
    $auditUserId = $restoredUser->fetchColumn();
    $audit = $connection->prepare(
        'INSERT INTO log_audit
            (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
         VALUES (NULL, :user_id, \'pemulihan_backup\', \'cadangan_data\', :record_id, :ip_address, :user_agent)'
    );
    $audit->execute([
        'user_id' => $auditUserId === false ? null : (int) $auditUserId,
        'record_id' => $backupId,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : null,
    ]);

    jsonSuccess(['message' => 'Database berhasil dipulihkan dari backup.']);
}

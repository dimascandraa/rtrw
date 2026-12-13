<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/middleware/auth.php';
require_once dirname(__DIR__) . '/helpers/response.php';

function operationPositiveId($value, string $label): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        jsonError(422, 'validation_error', $label . ' tidak valid.');
    }

    return (int) $id;
}

function operationText(array $body, string $key, string $label, int $maximum, bool $required = true): ?string
{
    $value = $body[$key] ?? null;
    if ($value === null && !$required) {
        return null;
    }
    if (!is_string($value)) {
        jsonError(422, 'validation_error', $label . ' harus berupa teks.');
    }
    $value = trim($value);
    if (($required && $value === '') || strlen($value) > $maximum) {
        jsonError(422, 'validation_error', $label . ' wajib diisi dan maksimal ' . $maximum . ' karakter.');
    }

    return $value === '' ? null : $value;
}

function operationDate($value, string $label): string
{
    if (!is_string($value)) {
        jsonError(422, 'validation_error', $label . ' harus memakai format YYYY-MM-DD.');
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        || $date->format('Y-m-d') !== $value) {
        jsonError(422, 'validation_error', $label . ' harus memakai tanggal yang valid.');
    }

    return $value;
}

function operationMoneyCents($value): int
{
    if (!is_string($value) && !is_int($value) && !is_float($value)) {
        jsonError(422, 'validation_error', 'Nominal harus berupa angka positif.');
    }
    $text = trim((string) $value);
    if (preg_match('/\A([0-9]{1,13})(?:\.([0-9]{1,2}))?\z/', $text, $matches) !== 1) {
        jsonError(422, 'validation_error', 'Nominal harus positif dan memiliki maksimal dua angka desimal.');
    }
    $fraction = str_pad($matches[2] ?? '', 2, '0');
    $cents = ((int) $matches[1] * 100) + (int) $fraction;
    if ($cents < 1) {
        jsonError(422, 'validation_error', 'Nominal harus lebih besar dari nol.');
    }

    return $cents;
}

function operationStoredMoneyCents($value): int
{
    if (!is_string($value) && !is_int($value) && !is_float($value)) {
        jsonError(500, 'invalid_stored_amount', 'Nominal tersimpan tidak valid.');
    }
    $text = trim((string) $value);
    if (preg_match('/\A([0-9]{1,13})(?:\.([0-9]{1,2}))?\z/', $text, $matches) !== 1) {
        jsonError(500, 'invalid_stored_amount', 'Nominal tersimpan tidak valid.');
    }

    return ((int) $matches[1] * 100) + (int) str_pad($matches[2] ?? '', 2, '0');
}

function operationMoneyText(int $cents): string
{
    return intdiv($cents, 100) . '.' . str_pad((string) ($cents % 100), 2, '0', STR_PAD_LEFT);
}

function operationOrganizationId(array $user, array $body): int
{
    if ($user['organization_id'] !== null) {
        return (int) $user['organization_id'];
    }
    if ($user['role_code'] === 'super_admin') {
        return operationPositiveId($body['organizationId'] ?? $_GET['organizationId'] ?? null, 'organizationId');
    }

    jsonError(403, 'organization_required', 'Akun ini belum terhubung ke organisasi yang dapat dikelola.');
}

function operationScope(string $organizationColumn, string $rtColumn, array $user, int $organizationId): array
{
    $where = [$organizationColumn . ' = :scope_organization_id'];
    $parameters = ['scope_organization_id' => $organizationId];
    if ($user['role_code'] !== 'super_admin' && $user['rt_id'] !== null) {
        $where[] = $rtColumn . ' = :scope_rt_id';
        $parameters['scope_rt_id'] = (int) $user['rt_id'];
    } elseif ($user['role_code'] !== 'super_admin' && $user['rw_id'] !== null) {
        $where[] = $rtColumn . ' IN (SELECT scope_rt.id FROM rt scope_rt WHERE scope_rt.id_rw = :scope_rw_id)';
        $parameters['scope_rw_id'] = (int) $user['rw_id'];
    }

    return ['where' => implode(' AND ', $where), 'parameters' => $parameters];
}

function operationAudit(PDO $connection, array $user, int $organizationId, string $action, string $table, int $id): void
{
    $statement = $connection->prepare(
        'INSERT INTO log_audit
            (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
        VALUES (:organization_id, :user_id, :action, :table_name, :record_id, :ip_address, :user_agent)'
    );
    $statement->execute([
        'organization_id' => $organizationId,
        'user_id' => (int) $user['id'],
        'action' => $action,
        'table_name' => $table,
        'record_id' => $id,
        'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
        'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
    ]);
}

function insertPaymentReceipt(PDO $connection, int $organizationId, int $paymentId, string $paidAt): void
{
    $year = substr($paidAt, 0, 4);
    $number = 'KWT-' . $year . '-' . str_pad((string) $paymentId, 8, '0', STR_PAD_LEFT);
    $statement = $connection->prepare(
        'INSERT INTO kuitansi (id_organisasi, id_pembayaran, nomor_kuitansi)
        VALUES (:organization_id, :payment_id, :receipt_number)'
    );
    $statement->execute([
        'organization_id' => $organizationId,
        'payment_id' => $paymentId,
        'receipt_number' => $number,
    ]);
}

function paymentReceipt(PDO $connection, array $user, int $paymentId): void
{
    $permission = requirePermission($connection, $user, 'pembayaran.read');
    $organizationId = operationOrganizationId($user, []);
    $scope = operationScope('p.id_organisasi', 'k.id_rt', $user, $organizationId);
    $query = 'SELECT p.id, p.nominal, p.metode, p.dibayar_pada, t.nomor_tagihan,
            COALESCE(w.nama_lengkap, CONCAT(\'Keluarga \', k.nomor_rumah)) AS nama_lengkap,
            kuit.nomor_kuitansi, kuit.diterbitkan_pada
        FROM pembayaran p
        INNER JOIN tagihan t ON t.id = p.id_tagihan
        INNER JOIN keluarga k ON k.id = t.id_keluarga
        LEFT JOIN warga w ON w.id = k.id_kepala_keluarga
        INNER JOIN kuitansi kuit ON kuit.id_pembayaran = p.id
        WHERE p.id = :payment_id AND p.status = \'terverifikasi\' AND ' . $scope['where'];
    $parameters = array_merge(['payment_id' => $paymentId], $scope['parameters']);
    if ((int) $permission['terbatas'] === 1) {
        if ($user['id_warga'] === null) {
            jsonError(403, 'resident_profile_required', 'Akun terbatas harus terhubung ke data warga.');
        }
        $query .= ' AND k.id = (
            SELECT id_keluarga FROM warga
            WHERE id = :resident_id AND dihapus_pada IS NULL
        )';
        $parameters['resident_id'] = (int) $user['id_warga'];
    }
    $statement = $connection->prepare($query);
    $statement->execute($parameters);
    $receipt = $statement->fetch();
    if ($receipt === false) {
        jsonError(404, 'receipt_not_found', 'Kuitansi pembayaran tidak tersedia atau berada di luar wilayah Anda.');
    }
    jsonSuccess([
        'id' => (int) $receipt['id'],
        'number' => $receipt['nomor_kuitansi'],
        'issuedAt' => $receipt['diterbitkan_pada'],
        'paidAt' => $receipt['dibayar_pada'],
        'amount' => $receipt['nominal'],
        'method' => $receipt['metode'],
        'invoiceNumber' => $receipt['nomor_tagihan'],
        'residentName' => $receipt['nama_lengkap'],
    ]);
}

function operationFamily(PDO $connection, array $user, int $organizationId, int $familyId, bool $lock = false): array
{
    $scope = operationScope('k.id_organisasi', 'k.id_rt', $user, $organizationId);
    $query = 'SELECT k.id, k.id_organisasi, k.id_rt FROM keluarga k
        WHERE k.id = :family_id AND k.dihapus_pada IS NULL AND ' . $scope['where']
        . ($lock ? ' FOR UPDATE' : '');
    $statement = $connection->prepare($query);
    $statement->execute(array_merge(['family_id' => $familyId], $scope['parameters']));
    $family = $statement->fetch();
    if ($family === false) {
        jsonError(404, 'family_not_found', 'Keluarga tidak ditemukan atau berada di luar wilayah Anda.');
    }

    return $family;
}

function createRw(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'wilayah.create');
    if (!in_array($user['role_code'], ['super_admin', 'admin_rw'], true)) {
        jsonError(403, 'forbidden', 'Hanya Super Admin dan Admin RW yang dapat menambah RW.');
    }

    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $number = operationText($body, 'number', 'Nomor RW', 5);
    $chairName = operationText($body, 'chairName', 'Nama Ketua RW', 100, false);
    $organization = $connection->prepare(
        'SELECT id FROM organisasi WHERE id = :organization_id AND status = \'aktif\' AND dihapus_pada IS NULL'
    );
    $organization->execute(['organization_id' => $organizationId]);
    if ($organization->fetchColumn() === false) {
        jsonError(422, 'invalid_organization', 'Organisasi tidak tersedia.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO rw (id_organisasi, nomor_rw, nama_ketua)
            VALUES (:organization_id, :number, :chair_name)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'number' => $number,
            'chair_name' => $chairName,
        ]);
        $rwId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_rw', 'rw', $rwId);
        $connection->commit();
    } catch (PDOException $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if (($exception->errorInfo[0] ?? null) === '23000') {
            jsonError(409, 'rw_exists', 'Nomor RW tersebut sudah terdaftar pada organisasi ini.');
        }
        throw $exception;
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $rwId, 'message' => 'Data RW berhasil ditambahkan.'], 201);
}

function createRt(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'wilayah.create');
    if (!in_array($user['role_code'], ['super_admin', 'admin_rw'], true)) {
        jsonError(403, 'forbidden', 'Hanya Super Admin dan Admin RW yang dapat menambah RT.');
    }

    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $rwId = operationPositiveId($body['rwId'] ?? null, 'rwId');
    $number = operationText($body, 'number', 'Nomor RT', 5);
    $chairName = operationText($body, 'chairName', 'Nama Ketua RT', 100, false);
    $rw = $connection->prepare(
        'SELECT id FROM rw
        WHERE id = :rw_id AND id_organisasi = :organization_id AND dihapus_pada IS NULL'
    );
    $rw->execute(['rw_id' => $rwId, 'organization_id' => $organizationId]);
    if ($rw->fetchColumn() === false) {
        jsonError(422, 'invalid_region', 'RW tidak tersedia dalam organisasi Anda.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO rt (id_organisasi, id_rw, nomor_rt, nama_ketua)
            VALUES (:organization_id, :rw_id, :number, :chair_name)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'rw_id' => $rwId,
            'number' => $number,
            'chair_name' => $chairName,
        ]);
        $rtId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_rt', 'rt', $rtId);
        $connection->commit();
    } catch (PDOException $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if (($exception->errorInfo[0] ?? null) === '23000') {
            jsonError(409, 'rt_exists', 'Nomor RT tersebut sudah terdaftar pada RW ini.');
        }
        throw $exception;
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $rtId, 'message' => 'Data RT berhasil ditambahkan.'], 201);
}

function createFamily(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'keluarga.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $rtId = operationPositiveId($body['rtId'] ?? null, 'rtId');
    $familyNumber = operationText($body, 'familyNumber', 'Nomor KK', 16);
    $address = operationText($body, 'address', 'Alamat', 255);
    $houseNumber = operationText($body, 'houseNumber', 'Nomor rumah', 20, false);
    $kelurahan = operationText($body, 'kelurahan', 'Kelurahan/desa', 100, false);
    $kecamatan = operationText($body, 'kecamatan', 'Kecamatan', 100, false);
    $city = operationText($body, 'city', 'Kota/kabupaten', 100, false);
    $postalCode = operationText($body, 'postalCode', 'Kode pos', 10, false);
    $housingType = $body['housingType'] ?? 'milik_sendiri';
    $housingTypes = ['milik_sendiri', 'kontrak', 'kos', 'kosong'];
    if (preg_match('/\A[0-9]{16}\z/', (string) $familyNumber) !== 1
        || !is_string($housingType) || !in_array($housingType, $housingTypes, true)) {
        jsonError(422, 'validation_error', 'Nomor KK harus 16 digit dan jenis hunian harus valid.');
    }

    $region = $connection->prepare(
        'SELECT id FROM rt WHERE id = :rt_id AND id_organisasi = :organization_id AND dihapus_pada IS NULL'
    );
    $region->execute(['rt_id' => $rtId, 'organization_id' => $organizationId]);
    if ($region->fetchColumn() === false) {
        jsonError(422, 'invalid_region', 'RT tidak tersedia dalam organisasi Anda.');
    }
    if ($user['role_code'] !== 'super_admin' && $user['rt_id'] !== null && (int) $user['rt_id'] !== $rtId) {
        jsonError(403, 'forbidden_region', 'Anda tidak dapat mengelola keluarga di RT lain.');
    }
    if ($user['role_code'] !== 'super_admin' && $user['rw_id'] !== null) {
        $rwCheck = $connection->prepare('SELECT id FROM rt WHERE id = :rt_id AND id_rw = :rw_id');
        $rwCheck->execute(['rt_id' => $rtId, 'rw_id' => (int) $user['rw_id']]);
        if ($rwCheck->fetchColumn() === false) {
            jsonError(403, 'forbidden_region', 'RT berada di luar wilayah RW Anda.');
        }
    }

    $duplicate = $connection->prepare('SELECT id FROM keluarga WHERE nomor_kk = :family_number LIMIT 1');
    $duplicate->execute(['family_number' => $familyNumber]);
    if ($duplicate->fetchColumn() !== false) {
        jsonError(409, 'family_exists', 'Nomor KK sudah terdaftar.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO keluarga
                (id_organisasi, id_rt, nomor_kk, alamat, nomor_rumah, kelurahan, kecamatan, kota, kode_pos, jenis_hunian)
            VALUES
                (:organization_id, :rt_id, :family_number, :address, :house_number, :kelurahan, :kecamatan, :city, :postal_code, :housing_type)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'rt_id' => $rtId,
            'family_number' => $familyNumber,
            'address' => $address,
            'house_number' => $houseNumber,
            'kelurahan' => $kelurahan,
            'kecamatan' => $kecamatan,
            'city' => $city,
            'postal_code' => $postalCode,
            'housing_type' => $housingType,
        ]);
        $familyId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_keluarga', 'keluarga', $familyId);
        $connection->commit();
    } catch (PDOException $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
            jsonError(409, 'family_exists', 'Nomor KK sudah terdaftar.');
        }
        throw $exception;
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $familyId, 'message' => 'Data keluarga berhasil ditambahkan.'], 201);
}

function updateFamily(PDO $connection, array $user, int $familyId): void
{
    requirePermission($connection, $user, 'keluarga.update');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $address = operationText($body, 'address', 'Alamat', 255);
    $houseNumber = operationText($body, 'houseNumber', 'Nomor rumah', 20, false);
    $kelurahan = operationText($body, 'kelurahan', 'Kelurahan/desa', 100, false);
    $kecamatan = operationText($body, 'kecamatan', 'Kecamatan', 100, false);
    $city = operationText($body, 'city', 'Kota/kabupaten', 100, false);
    $postalCode = operationText($body, 'postalCode', 'Kode pos', 10, false);
    $rtId = isset($body['rtId']) ? operationPositiveId($body['rtId'], 'rtId') : null;
    $housingType = $body['housingType'] ?? 'milik_sendiri';
    if (!is_string($housingType) || !in_array($housingType, ['milik_sendiri', 'kontrak', 'kos', 'kosong'], true)) {
        jsonError(422, 'validation_error', 'Jenis hunian tidak valid.');
    }

    $connection->beginTransaction();
    try {
        $family = operationFamily($connection, $user, $organizationId, $familyId, true);
        if ($rtId !== null) {
            $region = $connection->prepare(
                'SELECT id FROM rt WHERE id = :rt_id AND id_organisasi = :organization_id AND dihapus_pada IS NULL'
            );
            $region->execute(['rt_id' => $rtId, 'organization_id' => $organizationId]);
            if ($region->fetchColumn() === false) {
                $connection->rollBack();
                jsonError(422, 'invalid_region', 'RT tidak tersedia dalam organisasi Anda.');
            }
            if ($user['role_code'] !== 'super_admin' && $user['rt_id'] !== null && (int) $user['rt_id'] !== $rtId) {
                $connection->rollBack();
                jsonError(403, 'forbidden_region', 'Anda tidak dapat memindahkan keluarga ke RT lain.');
            }
            if ($user['role_code'] !== 'super_admin' && $user['rw_id'] !== null) {
                $rwCheck = $connection->prepare('SELECT id FROM rt WHERE id = :rt_id AND id_rw = :rw_id');
                $rwCheck->execute(['rt_id' => $rtId, 'rw_id' => (int) $user['rw_id']]);
                if ($rwCheck->fetchColumn() === false) {
                    $connection->rollBack();
                    jsonError(403, 'forbidden_region', 'RT berada di luar wilayah RW Anda.');
                }
            }
        }
        $update = $connection->prepare(
            'UPDATE keluarga SET alamat = :address, nomor_rumah = :house_number,
                kelurahan = :kelurahan, kecamatan = :kecamatan, kota = :city, kode_pos = :postal_code,
                id_rt = COALESCE(:rt_id, id_rt), jenis_hunian = :housing_type
            WHERE id = :family_id'
        );
        $update->execute([
            'address' => $address,
            'house_number' => $houseNumber,
            'kelurahan' => $kelurahan,
            'kecamatan' => $kecamatan,
            'city' => $city,
            'postal_code' => $postalCode,
            'rt_id' => $rtId,
            'housing_type' => $housingType,
            'family_id' => $familyId,
        ]);
        operationAudit($connection, $user, $organizationId, 'ubah_keluarga', 'keluarga', (int) $family['id']);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Data keluarga berhasil diperbarui.']);
}

function deleteFamily(PDO $connection, array $user, int $familyId): void
{
    requirePermission($connection, $user, 'keluarga.delete');
    $organizationId = operationOrganizationId($user, []);
    $connection->beginTransaction();
    try {
        $family = operationFamily($connection, $user, $organizationId, $familyId, true);
        $dependents = $connection->prepare(
            'SELECT
                (SELECT COUNT(*) FROM warga WHERE id_keluarga = :resident_family AND dihapus_pada IS NULL)
                + (SELECT COUNT(*) FROM tagihan WHERE id_keluarga = :invoice_family) AS total'
        );
        $dependents->execute(['resident_family' => $familyId, 'invoice_family' => $familyId]);
        if ((int) $dependents->fetchColumn() > 0) {
            $connection->rollBack();
            jsonError(409, 'family_in_use', 'Keluarga yang masih memiliki warga atau tagihan tidak dapat dihapus.');
        }
        $update = $connection->prepare('UPDATE keluarga SET dihapus_pada = NOW() WHERE id = :family_id');
        $update->execute(['family_id' => $familyId]);
        operationAudit($connection, $user, $organizationId, 'hapus_keluarga', 'keluarga', (int) $family['id']);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Data keluarga berhasil dihapus.']);
}

function residentWriteScope(PDO $connection, array $user, int $organizationId, int $residentId, bool $lock = false): array
{
    $scope = operationScope('w.id_organisasi', 'k.id_rt', $user, $organizationId);
    $query = 'SELECT w.id, w.id_organisasi, w.id_keluarga, w.nama_lengkap
        FROM warga w
        INNER JOIN keluarga k ON k.id = w.id_keluarga
        WHERE w.id = :resident_id AND w.dihapus_pada IS NULL AND k.dihapus_pada IS NULL
          AND ' . $scope['where'] . ($lock ? ' FOR UPDATE' : '');
    $statement = $connection->prepare($query);
    $statement->execute(array_merge(['resident_id' => $residentId], $scope['parameters']));
    $resident = $statement->fetch();
    if ($resident === false) {
        jsonError(404, 'resident_not_found', 'Data warga tidak ditemukan atau berada di luar wilayah Anda.');
    }

    return $resident;
}

function createResident(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'warga.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    if (isset($body['familyNumber'])) {
        $familyNumber = $body['familyNumber'];
        if (!is_string($familyNumber) || preg_match('/\A[0-9]{16}\z/', $familyNumber) !== 1) {
            jsonError(422, 'validation_error', 'Nomor KK harus terdiri dari 16 digit.');
        }

        $familyScope = operationScope('k.id_organisasi', 'k.id_rt', $user, $organizationId);
        $familyStatement = $connection->prepare(
            'SELECT k.id FROM keluarga k
            WHERE k.nomor_kk = :family_number
              AND k.dihapus_pada IS NULL
              AND ' . $familyScope['where']
        );
        $familyStatement->execute(array_merge(
            ['family_number' => $familyNumber],
            $familyScope['parameters']
        ));
        $matchedFamilyId = $familyStatement->fetchColumn();
        if ($matchedFamilyId === false) {
            jsonError(404, 'family_not_found', 'Nomor KK tidak ditemukan pada data keluarga di wilayah yang dapat Anda akses. Buat data keluarga terlebih dahulu.');
        }
        $familyId = (int) $matchedFamilyId;

        if (isset($body['familyId'])
            && operationPositiveId($body['familyId'], 'familyId') !== $familyId) {
            jsonError(422, 'validation_error', 'Nomor KK tidak sesuai dengan keluarga yang dipilih.');
        }
    } else {
        $familyId = operationPositiveId($body['familyId'] ?? null, 'familyId');
    }

    $nik = $body['nik'] ?? null;
    if (!is_string($nik) || preg_match('/\A[0-9]{16}\z/', $nik) !== 1) {
        jsonError(422, 'validation_error', 'NIK harus terdiri dari 16 digit.');
    }
    $name = operationText($body, 'name', 'Nama lengkap', 150);
    $sex = $body['sex'] ?? null;
    $relationship = $body['relationship'] ?? 'lainnya';
    $sexValues = ['L', 'P'];
    $relationshipValues = ['kepala_keluarga', 'suami', 'istri', 'anak', 'orang_tua', 'famili_lain', 'lainnya'];
    if (!is_string($sex) || !in_array($sex, $sexValues, true)
        || !is_string($relationship) || !in_array($relationship, $relationshipValues, true)) {
        jsonError(422, 'validation_error', 'Jenis kelamin atau hubungan keluarga tidak valid.');
    }
    $status = $body['status'] ?? 'aktif';
    $livingStatus = $body['livingStatus'] ?? 'tetap';
    if (!is_string($status) || !in_array($status, ['aktif', 'pindah', 'meninggal', 'nonaktif'], true)
        || !is_string($livingStatus) || !in_array($livingStatus, ['tetap', 'kontrak', 'kos', 'sementara'], true)) {
        jsonError(422, 'validation_error', 'Status warga atau status tinggal tidak valid.');
    }
    $birthPlace = operationText($body, 'birthPlace', 'Tempat lahir', 100, false);
    $birthDate = isset($body['birthDate']) && $body['birthDate'] !== ''
        ? operationDate($body['birthDate'], 'Tanggal lahir') : null;
    $occupation = operationText($body, 'occupation', 'Pekerjaan', 100, false);
    $phone = operationText($body, 'phone', 'Nomor telepon', 20, false);

    $duplicate = $connection->prepare('SELECT id FROM warga WHERE nik = :nik LIMIT 1');
    $duplicate->execute(['nik' => $nik]);
    if ($duplicate->fetchColumn() !== false) {
        jsonError(409, 'resident_exists', 'NIK sudah terdaftar.');
    }

    $connection->beginTransaction();
    try {
        operationFamily($connection, $user, $organizationId, $familyId, true);
        $insert = $connection->prepare(
            'INSERT INTO warga
                (id_organisasi, id_keluarga, nik, nama_lengkap, tempat_lahir, tanggal_lahir,
                 jenis_kelamin, hubungan_keluarga, pekerjaan, telepon, status_tinggal, status)
            VALUES
                (:organization_id, :family_id, :nik, :name, :birth_place, :birth_date,
                 :sex, :relationship, :occupation, :phone, :living_status, :status)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'family_id' => $familyId,
            'nik' => $nik,
            'name' => $name,
            'birth_place' => $birthPlace,
            'birth_date' => $birthDate,
            'sex' => $sex,
            'relationship' => $relationship,
            'occupation' => $occupation,
            'phone' => $phone,
            'living_status' => $livingStatus,
            'status' => $status,
        ]);
        $residentId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_warga', 'warga', $residentId);
        $connection->commit();
    } catch (PDOException $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
            jsonError(409, 'resident_exists', 'NIK sudah terdaftar.');
        }
        throw $exception;
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['id' => $residentId, 'message' => 'Data warga berhasil ditambahkan.'], 201);
}

function updateResident(PDO $connection, array $user, int $residentId): void
{
    requirePermission($connection, $user, 'warga.update');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $sets = [];
    $parameters = ['resident_id' => $residentId];
    $textFields = [
        'name' => ['nama_lengkap', 'Nama lengkap', 150, true],
        'birthPlace' => ['tempat_lahir', 'Tempat lahir', 100, false],
        'occupation' => ['pekerjaan', 'Pekerjaan', 100, false],
        'phone' => ['telepon', 'Nomor telepon', 20, false],
    ];
    foreach ($textFields as $key => $field) {
        if (array_key_exists($key, $body)) {
            $sets[] = $field[0] . ' = :' . $key;
            $parameters[$key] = operationText($body, $key, $field[1], $field[2], $field[3]);
        }
    }
    $enumFields = [
        'sex' => ['jenis_kelamin', ['L', 'P']],
        'relationship' => ['hubungan_keluarga', ['kepala_keluarga', 'suami', 'istri', 'anak', 'orang_tua', 'famili_lain', 'lainnya']],
        'status' => ['status', ['aktif', 'pindah', 'meninggal', 'nonaktif']],
        'livingStatus' => ['status_tinggal', ['tetap', 'kontrak', 'kos', 'sementara']],
    ];
    foreach ($enumFields as $key => $field) {
        if (array_key_exists($key, $body)) {
            if (!is_string($body[$key]) || !in_array($body[$key], $field[1], true)) {
                jsonError(422, 'validation_error', 'Nilai ' . $key . ' tidak valid.');
            }
            $sets[] = $field[0] . ' = :' . $key;
            $parameters[$key] = $body[$key];
        }
    }
    if (array_key_exists('birthDate', $body)) {
        $sets[] = 'tanggal_lahir = :birth_date';
        $parameters['birth_date'] = $body['birthDate'] === ''
            ? null : operationDate($body['birthDate'], 'Tanggal lahir');
    }
    if ($sets === []) {
        jsonError(422, 'validation_error', 'Setidaknya satu kolom profil warga harus diperbarui.');
    }

    $connection->beginTransaction();
    try {
        residentWriteScope($connection, $user, $organizationId, $residentId, true);
        $update = $connection->prepare('UPDATE warga SET ' . implode(', ', $sets) . ' WHERE id = :resident_id');
        $update->execute($parameters);
        operationAudit($connection, $user, $organizationId, 'ubah_warga', 'warga', $residentId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Data warga berhasil diperbarui.']);
}

function deleteResident(PDO $connection, array $user, int $residentId): void
{
    requirePermission($connection, $user, 'warga.delete');
    $organizationId = operationOrganizationId($user, []);
    $connection->beginTransaction();
    try {
        residentWriteScope($connection, $user, $organizationId, $residentId, true);
        $account = $connection->prepare('SELECT id FROM pengguna WHERE id_warga = :resident_id LIMIT 1 FOR UPDATE');
        $account->execute(['resident_id' => $residentId]);
        if ($account->fetchColumn() !== false) {
            $connection->rollBack();
            jsonError(409, 'resident_has_account', 'Data warga terhubung ke akun. Nonaktifkan akun terlebih dahulu.');
        }
        $updateFamily = $connection->prepare(
            'UPDATE keluarga SET id_kepala_keluarga = NULL WHERE id_kepala_keluarga = :resident_id'
        );
        $updateFamily->execute(['resident_id' => $residentId]);
        $updateResident = $connection->prepare(
            'UPDATE warga SET status = \'nonaktif\', dihapus_pada = NOW() WHERE id = :resident_id'
        );
        $updateResident->execute(['resident_id' => $residentId]);
        operationAudit($connection, $user, $organizationId, 'hapus_warga', 'warga', $residentId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Data warga berhasil dihapus.']);
}

function createFeeCategory(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'kategori_iuran.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $name = operationText($body, 'name', 'Nama kategori', 100);
    $type = $body['type'] ?? 'wajib';
    if (!is_string($type) || !in_array($type, ['wajib', 'sukarela'], true)) {
        jsonError(422, 'validation_error', 'Jenis iuran tidak valid.');
    }
    $description = operationText($body, 'description', 'Deskripsi', 255, false);
    $duplicate = $connection->prepare(
        'SELECT id FROM kategori_iuran WHERE id_organisasi = :organization_id AND nama = :name LIMIT 1'
    );
    $duplicate->execute(['organization_id' => $organizationId, 'name' => $name]);
    if ($duplicate->fetchColumn() !== false) {
        jsonError(409, 'fee_category_exists', 'Nama kategori iuran sudah digunakan dalam organisasi ini.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO kategori_iuran (id_organisasi, nama, jenis_iuran, deskripsi)
            VALUES (:organization_id, :name, :type, :description)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'name' => $name,
            'type' => $type,
            'description' => $description,
        ]);
        $categoryId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_kategori_iuran', 'kategori_iuran', $categoryId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['id' => $categoryId, 'message' => 'Kategori iuran berhasil dibuat.'], 201);
}

function deactivateFeeCategory(PDO $connection, array $user, int $categoryId): void
{
    requirePermission($connection, $user, 'kategori_iuran.delete');
    $organizationId = operationOrganizationId($user, []);
    $connection->beginTransaction();
    try {
        $category = $connection->prepare(
            'SELECT id FROM kategori_iuran
            WHERE id = :category_id AND id_organisasi = :organization_id FOR UPDATE'
        );
        $category->execute(['category_id' => $categoryId, 'organization_id' => $organizationId]);
        if ($category->fetchColumn() === false) {
            $connection->rollBack();
            jsonError(404, 'category_not_found', 'Kategori iuran tidak ditemukan pada organisasi ini.');
        }
        $deactivate = $connection->prepare(
            'UPDATE kategori_iuran SET aktif = 0 WHERE id = :category_id AND aktif = 1'
        );
        $deactivate->execute(['category_id' => $categoryId]);
        if ($deactivate->rowCount() > 0) {
            operationAudit($connection, $user, $organizationId, 'nonaktifkan_kategori_iuran', 'kategori_iuran', $categoryId);
        }
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Kategori iuran dinonaktifkan.']);
}

function updateFeeCategory(PDO $connection, array $user, int $categoryId): void
{
    requirePermission($connection, $user, 'kategori_iuran.update');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $name = operationText($body, 'name', 'Nama kategori', 100);
    $type = $body['type'] ?? 'wajib';
    if (!is_string($type) || !in_array($type, ['wajib', 'sukarela'], true)) {
        jsonError(422, 'validation_error', 'Jenis iuran tidak valid.');
    }
    $description = operationText($body, 'description', 'Deskripsi', 255, false);

    $connection->beginTransaction();
    try {
        $category = $connection->prepare(
            'SELECT id FROM kategori_iuran
            WHERE id = :category_id AND id_organisasi = :organization_id FOR UPDATE'
        );
        $category->execute(['category_id' => $categoryId, 'organization_id' => $organizationId]);
        if ($category->fetchColumn() === false) {
            $connection->rollBack();
            jsonError(404, 'category_not_found', 'Kategori iuran tidak ditemukan pada organisasi ini.');
        }
        $duplicate = $connection->prepare(
            'SELECT id FROM kategori_iuran
            WHERE id_organisasi = :organization_id AND nama = :name AND id <> :category_id LIMIT 1'
        );
        $duplicate->execute([
            'organization_id' => $organizationId,
            'name' => $name,
            'category_id' => $categoryId,
        ]);
        if ($duplicate->fetchColumn() !== false) {
            $connection->rollBack();
            jsonError(409, 'fee_category_exists', 'Nama kategori iuran sudah digunakan dalam organisasi ini.');
        }
        $update = $connection->prepare(
            'UPDATE kategori_iuran
            SET nama = :name, jenis_iuran = :type, deskripsi = :description
            WHERE id = :category_id'
        );
        $update->execute([
            'name' => $name,
            'type' => $type,
            'description' => $description,
            'category_id' => $categoryId,
        ]);
        operationAudit($connection, $user, $organizationId, 'ubah_kategori_iuran', 'kategori_iuran', $categoryId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Kategori iuran berhasil diperbarui.']);
}

function createFeeRule(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'kategori_iuran.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $categoryId = operationPositiveId($body['categoryId'] ?? null, 'categoryId');
    $category = $connection->prepare(
        'SELECT id FROM kategori_iuran
        WHERE id = :category_id AND id_organisasi = :organization_id AND aktif = 1'
    );
    $category->execute(['category_id' => $categoryId, 'organization_id' => $organizationId]);
    if ($category->fetchColumn() === false) {
        jsonError(422, 'invalid_category', 'Kategori iuran tidak tersedia dalam organisasi ini.');
    }

    $rtId = isset($body['rtId']) && $body['rtId'] !== ''
        ? operationPositiveId($body['rtId'], 'rtId') : null;
    if ($rtId !== null) {
        $scope = operationScope('r.id_organisasi', 'r.id', $user, $organizationId);
        $region = $connection->prepare(
            'SELECT r.id FROM rt r WHERE r.id = :rt_id AND r.dihapus_pada IS NULL AND ' . $scope['where']
        );
        $region->execute(array_merge(['rt_id' => $rtId], $scope['parameters']));
        if ($region->fetchColumn() === false) {
            jsonError(422, 'invalid_region', 'RT tidak tersedia dalam organisasi atau wilayah penugasan Anda.');
        }
    } elseif ($user['role_code'] !== 'super_admin'
        && ($user['rt_id'] !== null || $user['rw_id'] !== null)) {
        jsonError(403, 'restricted_region', 'Aturan untuk seluruh organisasi hanya dapat dibuat oleh pengelola organisasi.');
    }

    $housingType = $body['housingType'] ?? null;
    if ($housingType === '') {
        $housingType = null;
    }
    if ($housingType !== null && (!is_string($housingType)
        || !in_array($housingType, ['milik_sendiri', 'kontrak', 'kos', 'kosong'], true))) {
        jsonError(422, 'validation_error', 'Jenis hunian tidak valid.');
    }
    $cycle = $body['cycle'] ?? null;
    if (!is_string($cycle) || !in_array($cycle, ['bulanan', 'tahunan', 'sekali'], true)) {
        jsonError(422, 'validation_error', 'Siklus iuran tidak valid.');
    }
    $amount = operationMoneyCents($body['amount'] ?? null);
    $dueDay = filter_var($body['dueDay'] ?? 10, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 28],
    ]);
    $installments = filter_var($body['installments'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if ($dueDay === false || $installments === null) {
        jsonError(422, 'validation_error', 'Tanggal jatuh tempo atau pilihan cicilan tidak valid.');
    }
    $startsAt = operationDate($body['startsAt'] ?? null, 'Tanggal mulai berlaku');
    $endsAt = isset($body['endsAt']) && $body['endsAt'] !== ''
        ? operationDate($body['endsAt'], 'Tanggal akhir berlaku') : null;
    if ($endsAt !== null && $endsAt < $startsAt) {
        jsonError(422, 'validation_error', 'Tanggal akhir aturan tidak boleh sebelum tanggal mulai.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO aturan_iuran
                (id_organisasi, id_kategori_iuran, id_rt, jenis_hunian, nominal, siklus_tagihan,
                 hari_jatuh_tempo, boleh_cicilan, berlaku_mulai, berlaku_sampai)
            VALUES (:organization_id, :category_id, :rt_id, :housing_type, :amount, :cycle,
                 :due_day, :installments, :starts_at, :ends_at)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'category_id' => $categoryId,
            'rt_id' => $rtId,
            'housing_type' => $housingType,
            'amount' => operationMoneyText($amount),
            'cycle' => $cycle,
            'due_day' => $dueDay,
            'installments' => $installments ? 1 : 0,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ]);
        $ruleId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_aturan_iuran', 'aturan_iuran', $ruleId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['id' => $ruleId, 'message' => 'Aturan iuran berhasil dibuat.'], 201);
}

function deactivateFeeRule(PDO $connection, array $user, int $ruleId): void
{
    requirePermission($connection, $user, 'kategori_iuran.delete');
    $organizationId = operationOrganizationId($user, []);
    $scope = operationScope('ai.id_organisasi', 'ai.id_rt', $user, $organizationId);
    $connection->beginTransaction();
    try {
        $rule = $connection->prepare(
            'SELECT ai.id FROM aturan_iuran ai
            WHERE ai.id = :rule_id AND ' . $scope['where'] . ' FOR UPDATE'
        );
        $rule->execute(array_merge(['rule_id' => $ruleId], $scope['parameters']));
        if ($rule->fetchColumn() === false) {
            $connection->rollBack();
            jsonError(404, 'fee_rule_not_found', 'Aturan iuran tidak ditemukan atau berada di luar wilayah Anda.');
        }
        $deactivate = $connection->prepare('UPDATE aturan_iuran SET aktif = 0 WHERE id = :rule_id AND aktif = 1');
        $deactivate->execute(['rule_id' => $ruleId]);
        if ($deactivate->rowCount() > 0) {
            operationAudit($connection, $user, $organizationId, 'nonaktifkan_aturan_iuran', 'aturan_iuran', $ruleId);
        }
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Aturan iuran dinonaktifkan.']);
}

function updateFeeRule(PDO $connection, array $user, int $ruleId): void
{
    requirePermission($connection, $user, 'kategori_iuran.update');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $changes = [];
    $parameters = ['rule_id' => $ruleId];
    if (array_key_exists('amount', $body)) {
        $changes[] = 'nominal = :amount';
        $parameters['amount'] = operationMoneyText(operationMoneyCents($body['amount']));
    }
    if (array_key_exists('dueDay', $body)) {
        $dueDay = filter_var($body['dueDay'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 28],
        ]);
        if ($dueDay === false) {
            jsonError(422, 'validation_error', 'Tanggal jatuh tempo harus di antara 1 dan 28.');
        }
        $changes[] = 'hari_jatuh_tempo = :due_day';
        $parameters['due_day'] = $dueDay;
    }
    if ($changes === []) {
        jsonError(422, 'validation_error', 'Tidak ada perubahan aturan iuran yang dikirim.');
    }
    $scope = operationScope('ai.id_organisasi', 'ai.id_rt', $user, $organizationId);

    $connection->beginTransaction();
    try {
        $rule = $connection->prepare(
            'SELECT ai.id FROM aturan_iuran ai
            WHERE ai.id = :rule_id AND ' . $scope['where'] . ' FOR UPDATE'
        );
        $rule->execute(array_merge(['rule_id' => $ruleId], $scope['parameters']));
        if ($rule->fetchColumn() === false) {
            $connection->rollBack();
            jsonError(404, 'fee_rule_not_found', 'Aturan iuran tidak ditemukan atau berada di luar wilayah Anda.');
        }
        $update = $connection->prepare(
            'UPDATE aturan_iuran SET ' . implode(', ', $changes) . ' WHERE id = :rule_id'
        );
        $update->execute($parameters);
        operationAudit($connection, $user, $organizationId, 'ubah_aturan_iuran', 'aturan_iuran', $ruleId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Aturan iuran berhasil diperbarui.']);
}

function createBillingPeriod(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'tagihan.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $name = operationText($body, 'name', 'Nama periode', 50);
    $startDate = operationDate($body['startDate'] ?? null, 'Tanggal mulai');
    $endDate = operationDate($body['endDate'] ?? null, 'Tanggal akhir');
    if ($endDate < $startDate) {
        jsonError(422, 'validation_error', 'Tanggal akhir periode tidak boleh sebelum tanggal mulai.');
    }

    $existing = $connection->prepare(
        'SELECT id FROM periode_tagihan
        WHERE id_organisasi = :organization_id AND periode_mulai = :start_date AND periode_akhir = :end_date'
    );
    $existing->execute([
        'organization_id' => $organizationId,
        'start_date' => $startDate,
        'end_date' => $endDate,
    ]);
    if ($existing->fetchColumn() !== false) {
        jsonError(409, 'billing_period_exists', 'Periode tagihan dengan rentang tanggal tersebut sudah ada.');
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO periode_tagihan
                (id_organisasi, nama, periode_mulai, periode_akhir, status)
            VALUES (:organization_id, :name, :start_date, :end_date, \'terbit\')'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'name' => $name,
            'start_date' => $startDate,
            'end_date' => $endDate,
        ]);
        $periodId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_periode_tagihan', 'periode_tagihan', $periodId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $periodId, 'message' => 'Periode tagihan berhasil dibuat dan diterbitkan.'], 201);
}

function generateInvoices(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'tagihan.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $periodId = operationPositiveId($body['periodId'] ?? null, 'periodId');
    $dueDate = operationDate($body['dueDate'] ?? null, 'Tanggal jatuh tempo');

    $periodQuery = $connection->prepare(
        'SELECT id, periode_mulai, periode_akhir FROM periode_tagihan
        WHERE id = :period_id AND id_organisasi = :organization_id AND status = \'terbit\''
    );
    $periodQuery->execute(['period_id' => $periodId, 'organization_id' => $organizationId]);
    $period = $periodQuery->fetch();
    if ($period === false) {
        jsonError(404, 'billing_period_not_found', 'Periode tagihan tidak ditemukan atau belum diterbitkan.');
    }

    $scope = operationScope('k.id_organisasi', 'k.id_rt', $user, $organizationId);
    $familyQuery = $connection->prepare(
        'SELECT k.id, k.id_rt, k.jenis_hunian FROM keluarga k
        WHERE k.dihapus_pada IS NULL AND ' . $scope['where'] . ' ORDER BY k.id'
    );
    $familyQuery->execute($scope['parameters']);
    $families = $familyQuery->fetchAll();
    if (count($families) > 5000) {
        jsonError(422, 'generation_limit_exceeded', 'Pembuatan otomatis dibatasi maksimal 5.000 keluarga per permintaan.');
    }

    $days = (int) (new DateTimeImmutable($period['periode_mulai']))
        ->diff(new DateTimeImmutable($period['periode_akhir']))->days;
    $rulesQuery = $connection->prepare(
        'SELECT ai.id, ai.id_kategori_iuran, ai.id_rt, ai.jenis_hunian, ai.nominal,
                ai.siklus_tagihan, ai.berlaku_mulai
        FROM aturan_iuran ai
        WHERE ai.id_organisasi = :organization_id AND ai.aktif = 1
            AND ai.berlaku_mulai <= :period_end
            AND (ai.berlaku_sampai IS NULL OR ai.berlaku_sampai >= :period_start)
            AND (ai.id_rt IS NULL OR ai.id_rt = :rt_id)
            AND (ai.jenis_hunian IS NULL OR ai.jenis_hunian = :housing_type)
        ORDER BY (ai.id_rt IS NOT NULL) DESC, (ai.jenis_hunian IS NOT NULL) DESC, ai.id DESC'
    );

    $connection->beginTransaction();
    try {
        $createdCount = 0;
        $skippedCount = 0;
        foreach ($families as $family) {
            $existingInvoice = $connection->prepare(
                'SELECT id FROM tagihan WHERE id_keluarga = :family_id AND id_periode_tagihan = :period_id'
            );
            $existingInvoice->execute(['family_id' => (int) $family['id'], 'period_id' => $periodId]);
            if ($existingInvoice->fetchColumn() !== false) {
                $skippedCount++;
                continue;
            }

            $rulesQuery->execute([
                'organization_id' => $organizationId,
                'period_end' => $period['periode_akhir'],
                'period_start' => $period['periode_mulai'],
                'rt_id' => $family['id_rt'],
                'housing_type' => $family['jenis_hunian'],
            ]);
            $rules = [];
            $matchedCategories = [];
            foreach ($rulesQuery->fetchAll() as $rule) {
                $ruleStart = (string) $rule['berlaku_mulai'];
                if ($rule['siklus_tagihan'] === 'bulanan' && $days > 45
                    || $rule['siklus_tagihan'] === 'tahunan' && $days < 300
                    || $rule['siklus_tagihan'] === 'sekali'
                        && ($ruleStart < $period['periode_mulai'] || $ruleStart > $period['periode_akhir'])
                    || isset($matchedCategories[(int) $rule['id_kategori_iuran']])) {
                    continue;
                }
                $matchedCategories[(int) $rule['id_kategori_iuran']] = true;
                $rules[] = $rule;
            }
            if ($rules === []) {
                $skippedCount++;
                continue;
            }

            $total = 0;
            foreach ($rules as $rule) {
                $total += operationStoredMoneyCents($rule['nominal']);
            }
            $insertInvoice = $connection->prepare(
                'INSERT INTO tagihan
                    (id_organisasi, id_keluarga, id_periode_tagihan, nomor_tagihan, total_nominal,
                     nominal_dibayar, status, tanggal_jatuh_tempo)
                VALUES (:organization_id, :family_id, :period_id, :invoice_number, :amount, 0,
                     :status, :due_date)'
            );
            $insertInvoice->execute([
                'organization_id' => $organizationId,
                'family_id' => (int) $family['id'],
                'period_id' => $periodId,
                'invoice_number' => 'TAG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4))),
                'amount' => operationMoneyText($total),
                'status' => $dueDate < date('Y-m-d') ? 'lewat_jatuh_tempo' : 'belum_dibayar',
                'due_date' => $dueDate,
            ]);
            $invoiceId = (int) $connection->lastInsertId();
            $insertDetail = $connection->prepare(
                'INSERT INTO rincian_tagihan (id_tagihan, id_kategori_iuran, deskripsi, nominal)
                VALUES (:invoice_id, :category_id, :description, :amount)'
            );
            foreach ($rules as $rule) {
                $insertDetail->execute([
                    'invoice_id' => $invoiceId,
                    'category_id' => (int) $rule['id_kategori_iuran'],
                    'description' => 'Iuran otomatis dari aturan #' . (int) $rule['id'],
                    'amount' => $rule['nominal'],
                ]);
            }
            $createdCount++;
        }
        operationAudit($connection, $user, $organizationId, 'buat_tagihan_otomatis', 'periode_tagihan', $periodId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess([
        'created' => $createdCount,
        'skipped' => $skippedCount,
        'message' => 'Pembuatan tagihan otomatis selesai.',
    ]);
}

function createResidentMutation(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'mutasi_warga.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $residentId = operationPositiveId($body['residentId'] ?? null, 'residentId');
    $type = $body['type'] ?? null;
    if (!is_string($type) || !in_array($type, ['pindah_masuk', 'pindah_keluar', 'lahir', 'meninggal', 'perubahan_status'], true)) {
        jsonError(422, 'validation_error', 'Jenis mutasi tidak valid.');
    }
    $date = operationDate($body['effectiveDate'] ?? null, 'Tanggal berlaku');
    $originDestination = operationText($body, 'originDestination', 'Asal/tujuan', 255, false);
    $note = operationText($body, 'note', 'Catatan', 500, false);
    $scope = operationScope('w.id_organisasi', 'k.id_rt', $user, $organizationId);

    $connection->beginTransaction();
    try {
        $residentQuery = $connection->prepare(
            'SELECT w.id, w.status FROM warga w
            INNER JOIN keluarga k ON k.id = w.id_keluarga
            WHERE w.id = :resident_id AND w.dihapus_pada IS NULL AND ' . $scope['where'] . ' FOR UPDATE'
        );
        $residentQuery->execute(array_merge(['resident_id' => $residentId], $scope['parameters']));
        $resident = $residentQuery->fetch();
        if ($resident === false) {
            $connection->rollBack();
            jsonError(404, 'resident_not_found', 'Data warga tidak ditemukan atau berada di luar wilayah Anda.');
        }
        if ($resident['status'] !== 'aktif' && $type !== 'perubahan_status') {
            $connection->rollBack();
            jsonError(409, 'resident_inactive', 'Mutasi hanya dapat dicatat untuk warga aktif.');
        }

        $insert = $connection->prepare(
            'INSERT INTO mutasi_warga
                (id_organisasi, id_warga, jenis_mutasi, tanggal_berlaku, asal_tujuan, catatan, dicatat_oleh, status_persetujuan)
            VALUES (:organization_id, :resident_id, :type, :effective_date, :origin_destination, :note, :actor_id, \'menunggu_rt\')'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'resident_id' => $residentId,
            'type' => $type,
            'effective_date' => $date,
            'origin_destination' => $originDestination,
            'note' => $note,
            'actor_id' => (int) $user['id'],
        ]);
        $mutationId = (int) $connection->lastInsertId();

        operationAudit($connection, $user, $organizationId, 'catat_mutasi_warga', 'mutasi_warga', $mutationId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $mutationId, 'message' => 'Mutasi diajukan dan menunggu persetujuan Ketua RT.'], 201);
}

function decideResidentMutation(PDO $connection, array $user, int $mutationId): void
{
    requirePermission($connection, $user, 'mutasi_warga.approve');
    if (!in_array($user['role_code'], ['super_admin', 'admin_rw', 'ketua_rw', 'ketua_rt'], true)) {
        jsonError(403, 'forbidden', 'Peran Anda tidak dapat menyetujui mutasi warga.');
    }

    $body = jsonRequestBody();
    $decision = $body['keputusan'] ?? null;
    $note = operationText($body, 'catatan', 'Catatan', 500, false);
    if (!is_string($decision) || !in_array($decision, ['setuju', 'tolak'], true)) {
        jsonError(422, 'validation_error', 'Keputusan mutasi harus setuju atau tolak.');
    }
    $organizationId = operationOrganizationId($user, $body);
    $scope = operationScope('m.id_organisasi', 'k.id_rt', $user, $organizationId);

    $connection->beginTransaction();
    try {
        $query = 'SELECT m.id, m.id_warga, m.jenis_mutasi, m.status_persetujuan, m.id_organisasi
            FROM mutasi_warga m
            INNER JOIN warga w ON w.id = m.id_warga
            INNER JOIN keluarga k ON k.id = w.id_keluarga
            WHERE m.id = :mutation_id AND ' . $scope['where'] . ' FOR UPDATE';
        $statement = $connection->prepare($query);
        $statement->execute(array_merge(['mutation_id' => $mutationId], $scope['parameters']));
        $mutation = $statement->fetch();
        if ($mutation === false) {
            $connection->rollBack();
            jsonError(404, 'mutation_not_found', 'Mutasi tidak ditemukan atau berada di luar wilayah Anda.');
        }

        $currentStage = $mutation['status_persetujuan'];
        $expectedStage = $user['role_code'] === 'ketua_rt' ? 'menunggu_rt' : 'menunggu_rw';
        if ($user['role_code'] !== 'super_admin' && $currentStage !== $expectedStage) {
            $connection->rollBack();
            jsonError(409, 'approval_stage_mismatch', $currentStage === 'menunggu_rw'
                ? 'Mutasi ini sedang menunggu keputusan Ketua RW.'
                : 'Mutasi ini belum disetujui Ketua RT atau sudah diputuskan.');
        }
        if (!in_array($currentStage, ['menunggu_rt', 'menunggu_rw'], true)) {
            $connection->rollBack();
            jsonError(409, 'mutation_already_decided', 'Mutasi ini sudah diputuskan.');
        }

        $stage = $currentStage === 'menunggu_rt' ? 1 : 2;
        if ($stage === 1) {
            $nextStatus = $decision === 'setuju' ? 'menunggu_rw' : 'ditolak';
            $update = $connection->prepare(
                'UPDATE mutasi_warga SET status_persetujuan = :status,
                    disetujui_rt_oleh = :actor_id, disetujui_rt_pada = NOW(), catatan_rt = :note
                WHERE id = :mutation_id'
            );
        } else {
            $nextStatus = $decision === 'setuju' ? 'disetujui' : 'ditolak';
            $update = $connection->prepare(
                'UPDATE mutasi_warga SET status_persetujuan = :status,
                    disetujui_rw_oleh = :actor_id, disetujui_rw_pada = NOW(), catatan_rw = :note
                WHERE id = :mutation_id'
            );
        }
        $update->execute([
            'status' => $nextStatus,
            'actor_id' => (int) $user['id'],
            'note' => $note,
            'mutation_id' => $mutationId,
        ]);

        if ($decision === 'setuju' && $stage === 2) {
            $residentStatus = $mutation['jenis_mutasi'] === 'pindah_keluar' ? 'pindah'
                : ($mutation['jenis_mutasi'] === 'meninggal' ? 'meninggal' : null);
            if ($residentStatus !== null) {
                $residentUpdate = $connection->prepare('UPDATE warga SET status = :status WHERE id = :resident_id');
                $residentUpdate->execute(['status' => $residentStatus, 'resident_id' => $mutation['id_warga']]);
            }
        }
        operationAudit(
            $connection,
            $user,
            (int) $mutation['id_organisasi'],
            ($decision === 'setuju' ? 'setujui' : 'tolak') . '_mutasi_tahap_' . $stage,
            'mutasi_warga',
            $mutationId
        );
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess([
        'message' => $decision === 'tolak'
            ? 'Mutasi ditolak.'
            : ($stage === 1 ? 'Mutasi disetujui RT dan diteruskan ke RW.' : 'Mutasi disetujui RW.'),
    ]);
}

function invoiceWriteScope(PDO $connection, array $user, int $organizationId, int $invoiceId, bool $lock = false): array
{
    $scope = operationScope('t.id_organisasi', 'k.id_rt', $user, $organizationId);
    $query = 'SELECT t.id, t.id_organisasi, t.id_keluarga, t.id_periode_tagihan, t.total_nominal,
            t.nominal_dibayar, t.status, t.tanggal_jatuh_tempo
        FROM tagihan t
        INNER JOIN keluarga k ON k.id = t.id_keluarga
        WHERE t.id = :invoice_id AND ' . $scope['where'] . ($lock ? ' FOR UPDATE' : '');
    $statement = $connection->prepare($query);
    $statement->execute(array_merge(['invoice_id' => $invoiceId], $scope['parameters']));
    $invoice = $statement->fetch();
    if ($invoice === false) {
        jsonError(404, 'invoice_not_found', 'Tagihan tidak ditemukan atau berada di luar wilayah Anda.');
    }

    return $invoice;
}

function createInvoice(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'tagihan.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $familyId = operationPositiveId($body['familyId'] ?? null, 'familyId');
    $periodId = operationPositiveId($body['periodId'] ?? null, 'periodId');
    $categoryId = operationPositiveId($body['categoryId'] ?? null, 'categoryId');
    $amount = operationMoneyCents($body['amount'] ?? null);
    $dueDate = operationDate($body['dueDate'] ?? null, 'Tanggal jatuh tempo');
    $invoiceStatus = $dueDate < date('Y-m-d') ? 'lewat_jatuh_tempo' : 'belum_dibayar';
    $description = operationText($body, 'description', 'Deskripsi', 255, false);

    $period = $connection->prepare(
        'SELECT id FROM periode_tagihan
        WHERE id = :period_id AND id_organisasi = :organization_id AND status = \'terbit\''
    );
    $period->execute(['period_id' => $periodId, 'organization_id' => $organizationId]);
    if ($period->fetchColumn() === false) {
        jsonError(422, 'invalid_period', 'Periode tagihan tidak tersedia atau belum diterbitkan.');
    }
    $category = $connection->prepare(
        'SELECT id FROM kategori_iuran WHERE id = :category_id AND id_organisasi = :organization_id AND aktif = 1'
    );
    $category->execute(['category_id' => $categoryId, 'organization_id' => $organizationId]);
    if ($category->fetchColumn() === false) {
        jsonError(422, 'invalid_category', 'Kategori iuran tidak tersedia di organisasi Anda.');
    }
    $existing = $connection->prepare(
        'SELECT id FROM tagihan WHERE id_keluarga = :family_id AND id_periode_tagihan = :period_id LIMIT 1'
    );
    $existing->execute(['family_id' => $familyId, 'period_id' => $periodId]);
    if ($existing->fetchColumn() !== false) {
        jsonError(409, 'invoice_exists', 'Keluarga sudah memiliki tagihan pada periode tersebut.');
    }

    $connection->beginTransaction();
    try {
        operationFamily($connection, $user, $organizationId, $familyId, true);
        $insert = $connection->prepare(
            'INSERT INTO tagihan
                (id_organisasi, id_keluarga, id_periode_tagihan, nomor_tagihan, total_nominal,
                 nominal_dibayar, status, tanggal_jatuh_tempo)
            VALUES
                (:organization_id, :family_id, :period_id, :invoice_number, :amount, 0,
                 :status, :due_date)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'family_id' => $familyId,
            'period_id' => $periodId,
            'invoice_number' => 'TAG-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4))),
            'amount' => operationMoneyText($amount),
            'status' => $invoiceStatus,
            'due_date' => $dueDate,
        ]);
        $invoiceId = (int) $connection->lastInsertId();
        $detail = $connection->prepare(
            'INSERT INTO rincian_tagihan (id_tagihan, id_kategori_iuran, deskripsi, nominal)
            VALUES (:invoice_id, :category_id, :description, :amount)'
        );
        $detail->execute([
            'invoice_id' => $invoiceId,
            'category_id' => $categoryId,
            'description' => $description,
            'amount' => operationMoneyText($amount),
        ]);
        operationAudit($connection, $user, $organizationId, 'buat_tagihan', 'tagihan', $invoiceId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['id' => $invoiceId, 'message' => 'Tagihan berhasil dibuat.'], 201);
}

function createPayment(PDO $connection, array $user): void
{
    $permission = requirePermission($connection, $user, 'pembayaran.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $invoiceId = operationPositiveId($body['invoiceId'] ?? null, 'invoiceId');
    $amount = operationMoneyCents($body['amount'] ?? null);
    $method = $body['method'] ?? null;
    $reference = operationText($body, 'reference', 'Referensi pembayaran', 100, false);
    if (!is_string($method) || !in_array($method, ['qris', 'transfer', 'tunai'], true)) {
        jsonError(422, 'validation_error', 'Metode pembayaran tidak valid.');
    }
    if ($method === 'transfer' && $reference === null) {
        jsonError(422, 'validation_error', 'Referensi transfer wajib diisi.');
    }
    $verified = $method === 'tunai';
    if ($verified) {
        requirePermission($connection, $user, 'pembayaran.update');
    }

    $scope = operationScope('t.id_organisasi', 'k.id_rt', $user, $organizationId);
    $query = 'SELECT t.id, t.id_organisasi, t.id_keluarga, t.total_nominal, t.nominal_dibayar,
            t.status, t.nomor_tagihan
        FROM tagihan t
        INNER JOIN keluarga k ON k.id = t.id_keluarga
        WHERE t.id = :invoice_id AND t.status IN (\'belum_dibayar\', \'sebagian\', \'lewat_jatuh_tempo\')
          AND ' . $scope['where'];
    $parameters = array_merge(['invoice_id' => $invoiceId], $scope['parameters']);
    if ((int) $permission['terbatas'] === 1) {
        if ($user['id_warga'] === null) {
            jsonError(403, 'resident_profile_required', 'Akun terbatas harus terhubung ke data warga.');
        }
        $query .= ' AND k.id = (
            SELECT id_keluarga FROM warga
            WHERE id = :resident_id AND status = \'aktif\' AND dihapus_pada IS NULL
        )';
        $parameters['resident_id'] = (int) $user['id_warga'];
    }

    $connection->beginTransaction();
    try {
        $invoiceQuery = $connection->prepare($query . ' FOR UPDATE');
        $invoiceQuery->execute($parameters);
        $invoice = $invoiceQuery->fetch();
        if ($invoice === false) {
            $connection->rollBack();
            jsonError(404, 'invoice_not_found', 'Tagihan tidak ditemukan atau berada di luar wilayah Anda.');
        }

        $remaining = operationStoredMoneyCents($invoice['total_nominal'])
            - operationStoredMoneyCents($invoice['nominal_dibayar']);
        if ($amount > $remaining) {
            $connection->rollBack();
            jsonError(422, 'payment_exceeds_balance', 'Nominal pembayaran melebihi sisa tagihan.');
        }

        $insert = $connection->prepare(
            'INSERT INTO pembayaran
                (id_organisasi, id_tagihan, id_pengguna_pembayar, nominal, metode, status,
                 referensi_pembayaran, dibayar_pada, diverifikasi_oleh, diverifikasi_pada)
            VALUES
                (:organization_id, :invoice_id, :payer_id, :amount, :method, :status,
                 :reference, NOW(), :verifier_id, :verified_at)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'invoice_id' => $invoiceId,
            'payer_id' => (int) $user['id'],
            'amount' => operationMoneyText($amount),
            'method' => $method,
            'status' => $verified ? 'terverifikasi' : 'menunggu_verifikasi',
            'reference' => $reference,
            'verifier_id' => $verified ? (int) $user['id'] : null,
            'verified_at' => $verified ? date('Y-m-d H:i:s') : null,
        ]);
        $paymentId = (int) $connection->lastInsertId();

        if ($verified) {
            $paid = operationStoredMoneyCents($invoice['nominal_dibayar']) + $amount;
            $total = operationStoredMoneyCents($invoice['total_nominal']);
            $invoiceStatus = $paid >= $total ? 'lunas' : 'sebagian';
            $updateInvoice = $connection->prepare(
                'UPDATE tagihan SET nominal_dibayar = :paid, status = :status WHERE id = :invoice_id'
            );
            $updateInvoice->execute([
                'paid' => operationMoneyText($paid),
                'status' => $invoiceStatus,
                'invoice_id' => $invoiceId,
            ]);
            $cash = $connection->prepare(
                'INSERT INTO transaksi_kas
                    (id_organisasi, jenis_transaksi, id_pembayaran, nominal, tanggal_transaksi, keterangan, dicatat_oleh)
                VALUES (:organization_id, \'masuk\', :payment_id, :amount, CURDATE(), :description, :actor_id)'
            );
            $cash->execute([
                'organization_id' => $organizationId,
                'payment_id' => $paymentId,
                'amount' => operationMoneyText($amount),
                'description' => 'Pembayaran tagihan ' . $invoice['nomor_tagihan'],
                'actor_id' => (int) $user['id'],
            ]);
            insertPaymentReceipt($connection, $organizationId, $paymentId, date('Y-m-d H:i:s'));
        }

        operationAudit($connection, $user, $organizationId, 'buat_pembayaran', 'pembayaran', $paymentId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess([
        'id' => $paymentId,
        'status' => $verified ? 'terverifikasi' : 'menunggu_verifikasi',
        'message' => $verified ? 'Pembayaran tunai berhasil dicatat.' : 'Pembayaran menunggu verifikasi bendahara.',
    ], 201);
}

function createCashTransaction(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'laporan_keuangan.create');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $type = $body['type'] ?? null;
    if (!is_string($type) || !in_array($type, ['masuk', 'keluar'], true)) {
        jsonError(422, 'validation_error', 'Jenis transaksi harus masuk atau keluar.');
    }
    $amount = operationMoneyCents($body['amount'] ?? null);
    $date = operationDate($body['date'] ?? null, 'Tanggal transaksi');
    $description = operationText($body, 'description', 'Keterangan', 255, false);
    $categoryId = null;
    if ($type === 'keluar') {
        $categoryId = operationPositiveId($body['categoryId'] ?? null, 'categoryId');
        $category = $connection->prepare(
            'SELECT id FROM kategori_pengeluaran
            WHERE id = :category_id AND id_organisasi = :organization_id AND aktif = 1'
        );
        $category->execute(['category_id' => $categoryId, 'organization_id' => $organizationId]);
        if ($category->fetchColumn() === false) {
            jsonError(422, 'invalid_category', 'Kategori pengeluaran tidak tersedia di organisasi Anda.');
        }
    }

    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO transaksi_kas
                (id_organisasi, jenis_transaksi, id_kategori_pengeluaran, nominal,
                 tanggal_transaksi, keterangan, dicatat_oleh)
            VALUES (:organization_id, :type, :category_id, :amount, :date, :description, :actor_id)'
        );
        $insert->execute([
            'organization_id' => $organizationId,
            'type' => $type,
            'category_id' => $categoryId,
            'amount' => operationMoneyText($amount),
            'date' => $date,
            'description' => $description,
            'actor_id' => (int) $user['id'],
        ]);
        $transactionId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'catat_transaksi_kas', 'transaksi_kas', $transactionId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $transactionId, 'message' => 'Transaksi kas berhasil dicatat.'], 201);
}

function updateInvoice(PDO $connection, array $user, int $invoiceId): void
{
    requirePermission($connection, $user, 'tagihan.update');
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $categoryId = operationPositiveId($body['categoryId'] ?? null, 'categoryId');
    $amount = operationMoneyCents($body['amount'] ?? null);
    $dueDate = operationDate($body['dueDate'] ?? null, 'Tanggal jatuh tempo');
    $invoiceStatus = $dueDate < date('Y-m-d') ? 'lewat_jatuh_tempo' : 'belum_dibayar';
    $description = operationText($body, 'description', 'Deskripsi', 255, false);
    $category = $connection->prepare(
        'SELECT id FROM kategori_iuran WHERE id = :category_id AND id_organisasi = :organization_id AND aktif = 1'
    );
    $category->execute(['category_id' => $categoryId, 'organization_id' => $organizationId]);
    if ($category->fetchColumn() === false) {
        jsonError(422, 'invalid_category', 'Kategori iuran tidak tersedia di organisasi Anda.');
    }

    $connection->beginTransaction();
    try {
        $invoice = invoiceWriteScope($connection, $user, $organizationId, $invoiceId, true);
        $payments = $connection->prepare('SELECT COUNT(*) FROM pembayaran WHERE id_tagihan = :invoice_id');
        $payments->execute(['invoice_id' => $invoiceId]);
        if (operationStoredMoneyCents($invoice['nominal_dibayar']) !== 0
            || $invoice['status'] === 'batal' || (int) $payments->fetchColumn() > 0) {
            $connection->rollBack();
            jsonError(409, 'invoice_locked', 'Tagihan yang memiliki riwayat pembayaran atau dibatalkan tidak dapat diubah.');
        }
        $update = $connection->prepare(
            'UPDATE tagihan SET total_nominal = :amount, tanggal_jatuh_tempo = :due_date,
                status = :status WHERE id = :invoice_id'
        );
        $update->execute([
            'amount' => operationMoneyText($amount),
            'due_date' => $dueDate,
            'status' => $invoiceStatus,
            'invoice_id' => $invoiceId,
        ]);
        $deleteDetails = $connection->prepare('DELETE FROM rincian_tagihan WHERE id_tagihan = :invoice_id');
        $deleteDetails->execute(['invoice_id' => $invoiceId]);
        $detail = $connection->prepare(
            'INSERT INTO rincian_tagihan (id_tagihan, id_kategori_iuran, deskripsi, nominal)
            VALUES (:invoice_id, :category_id, :description, :amount)'
        );
        $detail->execute([
            'invoice_id' => $invoiceId,
            'category_id' => $categoryId,
            'description' => $description,
            'amount' => operationMoneyText($amount),
        ]);
        operationAudit($connection, $user, $organizationId, 'ubah_tagihan', 'tagihan', $invoiceId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Tagihan berhasil diperbarui.']);
}

function deleteInvoice(PDO $connection, array $user, int $invoiceId): void
{
    requirePermission($connection, $user, 'tagihan.delete');
    $organizationId = operationOrganizationId($user, []);
    $connection->beginTransaction();
    try {
        $invoice = invoiceWriteScope($connection, $user, $organizationId, $invoiceId, true);
        $payments = $connection->prepare('SELECT COUNT(*) FROM pembayaran WHERE id_tagihan = :invoice_id');
        $payments->execute(['invoice_id' => $invoiceId]);
        if ((int) $payments->fetchColumn() > 0) {
            $connection->rollBack();
            jsonError(409, 'invoice_has_payments', 'Tagihan yang memiliki riwayat pembayaran tidak dapat dihapus.');
        }
        if ($invoice['status'] === 'batal') {
            $connection->rollBack();
            jsonError(409, 'invoice_cancelled', 'Tagihan sudah dibatalkan.');
        }
        $update = $connection->prepare('UPDATE tagihan SET status = \'batal\' WHERE id = :invoice_id');
        $update->execute(['invoice_id' => $invoiceId]);
        operationAudit($connection, $user, $organizationId, 'batalkan_tagihan', 'tagihan', $invoiceId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Tagihan berhasil dibatalkan.']);
}

function decidePayment(PDO $connection, array $user, int $paymentId): void
{
    requirePermission($connection, $user, 'pembayaran.update');
    $body = jsonRequestBody();
    $decision = $body['keputusan'] ?? null;
    $noteInput = $body['catatan'] ?? '';
    if (!is_string($decision) || !in_array($decision, ['setuju', 'tolak'], true)
        || !is_string($noteInput) || strlen(trim($noteInput)) > 255) {
        jsonError(422, 'validation_error', 'Keputusan harus setuju/tolak dan catatan maksimal 255 karakter.');
    }
    $organizationId = operationOrganizationId($user, $body);
    $scope = operationScope('p.id_organisasi', 'k.id_rt', $user, $organizationId);
    $connection->beginTransaction();
    try {
        $query = 'SELECT p.id, p.id_organisasi, p.id_tagihan, p.id_pengguna_pembayar, p.nominal,
                p.status, p.dibayar_pada, t.total_nominal, t.nominal_dibayar, t.status AS invoice_status,
                t.nomor_tagihan
            FROM pembayaran p
            INNER JOIN tagihan t ON t.id = p.id_tagihan
            INNER JOIN keluarga k ON k.id = t.id_keluarga
            WHERE p.id = :payment_id AND ' . $scope['where'] . ' FOR UPDATE';
        $paymentQuery = $connection->prepare($query);
        $paymentQuery->execute(array_merge(['payment_id' => $paymentId], $scope['parameters']));
        $payment = $paymentQuery->fetch();
        if ($payment === false) {
            $connection->rollBack();
            jsonError(404, 'payment_not_found', 'Pembayaran tidak ditemukan atau berada di luar wilayah Anda.');
        }
        if ($payment['status'] !== 'menunggu_verifikasi') {
            $connection->rollBack();
            jsonError(409, 'payment_already_decided', 'Pembayaran sudah pernah diproses.');
        }

        $newStatus = $decision === 'setuju' ? 'terverifikasi' : 'ditolak';
        $note = trim($noteInput);
        $updatePayment = $connection->prepare(
            'UPDATE pembayaran SET status = :status, diverifikasi_oleh = :actor_id,
                diverifikasi_pada = NOW(), catatan_verifikasi = :note
            WHERE id = :payment_id'
        );
        $updatePayment->execute([
            'status' => $newStatus,
            'actor_id' => (int) $user['id'],
            'note' => $note === '' ? null : $note,
            'payment_id' => $paymentId,
        ]);

        if ($decision === 'setuju') {
            $paidCents = operationStoredMoneyCents($payment['nominal']);
            $currentCents = operationStoredMoneyCents($payment['nominal_dibayar']);
            $totalCents = operationStoredMoneyCents($payment['total_nominal']);
            if ($currentCents + $paidCents > $totalCents) {
                $connection->rollBack();
                jsonError(409, 'payment_exceeds_balance', 'Nominal pembayaran melebihi sisa tagihan.');
            }
            $newPaid = $currentCents + $paidCents;
            $invoiceStatus = $newPaid >= $totalCents ? 'lunas'
                : ($newPaid > 0 ? 'sebagian'
                    : ($payment['invoice_status'] === 'lewat_jatuh_tempo' ? 'lewat_jatuh_tempo' : 'belum_dibayar'));
            $updateInvoice = $connection->prepare(
                'UPDATE tagihan SET nominal_dibayar = :paid, status = :status WHERE id = :invoice_id'
            );
            $updateInvoice->execute([
                'paid' => operationMoneyText($newPaid),
                'status' => $invoiceStatus,
                'invoice_id' => (int) $payment['id_tagihan'],
            ]);
            $cash = $connection->prepare(
                'INSERT INTO transaksi_kas
                    (id_organisasi, jenis_transaksi, id_pembayaran, nominal, tanggal_transaksi, keterangan, dicatat_oleh)
                VALUES (:organization_id, \'masuk\', :payment_id, :amount, DATE(:paid_at), :description, :actor_id)'
            );
            $cash->execute([
                'organization_id' => $organizationId,
                'payment_id' => $paymentId,
                'amount' => operationMoneyText($paidCents),
                'paid_at' => $payment['dibayar_pada'],
                'description' => 'Pembayaran tagihan ' . $payment['nomor_tagihan'],
                'actor_id' => (int) $user['id'],
            ]);
            insertPaymentReceipt($connection, $organizationId, $paymentId, (string) $payment['dibayar_pada']);
        }

        $proofStatus = $decision === 'setuju' ? 'diterima' : 'ditolak';
        $updateProofs = $connection->prepare(
            'UPDATE bukti_pembayaran SET status_verifikasi = :status, catatan = :note
            WHERE id_pembayaran = :payment_id AND status_verifikasi = \'menunggu\''
        );
        $updateProofs->execute([
            'status' => $proofStatus,
            'note' => $note === '' ? null : $note,
            'payment_id' => $paymentId,
        ]);
        operationAudit(
            $connection,
            $user,
            $organizationId,
            $decision === 'setuju' ? 'verifikasi_pembayaran' : 'tolak_pembayaran',
            'pembayaran',
            $paymentId
        );
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => $decision === 'setuju' ? 'Pembayaran berhasil diverifikasi.' : 'Pembayaran ditolak.']);
}

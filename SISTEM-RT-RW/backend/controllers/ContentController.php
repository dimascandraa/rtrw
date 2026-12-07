<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/controllers/OperationController.php';

function contentDateTime($value, string $label, bool $required): ?string
{
    if ($value === null || $value === '') {
        if ($required) {
            jsonError(422, 'validation_error', $label . ' wajib diisi.');
        }
        return null;
    }
    if (!is_string($value)) {
        jsonError(422, 'validation_error', $label . ' harus berupa tanggal dan waktu.');
    }
    $normalized = str_replace('T', ' ', trim($value));
    if (preg_match('/\A[0-9]{4}-[0-9]{2}-[0-9]{2} [0-9]{2}:[0-9]{2}\z/', $normalized) === 1) {
        $normalized .= ':00';
    }
    $date = DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $normalized);
    $errors = DateTimeImmutable::getLastErrors();
    if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        || $date->format('Y-m-d H:i:s') !== $normalized) {
        jsonError(422, 'validation_error', $label . ' harus memakai format YYYY-MM-DD HH:MM:SS.');
    }

    return $normalized;
}

function contentTargetRt(PDO $connection, array $user, int $organizationId, $value, array $permission): ?int
{
    if ($value === null || $value === '') {
        if ((int) $permission['terbatas'] === 1) {
            jsonError(403, 'restricted_region', 'Akun terbatas hanya dapat menerbitkan konten untuk RT sendiri.');
        }
        return null;
    }
    $rtId = operationPositiveId($value, 'rtId');
    $rt = $connection->prepare(
        'SELECT id FROM rt
        WHERE id = :rt_id AND id_organisasi = :organization_id AND dihapus_pada IS NULL'
    );
    $rt->execute(['rt_id' => $rtId, 'organization_id' => $organizationId]);
    if ($rt->fetchColumn() === false) {
        jsonError(422, 'invalid_region', 'RT tidak tersedia dalam organisasi Anda.');
    }
    if ($user['role_code'] !== 'super_admin' && $user['rt_id'] !== null && (int) $user['rt_id'] !== $rtId) {
        jsonError(403, 'forbidden_region', 'Anda tidak dapat menerbitkan konten untuk RT lain.');
    }
    if ($user['role_code'] !== 'super_admin' && $user['rw_id'] !== null) {
        $rw = $connection->prepare('SELECT id FROM rt WHERE id = :rt_id AND id_rw = :rw_id');
        $rw->execute(['rt_id' => $rtId, 'rw_id' => (int) $user['rw_id']]);
        if ($rw->fetchColumn() === false) {
            jsonError(403, 'forbidden_region', 'RT berada di luar wilayah RW Anda.');
        }
    }

    return $rtId;
}

function contentWriteScope(string $organizationColumn, string $rtColumn, array $user, int $organizationId): array
{
    $where = [$organizationColumn . ' = :scope_organization_id'];
    $parameters = ['scope_organization_id' => $organizationId];
    if ($user['role_code'] !== 'super_admin' && $user['rt_id'] !== null) {
        $where[] = $rtColumn . ' = :scope_rt_id';
        $parameters['scope_rt_id'] = (int) $user['rt_id'];
    } elseif ($user['role_code'] !== 'super_admin' && $user['rw_id'] !== null) {
        $where[] = '(' . $rtColumn . ' IS NULL OR ' . $rtColumn
            . ' IN (SELECT scope_rt.id FROM rt scope_rt WHERE scope_rt.id_rw = :scope_rw_id))';
        $parameters['scope_rw_id'] = (int) $user['rw_id'];
    }

    return ['where' => implode(' AND ', $where), 'parameters' => $parameters];
}

function writeAnnouncement(PDO $connection, array $user, ?int $announcementId = null): void
{
    $permissionCode = $announcementId === null ? 'pengumuman.create' : 'pengumuman.update';
    $permission = requirePermission($connection, $user, $permissionCode);
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $title = operationText($body, 'title', 'Judul', 200);
    $content = operationText($body, 'body', 'Isi pengumuman', 65535);
    $publishAt = contentDateTime($body['publishAt'] ?? null, 'Waktu publikasi', false);
    $expiresAt = contentDateTime($body['expiresAt'] ?? null, 'Waktu kedaluwarsa', false);
    if ($publishAt !== null && $expiresAt !== null && $expiresAt <= $publishAt) {
        jsonError(422, 'validation_error', 'Waktu kedaluwarsa harus setelah waktu publikasi.');
    }
    $rtId = contentTargetRt($connection, $user, $organizationId, $body['rtId'] ?? null, $permission);

    if ($announcementId !== null) {
        $scope = contentWriteScope('p.id_organisasi', 'p.id_rt', $user, $organizationId);
        $existing = $connection->prepare(
            'SELECT p.id FROM pengumuman p
            WHERE p.id = :content_id AND p.dihapus_pada IS NULL AND ' . $scope['where']
        );
        $existing->execute(array_merge(['content_id' => $announcementId], $scope['parameters']));
        if ($existing->fetchColumn() === false) {
            jsonError(404, 'announcement_not_found', 'Pengumuman tidak ditemukan atau berada di luar wilayah Anda.');
        }
    }

    $connection->beginTransaction();
    try {
        if ($announcementId === null) {
            $statement = $connection->prepare(
                'INSERT INTO pengumuman
                    (id_organisasi, id_rt, judul, isi, dibuat_oleh, dipublikasikan_pada, kedaluwarsa_pada)
                VALUES (:organization_id, :rt_id, :title, :body, :actor_id, :publish_at, :expires_at)'
            );
            $statement->execute([
                'organization_id' => $organizationId,
                'rt_id' => $rtId,
                'title' => $title,
                'body' => $content,
                'actor_id' => (int) $user['id'],
                'publish_at' => $publishAt,
                'expires_at' => $expiresAt,
            ]);
            $announcementId = (int) $connection->lastInsertId();
            $action = $publishAt === null ? 'buat_draf_pengumuman' : 'terbitkan_pengumuman';
        } else {
            $statement = $connection->prepare(
                'UPDATE pengumuman SET id_rt = :rt_id, judul = :title, isi = :body,
                    dipublikasikan_pada = :publish_at, kedaluwarsa_pada = :expires_at
                WHERE id = :content_id'
            );
            $statement->execute([
                'rt_id' => $rtId,
                'title' => $title,
                'body' => $content,
                'publish_at' => $publishAt,
                'expires_at' => $expiresAt,
                'content_id' => $announcementId,
            ]);
            $action = 'ubah_pengumuman';
        }
        operationAudit($connection, $user, $organizationId, $action, 'pengumuman', $announcementId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess([
        'id' => $announcementId,
        'message' => $publishAt === null ? 'Draf pengumuman berhasil disimpan.' : 'Pengumuman berhasil diterbitkan.',
    ], $permissionCode === 'pengumuman.create' ? 201 : 200);
}

function deleteAnnouncement(PDO $connection, array $user, int $announcementId): void
{
    requirePermission($connection, $user, 'pengumuman.delete');
    $organizationId = operationOrganizationId($user, []);
    $scope = contentWriteScope('p.id_organisasi', 'p.id_rt', $user, $organizationId);
    $statement = $connection->prepare(
        'SELECT p.id FROM pengumuman p
        WHERE p.id = :content_id AND p.dihapus_pada IS NULL AND ' . $scope['where']
    );
    $statement->execute(array_merge(['content_id' => $announcementId], $scope['parameters']));
    if ($statement->fetchColumn() === false) {
        jsonError(404, 'announcement_not_found', 'Pengumuman tidak ditemukan atau berada di luar wilayah Anda.');
    }
    $connection->beginTransaction();
    try {
        $delete = $connection->prepare('UPDATE pengumuman SET dihapus_pada = NOW() WHERE id = :content_id');
        $delete->execute(['content_id' => $announcementId]);
        operationAudit($connection, $user, $organizationId, 'hapus_pengumuman', 'pengumuman', $announcementId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Pengumuman berhasil dihapus.']);
}

function writeActivity(PDO $connection, array $user, ?int $activityId = null): void
{
    $permissionCode = $activityId === null ? 'kegiatan.create' : 'kegiatan.update';
    $permission = requirePermission($connection, $user, $permissionCode);
    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $title = operationText($body, 'title', 'Judul', 200);
    $description = operationText($body, 'description', 'Deskripsi', 65535, false);
    $location = operationText($body, 'location', 'Lokasi', 200, false);
    $type = $body['type'] ?? 'lainnya';
    if (!is_string($type) || !in_array($type, ['kerja_bakti', 'rapat', 'posyandu', 'sosial', 'lainnya'], true)) {
        jsonError(422, 'validation_error', 'Jenis kegiatan tidak valid.');
    }
    $startAt = contentDateTime($body['startAt'] ?? null, 'Waktu mulai', true);
    $endAt = contentDateTime($body['endAt'] ?? null, 'Waktu selesai', false);
    if ($endAt !== null && $endAt < $startAt) {
        jsonError(422, 'validation_error', 'Waktu selesai tidak boleh sebelum waktu mulai.');
    }
    $rtId = contentTargetRt($connection, $user, $organizationId, $body['rtId'] ?? null, $permission);

    if ($activityId !== null) {
        $scope = contentWriteScope('k.id_organisasi', 'k.id_rt', $user, $organizationId);
        $existing = $connection->prepare(
            'SELECT k.id FROM kegiatan k
            WHERE k.id = :content_id AND k.dihapus_pada IS NULL AND ' . $scope['where']
        );
        $existing->execute(array_merge(['content_id' => $activityId], $scope['parameters']));
        if ($existing->fetchColumn() === false) {
            jsonError(404, 'activity_not_found', 'Kegiatan tidak ditemukan atau berada di luar wilayah Anda.');
        }
    }

    $connection->beginTransaction();
    try {
        if ($activityId === null) {
            $statement = $connection->prepare(
                'INSERT INTO kegiatan
                    (id_organisasi, id_rt, judul, deskripsi, jenis, mulai_pada, selesai_pada, lokasi, dibuat_oleh)
                VALUES (:organization_id, :rt_id, :title, :description, :type, :start_at, :end_at, :location, :actor_id)'
            );
            $statement->execute([
                'organization_id' => $organizationId,
                'rt_id' => $rtId,
                'title' => $title,
                'description' => $description,
                'type' => $type,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'location' => $location,
                'actor_id' => (int) $user['id'],
            ]);
            $activityId = (int) $connection->lastInsertId();
            $action = 'buat_kegiatan';
        } else {
            $statement = $connection->prepare(
                'UPDATE kegiatan SET id_rt = :rt_id, judul = :title, deskripsi = :description,
                    jenis = :type, mulai_pada = :start_at, selesai_pada = :end_at, lokasi = :location
                WHERE id = :content_id'
            );
            $statement->execute([
                'rt_id' => $rtId,
                'title' => $title,
                'description' => $description,
                'type' => $type,
                'start_at' => $startAt,
                'end_at' => $endAt,
                'location' => $location,
                'content_id' => $activityId,
            ]);
            $action = 'ubah_kegiatan';
        }
        operationAudit($connection, $user, $organizationId, $action, 'kegiatan', $activityId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['id' => $activityId, 'message' => 'Kegiatan berhasil disimpan.'],
        $permissionCode === 'kegiatan.create' ? 201 : 200);
}

function deleteActivity(PDO $connection, array $user, int $activityId): void
{
    requirePermission($connection, $user, 'kegiatan.delete');
    $organizationId = operationOrganizationId($user, []);
    $scope = contentWriteScope('k.id_organisasi', 'k.id_rt', $user, $organizationId);
    $statement = $connection->prepare(
        'SELECT k.id FROM kegiatan k
        WHERE k.id = :content_id AND k.dihapus_pada IS NULL AND ' . $scope['where']
    );
    $statement->execute(array_merge(['content_id' => $activityId], $scope['parameters']));
    if ($statement->fetchColumn() === false) {
        jsonError(404, 'activity_not_found', 'Kegiatan tidak ditemukan atau berada di luar wilayah Anda.');
    }
    $connection->beginTransaction();
    try {
        $delete = $connection->prepare('UPDATE kegiatan SET dihapus_pada = NOW() WHERE id = :content_id');
        $delete->execute(['content_id' => $activityId]);
        operationAudit($connection, $user, $organizationId, 'hapus_kegiatan', 'kegiatan', $activityId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }
    jsonSuccess(['message' => 'Kegiatan berhasil dihapus.']);
}

function createComplaint(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'pengaduan.create');
    if ($user['id_warga'] === null) {
        jsonError(403, 'resident_required', 'Akun harus terhubung dengan data warga untuk membuat pengaduan.');
    }

    $body = jsonRequestBody();
    $organizationId = operationOrganizationId($user, $body);
    $category = $body['category'] ?? null;
    if (!is_string($category) || !in_array($category, ['kehilangan', 'keamanan', 'fasilitas_rusak', 'kebersihan', 'lainnya'], true)) {
        jsonError(422, 'validation_error', 'Kategori pengaduan tidak valid.');
    }
    $title = operationText($body, 'title', 'Judul pengaduan', 200);
    $description = operationText($body, 'description', 'Deskripsi pengaduan', 65535);
    $private = filter_var($body['private'] ?? false, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    if ($private === null) {
        jsonError(422, 'validation_error', 'Pilihan privasi tidak valid.');
    }

    $resident = $connection->prepare(
        'SELECT id FROM warga
        WHERE id = :resident_id AND id_organisasi = :organization_id
            AND status = \'aktif\' AND dihapus_pada IS NULL'
    );
    $resident->execute([
        'resident_id' => (int) $user['id_warga'],
        'organization_id' => $organizationId,
    ]);
    if ($resident->fetchColumn() === false) {
        jsonError(403, 'resident_unavailable', 'Data warga akun tidak tersedia dalam organisasi ini.');
    }

    $connection->beginTransaction();
    try {
        $statement = $connection->prepare(
            'INSERT INTO pengaduan
                (id_organisasi, id_warga, kategori, judul, deskripsi, bersifat_privat)
            VALUES (:organization_id, :resident_id, :category, :title, :description, :private)'
        );
        $statement->execute([
            'organization_id' => $organizationId,
            'resident_id' => (int) $user['id_warga'],
            'category' => $category,
            'title' => $title,
            'description' => $description,
            'private' => $private ? 1 : 0,
        ]);
        $complaintId = (int) $connection->lastInsertId();
        operationAudit($connection, $user, $organizationId, 'buat_pengaduan', 'pengaduan', $complaintId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['id' => $complaintId, 'message' => 'Pengaduan berhasil dikirim.'], 201);
}

function decideComplaint(PDO $connection, array $user, int $complaintId): void
{
    requirePermission($connection, $user, 'pengaduan.update');
    $body = jsonRequestBody();
    $status = $body['status'] ?? null;
    if (!is_string($status) || !in_array($status, ['setuju', 'tolak', 'diproses', 'selesai', 'ditolak'], true)) {
        jsonError(422, 'validation_error', 'Status tindak lanjut tidak valid.');
    }
    $response = operationText($body, 'response', 'Tanggapan', 65535, false);
    $organizationId = operationOrganizationId($user, $body);
    $scope = operationScope('p.id_organisasi', 'k.id_rt', $user, $organizationId);

    $connection->beginTransaction();
    try {
        $existing = $connection->prepare(
            'SELECT p.status, p.id_organisasi FROM pengaduan p
            INNER JOIN warga w ON w.id = p.id_warga
            INNER JOIN keluarga k ON k.id = w.id_keluarga
            WHERE p.id = :complaint_id AND ' . $scope['where'] . ' FOR UPDATE'
        );
        $existing->execute(array_merge(['complaint_id' => $complaintId], $scope['parameters']));
        $complaint = $existing->fetch();
        if ($complaint === false) {
            $connection->rollBack();
            jsonError(404, 'complaint_not_found', 'Pengaduan tidak ditemukan atau berada di luar wilayah Anda.');
        }
        if (in_array($complaint['status'], ['selesai', 'ditolak'], true)) {
            $connection->rollBack();
            jsonError(409, 'complaint_closed', 'Pengaduan ini sudah ditutup.');
        }

        $isApproval = in_array($status, ['setuju', 'tolak'], true);
        $approvalStage = null;
        if ($isApproval) {
            if (!in_array($user['role_code'], ['super_admin', 'admin_rw', 'ketua_rw', 'ketua_rt'], true)) {
                $connection->rollBack();
                jsonError(403, 'forbidden', 'Peran Anda tidak dapat menyetujui pengaduan.');
            }
            $expectedStatus = $user['role_code'] === 'ketua_rt' ? 'baru' : 'menunggu_rw';
            if ($user['role_code'] !== 'super_admin' && $complaint['status'] !== $expectedStatus) {
                $connection->rollBack();
                jsonError(409, 'approval_stage_mismatch', $complaint['status'] === 'menunggu_rw'
                    ? 'Pengaduan ini sedang menunggu keputusan Ketua RW.'
                    : 'Pengaduan ini belum disetujui Ketua RT atau sudah diputuskan.');
            }
            if (!in_array($complaint['status'], ['baru', 'menunggu_rw'], true)) {
                $connection->rollBack();
                jsonError(409, 'complaint_already_decided', 'Pengaduan ini sudah melewati tahap persetujuan.');
            }
            $approvalStage = $complaint['status'] === 'baru' ? 1 : 2;
            $newStatus = $status === 'tolak'
                ? 'ditolak'
                : ($approvalStage === 1 ? 'menunggu_rw' : 'diproses');
            $actorColumn = $approvalStage === 1 ? 'disetujui_rt_oleh' : 'disetujui_rw_oleh';
            $timeColumn = $approvalStage === 1 ? 'disetujui_rt_pada' : 'disetujui_rw_pada';
            $noteColumn = $approvalStage === 1 ? 'catatan_rt' : 'catatan_rw';
            $update = $connection->prepare(
                'UPDATE pengaduan SET status = :status, ' . $actorColumn . ' = :actor_id,
                    ' . $timeColumn . ' = NOW(), ' . $noteColumn . ' = :note
                WHERE id = :complaint_id'
            );
            $update->execute([
                'status' => $newStatus,
                'actor_id' => (int) $user['id'],
                'note' => $response === '' ? null : $response,
                'complaint_id' => $complaintId,
            ]);
        } else {
            if ($complaint['status'] !== 'diproses') {
                $connection->rollBack();
                jsonError(409, 'approval_required', 'Pengaduan harus disetujui RT dan RW sebelum ditindaklanjuti.');
            }
            $update = $connection->prepare('UPDATE pengaduan SET status = :status WHERE id = :complaint_id');
            $update->execute(['status' => $status, 'complaint_id' => $complaintId]);
        }
        if ($response !== null) {
            $reply = $connection->prepare(
                'INSERT INTO tanggapan_pengaduan (id_pengaduan, id_pengguna_penanggap, tanggapan)
                VALUES (:complaint_id, :actor_id, :response)'
            );
            $reply->execute([
                'complaint_id' => $complaintId,
                'actor_id' => (int) $user['id'],
                'response' => $response,
            ]);
        }
        $auditAction = $isApproval
            ? ($status === 'setuju' ? 'setujui' : 'tolak') . '_pengaduan_tahap_' . $approvalStage
            : 'tindak_lanjut_pengaduan';
        operationAudit($connection, $user, (int) $complaint['id_organisasi'], $auditAction, 'pengaduan', $complaintId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess([
        'message' => $isApproval
            ? ($status === 'tolak'
                ? 'Pengaduan ditolak.'
                : ($approvalStage === 1 ? 'Pengaduan disetujui RT dan diteruskan ke RW.' : 'Pengaduan disetujui RW dan diteruskan untuk diproses.'))
            : 'Tindak lanjut pengaduan berhasil disimpan.',
    ]);
}

function updateActivityAttendance(PDO $connection, array $user, int $activityId): void
{
    requirePermission($connection, $user, 'kegiatan.read');
    if ($user['id_warga'] === null) {
        jsonError(403, 'resident_required', 'Akun harus terhubung dengan data warga untuk mengisi kehadiran.');
    }

    $body = jsonRequestBody();
    $status = $body['status'] ?? null;
    if (!is_string($status) || !in_array($status, ['akan_hadir', 'tidak_hadir'], true)) {
        jsonError(422, 'validation_error', 'Status kehadiran tidak valid.');
    }
    $organizationId = operationOrganizationId($user, $body);
    $residentQuery = $connection->prepare(
        'SELECT w.id, k.id_rt FROM warga w
        INNER JOIN keluarga k ON k.id = w.id_keluarga
        WHERE w.id = :resident_id AND w.id_organisasi = :organization_id
            AND w.status = \'aktif\' AND w.dihapus_pada IS NULL AND k.dihapus_pada IS NULL'
    );
    $residentQuery->execute([
        'resident_id' => (int) $user['id_warga'],
        'organization_id' => $organizationId,
    ]);
    $resident = $residentQuery->fetch();
    if ($resident === false) {
        jsonError(403, 'resident_unavailable', 'Data warga akun tidak tersedia dalam organisasi ini.');
    }
    $residentRtId = (int) $resident['id_rt'];

    $conditions = ['k.id = :activity_id', 'k.id_organisasi = :organization_id', 'k.dihapus_pada IS NULL'];
    $parameters = ['activity_id' => $activityId, 'organization_id' => $organizationId, 'resident_rt_id' => $residentRtId];
    $conditions[] = '(k.id_rt IS NULL OR k.id_rt = :resident_rt_id)';
    if ($user['role_code'] !== 'super_admin' && $user['rt_id'] !== null) {
        $conditions[] = '(k.id_rt IS NULL OR k.id_rt = :assigned_rt_id)';
        $parameters['assigned_rt_id'] = (int) $user['rt_id'];
    } elseif ($user['role_code'] !== 'super_admin' && $user['rw_id'] !== null) {
        $conditions[] = '(k.id_rt IS NULL OR k.id_rt IN (
            SELECT scope_rt.id FROM rt scope_rt WHERE scope_rt.id_rw = :assigned_rw_id
        ))';
        $parameters['assigned_rw_id'] = (int) $user['rw_id'];
    }

    $activity = $connection->prepare(
        'SELECT k.id FROM kegiatan k WHERE ' . implode(' AND ', $conditions)
    );
    $activity->execute($parameters);
    if ($activity->fetchColumn() === false) {
        jsonError(404, 'activity_not_found', 'Kegiatan tidak ditemukan atau berada di luar wilayah Anda.');
    }

    $connection->beginTransaction();
    try {
        $attendance = $connection->prepare(
            'INSERT INTO kehadiran_kegiatan (id_kegiatan, id_warga, status_kehadiran)
            VALUES (:activity_id, :resident_id, :status)
            ON DUPLICATE KEY UPDATE status_kehadiran = VALUES(status_kehadiran)'
        );
        $attendance->execute([
            'activity_id' => $activityId,
            'resident_id' => (int) $user['id_warga'],
            'status' => $status,
        ]);
        operationAudit($connection, $user, $organizationId, 'ubah_kehadiran_kegiatan', 'kegiatan', $activityId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Konfirmasi kehadiran berhasil disimpan.']);
}

function createSurvey(PDO $connection, array $user): void
{
    if (!in_array($user['role_code'], ['super_admin', 'admin_rw', 'ketua_rw', 'ketua_rt', 'sekretaris'], true)) {
        jsonError(403, 'forbidden', 'Peran Anda tidak dapat membuat survei kepuasan warga.');
    }
    requirePermission($connection, $user, 'warga.read');
    $body = jsonRequestBody();
    $title = operationText($body, 'title', 'Judul survei', 200);
    $description = operationText($body, 'description', 'Deskripsi survei', 500, false);
    $startsAt = operationDateTime($body['startsAt'] ?? null, 'Waktu mulai');
    $endsAt = operationDateTime($body['endsAt'] ?? null, 'Waktu berakhir');
    if (strtotime($endsAt) < strtotime($startsAt)) {
        jsonError(422, 'validation_error', 'Waktu berakhir survei tidak boleh sebelum waktu mulai.');
    }
    $anonymous = filter_var($body['anonymous'] ?? false, FILTER_VALIDATE_BOOLEAN);
    $organizationId = operationOrganizationId($user, $body);

    $insert = $connection->prepare(
        'INSERT INTO survei
            (id_organisasi, judul, deskripsi, dimulai_pada, berakhir_pada, anonim, dibuat_oleh)
         VALUES (:organization_id, :title, :description, :starts_at, :ends_at, :anonymous, :created_by)'
    );
    $insert->execute([
        'organization_id' => $organizationId,
        'title' => $title,
        'description' => $description,
        'starts_at' => $startsAt,
        'ends_at' => $endsAt,
        'anonymous' => $anonymous ? 1 : 0,
        'created_by' => (int) $user['id'],
    ]);
    $surveyId = (int) $connection->lastInsertId();
    operationAudit($connection, $user, $organizationId, 'buat_survei', 'survei', $surveyId);
    jsonSuccess(['id' => $surveyId, 'message' => 'Survei kepuasan warga berhasil dibuat.'], 201);
}

function operationDateTime($value, string $label): string
{
    if (!is_string($value) || trim($value) === '') {
        jsonError(422, 'validation_error', $label . ' wajib diisi.');
    }
    $value = trim($value);
    $date = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $value);
    $errors = DateTimeImmutable::getLastErrors();
    if ($date === false || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))) {
        jsonError(422, 'validation_error', $label . ' harus memakai format YYYY-MM-DDTHH:MM.');
    }
    return $date->format('Y-m-d H:i:s');
}

function submitSurveyResponse(PDO $connection, array $user, int $surveyId): void
{
    requirePermission($connection, $user, 'warga.read');
    if ($user['id_warga'] === null) {
        jsonError(403, 'resident_required', 'Akun harus terhubung dengan data warga untuk mengisi survei.');
    }

    $body = jsonRequestBody();
    $rating = filter_var($body['rating'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]);
    if ($rating === false) {
        jsonError(422, 'validation_error', 'Penilaian harus berupa angka 1 sampai 5.');
    }
    $comment = operationText($body, 'comment', 'Komentar', 1000, false);
    $organizationId = operationOrganizationId($user, $body);
    $survey = $connection->prepare(
        'SELECT id FROM survei
        WHERE id = :survey_id AND id_organisasi = :organization_id
            AND dimulai_pada <= NOW() AND berakhir_pada >= NOW()'
    );
    $survey->execute(['survey_id' => $surveyId, 'organization_id' => $organizationId]);
    if ($survey->fetchColumn() === false) {
        jsonError(404, 'survey_unavailable', 'Survei tidak tersedia atau sudah ditutup.');
    }

    $connection->beginTransaction();
    try {
        $answer = $connection->prepare(
            'INSERT INTO jawaban_survei (id_survei, id_warga, penilaian, komentar)
            VALUES (:survey_id, :resident_id, :rating, :comment)
            ON DUPLICATE KEY UPDATE penilaian = VALUES(penilaian), komentar = VALUES(komentar), dijawab_pada = NOW()'
        );
        $answer->execute([
            'survey_id' => $surveyId,
            'resident_id' => (int) $user['id_warga'],
            'rating' => $rating,
            'comment' => $comment,
        ]);
        operationAudit($connection, $user, $organizationId, 'jawab_survei', 'survei', $surveyId);
        $connection->commit();
    } catch (Throwable $exception) {
        if ($connection->inTransaction()) {
            $connection->rollBack();
        }
        throw $exception;
    }

    jsonSuccess(['message' => 'Jawaban survei berhasil disimpan.']);
}

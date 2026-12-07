<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/middleware/auth.php';
require_once dirname(__DIR__) . '/helpers/response.php';

function createLetterRequest(PDO $connection, array $user): void
{
    requirePermission($connection, $user, 'pengajuan_surat.create');
    if ($user['id_warga'] === null || $user['organization_id'] === null) {
        jsonError(403, 'resident_required', 'Akun belum terhubung ke data warga aktif. Hubungi pengurus RT/RW.');
    }
    $residentQuery = $connection->prepare(
        'SELECT id FROM warga
        WHERE id = :resident_id AND id_organisasi = :organization_id
          AND status = \'aktif\' AND dihapus_pada IS NULL'
    );
    $residentQuery->execute([
        'resident_id' => $user['id_warga'],
        'organization_id' => $user['organization_id'],
    ]);
    if ($residentQuery->fetchColumn() === false) {
        jsonError(403, 'resident_inactive', 'Data warga belum aktif. Hubungi pengurus RT/RW.');
    }
    $body = jsonRequestBody();
    $typeId = filter_var($body['jenisSuratId'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    $purposeInput = $body['keperluan'] ?? null;
    if (!is_string($purposeInput)) {
        jsonError(422, 'validation_error', 'Keperluan harus berupa teks.');
    }
    $purpose = trim($purposeInput);
    if ($typeId === false || $purpose === '' || strlen($purpose) > 255) {
        jsonError(422, 'validation_error', 'Pilih jenis surat dan isi keperluan maksimal 255 karakter.');
    }

    $typeQuery = $connection->prepare(
        'SELECT id FROM jenis_surat
        WHERE id = :type_id AND id_organisasi = :organization_id AND aktif = 1'
    );
    $typeQuery->execute([
        'type_id' => $typeId,
        'organization_id' => $user['organization_id'],
    ]);
    if ($typeQuery->fetchColumn() === false) {
        jsonError(422, 'invalid_letter_type', 'Jenis surat tidak tersedia di wilayah Anda.');
    }

    $letterNumber = null;
    $connection->beginTransaction();
    try {
        $insert = $connection->prepare(
            'INSERT INTO pengajuan_surat
                (id_organisasi, id_warga, id_jenis_surat, id_pengguna_pengaju, keperluan, status)
            VALUES (:organization_id, :resident_id, :type_id, :user_id, :purpose, \'diajukan\')'
        );
        $insert->execute([
            'organization_id' => $user['organization_id'],
            'resident_id' => $user['id_warga'],
            'type_id' => $typeId,
            'user_id' => $user['id'],
            'purpose' => $purpose,
        ]);
        $letterId = (int) $connection->lastInsertId();
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:organization_id, :user_id, \'ajukan_surat\', \'pengajuan_surat\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'organization_id' => $user['organization_id'],
            'user_id' => $user['id'],
            'record_id' => $letterId,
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

    jsonSuccess(['message' => 'Pengajuan surat berhasil dikirim.', 'id' => $letterId], 201);
}

function decideLetterRequest(PDO $connection, array $user, int $letterId): void
{
    if (!in_array($user['role_code'], ['super_admin', 'admin_rw', 'ketua_rw', 'ketua_rt'], true)) {
        jsonError(403, 'forbidden', 'Peran Anda tidak dapat memproses pengajuan surat.');
    }
    requirePermission($connection, $user, 'pengajuan_surat.approve');
    $body = jsonRequestBody();
    $decision = $body['keputusan'] ?? '';
    $noteInput = $body['catatan'] ?? '';
    if (!is_string($decision) || !is_string($noteInput)) {
        jsonError(422, 'validation_error', 'Format keputusan surat tidak valid.');
    }
    $note = trim($noteInput);
    if (!in_array($decision, ['setuju', 'tolak'], true) || strlen($note) > 500) {
        jsonError(422, 'validation_error', 'Keputusan harus setuju atau tolak dan catatan maksimal 500 karakter.');
    }

    $letterNumber = null;
    $connection->beginTransaction();
    try {
        $query = 'SELECT s.id, s.id_organisasi, s.status
            FROM pengajuan_surat s
            INNER JOIN warga w ON w.id = s.id_warga
            INNER JOIN keluarga k ON k.id = w.id_keluarga
            INNER JOIN rt ON rt.id = k.id_rt
            WHERE s.id = :letter_id AND s.status IN (\'diajukan\', \'diproses\')';
        $parameters = ['letter_id' => $letterId];
        if ($user['role_code'] !== 'super_admin') {
            $query .= ' AND s.id_organisasi = :organization_id';
            $parameters['organization_id'] = (int) $user['organization_id'];
            if ($user['role_code'] === 'ketua_rt') {
                $query .= ' AND rt.id = :rt_id';
                $parameters['rt_id'] = (int) $user['rt_id'];
            } elseif ($user['rw_id'] !== null) {
                $query .= ' AND rt.id_rw = :rw_id';
                $parameters['rw_id'] = (int) $user['rw_id'];
            }
        }
        $query .= ' FOR UPDATE';
        $letterQuery = $connection->prepare($query);
        $letterQuery->execute($parameters);
        $letter = $letterQuery->fetch();
        if ($letter === false) {
            $connection->rollBack();
            jsonError(404, 'letter_not_found', 'Pengajuan tidak ditemukan atau berada di luar wilayah Anda.');
        }

        if ($user['role_code'] === 'ketua_rt' && $letter['status'] !== 'diajukan') {
            $connection->rollBack();
            jsonError(409, 'approval_stage_mismatch', 'Pengajuan ini sedang menunggu keputusan Ketua RW.');
        }
        if (in_array($user['role_code'], ['admin_rw', 'ketua_rw'], true) && $letter['status'] !== 'diproses') {
            $connection->rollBack();
            jsonError(409, 'approval_stage_mismatch', 'Pengajuan ini belum disetujui Ketua RT.');
        }
        $stage = $letter['status'] === 'diajukan' ? 1 : 2;
        $newStatus = $decision === 'tolak'
            ? 'ditolak'
            : ($stage === 1 ? 'diproses' : 'diterbitkan');
        $update = $connection->prepare(
            'UPDATE pengajuan_surat SET status = :status, diproses_oleh = :approver_id WHERE id = :letter_id'
        );
        $update->execute([
            'status' => $newStatus,
            'approver_id' => $user['id'],
            'letter_id' => $letterId,
        ]);
        $history = $connection->prepare(
            'INSERT INTO persetujuan_surat
                (id_pengajuan_surat, id_pengguna_penyetuju, tahap, keputusan, catatan)
            VALUES (:letter_id, :approver_id, :stage, :decision, :note)'
        );
        $history->execute([
            'letter_id' => $letterId,
            'approver_id' => $user['id'],
            'stage' => $stage,
            'decision' => $decision,
            'note' => $note === '' ? null : $note,
        ]);
        if ($decision === 'setuju' && $stage === 2) {
            $year = date('Y');
            $letterNumber = sprintf('RW-%03d/%04d/%s/%04d',
                (int) ($letter['id_organisasi'] % 1000),
                (int) $letterId,
                $year,
                (int) $letterId
            );
            $publish = $connection->prepare(
                'UPDATE pengajuan_surat
                 SET nomor_surat = :letter_number,
                     status = \'diterbitkan\',
                     diterbitkan_pada = NOW()
                 WHERE id = :letter_id'
            );
            $publish->execute([
                'letter_number' => $letterNumber,
                'letter_id' => $letterId,
            ]);
        }
        $audit = $connection->prepare(
            'INSERT INTO log_audit (id_organisasi, id_pengguna, aksi, nama_tabel, id_data, alamat_ip, agen_pengguna)
            VALUES (:organization_id, :user_id, :action, \'pengajuan_surat\', :record_id, :ip_address, :user_agent)'
        );
        $audit->execute([
            'organization_id' => $letter['id_organisasi'],
            'user_id' => $user['id'],
            'action' => $decision === 'setuju' ? 'setujui_surat' : 'tolak_surat',
            'record_id' => $letterId,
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
        'message' => $decision === 'tolak'
            ? 'Pengajuan surat ditolak.'
            : ($stage === 1 ? 'Pengajuan surat disetujui RT dan diteruskan ke RW.' : 'Pengajuan surat disetujui dan diterbitkan.'),
        'letterId' => $decision === 'setuju' && $stage === 2 ? $letterId : null,
        'letterNumber' => $letterNumber,
    ]);
}

function letterPdf(PDO $connection, array $user, int $letterId): void
{
    requirePermission($connection, $user, 'pengajuan_surat.read');
    $scope = 's.id_organisasi = :organization_id';
    $parameters = ['letter_id' => $letterId];
    if ($user['organization_id'] !== null) {
        $parameters['organization_id'] = (int) $user['organization_id'];
    } else {
        jsonError(403, 'organization_required', 'Akun belum terhubung ke organisasi.');
    }
    $query = 'SELECT s.nomor_surat, s.status, s.diterbitkan_pada, s.keperluan,
            j.nama AS jenis_surat, w.nama_lengkap AS nama_warga, o.nama AS nama_organisasi,
            rt.nomor_rt, rw.nomor_rw
        FROM pengajuan_surat s
        INNER JOIN jenis_surat j ON j.id = s.id_jenis_surat
        INNER JOIN warga w ON w.id = s.id_warga
        INNER JOIN keluarga k ON k.id = w.id_keluarga
        INNER JOIN rt ON rt.id = k.id_rt
        INNER JOIN rw ON rw.id = rt.id_rw
        INNER JOIN organisasi o ON o.id = s.id_organisasi
        WHERE s.id = :letter_id AND s.status = \'diterbitkan\' AND ' . $scope;
    if ($user['role_code'] === 'ketua_rt' && $user['rt_id'] !== null) {
        $query .= ' AND rt.id = :rt_id';
        $parameters['rt_id'] = (int) $user['rt_id'];
    } elseif ($user['role_code'] !== 'super_admin' && (int) requirePermission($connection, $user, 'pengajuan_surat.read')['terbatas'] === 1
        && $user['id_warga'] !== null) {
        $query .= ' AND s.id_warga = :resident_id';
        $parameters['resident_id'] = (int) $user['id_warga'];
    }
    $statement = $connection->prepare($query);
    $statement->execute($parameters);
    $letter = $statement->fetch();
    if ($letter === false) {
        jsonError(404, 'letter_pdf_not_found', 'Surat diterbitkan tidak ditemukan atau belum dapat diunduh.');
    }

    $lines = [
        'SURAT ' . strtoupper((string) $letter['jenis_surat']),
        'Nomor: ' . (string) $letter['nomor_surat'],
        '',
        'Nama: ' . (string) $letter['nama_warga'],
        'Wilayah: RT ' . (string) $letter['nomor_rt'] . ' / RW ' . (string) $letter['nomor_rw'],
        'Organisasi: ' . (string) $letter['nama_organisasi'],
        '',
        'Keperluan:',
        (string) $letter['keperluan'],
        '',
        'Surat ini diterbitkan pada ' . (string) $letter['diterbitkan_pada'] . '.',
    ];
    $sanitize = static function (string $text): string {
        $text = preg_replace('/[^\\x20-\\x7E]/', ' ', $text) ?? '';
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    };
    $stream = "BT\n/F1 12 Tf\n50 760 Td\n";
    $y = 0;
    foreach ($lines as $index => $line) {
        if ($index > 0) {
            $y -= 18;
            $stream .= "0 -18 Td\n";
        }
        $stream .= '(' . $sanitize($line) . ") Tj\n";
    }
    $stream .= "ET\n";

    $objects = [
        "1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n",
        "2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n",
        "3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>\nendobj\n",
        "4 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\n",
        "5 0 obj\n<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "endstream\nendobj\n",
    ];
    $pdf = "%PDF-1.4\n";
    $offsets = [0];
    foreach ($objects as $object) {
        $offsets[] = strlen($pdf);
        $pdf .= $object;
    }
    $xref = strlen($pdf);
    $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
    $pdf .= "0000000000 65535 f \n";
    foreach ($offsets as $index => $offset) {
        if ($index === 0) {
            continue;
        }
        $pdf .= sprintf("%010d 00000 n \n", $offset);
    }
    $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
    $pdf .= "startxref\n" . $xref . "\n%%EOF";

    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="surat-' . $letterId . '.pdf"');
    header('Content-Length: ' . strlen($pdf));
    echo $pdf;
    exit;
}

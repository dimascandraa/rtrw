<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/middleware/auth.php';
require_once dirname(__DIR__) . '/helpers/response.php';

function cashFlowReport(PDO $connection, array $user): void
{
    $permission = requirePermission($connection, $user, 'laporan_keuangan.read');
    if ((int) $permission['terbatas'] === 1) {
        jsonError(403, 'restricted_resource', 'Arus kas lingkungan tidak tersedia untuk akses keuangan terbatas.');
    }

    $organizationId = $user['organization_id'];
    if ($user['role_code'] === 'super_admin' && isset($_GET['organizationId'])) {
        $organizationId = filter_var($_GET['organizationId'], FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        if ($organizationId === false) {
            jsonError(422, 'validation_error', 'organizationId tidak valid.');
        }
    } elseif ($organizationId === null && $user['role_code'] !== 'super_admin') {
        jsonError(403, 'organization_required', 'Akun ini belum terhubung ke organisasi yang dapat diakses.');
    }

    $conditions = [
        'tanggal_transaksi >= DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 5 MONTH), \'%Y-%m-01\')',
        'tanggal_transaksi < DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 1 DAY)',
    ];
    $parameters = [];
    if ($organizationId !== null) {
        $conditions[] = 'id_organisasi = :organization_id';
        $parameters['organization_id'] = (int) $organizationId;
    }

    $statement = $connection->prepare(
        'SELECT DATE_FORMAT(tanggal_transaksi, \'%Y-%m\') AS periode,
            COALESCE(SUM(CASE WHEN jenis_transaksi = \'masuk\' THEN nominal ELSE 0 END), 0) AS pemasukan,
            COALESCE(SUM(CASE WHEN jenis_transaksi = \'keluar\' THEN nominal ELSE 0 END), 0) AS pengeluaran
        FROM transaksi_kas
        WHERE ' . implode(' AND ', $conditions) . '
        GROUP BY DATE_FORMAT(tanggal_transaksi, \'%Y-%m\')'
    );
    $statement->execute($parameters);
    $rows = [];
    foreach ($statement->fetchAll() as $row) {
        $rows[$row['periode']] = [
            'income' => (float) $row['pemasukan'],
            'expense' => (float) $row['pengeluaran'],
        ];
    }

    $periods = [];
    $month = new DateTimeImmutable('first day of this month');
    for ($index = 5; $index >= 0; $index--) {
        $period = $month->modify('-' . $index . ' months')->format('Y-m');
        $periods[] = [
            'period' => $period,
            'income' => $rows[$period]['income'] ?? 0,
            'expense' => $rows[$period]['expense'] ?? 0,
        ];
    }

    jsonSuccess(['items' => $periods]);
}

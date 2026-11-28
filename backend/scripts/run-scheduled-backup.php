<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/config/env.php';
require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/controllers/BackupController.php';

loadEnvironment(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');
$configuration = appConfiguration();
date_default_timezone_set($configuration['timezone']);

$lockPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'backup-scheduler.lock';
$lock = fopen($lockPath, 'c');
if ($lock === false || !flock($lock, LOCK_EX | LOCK_NB)) {
    fwrite(STDERR, "Backup scheduler is already running.\n");
    exit(1);
}

try {
    $connection = databaseConnection();
    $schedule = $connection->query(
        'SELECT aktif, frekuensi, waktu, hari_dalam_minggu, terakhir_dijalankan_pada
         FROM jadwal_cadangan WHERE id = 1'
    )->fetch();
    if ($schedule === false || (int) $schedule['aktif'] !== 1) {
        exit(0);
    }

    $now = new DateTimeImmutable('now');
    $scheduledTime = DateTimeImmutable::createFromFormat('!H:i:s', (string) $schedule['waktu']);
    if (!$scheduledTime || $now->format('H:i:s') < $scheduledTime->format('H:i:s')) {
        exit(0);
    }
    if ($schedule['frekuensi'] === 'mingguan' && (int) $schedule['hari_dalam_minggu'] !== (int) $now->format('N')) {
        exit(0);
    }

    $lastRun = $schedule['terakhir_dijalankan_pada'];
    if (is_string($lastRun)) {
        $lastRunDate = new DateTimeImmutable($lastRun);
        $samePeriod = $schedule['frekuensi'] === 'mingguan'
            ? $lastRunDate->format('o-W') === $now->format('o-W')
            : $lastRunDate->format('Y-m-d') === $now->format('Y-m-d');
        if ($samePeriod) {
            exit(0);
        }
    }

    $markRun = $connection->prepare(
        'UPDATE jadwal_cadangan SET terakhir_dijalankan_pada = NOW() WHERE id = 1 AND aktif = 1'
    );
    $markRun->execute();
    createFullBackup($connection, null);
    fwrite(STDOUT, 'Scheduled backup completed at ' . $now->format(DATE_ATOM) . ".\n");
} catch (Throwable $exception) {
    error_log('Sistem RT/RW scheduled backup failed: ' . $exception->getMessage());
    fwrite(STDERR, "Scheduled backup failed. Check the backend error log.\n");
    exit(1);
} finally {
    flock($lock, LOCK_UN);
    fclose($lock);
}

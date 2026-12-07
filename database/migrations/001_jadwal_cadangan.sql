-- Tambahkan konfigurasi jadwal backup terjadwal.
-- Jalankan sekali pada database yang sudah memakai schema.sql sebelumnya.
USE sistem_rt_rw;

SET @column_exists = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pengguna'
    AND COLUMN_NAME = 'anggota_keluarga_json'
);
SET @migration_sql = IF(
  @column_exists = 0,
  'ALTER TABLE pengguna ADD COLUMN anggota_keluarga_json LONGTEXT NULL COMMENT ''Daftar anggota keluarga saat pendaftaran''',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

CREATE TABLE IF NOT EXISTS jadwal_cadangan (
  id                       TINYINT UNSIGNED NOT NULL DEFAULT 1,
  aktif                    TINYINT(1) NOT NULL DEFAULT 0,
  frekuensi                ENUM('harian','mingguan') NOT NULL DEFAULT 'harian',
  waktu                    TIME NOT NULL DEFAULT '02:00:00',
  hari_dalam_minggu        TINYINT UNSIGNED NOT NULL DEFAULT 1 COMMENT '1=Senin hingga 7=Minggu; digunakan untuk frekuensi mingguan',
  terakhir_dijalankan_pada DATETIME NULL,
  diperbarui_pada          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT ck_jadwal_cadangan_singleton CHECK (id = 1),
  CONSTRAINT ck_jadwal_cadangan_hari CHECK (hari_dalam_minggu BETWEEN 1 AND 7)
) ENGINE=InnoDB COMMENT='Jadwal backup penuh global; dijalankan oleh backend/scripts/run-scheduled-backup.php';

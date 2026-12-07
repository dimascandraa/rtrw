-- Pastikan tabel untuk token reset kata sandi tersedia pada database lama.
USE sistem_rt_rw;

CREATE TABLE IF NOT EXISTS kode_verifikasi (
  id               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  id_pengguna      BIGINT UNSIGNED NOT NULL,
  tujuan           ENUM('registrasi','reset_sandi','login') NOT NULL,
  kanal            ENUM('email','telepon') NOT NULL,
  hash_kode        VARCHAR(255) NOT NULL COMMENT 'Hash kode/token; token reset disimpan sebagai SHA-256',
  jumlah_percobaan TINYINT UNSIGNED NOT NULL DEFAULT 0,
  kedaluwarsa_pada DATETIME NOT NULL,
  digunakan_pada   DATETIME NULL,
  dibuat_pada      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_kodever_pengguna (id_pengguna, tujuan),
  KEY idx_kodever_hash (hash_kode(64)),
  CONSTRAINT fk_kodever_pengguna FOREIGN KEY (id_pengguna) REFERENCES pengguna (id) ON DELETE CASCADE
) ENGINE=InnoDB COMMENT='Kode verifikasi akun dan token reset kata sandi';

SET @index_exists = (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'kode_verifikasi'
    AND INDEX_NAME = 'idx_kodever_hash'
);
SET @migration_sql = IF(
  @index_exists = 0,
  'ALTER TABLE kode_verifikasi ADD INDEX idx_kodever_hash (hash_kode(64))',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

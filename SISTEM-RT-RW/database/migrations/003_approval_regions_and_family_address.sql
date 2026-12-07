-- Add staged approvals and structured family address fields.
-- Run once on databases already created from schema.sql.
USE sistem_rt_rw;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'keluarga' AND COLUMN_NAME = 'kelurahan') = 0,
  'ALTER TABLE keluarga ADD COLUMN kelurahan VARCHAR(100) NULL AFTER nomor_rumah',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'keluarga' AND COLUMN_NAME = 'kecamatan') = 0,
  'ALTER TABLE keluarga ADD COLUMN kecamatan VARCHAR(100) NULL AFTER kelurahan',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'keluarga' AND COLUMN_NAME = 'kota') = 0,
  'ALTER TABLE keluarga ADD COLUMN kota VARCHAR(100) NULL AFTER kecamatan',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'keluarga' AND COLUMN_NAME = 'kode_pos') = 0,
  'ALTER TABLE keluarga ADD COLUMN kode_pos VARCHAR(10) NULL AFTER kota',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mutasi_warga' AND COLUMN_NAME = 'status_persetujuan') = 0,
  'ALTER TABLE mutasi_warga ADD COLUMN status_persetujuan ENUM(''menunggu_rt'',''menunggu_rw'',''disetujui'',''ditolak'') NOT NULL DEFAULT ''disetujui'' AFTER dicatat_oleh',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mutasi_warga' AND COLUMN_NAME = 'disetujui_rt_oleh') = 0,
  'ALTER TABLE mutasi_warga ADD COLUMN disetujui_rt_oleh BIGINT UNSIGNED NULL, ADD COLUMN disetujui_rt_pada DATETIME NULL, ADD COLUMN catatan_rt VARCHAR(500) NULL, ADD COLUMN disetujui_rw_oleh BIGINT UNSIGNED NULL, ADD COLUMN disetujui_rw_pada DATETIME NULL, ADD COLUMN catatan_rw VARCHAR(500) NULL',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.COLUMNS
   WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'pengaduan' AND COLUMN_NAME = 'disetujui_rt_oleh') = 0,
  'ALTER TABLE pengaduan
    MODIFY COLUMN status ENUM(''baru'',''menunggu_rw'',''diproses'',''selesai'',''ditolak'') NOT NULL DEFAULT ''baru'',
    ADD COLUMN disetujui_rt_oleh BIGINT UNSIGNED NULL,
    ADD COLUMN disetujui_rt_pada DATETIME NULL,
    ADD COLUMN catatan_rt VARCHAR(500) NULL,
    ADD COLUMN disetujui_rw_oleh BIGINT UNSIGNED NULL,
    ADD COLUMN disetujui_rw_pada DATETIME NULL,
    ADD COLUMN catatan_rw VARCHAR(500) NULL',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
   WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'mutasi_warga' AND CONSTRAINT_NAME = 'fk_mutasi_penyetuju_rt') = 0,
  'ALTER TABLE mutasi_warga
    ADD CONSTRAINT fk_mutasi_penyetuju_rt FOREIGN KEY (disetujui_rt_oleh) REFERENCES pengguna (id),
    ADD CONSTRAINT fk_mutasi_penyetuju_rw FOREIGN KEY (disetujui_rw_oleh) REFERENCES pengguna (id)',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

SET @migration_sql = IF(
  (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS
   WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = 'pengaduan' AND CONSTRAINT_NAME = 'fk_pengaduan_penyetuju_rt') = 0,
  'ALTER TABLE pengaduan
    ADD CONSTRAINT fk_pengaduan_penyetuju_rt FOREIGN KEY (disetujui_rt_oleh) REFERENCES pengguna (id),
    ADD CONSTRAINT fk_pengaduan_penyetuju_rw FOREIGN KEY (disetujui_rw_oleh) REFERENCES pengguna (id)',
  'SELECT 1'
);
PREPARE migration_statement FROM @migration_sql;
EXECUTE migration_statement;
DEALLOCATE PREPARE migration_statement;

INSERT INTO peran_izin_akses (id_peran, id_izin_akses, terbatas)
SELECT p.id, i.id, 0
FROM peran p
JOIN izin_akses i ON i.kode = 'mutasi_warga.approve'
WHERE p.kode IN ('admin_rw', 'ketua_rt')
  AND NOT EXISTS (
    SELECT 1 FROM peran_izin_akses pia
    WHERE pia.id_peran = p.id AND pia.id_izin_akses = i.id
  );

INSERT INTO peran_izin_akses (id_peran, id_izin_akses, terbatas)
SELECT p.id, i.id, 0
FROM peran p
JOIN izin_akses i ON i.kode = 'pengaduan.update'
WHERE p.kode = 'ketua_rw'
  AND NOT EXISTS (
    SELECT 1 FROM peran_izin_akses pia
    WHERE pia.id_peran = p.id AND pia.id_izin_akses = i.id
  );

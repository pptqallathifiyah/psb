-- PSB CI3 final hardening migration
-- Target: MySQL/MariaDB with InnoDB and generated-column index support.
-- BACK UP the database first. Review every preflight result before running DDL.
-- DDL is not transactional in MySQL. Do not run twice without checking applied steps.

USE `old_psb`;

-- ---------------------------------------------------------------------------
-- PREFLIGHT 1: all results must be empty before applying the corresponding keys.
-- Keep existing records; resolve duplicates/orphans manually before continuing.
-- ---------------------------------------------------------------------------
SELECT nisn, jenjang, COUNT(*) AS jumlah
FROM calon_santri
GROUP BY nisn, jenjang
HAVING COUNT(*) > 1;

SELECT calon_santri_id, COUNT(*) AS jumlah_draft
FROM pendaftaran
WHERE status_pendaftaran = 'draft'
GROUP BY calon_santri_id
HAVING COUNT(*) > 1;

SELECT cs.user_id
FROM calon_santri cs
LEFT JOIN users u ON u.id = cs.user_id
WHERE u.id IS NULL;

SELECT p.id
FROM pendaftaran p
LEFT JOIN calon_santri cs ON cs.id = p.calon_santri_id
LEFT JOIN periode_pendaftaran pp ON pp.id = p.periode_id
WHERE cs.id IS NULL OR pp.id IS NULL;

SELECT b.pendaftaran_id
FROM biodata_santri b
LEFT JOIN pendaftaran p ON p.id = b.pendaftaran_id
WHERE p.id IS NULL;

SELECT o.pendaftaran_id
FROM data_orang_tua o
LEFT JOIN pendaftaran p ON p.id = o.pendaftaran_id
WHERE p.id IS NULL;

SELECT s.pendaftaran_id
FROM data_sekolah_asal s
LEFT JOIN pendaftaran p ON p.id = s.pendaftaran_id
WHERE p.id IS NULL;

SELECT b.id
FROM berkas_pendaftaran b
LEFT JOIN pendaftaran p ON p.id = b.pendaftaran_id
LEFT JOIN jenis_berkas_pendaftaran j ON j.id = b.jenis_berkas_id
WHERE p.id IS NULL OR j.id IS NULL;

SELECT d.pendaftaran_id
FROM daftar_ulang d
LEFT JOIN pendaftaran p ON p.id = d.pendaftaran_id
WHERE p.id IS NULL;

SELECT j.periode_id
FROM jadwal_seleksi j
LEFT JOIN periode_pendaftaran p ON p.id = j.periode_id
WHERE p.id IS NULL;

SELECT t.id
FROM peserta_tes t
LEFT JOIN jadwal_seleksi j ON j.id = t.jadwal_seleksi_id
LEFT JOIN pendaftaran p ON p.id = t.pendaftaran_id
WHERE j.id IS NULL OR p.id IS NULL;

SELECT r.pendaftaran_id
FROM riwayat_status r
LEFT JOIN pendaftaran p ON p.id = r.pendaftaran_id
WHERE p.id IS NULL;

SELECT n.user_id
FROM notifikasi n
LEFT JOIN users u ON u.id = n.user_id
WHERE n.user_id IS NOT NULL AND u.id IS NULL;

-- ---------------------------------------------------------------------------
-- AUTHENTICATION AND REGISTRATION RULES
-- A NISN may be reused once per jenjang; username lookup selects the active
-- registration period account in Auth_model.php.
-- ---------------------------------------------------------------------------
ALTER TABLE users
    DROP INDEX uq_users_username,
    ADD INDEX idx_users_username (username);

ALTER TABLE calon_santri
    DROP INDEX uq_calon_santri_nisn,
    ADD UNIQUE KEY uq_calon_santri_nisn_jenjang (nisn, jenjang);

CREATE TABLE IF NOT EXISTS auth_login_attempts (
    login_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    attempt_count TINYINT UNSIGNED NOT NULL DEFAULT 0,
    window_started_at DATETIME NOT NULL,
    locked_until DATETIME DEFAULT NULL,
    PRIMARY KEY (login_key),
    KEY idx_auth_attempts_locked_until (locked_until),
    KEY idx_auth_attempts_window (window_started_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ai_chat_rate_limits (
    rate_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    request_count SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    window_started_at DATETIME NOT NULL,
    PRIMARY KEY (rate_key),
    KEY idx_ai_rate_window (window_started_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ref_pendidikan (
    id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(32) NOT NULL,
    name VARCHAR(100) NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ref_pendidikan_code (code),
    UNIQUE KEY uq_ref_pendidikan_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ref_pekerjaan (
    id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(48) NOT NULL,
    name VARCHAR(120) NOT NULL,
    sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ref_pekerjaan_code (code),
    UNIQUE KEY uq_ref_pekerjaan_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Hierarchical region reference table (province through village).
-- Import the complete authoritative dataset before enabling region dropdowns.
CREATE TABLE IF NOT EXISTS ref_wilayah (
    id VARCHAR(20) NOT NULL,
    parent_id VARCHAR(20) DEFAULT NULL,
    code VARCHAR(25) NOT NULL,
    name VARCHAR(150) NOT NULL,
    level TINYINT UNSIGNED NOT NULL COMMENT '1=provinsi, 2=kabupaten/kota, 3=kecamatan, 4=desa/kelurahan',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_ref_wilayah_code (code),
    KEY idx_ref_wilayah_parent_level (parent_id, level, is_active),
    KEY idx_ref_wilayah_name (name),
    KEY idx_ref_wilayah_level_active_name (level, is_active, name),
    CONSTRAINT fk_ref_wilayah_parent
        FOREIGN KEY (parent_id) REFERENCES ref_wilayah (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO ref_pendidikan (code, name, sort_order, is_active) VALUES
    ('tidak-sekolah', 'Tidak sekolah', 1, 1),
    ('sd-mi', 'SD/MI', 2, 1),
    ('smp-mts', 'SMP/MTs', 3, 1),
    ('sma-ma-smk', 'SMA/MA/SMK', 4, 1),
    ('d1', 'D1', 5, 1), ('d2', 'D2', 6, 1), ('d3', 'D3', 7, 1),
    ('d4-s1', 'D4/S1', 8, 1), ('s2', 'S2', 9, 1), ('s3', 'S3', 10, 1)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order), is_active = VALUES(is_active);

INSERT INTO ref_pekerjaan (code, name, sort_order, is_active) VALUES
    ('tidak-bekerja', 'Tidak bekerja', 1, 1),
    ('ibu-rumah-tangga', 'Ibu rumah tangga', 2, 1),
    ('petani', 'Petani', 3, 1), ('buruh-tani', 'Buruh tani', 4, 1),
    ('nelayan', 'Nelayan', 5, 1), ('peternak', 'Peternak', 6, 1),
    ('pedagang', 'Pedagang', 7, 1), ('wiraswasta', 'Wiraswasta', 8, 1),
    ('karyawan-swasta', 'Karyawan swasta', 9, 1),
    ('buruh-harian-lepas', 'Buruh harian lepas', 10, 1),
    ('buruh-pabrik', 'Buruh pabrik', 11, 1),
    ('pekerja-bangunan', 'Tukang/pekerja bangunan', 12, 1),
    ('sopir', 'Sopir/pengemudi', 13, 1),
    ('transportasi-online', 'Ojek/transportasi online', 14, 1),
    ('pns-asn', 'PNS/ASN', 15, 1), ('tni', 'TNI', 16, 1),
    ('polri', 'Polri', 17, 1), ('guru-dosen', 'Guru/dosen', 18, 1),
    ('tokoh-agama', 'Ustaz/kiai/tokoh agama', 19, 1),
    ('tenaga-kesehatan', 'Tenaga kesehatan', 20, 1),
    ('perangkat-desa', 'Perangkat desa', 21, 1),
    ('pekerja-migran', 'Pekerja migran (TKI/TKW)', 22, 1),
    ('pensiunan', 'Pensiunan', 23, 1), ('lainnya', 'Lainnya', 24, 1)
ON DUPLICATE KEY UPDATE sort_order = VALUES(sort_order), is_active = VALUES(is_active);

-- One active draft per candidate, enforced in application transactions and DB.
ALTER TABLE pendaftaran
    ADD COLUMN draft_owner_id BIGINT(20) UNSIGNED
        GENERATED ALWAYS AS (
            CASE WHEN status_pendaftaran = 'draft' THEN calon_santri_id ELSE NULL END
        ) STORED,
    ADD UNIQUE KEY uq_pendaftaran_one_active_draft (draft_owner_id);

-- ---------------------------------------------------------------------------
-- REMOVE TEST SCORES: the agreed decision is pass/fail only.
-- Back up/export any score history if retention is legally or operationally
-- required before running this statement. Scores are deliberately discarded.
-- ---------------------------------------------------------------------------
ALTER TABLE peserta_tes
    DROP COLUMN nilai,
    DROP COLUMN sumber_nilai;

-- Remove the unused legacy plaintext credential after taking a database backup.
ALTER TABLE old_calon_santri
    DROP COLUMN password_plain;

-- ---------------------------------------------------------------------------
-- CORE RELATIONSHIPS. Existing orphan rows must be resolved after preflight.
-- RESTRICT preserves admissions and audit history from accidental deletion.
-- ---------------------------------------------------------------------------
ALTER TABLE calon_santri
    ADD CONSTRAINT fk_calon_santri_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE pendaftaran
    ADD CONSTRAINT fk_pendaftaran_calon
        FOREIGN KEY (calon_santri_id) REFERENCES calon_santri (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    ADD CONSTRAINT fk_pendaftaran_periode
        FOREIGN KEY (periode_id) REFERENCES periode_pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE biodata_santri
    ADD CONSTRAINT fk_biodata_pendaftaran
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE data_orang_tua
    ADD CONSTRAINT fk_orang_tua_pendaftaran
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE data_sekolah_asal
    ADD CONSTRAINT fk_sekolah_pendaftaran
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE berkas_pendaftaran
    ADD CONSTRAINT fk_berkas_pendaftaran_parent
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    ADD CONSTRAINT fk_berkas_pendaftaran_jenis
        FOREIGN KEY (jenis_berkas_id) REFERENCES jenis_berkas_pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE daftar_ulang
    ADD CONSTRAINT fk_daftar_ulang_pendaftaran
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE jadwal_seleksi
    ADD CONSTRAINT fk_jadwal_periode
        FOREIGN KEY (periode_id) REFERENCES periode_pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE peserta_tes
    ADD CONSTRAINT fk_peserta_tes_jadwal
        FOREIGN KEY (jadwal_seleksi_id) REFERENCES jadwal_seleksi (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    ADD CONSTRAINT fk_peserta_tes_pendaftaran
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE riwayat_status
    ADD CONSTRAINT fk_riwayat_status_pendaftaran
        FOREIGN KEY (pendaftaran_id) REFERENCES pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

ALTER TABLE notifikasi
    ADD CONSTRAINT fk_notifikasi_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

-- ---------------------------------------------------------------------------
-- Post-migration checks
-- ---------------------------------------------------------------------------
SHOW CREATE TABLE users;
SHOW CREATE TABLE calon_santri;
SHOW CREATE TABLE pendaftaran;
SHOW CREATE TABLE peserta_tes;
SHOW CREATE TABLE auth_login_attempts;

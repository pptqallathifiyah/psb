-- Lanjutkan migrasi setelah statement PREPARE sebelumnya gagal.
-- Database lokal old_psb sudah memiliki calon_santri.tempat_lahir dan
-- calon_santri.tanggal_lahir; karena itu file ini dimulai dari periode_id.
-- Jalankan satu kali, pada database old_psb yang sama.

ALTER TABLE calon_santri
    ADD COLUMN periode_id BIGINT(20) UNSIGNED DEFAULT NULL AFTER tanggal_lahir,
    ADD KEY idx_calon_santri_periode (periode_id);

ALTER TABLE data_orang_tua
    ADD COLUMN hubungan_wali VARCHAR(100) DEFAULT NULL AFTER nama_wali;

ALTER TABLE biodata_santri
    DROP COLUMN provinsi_lahir;

UPDATE calon_santri cs
JOIN (
    SELECT calon_santri_id, MIN(periode_id) AS periode_id
    FROM pendaftaran
    GROUP BY calon_santri_id
    HAVING COUNT(DISTINCT periode_id) = 1
) riwayat ON riwayat.calon_santri_id = cs.id
SET cs.periode_id = riwayat.periode_id
WHERE cs.periode_id IS NULL;

UPDATE calon_santri cs
JOIN (
    SELECT p.calon_santri_id, b.tempat_lahir, b.tanggal_lahir
    FROM pendaftaran p
    JOIN biodata_santri b ON b.pendaftaran_id = p.id
    JOIN (
        SELECT calon_santri_id, MAX(id) AS pendaftaran_id
        FROM pendaftaran
        GROUP BY calon_santri_id
    ) terbaru ON terbaru.pendaftaran_id = p.id
) identitas ON identitas.calon_santri_id = cs.id
SET cs.tempat_lahir = COALESCE(cs.tempat_lahir, identitas.tempat_lahir),
    cs.tanggal_lahir = COALESCE(cs.tanggal_lahir, identitas.tanggal_lahir)
WHERE cs.tempat_lahir IS NULL OR cs.tanggal_lahir IS NULL;

ALTER TABLE calon_santri
    ADD CONSTRAINT fk_calon_santri_periode
        FOREIGN KEY (periode_id) REFERENCES periode_pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

SELECT id, nisn, nama_lengkap, jenjang, periode_id, tempat_lahir, tanggal_lahir
FROM calon_santri
WHERE periode_id IS NULL OR tempat_lahir IS NULL OR tanggal_lahir IS NULL;

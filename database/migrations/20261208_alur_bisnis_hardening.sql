-- Hardening alur PSB: identitas akun awal, relasi wali, dan field lahir.
-- Jalankan satu kali pada database PSB setelah backup. Target MySQL/MariaDB.

ALTER TABLE calon_santri
    ADD COLUMN tempat_lahir VARCHAR(150) DEFAULT NULL AFTER jenjang,
    ADD COLUMN tanggal_lahir DATE DEFAULT NULL AFTER tempat_lahir;

-- Pada database old_psb, pendaftaran.periode_id dan
-- periode_pendaftaran.id bertipe BIGINT(20) UNSIGNED.
ALTER TABLE calon_santri
    ADD COLUMN periode_id BIGINT(20) UNSIGNED DEFAULT NULL AFTER tanggal_lahir,
    ADD KEY idx_calon_santri_periode (periode_id);

ALTER TABLE data_orang_tua
    ADD COLUMN hubungan_wali VARCHAR(100) DEFAULT NULL AFTER nama_wali;

-- Data provinsi lahir santri tidak lagi ditanyakan; kabupaten/kota tetap dipakai.
ALTER TABLE biodata_santri
    DROP COLUMN provinsi_lahir;

-- Isi periode akun lama hanya bila riwayat pendaftarannya menunjuk satu periode.
UPDATE calon_santri cs
JOIN (
    SELECT calon_santri_id, MIN(periode_id) AS periode_id
    FROM pendaftaran
    GROUP BY calon_santri_id
    HAVING COUNT(DISTINCT periode_id) = 1
) riwayat ON riwayat.calon_santri_id = cs.id
SET cs.periode_id = riwayat.periode_id
WHERE cs.periode_id IS NULL;

-- Pulihkan identitas tempat/tanggal lahir dari biodata pendaftaran yang sudah ada.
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

-- Constraint periode bersifat nullable agar akun lama yang ambigu tetap dapat
-- dipulihkan manual dan login menolak pemilihan akun yang tidak pasti.
ALTER TABLE calon_santri
    ADD CONSTRAINT fk_calon_santri_periode
        FOREIGN KEY (periode_id) REFERENCES periode_pendaftaran (id)
        ON UPDATE RESTRICT ON DELETE RESTRICT;

-- Catatan penting: periksa calon_santri yang masih memiliki periode_id NULL
-- dan tempat_lahir/tanggal_lahir NULL sebelum membuka pendaftaran di hosting.
SELECT id, nisn, nama_lengkap, jenjang, periode_id, tempat_lahir, tanggal_lahir
FROM calon_santri
WHERE periode_id IS NULL OR tempat_lahir IS NULL OR tanggal_lahir IS NULL;

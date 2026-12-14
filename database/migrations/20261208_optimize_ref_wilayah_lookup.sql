-- Run once on the PSB database.
-- Speeds up the active kabupaten/kota list filtered by level and sorted by name.
ALTER TABLE `ref_wilayah`
    ADD INDEX `idx_ref_wilayah_level_active_name` (`level`, `is_active`, `name`);

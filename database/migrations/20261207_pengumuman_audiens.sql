-- Separate public announcements from announcements for registered applicants.
-- Existing rows become public by default, preserving their current visibility.
ALTER TABLE pengumuman_psb
    ADD COLUMN audiens ENUM('publik', 'pendaftar') NOT NULL DEFAULT 'publik'
    AFTER status;

-- Remove the retired announcement modal on the login page.
ALTER TABLE pengumuman_psb
    DROP COLUMN tampilkan_modal_login;

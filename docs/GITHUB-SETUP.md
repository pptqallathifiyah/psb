# Menyiapkan clone PSB

File konfigurasi lokal dan file unggahan tidak disimpan di Git karena dapat berisi kredensial dan data pribadi. Setelah clone, salin template berikut lalu isi nilainya untuk lingkungan yang digunakan:

```powershell
Copy-Item application/config/config.example.php application/config/config.php
Copy-Item application/config/database.example.php application/config/database.php
Copy-Item application/config/email.example.php application/config/email.php
Copy-Item application/config/gemini.example.php application/config/gemini.php
```

Atur URL dasar, encryption key unik, database, SMTP, dan API key Gemini secara lokal atau melalui pengelola rahasia server. Jangan commit file hasil salinan tersebut.

Folder `uploads/` sengaja dikecualikan seluruhnya. Pastikan direktori dan aturan `.htaccess` dibuat kembali pada lingkungan deploy, kemudian siapkan data referensi dan database sesuai urutan script migrasi yang telah diverifikasi.

Untuk menjalankan proyek, pasang dependensi Composer dan npm sesuai lock file. Build aset Tailwind mengikuti proses rilis proyek.

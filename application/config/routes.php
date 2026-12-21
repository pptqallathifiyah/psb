<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller']                = 'landing';
$route['404_override']                      = 'notfound';
$route['translate_uri_dashes']              = FALSE;

$route['robots.txt'] = 'agent_discovery/robots';
$route['sitemap.xml'] = 'agent_discovery/sitemap';
$route['llms.txt'] = 'agent_discovery/llms';
$route['mcp'] = 'agent_discovery/mcp';
$route['.well-known/mcp/server-card.json'] = 'agent_discovery/server_card';

$route['ai-chat/start']['POST'] = 'ai_chat/start';
$route['ai-chat/send']['POST']  = 'ai_chat/send';
$route['api/internal/accepted-students']['GET'] = 'Api/Integrasi/accepted_students';
$route['admin/integrasi-api'] = 'admin/integrasi_api/index';
$route['admin/integrasi-api/panduan'] = 'admin/integrasi_api/guide';
$route['admin/integrasi-api/referensi/simpan'] = 'admin/integrasi_api/save_reference_connection';
$route['admin/integrasi-api/referensi/sinkronkan'] = 'admin/integrasi_api/sync_references';
$route['admin/integrasi-api/credential/generate']['POST'] = 'admin/integrasi_api/generate';
$route['admin/integrasi-api/credential/revoke']['POST'] = 'admin/integrasi_api/revoke';

$route['admin/ai-chat'] = 'admin/ai_chat/index';
$route['admin/ai-chat/knowledge'] = 'admin/ai_chat/knowledge';
$route['admin/ai-chat/knowledge/tambah'] = 'admin/ai_chat/knowledge_form';
$route['admin/ai-chat/knowledge/edit/(:num)'] = 'admin/ai_chat/knowledge_form/$1';
$route['admin/ai-chat/knowledge/simpan'] = 'admin/ai_chat/knowledge_save';
$route['admin/ai-chat/knowledge/hapus/(:num)'] = 'admin/ai_chat/knowledge_delete/$1';
$route['admin/ai-chat/categories'] = 'admin/ai_chat/categories';
$route['admin/ai-chat/categories/simpan'] = 'admin/ai_chat/category_save';
$route['admin/ai-chat/categories/hapus/(:num)'] = 'admin/ai_chat/category_delete/$1';
$route['admin/ai-chat/conversations'] = 'admin/ai_chat/conversations';
$route['admin/ai-chat/conversations/detail/(:num)'] = 'admin/ai_chat/conversation/$1';
$route['admin/ai-chat/conversations/hapus/(:num)'] = 'admin/ai_chat/conversation_delete/$1';
$route['admin/ai-chat/feedback'] = 'admin/ai_chat/feedback';
$route['admin/ai-chat/usage'] = 'admin/ai_chat/usage';
$route['admin/ai-chat/settings'] = 'admin/ai_chat/settings';
$route['admin/ai-chat/settings/simpan'] = 'admin/ai_chat/settings_save';

$route['pengumuman/lampiran/(:num)'] = 'pengumuman_file/publik/$1';
$route['wilayah/kabupaten-kota'] = 'wilayah/kabupaten_kota';
$route['beranda'] = 'landing/index';
$route['tentang'] = 'landing/tentang';
$route['kebijakan-privasi'] = 'landing/kebijakan_privasi';
$route['syarat-ketentuan'] = 'landing/syarat_ketentuan';
$route['cek-status'] = 'landing/cek_status';
$route['alur'] = 'landing/alur';
$route['persyaratan'] = 'landing/persyaratan';
$route['jadwal'] = 'landing/jadwal';
$route['pengumuman'] = 'landing/daftar_pengumuman';
$route['blog'] = 'landing/daftar_blog';
$route['kontak'] = 'landing/kontak';
$route['pengumuman/(:any)'] = 'landing/pengumuman/$1';

$route['blog/kategori/(:any)'] = 'landing/kategori/$1';
$route['blog/(:any)/(:any)'] = 'landing/blog/$1/$2';
$route['blog/(:any)'] = 'landing/blog_lama/$1';

$route['login'] = 'auth/login';
$route['administrator'] = 'auth/login';
$route['login/proses'] = 'auth/login_process';
$route['register'] = 'auth/register';
$route['register/proses'] = 'auth/register_process';
$route['logout'] = 'auth/logout';

$route['admin/data-pendaftar'] = 'admin/data_pendaftar/index';

$route['admin/kelola-pendaftar'] = 'admin/kelola_pendaftar/index';
$route['admin/formulir-offline'] = 'admin/formulir_offline/index';
$route['admin/kelola-pendaftar/detail/(:num)'] = 'admin/kelola_pendaftar/detail/$1';
$route['admin/kelola-pendaftar/edit/(:num)'] = 'admin/kelola_pendaftar/edit/$1';
$route['admin/kelola-pendaftar/reset-password/(:num)'] = 'admin/kelola_pendaftar/reset_password/$1';
$route['admin/kelola-pendaftar/ekspor-excel'] = 'admin/kelola_pendaftar/ekspor_excel';
$route['admin/kelola-pendaftar/formulir-pdf/(:num)'] = 'admin/kelola_pendaftar/formulir_pdf/$1';

$route['admin/seleksi/verifikasi'] = 'admin/seleksi/verifikasi/index';
$route['admin/seleksi/verifikasi/detail/(:num)'] = 'admin/seleksi/verifikasi/detail/$1';
$route['admin/seleksi/verifikasi/berkas/(:num)'] = 'admin/seleksi/verifikasi/berkas/$1';
$route['admin/seleksi/administrasi'] = 'admin/seleksi_administrasi/index';
$route['admin/seleksi/administrasi/detail/(:num)'] = 'admin/seleksi_administrasi/detail/$1';
$route['admin/seleksi/administrasi/berkas/(:num)'] = 'admin/seleksi_administrasi/lihat_file/$1';

$route['admin/seleksi/tes'] = 'admin/seleksi/tes/index';
$route['admin/seleksi/tes/sinkronkan'] = 'admin/seleksi/tes/sinkronkan';
$route['admin/seleksi/tes/simpan/(:num)'] = 'admin/seleksi/tes/simpan/$1';
$route['admin/seleksi/tes/reset-akses/(:num)'] = 'admin/seleksi/tes/reset_akses/$1';
$route['admin/seleksi/tes/pengajuan-reset'] = 'admin/seleksi/tes/pengajuan_reset';
$route['admin/seleksi/tes/proses-pengajuan-reset/(:num)'] = 'admin/seleksi/tes/proses_pengajuan_reset/$1';

$route['admin/seleksi/daftar-ulang'] = 'admin/seleksi/daftar_ulang/index';
$route['admin/seleksi/daftar-ulang/sinkronkan'] = 'admin/seleksi/daftar_ulang/sinkronkan';
$route['admin/seleksi/daftar-ulang/detail/(:num)'] = 'admin/seleksi/daftar_ulang/detail/$1';
$route['admin/seleksi/daftar-ulang/pembayaran/(:num)'] = 'admin/seleksi/daftar_ulang/simpan_pembayaran/$1';

$route['admin/setelan/website'] = 'admin/setelan_website/index';

$route['admin/setelan/periode'] = 'admin/setelan_periode/index';
$route['admin/setelan/periode/simpan'] = 'admin/setelan_periode/simpan';
$route['admin/setelan/periode/hapus/(:num)'] = 'admin/setelan_periode/hapus/$1';
$route['admin/setelan/periode/tambah']      = 'admin/Setelan_periode/tambah';
$route['admin/setelan/periode/edit/(:num)'] = 'admin/Setelan_periode/edit/$1';

$route['admin/log-aktivitas'] = 'admin/log_aktivitas/index';
$route['admin/email-keluar'] = 'admin/email_keluar/index';
$route['admin/email-keluar/detail/(:num)'] = 'admin/email_keluar/detail/$1';
$route['admin/email-keluar/kirim-ulang/(:num)'] = 'admin/email_keluar/kirim_ulang/$1';
$route['admin/log-aktivitas/detail/(:num)'] = 'admin/log_aktivitas/detail/$1';
$route['admin/log-aktivitas/hapus-rentang'] = 'admin/log_aktivitas/hapus_rentang';
$route['admin/pengumuman/lampiran/(:num)'] = 'pengumuman_file/admin/$1';

$route['admin/konten/sosial-media'] = 'admin/konten_sosial_media/index';
$route['admin/konten/sosial-media/simpan'] = 'admin/konten_sosial_media/simpan';
$route['admin/konten/sosial-media/status/(:num)'] = 'admin/konten_sosial_media/ubah_status/$1';
$route['admin/konten/sosial-media/hapus/(:num)'] = 'admin/konten_sosial_media/hapus/$1';
$route['admin/konten/sosial-media/tambah']      = 'admin/Konten_sosial_media/tambah';
$route['admin/konten/sosial-media/edit/(:num)'] = 'admin/Konten_sosial_media/edit/$1';

$route['admin/konten/tautan'] = 'admin/konten_tautan/index';
$route['admin/konten/tautan/simpan'] = 'admin/konten_tautan/simpan';
$route['admin/konten/tautan/status/(:num)'] = 'admin/konten_tautan/ubah_status/$1';
$route['admin/konten/tautan/hapus/(:num)'] = 'admin/konten_tautan/hapus/$1';
$route['admin/konten/tautan/tambah']      = 'admin/Konten_tautan/tambah';
$route['admin/konten/tautan/edit/(:num)'] = 'admin/Konten_tautan/edit/$1';

$route['admin/blog/kategori'] = 'admin/blog_kategori/index';
$route['admin/blog/kategori/simpan'] = 'admin/blog_kategori/simpan';
$route['admin/blog/kategori/hapus/(:num)'] = 'admin/blog_kategori/hapus/$1';

$route['admin/blog/tag'] = 'admin/blog_tag/index';
$route['admin/blog/tag/simpan'] = 'admin/blog_tag/simpan';
$route['admin/blog/tag/hapus/(:num)'] = 'admin/blog_tag/hapus/$1';

$route['admin/blog/tulisan'] = 'admin/blog_tulisan/index';
$route['admin/blog/tulisan/tambah'] = 'admin/blog_tulisan/tambah';
$route['admin/blog/tulisan/simpan'] = 'admin/blog_tulisan/simpan';
$route['admin/blog/tulisan/upload-gambar'] = 'admin/blog_tulisan/upload_gambar';
$route['admin/blog/tulisan/edit/(:num)'] = 'admin/blog_tulisan/edit/$1';
$route['admin/blog/tulisan/hapus/(:num)'] = 'admin/blog_tulisan/hapus/$1';

$route['admin/profil'] = 'admin/profil/index';
$route['admin/profil/simpan'] = 'admin/profil/simpan';
$route['admin/profil/ganti-password'] = 'admin/profil/ganti_password';
$route['admin/profil/simpan-password'] = 'admin/profil/simpan_password';

$route['admin/wilayah/(:any)'] = 'admin/wilayah/index/$1';
$route['admin/wilayah/(:any)/(:any)'] = 'admin/wilayah/index/$1/$2';

$route['admin/referensi-sekolah'] = 'admin/referensi_sekolah/index';
$route['admin/referensi-sekolah/sinkronisasi/mulai'] = 'admin/referensi_sekolah/mulai';
$route['admin/referensi-sekolah/sinkronisasi/lanjut'] = 'admin/referensi_sekolah/lanjut';

$route['santri/pendaftaran'] = 'santri/pendaftaran/index';
$route['santri/pendaftaran/mulai'] = 'santri/pendaftaran/mulai';
$route['santri/pendaftaran/simpan/(:any)'] = 'santri/pendaftaran/simpan/$1';
$route['santri/pendaftaran/unggah-berkas'] = 'santri/pendaftaran/unggah_berkas';
$route['santri/pendaftaran/hapus-berkas/(:num)'] = 'santri/pendaftaran/hapus_berkas/$1';
$route['santri/pendaftaran/kirim'] = 'santri/pendaftaran/kirim';

$route['santri/seleksi-tes'] = 'santri/seleksi_tes/index';

$route['santri/tes/buka/(:num)'] = 'santri/tes/buka/$1';
$route['santri/tes/selesai/(:num)'] = 'santri/tes/selesai/$1';
$route['santri/tes/ajukan-reset/(:num)'] = 'santri/tes/ajukan_reset/$1';

$route['santri/pengumuman'] = 'santri/pengumuman/index';
$route['santri/pengumuman/lampiran/(:num)'] = 'pengumuman_file/pendaftar/$1';
$route['santri/pengumuman/(:any)'] = 'santri/pengumuman/detail/$1';

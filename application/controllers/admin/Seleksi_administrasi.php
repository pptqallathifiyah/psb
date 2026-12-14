<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Seleksi_administrasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in') || !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            redirect('admin/login');
            return;
        }
        $this->load->model('admin/Seleksi_administrasi_model', 'seleksi_model');
    }

    private function filters()
    {
        $f = [
            'tahun_ajaran' => $this->input->get('tahun_ajaran', true),
            'gelombang'    => $this->input->get('gelombang', true),
            'jenjang'      => $this->input->get('jenjang', true),
            'hasil'        => $this->input->get('hasil', true),
            'q'            => $this->input->get('q', true),
        ];
        foreach ($f as $k => $v) {
            $f[$k] = trim((string) ($v ?? ''));
        }
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['hasil'], ['', 'menunggu', 'lolos', 'tidak_lolos'], true)) $f['hasil'] = '';
        if ($f['gelombang'] !== '' && !ctype_digit($f['gelombang'])) $f['gelombang'] = '';
        return $f;
    }

    public function index()
    {
        $filterState = $this->remember_admin_filters('seleksi_administrasi', [
            'tahun_ajaran' => '', 'gelombang' => '', 'jenjang' => '', 'hasil' => '', 'q' => '',
        ], '10');
        $f = $filterState['filters'];
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['hasil'], ['', 'menunggu', 'lolos', 'tidak_lolos'], true)) $f['hasil'] = '';
        if ($f['gelombang'] !== '' && !ctype_digit($f['gelombang'])) $f['gelombang'] = '';

        // Pilihan jumlah data per halaman
        $allowedPerPage = ['10', '25', '50', '100', 'all'];
        $perPage = $filterState['per_page'];

        // Hitung total data berdasarkan filter
        $total = $this->seleksi_model->count_filtered($f);

        // Halaman aktif
        $currentPage = max(1, (int) $this->input->get('page'));

        // Bangun pagination bersama
        $pagination = build_pagination(
            $total,
            $perPage,
            $currentPage,
            site_url('admin/seleksi/administrasi'),
            $f
        );

        // Ambil data sesuai pagination
        $rows = $this->seleksi_model->get_filtered(
            $f,
            $pagination['limit'],
            $pagination['offset']
        );

        $data = [
            'settings'    => $this->settings,
            'title'       => 'Seleksi Administrasi',
            'active_menu' => 'seleksi-administrasi',
            'filters'     => $f,
            'options'     => $this->seleksi_model->filter_options(),
            'rows'        => $rows,

            // Pagination
            'pagination'  => $pagination,
            'total'       => $pagination['total'],
            'per_page'    => $pagination['per_page'],
            'offset'      => $pagination['offset'],
            'dari'        => $pagination['from'],
            'sampai'      => $pagination['to'],
            'page'        => $pagination['page'],
            'total_pages' => $pagination['total_pages'],
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/administrasi/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function detail($id = 0)
    {
        $id = (int) $id;

        if ($id <= 0) {
            redirect('admin/seleksi/administrasi');
            return;
        }

        $item = $this->seleksi_model->get_detail($id);

        if (!$item) {
            show_404();
            return;
        }

        if ($this->input->method(true) === 'POST') {
            $action = $this->input->post('action', true);

            if ($action === 'berkas') {
                $berkas_id = (int) $this->input->post('berkas_id');
                $status    = $this->input->post('status_verifikasi', true);
                $catatan   = trim((string) $this->input->post('catatan_verifikasi', true));

                $dataBerkasSebelum = null;

                foreach ($this->seleksi_model->get_documents($id) as $dokumen) {
                    if ((int) $dokumen['id'] === $berkas_id) {
                        $dataBerkasSebelum = $dokumen;
                        break;
                    }
                }

                if (!in_array($status, ['menunggu', 'valid', 'tidak_valid'], true)) {
                    $this->session->set_flashdata('error', 'Status verifikasi berkas tidak valid.');
                } else {
                    $admin_id = (int) $this->session->userdata('user_id');

                    $ok = $this->seleksi_model->verify_document(
                        $id,
                        $berkas_id,
                        $status,
                        $catatan,
                        $admin_id
                    );

                    if ($ok && $dataBerkasSebelum) {
                        $dataBerkasSesudah = null;

                        foreach ($this->seleksi_model->get_documents($id) as $dokumen) {
                            if ((int) $dokumen['id'] === $berkas_id) {
                                $dataBerkasSesudah = $dokumen;
                                break;
                            }
                        }

                        audit_log(
                            'VERIFY',
                            'Admin memperbarui verifikasi berkas ' .
                                ($dataBerkasSebelum['nama_berkas'] ?? 'pendaftaran') .
                                ' milik ' . ($item['nama_lengkap'] ?? '') . '.',
                            'berkas_pendaftaran',
                            $berkas_id,
                            [
                                'status_verifikasi' => $dataBerkasSebelum['status_verifikasi'] ?? null,
                                'catatan_verifikasi' => $dataBerkasSebelum['catatan_verifikasi'] ?? null
                            ],
                            [
                                'status_verifikasi' => $dataBerkasSesudah['status_verifikasi'] ?? $status,
                                'catatan_verifikasi' => $dataBerkasSesudah['catatan_verifikasi'] ?? ($catatan !== '' ? $catatan : null),
                                'pendaftaran_id' => $id
                            ]
                        );

                        $this->load->helper('psb_email');
                        $emailQueue = psb_proses_antrean_email(10);
                        if (!empty($emailQueue['gagal'])) {
                            $this->session->set_flashdata('email_warning', 'Notifikasi tersimpan, tetapi ada email perbaikan berkas yang perlu dicoba ulang.');
                        }
                    }

                    $this->session->set_flashdata(
                        $ok ? 'success' : 'error',
                        $ok ? 'Status berkas berhasil diperbarui.' : 'Gagal memperbarui berkas.'
                    );
                }
                redirect('admin/seleksi/administrasi/detail/' . $id);
                return;
            }

            
            if ($action === 'keputusan') {
                $hasil  = $this->input->post('hasil_administrasi', true);
                $alasan = trim((string) $this->input->post('alasan', true));

                if (!in_array($hasil, ['lolos', 'tidak_lolos'], true)) {
                    $this->session->set_flashdata(
                        'error',
                        'Keputusan administrasi tidak valid.'
                    );

                } elseif ($hasil === 'tidak_lolos' && $alasan === '') {
                    $this->session->set_flashdata(
                        'error',
                        'Alasan tidak lolos wajib diisi.'
                    );

                } else {
                    $admin_id = (int) $this->session->userdata('user_id');

                    $ok = $this->seleksi_model->decide(
                        $id,
                        $hasil,
                        $alasan,
                        $admin_id
                    );

                    if ($ok) {
                        // Ambil data terbaru setelah keputusan berhasil disimpan.
                        $itemSesudah = $this->seleksi_model->get_detail($id);

                        // Catat aktivitas admin.
                        audit_log(
                            'DECISION',
                            'Admin menetapkan keputusan seleksi administrasi ' .
                                strtoupper($hasil) . ' untuk ' .
                                ($item['nama_lengkap'] ?? '') . '.',
                            'pendaftaran',
                            $id,
                            [
                                'hasil_administrasi' =>
                                    $item['hasil_administrasi'] ?? null
                            ],
                            [
                                'hasil_administrasi' =>
                                    $itemSesudah['hasil_administrasi'] ?? $hasil,
                                'status_akhir' =>
                                    $itemSesudah['status_akhir'] ?? null,
                                'alasan_tidak_lolos' =>
                                    $hasil === 'tidak_lolos' ? $alasan : null
                            ]
                        );

                        // Proses pengiriman email setelah transaksi berhasil commit.
                        $this->load->helper('psb_email');

                        $email = psb_proses_antrean_email(10);

                        $pesan = 'Keputusan seleksi administrasi berhasil disimpan.';

                        if ($email['terkirim'] > 0) {
                            $pesan .= ' Notifikasi email berhasil dikirim kepada pendaftar.';
                        } elseif ($email['gagal'] > 0) {
                            $pesan .= ' Namun, pengiriman email mengalami kendala. Silakan periksa status antrean email.';
                        } else {
                            $pesan .= ' Notifikasi email belum terkirim dan akan diproses kembali.';
                        }

                        $this->session->set_flashdata('success', $pesan);

                    } else {
                        $this->session->set_flashdata(
                            'error',
                            $this->seleksi_model->last_error()
                        );
                    }
                }

                redirect('admin/seleksi/administrasi/detail/' . $id);
                return;
            }

            show_error('Aksi tidak dikenali.', 400);
            return;
        }

        $data = [
            'settings'    => $this->settings,
            'title'       => 'Pemeriksaan Administrasi',
            'active_menu' => 'seleksi-administrasi',
            'item'        => $item,
            'documents'   => $this->seleksi_model->get_documents($id),
            'history'     => $this->seleksi_model->get_history($id),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/administrasi/detail', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function lihat_file($id = 0)
    {
        // 1. Validasi autentikasi dan role admin.
        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)
        ) {
            redirect('admin/login');
            return;
        }

        $id = (int) $id;

        if ($id <= 0) {
            show_404();
            return;
        }

        // 2. Ambil data berkas berdasarkan ID.
        // Method get_document_by_id() perlu ada di model.
        $berkas = $this->seleksi_model->get_document_by_id($id);

        if (!$berkas) {
            show_404();
            return;
        }

        // 3. Validasi path file dari database.
        $pathTersimpan = $berkas['path_file'] ?? '';

        if (!is_string($pathTersimpan) || trim($pathTersimpan) === '') {
            show_404();
            return;
        }

        // Path pada database diharapkan relatif terhadap root project,
        // misalnya uploads/berkas/namafile.pdf.
        $pathRelatif = str_replace('\\', '/', $pathTersimpan);

        if (
            strpos($pathRelatif, '/') === 0 ||
            preg_match('/^[a-zA-Z]:/', $pathRelatif) ||
            preg_match('#(^|/)\.\.?(/|$)#', $pathRelatif) ||
            strpos($pathRelatif, 'uploads/') !== 0
        ) {
            show_error('Path berkas tidak valid.', 400);
            return;
        }

        $rootUploads = realpath(FCPATH . 'uploads');

        if ($rootUploads === false) {
            show_404();
            return;
        }

        $file = realpath(FCPATH . $pathRelatif);

        // 4. Pastikan file benar-benar berada di dalam uploads.
        $prefix = rtrim($rootUploads, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (
            $file === false ||
            strpos($file, $prefix) !== 0 ||
            !is_file($file) ||
            !is_readable($file)
        ) {
            show_404();
            return;
        }

        
        // 5. Deteksi MIME type berdasarkan isi file sebenarnya.
        if (!function_exists('finfo_open')) {
            show_error('Ekstensi PHP Fileinfo belum tersedia.', 500);
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo === false) {
            show_error('Tidak dapat mendeteksi format berkas.', 500);
            return;
        }

        $mimeAktual = finfo_file($finfo, $file);
        finfo_close($finfo);

        // Format yang diizinkan.
        $mimeDiizinkan = [
            'application/pdf' => 'pdf',
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
        ];

        if (!isset($mimeDiizinkan[$mimeAktual])) {
            show_error('Format berkas tidak didukung.', 415);
            return;
        }

        $ekstensi = $mimeDiizinkan[$mimeAktual];

        // Pastikan nama file aman untuk header HTTP.
        $namaFile = basename(
            str_replace('\\', '/', $berkas['nama_file_asli'] ?? 'dokumen.' . $ekstensi)
        );

        $namaFile = preg_replace('/[\r\n"]/', '_', $namaFile);

        // 6. Tampilkan file secara inline tanpa cache publik.

        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Cache-Control: private, no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');
        header('Content-Type: ' . $mimeAktual);
        header('Content-Disposition: inline; filename="' . $namaFile . '"');
        header('Content-Length: ' . filesize($file));

        readfile($file);
        exit;
    }
}

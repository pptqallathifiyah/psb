<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Verifikasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Sesuaikan nama key session ini jika autentikasi proyek
        // menggunakan struktur session yang berbeda.
        $is_logged_in = $this->session->userdata('is_logged_in');
        $role = $this->session->userdata('role');

        if (!$is_logged_in || !in_array($role, ['admin', 'superadmin'], true)) {
            redirect('login');
            exit;
        }

        $this->load->model('admin/Verifikasi_model', 'verifikasi');
    }

    /**
     * Daftar formulir yang menunggu konfirmasi atau sudah diterima admin.
     */
    public function index()
    {
        $filterState = $this->remember_admin_filters('seleksi_verifikasi', [
            'tahun_ajaran' => '', 'gelombang' => '', 'jenjang' => '', 'status' => '', 'q' => '',
        ]);
        $filters = $filterState['filters'];

        if (!in_array($filters['jenjang'], ['', 'MTs', 'SMA'], true)) {
            $filters['jenjang'] = '';
        }

        if ($filters['gelombang'] !== '' && !ctype_digit($filters['gelombang'])) {
            $filters['gelombang'] = '';
        }

        if (!in_array($filters['status'], ['', 'terkirim', 'diverifikasi'], true)) {
            $filters['status'] = '';
        }

        $data = [
            'settings'      => $this->settings,
            'title'         => 'Verifikasi Penerimaan Formulir',
            'active_menu'   => 'seleksi-verifikasi',
            'filters'       => $filters,
            'rows'          => $this->verifikasi->get_filtered($filters, 100, 0),
            'flash_success' => $this->session->flashdata('success'),
            'flash_error'   => $this->session->flashdata('error'),
            'csrf_name'     => $this->security->get_csrf_token_name(),
            'csrf_hash'     => $this->security->get_csrf_hash(),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/verifikasi/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /**
     * Detail formulir untuk memastikan data pendaftaran yang diterima.
     */
    public function detail($id = 0)
    {
        $id   = (int) $id;
        $item = $this->verifikasi->get_detail($id);

        if (!$item) {
            show_404();
            return;
        }

        $data = [
            'settings'      => $this->settings,
            'title'         => 'Detail Penerimaan Formulir',
            'active_menu'   => 'seleksi-verifikasi',
            'item'          => $item,
            'csrf_name'     => $this->security->get_csrf_token_name(),
            'csrf_hash'     => $this->security->get_csrf_hash(),
            'flash_success' => $this->session->flashdata('success'),
            'flash_error'   => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/verifikasi/detail', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /**
     * Konfirmasi bahwa formulir sudah diterima admin.
     * Tidak melakukan seleksi administrasi atau verifikasi berkas.
     */
    public function konfirmasi($id = 0)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $id       = (int) $id;
        $admin_id = (int) $this->session->userdata('user_id');

        // Ambil data sebelum perubahan untuk kebutuhan audit.
        $dataSebelum = $this->verifikasi->get_detail($id);

        $result = $this->verifikasi->konfirmasi_penerimaan($id, $admin_id);

        if ($result['success']) {
            $this->load->helper('psb_email');
            psb_proses_antrean_email(10);
        }

        // Audit hanya dilakukan jika transaksi konfirmasi berhasil.
        if ($result['success'] && $dataSebelum) {
            audit_log(
                'VERIFY',
                'Admin mengonfirmasi penerimaan formulir pendaftaran atas nama ' .
                    ($dataSebelum['nama_lengkap'] ?? '') .
                    ' dengan nomor pendaftaran ' .
                    ($dataSebelum['no_pendaftaran'] ?? '') . '.',
                'pendaftaran',
                $id,
                [
                    'status_pendaftaran' => $dataSebelum['status_pendaftaran'] ?? null,
                    'tanggal_verifikasi_mulai' => $dataSebelum['tanggal_verifikasi_mulai'] ?? null
                ],
                [
                    'status_pendaftaran' => 'diverifikasi',
                    'tanggal_verifikasi_mulai' => date('Y-m-d H:i:s'),
                    'diperbarui_oleh' => $admin_id
                ]
            );
        }

        $this->session->set_flashdata(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );

        redirect('admin/seleksi/verifikasi/detail/' . $id);
    }
}

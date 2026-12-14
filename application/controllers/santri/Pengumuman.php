<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Pastikan pengguna sudah login sebagai calon santri.
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        if ($this->session->userdata('role') !== 'calon_santri') {
            redirect('auth/login');
        }

        $this->load->model('santri/Dashboard_model', 'dashboard_santri');
        $this->load->model('santri/Pengumuman_model', 'pengumuman_santri');
    }

    public function index()
    {
        // Validasi akun calon santri.
        $user = $this->dashboard_santri->get_user_aktif(
            $this->session->userdata('user_id')
        );

        if (!$user) {
            $this->session->sess_destroy();
            redirect('auth/login');
        }

        $data['user'] = $user;
        $data['judul_halaman'] = 'Pengumuman';
        $data['daftarPengumuman'] = $this->pengumuman_santri->get_semua();

        // Layout Santri.
        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/pengumuman/index', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }

    public function detail($slug = null)
    {
        if (empty($slug)) {
            show_404();
        }

        $user = $this->dashboard_santri->get_user_aktif(
            $this->session->userdata('user_id')
        );

        if (!$user) {
            $this->session->sess_destroy();
            redirect('auth/login');
        }

        $pengumuman = $this->pengumuman_santri->get_by_slug($slug);

        if (!$pengumuman) {
            show_404();
        }

        $data['user'] = $user;
        $data['judul_halaman'] = 'Pengumuman';
        $data['pengumuman'] = $pengumuman;

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/pengumuman/detail', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }
}

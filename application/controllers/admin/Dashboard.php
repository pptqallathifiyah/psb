<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    private $filter_session = 'dashboard_filter';

    public function __construct()
    {
        parent::__construct();

        $this->load->model('admin/Dashboard_model');

        $this->_require_admin();
    }

    public function index()
    {
        // Ambil pilihan filter dari session.
        $filter = $this->session->userdata($this->filter_session);

        if (!is_array($filter)) {
            $filter = [
                'tahun_ajaran' => '',
                'gelombang'    => '',
            ];
        }

        // Reset filter jika diminta.
        if ($this->input->get('reset', TRUE) === '1') {
            $filter = [
                'tahun_ajaran' => '',
                'gelombang'    => '',
            ];

            $this->session->unset_userdata($this->filter_session);
            redirect('admin/dashboard');
            return;
        }

        // Perbarui filter jika form dikirim.
        if (
            $this->input->get('tahun_ajaran', TRUE) !== NULL ||
            $this->input->get('gelombang', TRUE) !== NULL
        ) {
            $filter = [
                'tahun_ajaran' => trim((string) $this->input->get('tahun_ajaran', TRUE)),
                'gelombang'    => trim((string) $this->input->get('gelombang', TRUE)),
            ];
        }

        // Ambil pilihan filter yang tersedia di database.
        $filter_options = $this->Dashboard_model->get_filter_options();

        // Validasi tahun ajaran.
        if (
            $filter['tahun_ajaran'] !== '' &&
            !in_array($filter['tahun_ajaran'], $filter_options['tahun_ajaran'], TRUE)
        ) {
            $filter['tahun_ajaran'] = '';
        }

        // Validasi gelombang.
        if (
            $filter['gelombang'] !== '' &&
            !in_array($filter['gelombang'], $filter_options['gelombang'], TRUE)
        ) {
            $filter['gelombang'] = '';
        }

        // Simpan filter ke session.
        $this->session->set_userdata($this->filter_session, $filter);

        // Ambil data dashboard berdasarkan filter.
        $data = [
            'title'           => 'Dashboard',
            'page_title'      => 'Dashboard',
            'admin_name'      => $this->session->userdata('nama_lengkap')
                ?: $this->session->userdata('username')
                ?: 'Administrator',
            'admin_role'      => $this->session->userdata('role') ?: 'admin',
            'dashboard'       => $this->Dashboard_model->get_dashboard_data($filter),
            'filter'          => $filter,
            'filter_options'  => $filter_options,
            'active_menu'     => 'dashboard',
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/dashboard/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    private function _require_admin()
    {
        $loggedIn = (bool) $this->session->userdata('is_logged_in');
        $role = (string) $this->session->userdata('role');

        if (!$loggedIn || !in_array($role, ['admin', 'superadmin'], TRUE)) {
            $this->session->set_flashdata(
                'auth_error',
                'Silakan masuk menggunakan akun administrator.'
            );

            redirect('login');
            exit;
        }
    }
}
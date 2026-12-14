<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_aktivitas extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->model('admin/Log_aktivitas_model', 'log_aktivitas');

        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array(
                $this->session->userdata('role'),
                ['admin', 'superadmin'],
                true
            )
        ) {
            redirect('login');
            exit;
        }
    }

    /**
     * Halaman daftar log aktivitas.
     */
    
    public function index()
    {
        // Ambil filter dari query string.
        $filterState = $this->remember_admin_filters('log_aktivitas', [
            'q' => '', 'aksi' => '', 'tanggal_mulai' => '', 'tanggal_selesai' => '',
        ], '10');
        $filters = $filterState['filters'];

        // Validasi format dan keabsahan tanggal.
        foreach (['tanggal_mulai', 'tanggal_selesai'] as $field) {
            if ($filters[$field] !== '') {
                $tanggal = $filters[$field];

                if (
                    !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal) ||
                    !checkdate(
                        (int) substr($tanggal, 5, 2),
                        (int) substr($tanggal, 8, 2),
                        (int) substr($tanggal, 0, 4)
                    )
                ) {
                    $filters[$field] = '';
                }
            }
        }

        // Jika tanggal mulai lebih besar dari tanggal selesai,
        // abaikan kedua filter tanggal.
        if (
            $filters['tanggal_mulai'] !== '' &&
            $filters['tanggal_selesai'] !== '' &&
            $filters['tanggal_mulai'] > $filters['tanggal_selesai']
        ) {
            $filters['tanggal_mulai'] = '';
            $filters['tanggal_selesai'] = '';
        }

        // Pilihan jumlah data per halaman.
        $allowedPerPage = ['10', '25', '50', '100', 'all'];

        $perPage = $filterState['per_page'];

        // Hitung total data sesuai filter.
        $totalRows = $this->log_aktivitas->count_filtered($filters);

        // Halaman aktif.
        $currentPage = max(1, (int) $this->input->get('page'));

        // Bangun pagination bersama.
        $pagination = build_pagination(
            $totalRows,
            $perPage,
            $currentPage,
            site_url('admin/log-aktivitas'),
            $filters
        );

        // Ambil data log sesuai halaman.
        $rows = $this->log_aktivitas->get_all(
            $filters,
            $pagination['limit'],
            $pagination['offset']
        );

        // Ambil label entitas untuk setiap log aktivitas.
        foreach ($rows as $row) {
            $row->label = $this->log_aktivitas->get_label($row);
        }

        // Data untuk view.
        $data = [
            'settings'       => $this->settings,
            'title'          => 'Log Aktivitas',
            'active_menu'    => 'log-aktivitas',
            'active_group'   => '',

            'filters'        => $filters,
            'rows'           => $rows,
            'actions'        => $this->log_aktivitas->get_actions(),
            'flash_success'  => $this->session->flashdata('success'),
            'flash_error'    => $this->session->flashdata('error'),

            // Data pagination.
            'pagination'     => $pagination,
            'total_rows'     => $pagination['total'],
            'per_page'       => $pagination['per_page'],
            'offset'         => $pagination['offset'],
            'start_number'   => $pagination['from'],
            'end_number'     => $pagination['to'],
            'page'           => $pagination['page'],
            'total_pages'    => $pagination['total_pages'],
        ];

        // Render halaman.
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/log_aktivitas/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /**
     * Detail satu log aktivitas.
     */
    
    public function detail($id = 0)
    {
        $id = (int) $id;
        $log = $this->log_aktivitas->get_by_id($id);

        if (!$log) {
            show_404();
            return;
        }

        // Parse informasi perangkat dari User Agent.
        $this->load->helper('user_agent');

        $deviceInfo = parse_user_agent($log->user_agent);

        $data = [
            'settings' => $this->settings,
            'title' => 'Detail Log Aktivitas',
            'active_menu' => 'log-aktivitas',
            'active_group' => '',
            'log' => $log,
            'device_info' => $deviceInfo,
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/log_aktivitas/detail', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /** Hapus log dalam rentang tanggal setelah konfirmasi berlapis. */
    public function hapus_rentang()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $tanggalMulai = trim((string) $this->input->post('tanggal_mulai', true));
        $tanggalSelesai = trim((string) $this->input->post('tanggal_selesai', true));

        if (!$this->tanggal_valid($tanggalMulai) || !$this->tanggal_valid($tanggalSelesai)) {
            $this->session->set_flashdata('error', 'Pilih tanggal mulai dan tanggal selesai yang valid.');
            redirect('admin/log-aktivitas');
            return;
        }

        if ($tanggalMulai > $tanggalSelesai) {
            $this->session->set_flashdata('error', 'Tanggal mulai tidak boleh melewati tanggal selesai.');
            redirect('admin/log-aktivitas');
            return;
        }

        $deleted = $this->log_aktivitas->delete_between_dates($tanggalMulai, $tanggalSelesai);
        $this->session->set_flashdata(
            $deleted === false ? 'error' : 'success',
            $deleted === false
                ? 'Log aktivitas gagal dihapus.'
                : number_format((int) $deleted, 0, ',', '.') . ' log aktivitas berhasil dihapus.'
        );

        redirect('admin/log-aktivitas');
    }

    private function tanggal_valid($tanggal)
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return false;
        }

        return checkdate(
            (int) substr($tanggal, 5, 2),
            (int) substr($tanggal, 8, 2),
            (int) substr($tanggal, 0, 4)
        );
    }
}

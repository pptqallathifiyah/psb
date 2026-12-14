
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_pendaftar extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array(
                $this->session->userdata('role'),
                ['admin', 'superadmin'],
                true
            )
        ) {
            redirect('admin/login');
        }

        $this->load->model(
            'admin/Data_pendaftar_model',
            'data_pendaftar_model'
        );
    }

    public function index()
    {
        // Hapus status "diterima" yang sempat tersimpan sebagai default lama,
        // sambil mempertahankan filter lain yang dipilih admin.
        $migrationKey = 'admin_data_pendaftar_filter_default_all_v1';
        if (!$this->session->userdata($migrationKey)) {
            $query = $this->input->get(null, true) ?: [];
            $saved = $this->session->userdata('admin_filters_data_pendaftar');
            if (!array_key_exists('status', $query) && is_array($saved) && is_array($saved['filters'] ?? null)
                && ($saved['filters']['status'] ?? '') === 'diterima') {
                $saved['filters']['status'] = '';
                $this->session->set_userdata('admin_filters_data_pendaftar', $saved);
            }
            $this->session->set_userdata($migrationKey, 1);
        }

        $filterState = $this->remember_admin_filters('data_pendaftar', [
            'tahun_ajaran' => '',
            'gelombang' => '',
            'jenjang' => '',
            'status' => '',
            'q' => '',
        ], '10');
        $filters = $filterState['filters'];

        // Normalisasi seluruh filter.
        foreach ($filters as $key => $value) {
            $filters[$key] = trim((string) $value);
        }

        // Validasi jenjang.
        if (!in_array($filters['jenjang'], ['', 'MTs', 'SMA'], true)) {
            $filters['jenjang'] = '';
        }

        // Validasi status.
        if (!in_array(
            $filters['status'],
            ['', 'proses', 'diterima', 'tidak_diterima', 'dibatalkan'],
            true
        )) {
            $filters['status'] = '';
        }

        // Validasi gelombang.
        if (
            $filters['gelombang'] !== '' &&
            !ctype_digit($filters['gelombang'])
        ) {
            $filters['gelombang'] = '';
        }

        // Pilihan jumlah data.
        $perPage = $filterState['per_page'];

        if (!in_array($perPage, ['10', '25', '50', '100', 'all'], true)) {
            $perPage = '10';
        }

        // Hitung total data sesuai filter.
        $total = $this->data_pendaftar_model->count_filtered($filters);

        // Nomor halaman aktif.
        $currentPage = max(
            1,
            (int) $this->input->get('page')
        );

        // Parameter URL pagination.
        $paginationParams = $filters;

        // Buat konfigurasi pagination.
        $pagination = build_pagination(
            $total,
            $perPage,
            $currentPage,
            site_url('admin/data-pendaftar'),
            $filters
        );

        $rows = $this->data_pendaftar_model->get_filtered(
            $filters,
            $pagination['limit'],
            $pagination['offset']
        );

        // URL reset filter.
        $filterUrl = site_url('admin/data-pendaftar');

        // Data untuk view.
        $data = [
            'title' => 'Data Pendaftar',
            'active_menu' => 'data-pendaftar',

            'filters' => $filters,
            'options' => $this->data_pendaftar_model->filter_options(),

            'rows' => $rows,

            'total' => $pagination['total'],
            'per_page' => $pagination['per_page'],
            'offset' => $pagination['offset'],

            'dari' => $pagination['from'],
            'sampai' => $pagination['to'],

            'page' => $pagination['page'],
            'total_pages' => $pagination['total_pages'],

            'pagination' => $pagination,
            'filtering' => (
                $filters['tahun_ajaran'] !== '' ||
                $filters['gelombang'] !== '' ||
                $filters['jenjang'] !== '' ||
                $filters['status'] !== '' ||
                $filters['q'] !== ''
            ),
            'filterUrl' => $filterUrl,
        ];

        // Render halaman.
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/pendaftar/data_pendaftar/index', $data);
        $this->render('admin/layouts/footer', $data);
    }
}

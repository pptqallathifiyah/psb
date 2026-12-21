<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Email_keluar extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Email_keluar_model', 'email_keluar');
        $this->load->helper(['audit_log', 'psb_email']);
        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)
        ) {
            redirect('login');
            exit;
        }
    }

    public function index()
    {
        $filterState = $this->remember_admin_filters('email_keluar', [
            'q' => '', 'status' => '',
        ], '25');
        $filters = $filterState['filters'];
        if (!in_array($filters['status'], ['', 'pending', 'processing', 'terkirim', 'gagal'], true)) {
            $filters['status'] = '';
        }

        $perPage = $filterState['per_page'];
        $currentPage = max(1, (int) $this->input->get('page'));
        $total = $this->email_keluar->count_filtered($filters);
        $pagination = build_pagination(
            $total,
            $perPage,
            $currentPage,
            site_url('admin/email-keluar'),
            $filters
        );

        $data = [
            'settings' => $this->settings,
            'title' => 'Riwayat Email',
            'active_menu' => 'email-keluar',
            'active_group' => '',
            'filters' => $filters,
            'rows' => $this->email_keluar->get_all($filters, $pagination['limit'], $pagination['offset']),
            'stats' => $this->email_keluar->get_stats(),
            'pagination' => $pagination,
            'total_rows' => $pagination['total'],
            'per_page' => $pagination['per_page'],
            'offset' => $pagination['offset'],
            'start_number' => $pagination['from'],
            'end_number' => $pagination['to'],
            'flash_success' => $this->session->flashdata('success'),
            'flash_error' => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/email_keluar/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function kirim_ulang($id = 0)
    {
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $id = (int) $id;
        $this->load->library('email_psb');
        $result = $this->email_psb->kirim_ulang($id);
        audit_log(
            $result['ok'] ? 'EMAIL_RESEND' : 'EMAIL_RESEND_FAILED',
            'Admin mencoba mengirim ulang email antrean ID ' . $id . '. ' . $result['message'],
            'notifikasi_email',
            $id
        );

        $this->session->set_flashdata($result['ok'] ? 'success' : 'error', $result['message']);
        redirect('admin/email-keluar');
    }

    public function detail($id = 0)
    {
        $row = $this->email_keluar->get_by_id((int) $id);
        if (!$row) {
            show_404();
            return;
        }

        $this->load->helper('psb_teks');
        $this->load->library('email_psb');
        $row->pesan = $this->email_psb->isi_notifikasi_email($row->pesan);
        $data = [
            'settings' => $this->settings,
            'title' => 'Detail Email',
            'active_menu' => 'email-keluar',
            'active_group' => '',
            'row' => $row,
            'flash_success' => $this->session->flashdata('success'),
            'flash_error' => $this->session->flashdata('error'),
        ];
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/email_keluar/detail', $data);
        $this->render('admin/layouts/footer', $data);
    }
}

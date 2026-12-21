<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Formulir_offline extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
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
        $autoload = FCPATH . 'vendor/autoload.php';
        if (!is_file($autoload)) {
            show_error('Composer autoload tidak ditemukan.', 500);
            return;
        }
        require_once $autoload;
        if (!class_exists('Dompdf\\Dompdf')) {
            show_error('Dompdf belum terpasang.', 500);
            return;
        }

        $data = [
            'settings' => $this->settings,
            'pdf_output' => true,
        ];

        $html = $this->load->view('admin/formulir_offline/index', $data, true);
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new \Dompdf\Dompdf($options);
        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        $this->load->helper('psb_pdf');
        psb_stream_pdf($pdf, 'formulir-pendaftaran-offline.pdf');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Halaman 404 (dipakai lewat $route['404_override'] = 'notfound').
 * Mengambil nama, logo, favicon, dan kontak dari tabel `pengaturan`
 * memakai library Maintenance yang sama dengan halaman maintenance.
 */
class Notfound extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library('maintenance');
    }

    public function index()
    {
        $this->output->set_status_header(404);
        $this->output->set_header('X-Robots-Tag: noindex, nofollow');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');

        $this->load->view('errors/not_found', [
            'info' => $this->maintenance->info(),
        ]);
    }
}
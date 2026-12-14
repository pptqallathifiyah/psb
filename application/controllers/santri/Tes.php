
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tes extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper(['url', 'security']);
        $this->load->model('santri/Dashboard_model', 'dashboard_santri');
    }

    /**
     * Memulai tes dan mengarahkan santri ke Google Form.
     */
    public function buka($pesertaId = null)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $userId = (int) $this->session->userdata('user_id');
        $role   = $this->session->userdata('role');

        if (!$userId || $role !== 'calon_santri') {
            redirect('login');
            return;
        }

        $pesertaId = (int) $pesertaId;

        if ($pesertaId <= 0) {
            show_404();
            return;
        }

        $hasil = $this->dashboard_santri->buka_tes(
            $pesertaId,
            $userId
        );

        if ($hasil['status'] === 'success') {
            redirect($hasil['form_url'], 'location', 302);
            return;
        }

        $this->session->set_flashdata(
            'error',
            $hasil['message'] ?? 'Tes tidak dapat dibuka.'
        );

        redirect('santri/dashboard');
    }

    /**
     * Mengonfirmasi penyelesaian tes oleh santri.
     */
    public function selesai($pesertaId = null)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $userId = (int) $this->session->userdata('user_id');
        $role   = $this->session->userdata('role');

        if (!$userId || $role !== 'calon_santri') {
            redirect('login');
            return;
        }

        $pesertaId = (int) $pesertaId;

        if ($pesertaId <= 0) {
            show_404();
            return;
        }

        $hasil = $this->dashboard_santri->selesai_tes(
            $pesertaId,
            $userId
        );

        $this->session->set_flashdata(
            $hasil['status'] === 'success' ? 'success' : 'error',
            $hasil['message']
        );

        redirect('santri/dashboard');
    }

    /**
     * Mengajukan reset akses tes.
     */
    public function ajukan_reset($pesertaId = null)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $userId = (int) $this->session->userdata('user_id');
        $role   = $this->session->userdata('role');

        if (!$userId || $role !== 'calon_santri') {
            redirect('login');
            return;
        }

        $pesertaId = (int) $pesertaId;
        $alasan    = trim((string) $this->input->post('alasan', true));

        if ($pesertaId <= 0) {
            show_404();
            return;
        }

        $hasil = $this->dashboard_santri->ajukan_reset_tes(
            $pesertaId,
            $userId,
            $alasan
        );

        $this->session->set_flashdata(
            $hasil['status'] === 'success' ? 'success' : 'error',
            $hasil['message']
        );

        redirect('santri/dashboard');
    }
}

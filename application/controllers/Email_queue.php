<?php defined('BASEPATH') OR exit('No direct script access allowed');

/** CLI worker untuk memproses email PSB tanpa menunggu aksi pengguna. */
class Email_queue extends CI_Controller
{
    public function index($limit = 50)
    {
        if (!$this->input->is_cli_request()) {
            show_404();
            return;
        }

        $limit = max(1, min(50, (int) $limit));
        $this->load->helper('psb_email');
        $result = psb_proses_antrean_email($limit);

        echo 'diproses=' . (int) $result['diproses']
            . ' terkirim=' . (int) $result['terkirim']
            . ' gagal=' . (int) $result['gagal'] . PHP_EOL;
    }
}

<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Notifikasi extends MY_Controller
{
    private $uid;

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'psb_teks', 'psb_notifikasi']);
        $this->load->model('santri/Notifikasi_model', 'nm');

        $this->uid = (int) $this->session->userdata('user_id');

        if (
            !$this->uid ||
            $this->session->userdata('role') !== 'calon_santri'
        ) {
            redirect('login');
        }
    }

    /**
     * Daftar semua notifikasi milik calon santri.
     */
    public function index()
    {
        $data = $this->data_dasar('Notifikasi');

        $data['notifikasi']          = $this->nm->semua_milik($this->uid);
        $data['jumlah_belum_dibaca'] = $this->nm->hitung_belum_dibaca($this->uid);

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/notifikasi/index', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }

    /**
     * Detail notifikasi. Otomatis ditandai sudah dibaca.
     */
    public function lihat($id = 0)
    {
        $n = $this->nm->get_milik((int) $id, $this->uid);

        if (!$n) {
            redirect('santri/notifikasi');
        }

        // Tandai dibaca sebelum layout (header/badge lonceng) dirender,
        // supaya jumlah belum dibaca langsung akurat.
        if (empty($n->dibaca_pada)) {
            $this->nm->tandai_dibaca($n->id, $this->uid);
            $n->dibaca_pada = date('Y-m-d H:i:s');
        }

        $data          = $this->data_dasar($n->judul);
        $data['notif'] = $n;

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/notifikasi/detail', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }

    /**
     * Tandai semua notifikasi dibaca (hanya POST).
     */
    public function baca_semua()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $this->nm->tandai_semua($this->uid);

        $ref = (string) $this->input->server('HTTP_REFERER');

        redirect(
            ($ref !== '' && strpos($ref, base_url()) === 0)
                ? $ref
                : site_url('santri/notifikasi')
        );
    }

    /**
     * Data dasar yang dibutuhkan layout.
     */
    private function data_dasar($title)
    {
        $calon = $this->db
            ->get_where('calon_santri', ['user_id' => $this->uid])
            ->row();

        return [
            'title'         => $title,
            'judul_halaman' => 'Notifikasi',
            'calon'         => $calon,
            'nama_lengkap'  => $calon->nama_lengkap
                ?? ($this->session->userdata('nama_lengkap') ?: 'Santri'),
        ];
    }
}
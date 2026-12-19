<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class Formulir extends MY_Controller
{
    private $uid;
    private $calon;

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);

        $this->load->model('santri/Pendaftaran_model', 'pm');
        $this->load->model(
            'admin/Setelan_website_model',
            'swm'
        );

        // Validasi sesi pengguna.
        $this->uid = (int) $this->session->userdata('user_id');

        if (
            !$this->uid ||
            $this->session->userdata('role') !== 'calon_santri'
        ) {
            redirect('login');
            return;
        }

        // Pastikan akun masih aktif.
        $user = $this->db
            ->get_where('users', ['id' => $this->uid])
            ->row();

        if (!$user || $user->status_akun !== 'aktif') {
            $this->session->sess_destroy();
            redirect('login');
            return;
        }

        // Ambil profil calon santri berdasarkan akun login.
        $this->calon = $this->pm->get_calon_by_user($this->uid);

        if (!$this->calon) {
            show_error('Profil calon santri tidak ditemukan.', 404);
        }
    }

    /**
     * Mengambil identitas pondok dari tabel pengaturan.
     */
    private function get_identitas_pondok()
    {
        $settings = $this->swm->get_all_settings();

        return (object) [
            'nama_pesantren' => $settings['nama_pesantren'] ?? '',
            'logo'           => $settings['logo'] ?? '',
            'alamat'         => $settings['alamat'] ?? '',
            'alamat_jalan'   => $settings['alamat_jalan'] ?? '',
            'dusun'          => '',
            'rt'             => $settings['rt'] ?? '',
            'rw'             => $settings['rw'] ?? '',
            'desa'           => $settings['desa'] ?? '',
            'kecamatan'      => $settings['kecamatan'] ?? '',
            'kabupaten'      => $settings['kabupaten'] ?? '',
            'provinsi'       => $settings['provinsi'] ?? '',
            'kode_pos'       => $settings['kode_pos'] ?? '',
            'telepon'        => $settings['no_hp'] ?? '',
            'email'          => $settings['email'] ?? '',
            'link_website'   => $settings['url_website'] ?? '',
        ];
    }

    /**
     * Halaman utama formulir.
     * Menggunakan pendaftaran periode aktif jika tersedia,
     * jika tidak, menggunakan pendaftaran terbaru.
     */
    
    public function index()
    {
        $periode = $this->pm->get_periode_aktif();

        $list = $this->pm->get_pendaftaran($this->calon->id);

        // Jika belum memiliki data pendaftaran.
        if (empty($list)) {
            $this->session->set_flashdata(
                'warning',
                'Data pendaftaran belum tersedia. Silakan lengkapi formulir pendaftaran terlebih dahulu.'
            );

            redirect('santri/dashboard');
            return;
        }

        $pendaftaran = null;

        // Prioritaskan pendaftaran pada periode aktif.
        if ($periode) {
            foreach ($list as $item) {
                if ((int) $item->periode_id === (int) $periode->id) {
                    $pendaftaran = $item;
                    break;
                }
            }
        }

        // Jika tidak ditemukan, gunakan pendaftaran terbaru.
        if (!$pendaftaran) {
            $pendaftaran = $list[0];
        }

        redirect('santri/formulir/preview/' . (int) $pendaftaran->id);
    }

    /**
     * Preview formulir pendaftaran.
     * Bisa diakses pada semua status pendaftaran.
     */
    public function preview($id = null)
    {
        $pendaftaran = $this->get_pendaftaran($id);

        if (!$pendaftaran) {
            show_404();
            return;
        }

        $data = $this->get_data_formulir($pendaftaran);

        $data['judul_halaman'] = 'Formulir Pendaftaran';
        $data['pendaftaran'] = $pendaftaran;
        $data['boleh_cetak'] = $this->pm->is_boleh_cetak($pendaftaran);

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/formulir/preview', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }

    /**
     * Cetak formulir menjadi PDF menggunakan Dompdf.
     */
    public function pdf($id = null)
    {
        $this->load->helper('psb_pdf');

        // Ambil pendaftaran milik santri yang sedang login
        $pendaftaran = $this->get_pendaftaran($id);

        if (!$pendaftaran) {
            show_404();
            return;
        }

        // Validasi hak cetak
        if (!$this->pm->is_boleh_cetak($pendaftaran)) {
            show_error(
                'Formulir belum dapat dicetak karena status pendaftaran tidak memenuhi ketentuan.',
                403
            );
            return;
        }

        // Composer autoload
        $autoload = FCPATH . 'vendor/autoload.php';

        if (!is_file($autoload)) {
            show_error('Composer autoload tidak ditemukan.', 500);
            return;
        }

        require_once $autoload;

        if (!class_exists('\Dompdf\Dompdf')) {
            show_error('Dompdf belum terpasang.', 500);
            return;
        }

        // Ambil seluruh data formulir
        $data = $this->get_data_formulir($pendaftaran);

        // Standarisasi data agar sama dengan controller admin
        $item = array_merge(
            (array) $pendaftaran,
            (array) $this->calon
        );

        // Data utama calon santri
        $item['calon_santri_id'] = $this->calon->id;
        $item['user_id']         = $this->calon->user_id;
        $item['nisn']            = $this->calon->nisn;
        $item['nama_lengkap']    = $this->calon->nama_lengkap;
        $item['email']           = $this->calon->email;
        $item['no_wa']           = $this->calon->no_wa;
        $item['jenjang']         = $this->calon->jenjang;

        // Data formulir
        $item['biodata_santri']    = $data['biodata'] ?? [];
        $item['alamat_santri']     = $data['alamat'] ?? [];
        $item['data_orang_tua']    = $data['orang_tua'] ?? [];
        $item['data_sekolah_asal'] = $data['sekolah_asal'] ?? [];
        $item['berkas']            = $data['berkas'] ?? [];

        // Identitas pondok
        $item['identitas_pondok'] = $this->get_identitas_pondok();

        // Render satu view bersama
        $html = $this->load->view(
            'shared/formulir_pdf',
            ['item' => $item],
            true
        );

        // Generate PDF
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $pdf = new \Dompdf\Dompdf($options);

        $pdf->loadHtml($html, 'UTF-8');
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        // Nama file
        $nomor = preg_replace(
            '/[^A-Za-z0-9\_-]/',
            '-',
            $pendaftaran->no_pendaftaran
        );

        psb_stream_pdf($pdf, 'Formulir-' . $nomor . '.pdf');
    }

    /**
     * Mengambil pendaftaran yang benar-benar dimiliki akun login.
     */
    private function get_pendaftaran($id)
    {
        $id = (int) $id;

        if ($id <= 0) {
            return null;
        }

        return $this->pm->get_pendaftaran_milik(
            $id,
            $this->calon->id
        );
    }

    /**
     * Mengumpulkan seluruh data yang diperlukan untuk formulir.
     */
    private function get_data_formulir($pendaftaran)
    {
        $detail = $this->pm->get_detail($pendaftaran->id);

        $berkas = $this->pm->get_berkas($pendaftaran->id);

        return [
            'calon' => $this->calon,
            'pendaftaran' => $pendaftaran,

            'biodata' => $detail['biodata_santri'] ?? [],
            'alamat' => $detail['alamat_santri'] ?? [],
            'orang_tua' => $detail['data_orang_tua'] ?? [],
            'sekolah_asal' => $detail['data_sekolah_asal'] ?? [],

            'berkas' => $berkas,
        ];
    }
}

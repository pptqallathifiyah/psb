<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Konfigurasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in') || !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            redirect('admin/login');
            return;
        }
        $this->load->model('admin/Konfigurasi_tes_model', 'konfigurasi_model');
    }

    public function index()
    {
        $data = [
            'settings'      => $this->settings,
            'title'         => 'Konfigurasi Tes Seleksi',
            'active_menu'   => 'konfigurasi-seleksi',
            'jadwal'        => $this->konfigurasi_model->get_all_periods(),
            'flash_success' => $this->session->flashdata('success'),
            'flash_error'   => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/konfigurasi/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function edit($periode_id = 0)
    {
        $periode_id = (int) $periode_id;
        $periode    = $this->konfigurasi_model->get_period($periode_id);
        if (!$periode) {
            show_404();
            return;
        }

        $jadwal = $this->konfigurasi_model->get_by_period($periode_id);

        $dataSebelumAudit = null;

        if ($jadwal) {
            $dataSebelumAudit = [
                'nama_seleksi'    => $jadwal['nama_seleksi'] ?? null,
                'tanggal_mulai'   => $jadwal['tanggal_mulai'] ?? null,
                'tanggal_selesai' => $jadwal['tanggal_selesai'] ?? null,
                'google_form_url' => $jadwal['google_form_url'] ?? null,
                'petunjuk'        => $jadwal['petunjuk'] ?? null,
                'status'          => $jadwal['status'] ?? null,
                'ditampilkan'     => $jadwal['ditampilkan'] ?? null,
            ];
        }

        if ($this->input->method(true) === 'POST') {
            $this->form_validation->set_rules('nama_seleksi', 'Nama tes', 'trim|required|max_length[150]');
            $this->form_validation->set_rules('tanggal_mulai', 'Tanggal dan jam mulai', 'trim|required');
            $this->form_validation->set_rules('tanggal_selesai', 'Tanggal dan jam selesai', 'trim|required');
            $this->form_validation->set_rules('google_form_url', 'Link Google Form', 'trim|callback_valid_google_form');
            $this->form_validation->set_rules('status', 'Status jadwal', 'required|in_list[draft,terjadwal,dibuka,ditutup]');

            if ($this->form_validation->run()) {
                $mulai   = str_replace('T', ' ', $this->input->post('tanggal_mulai', true));
                $selesai = str_replace('T', ' ', $this->input->post('tanggal_selesai', true));

                if (strtotime($selesai) < strtotime($mulai)) {
                    $this->session->set_flashdata('error', 'Tanggal dan jam selesai harus sama atau setelah waktu mulai.');
                    redirect('admin/seleksi/konfigurasi/edit/' . $periode_id);
                    return;
                }

                $form_url    = trim((string) $this->input->post('google_form_url', true));
                $ditampilkan = (int) ($this->input->post('ditampilkan') ? 1 : 0);
                $status      = $this->input->post('status', true);

                if ($status === 'dibuka' && $form_url === '') {
                    $this->session->set_flashdata('error', 'Link Google Form wajib diisi sebelum jadwal dibuka.');
                    redirect('admin/seleksi/konfigurasi/edit/' . $periode_id);
                    return;
                }

                $user_id = (int) $this->session->userdata('user_id');
                $payload = [
                    'nama_seleksi'    => trim($this->input->post('nama_seleksi', true)),
                    'tanggal_mulai'   => date('Y-m-d H:i:s', strtotime($mulai)),
                    'tanggal_selesai' => date('Y-m-d H:i:s', strtotime($selesai)),
                    'google_form_url' => $form_url !== '' ? $form_url : null,
                    'petunjuk'        => trim((string) $this->input->post('petunjuk', true)),
                    'status'          => $status,
                    'ditampilkan'     => $ditampilkan,
                ];

                $saved = $this->konfigurasi_model->save_for_period($periode_id, $payload, $user_id);

                if ($saved) {
                    // Ambil kembali data setelah berhasil disimpan.
                    $jadwalSesudah = $this->konfigurasi_model->get_by_period($periode_id);

                    $isUpdate = !empty($dataSebelumAudit);

                    $dataSesudahAudit = [
                        'nama_seleksi'    => $jadwalSesudah['nama_seleksi'] ?? null,
                        'tanggal_mulai'   => $jadwalSesudah['tanggal_mulai'] ?? null,
                        'tanggal_selesai' => $jadwalSesudah['tanggal_selesai'] ?? null,
                        'google_form_url' => $jadwalSesudah['google_form_url'] ?? null,
                        'petunjuk'        => $jadwalSesudah['petunjuk'] ?? null,
                        'status'          => $jadwalSesudah['status'] ?? null,
                        'ditampilkan'     => $jadwalSesudah['ditampilkan'] ?? null,
                    ];

                    audit_log(
                        $isUpdate ? 'UPDATE' : 'CREATE',
                        ($isUpdate ? 'Admin memperbarui' : 'Admin membuat') .
                            ' konfigurasi tes seleksi periode ' .
                            ($periode['nama_periode'] ?? ('ID ' . $periode_id)) . '.',
                        'jadwal_seleksi',
                        (int) ($jadwalSesudah['id'] ?? 0),
                        $dataSebelumAudit,
                        $dataSesudahAudit
                    );

                    $this->session->set_flashdata('success', 'Konfigurasi tes berhasil disimpan.');
                    redirect('admin/seleksi/konfigurasi');
                    return;
                }

                $this->session->set_flashdata('error', 'Konfigurasi tes gagal disimpan. Periksa log aplikasi/database.');
                redirect('admin/seleksi/konfigurasi/edit/' . $periode_id);
                return;
            }
        }

        $data = [
            'settings'    => $this->settings,
            'title'       => 'Atur Jadwal Tes Seleksi',
            'active_menu' => 'konfigurasi-seleksi',
            'periode'     => $periode,
            'jadwal'      => $jadwal,
            'errors'      => validation_errors(),
            'flash_error' => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/konfigurasi/form', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function valid_google_form($url)
    {
        $url = trim((string) $url);
        if ($url === '') return true;

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            $this->form_validation->set_message('valid_google_form', 'Link harus berupa URL yang valid.');
            return false;
        }

        $host = strtolower((string) parse_url($url, PHP_URL_HOST));
        if (!in_array($host, ['docs.google.com', 'forms.google.com'], true) && substr($host, -15) !== '.google.com') {
            $this->form_validation->set_message('valid_google_form', 'Gunakan tautan Google Forms yang valid (docs.google.com/forms atau forms.google.com).');
            return false;
        }

        return true;
    }
}
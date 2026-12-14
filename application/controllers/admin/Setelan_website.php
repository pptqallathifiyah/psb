<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setelan_website extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Setelan_website_model');
        $this->_require_admin();
    }

    public function index()
    {
        if ($this->input->method(TRUE) === 'POST') {
            $this->_save();
            return;
        }

        $settings = $this->Setelan_website_model->get_all_settings();
        $data = [
            'title'       => 'Setelan Website',
            'page_title'  => 'Setelan Website',
            'admin_name'  => $this->session->userdata('nama_lengkap')
                ?: $this->session->userdata('username')
                ?: 'Administrator',
            'admin_role'  => $this->session->userdata('role') ?: 'admin',
            'active_menu' => 'setelan-website',
            'active_group'=> 'setelan',
            'settings'    => $settings,
            'errors'      => $this->session->flashdata('settings_errors') ?: [],
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/setelan/website/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    private function _save()
    {
        $this->form_validation->set_rules('nama_website', 'Nama website', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('nama_pesantren', 'Nama pesantren', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('url_website', 'URL website', 'trim|required|valid_url|max_length[255]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[190]');
        $this->form_validation->set_rules('no_hp', 'Nomor telepon', 'trim|max_length[30]');
        $this->form_validation->set_rules('no_wa', 'Nomor WhatsApp', 'trim|max_length[30]');
        $this->form_validation->set_rules('provinsi', 'Provinsi', 'trim|max_length[150]');
        $this->form_validation->set_rules('kabupaten', 'Kabupaten/Kota', 'trim|max_length[150]');
        $this->form_validation->set_rules('kecamatan', 'Kecamatan', 'trim|max_length[150]');
        $this->form_validation->set_rules('desa', 'Desa/Kelurahan', 'trim|max_length[150]');
        $this->form_validation->set_rules('rt', 'RT', 'trim|max_length[10]');
        $this->form_validation->set_rules('rw', 'RW', 'trim|max_length[10]');
        $this->form_validation->set_rules('kode_pos', 'Kode pos', 'trim|max_length[10]');
        $this->form_validation->set_rules('alamat_jalan', 'Jalan/Dusun', 'trim|max_length[1000]');
        $this->form_validation->set_rules('alamat', 'Alamat', 'trim|max_length[1000]');
        $this->form_validation->set_rules('maps','Tautan Google Maps','trim|max_length[500]|callback__valid_google_maps');
        $this->form_validation->set_rules('slogan', 'Slogan', 'trim|max_length[255]');
        $this->form_validation->set_rules('meta_description', 'Meta description', 'trim|max_length[320]');
        $this->form_validation->set_rules('meta_keywords', 'Meta keywords', 'trim|max_length[1000]');
        $this->form_validation->set_rules('sambutan', 'Sambutan', 'trim');

        $errors = [];
        if ($this->form_validation->run() === FALSE) {
            $errors['form'] = validation_errors('', '');
        }

        $this->form_validation->set_rules('maintenance_judul', 'Judul maintenance', 'trim|max_length[150]');
        $this->form_validation->set_rules('maintenance_pesan', 'Pesan maintenance', 'trim|max_length[1000]');

        $maintenanceOn = $this->input->post('maintenance') === '1';
        $sampaiRaw = trim((string) $this->input->post('maintenance_sampai', TRUE));
        $sampai = '';
        if ($sampaiRaw !== '') {
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $sampaiRaw);
            if (!$dt || $dt->format('Y-m-d\TH:i') !== $sampaiRaw) {
                $errors['maintenance_sampai'] = 'Format waktu selesai maintenance tidak valid.';
            } else {
                $sampai = $dt->format('Y-m-d H:i:s');
                if ($maintenanceOn && strtotime($sampai) <= time()) {
                    $errors['maintenance_sampai'] = 'Waktu selesai maintenance harus lebih dari waktu sekarang.';
                }
            }
        }

        $uploadPath = FCPATH . 'uploads/pengaturan/';
        if (!is_dir($uploadPath) && !@mkdir($uploadPath, 0755, TRUE) && !is_dir($uploadPath)) {
            $errors['upload'] = 'Folder uploads/pengaturan tidak dapat dibuat. Periksa izin folder.';
        }

        $uploaded = [];
        foreach (['logo' => 'Logo website', 'favicon' => 'Favicon'] as $field => $label) {
            if (empty($_FILES[$field]['name'])) {
                continue;
            }

            if (!is_dir($uploadPath)) {
                $errors[$field] = 'Folder upload tidak tersedia.';
                continue;
            }

            $config = [
                'upload_path'   => $uploadPath,
                'allowed_types' => 'jpg|jpeg|png|webp|ico',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
                'remove_spaces' => TRUE,
                'detect_mime'   => TRUE,
                'mod_mime_fix'  => TRUE,
            ];

            // Favicon menerima ICO; logo tetap dibatasi ke format gambar web umum.
            if ($field === 'logo') {
                $config['allowed_types'] = 'jpg|jpeg|png|webp';
            }

            $this->upload->initialize($config, TRUE);
            if (!$this->upload->do_upload($field)) {
                $errors[$field] = strip_tags($this->upload->display_errors('', ''));
            } else {
                $file = $this->upload->data();
                $uploaded[$field] = 'uploads/pengaturan/' . $file['file_name'];
            }
        }

        if (!empty($errors)) {
            // File baru yang sudah terunggah tidak dipakai jika validasi form gagal.
            foreach ($uploaded as $path) {
                $absolute = FCPATH . $path;
                if (is_file($absolute)) {
                    @unlink($absolute);
                }
            }
            $this->session->set_flashdata('settings_errors', $errors);
            $this->session->set_flashdata('settings_old', $this->input->post(NULL, TRUE));
            redirect('admin/setelan/website');
            return;
        }

        $posted = [
            'nama_website'    => $this->input->post('nama_website', TRUE),
            'nama_pesantren'  => $this->input->post('nama_pesantren', TRUE),
            'url_website'     => rtrim($this->input->post('url_website', TRUE), '/'),
            'email'           => $this->input->post('email', TRUE),
            'no_hp'           => $this->input->post('no_hp', TRUE),
            'no_wa'           => $this->input->post('no_wa', TRUE),
            'provinsi'        => $this->input->post('provinsi', TRUE),
            'kabupaten'       => $this->input->post('kabupaten', TRUE),
            'kecamatan'       => $this->input->post('kecamatan', TRUE),
            'desa'            => $this->input->post('desa', TRUE),
            'rt'              => $this->input->post('rt', TRUE),
            'rw'              => $this->input->post('rw', TRUE),
            'kode_pos'        => $this->input->post('kode_pos', TRUE),
            'alamat_jalan'    => $this->input->post('alamat_jalan', TRUE),
            'alamat'          => $this->input->post('alamat', TRUE),
            'maps'            => $this->input->post('maps', TRUE),
            'slogan'          => $this->input->post('slogan', TRUE),
            'meta_description'=> $this->input->post('meta_description', TRUE),
            'meta_keywords'   => $this->input->post('meta_keywords', TRUE),
            'sambutan'        => $this->input->post('sambutan', TRUE),
            'maintenance'     => $this->input->post('maintenance') === '1' ? '1' : '0',
            'maintenance_sampai' => $sampai,
        ];

        foreach ($uploaded as $key => $path) {
            $posted[$key] = $path;
        }

        $userId = (int) $this->session->userdata('user_id');
        if (!$userId) {
            $userId = NULL;
        }

        // Ambil kondisi pengaturan sebelum disimpan.
        $settingsSebelum = $this->Setelan_website_model->get_all_settings();

        $saved = $this->Setelan_website_model->save_settings($posted, $userId);
        if (!$saved) {
            foreach ($uploaded as $path) {
                $absolute = FCPATH . $path;
                if (is_file($absolute)) {
                    @unlink($absolute);
                }
            }
            $this->session->set_flashdata('settings_errors', [
                'form' => 'Setelan gagal disimpan. Periksa koneksi database dan struktur tabel pengaturan.',
            ]);
            redirect('admin/setelan/website');
            return;
        }

        // Ambil kondisi pengaturan setelah berhasil disimpan.
        $settingsSesudah = $this->Setelan_website_model->get_all_settings();

        // Siapkan data sebelum dan sesudah untuk audit log.
        $dataSebelumLog = [];
        $dataSesudahLog = [];

        foreach ($posted as $key => $value) {
            $nilaiSebelum = isset($settingsSebelum[$key])
                ? (string) $settingsSebelum[$key]
                : '';

            $nilaiSesudah = isset($settingsSesudah[$key])
                ? (string) $settingsSesudah[$key]
                : (string) $value;

            // Simpan hanya field yang benar-benar berubah.
            if ($nilaiSebelum !== $nilaiSesudah) {

                if ($key === 'sambutan') {
                    // Hindari menyimpan isi sambutan yang terlalu panjang.
                    $dataSebelumLog[$key] = [
                        'panjang' => strlen($nilaiSebelum)
                    ];

                    $dataSesudahLog[$key] = [
                        'panjang' => strlen($nilaiSesudah)
                    ];
                } else {
                    $dataSebelumLog[$key] = $nilaiSebelum;
                    $dataSesudahLog[$key] = $nilaiSesudah;
                }
            }
        }

        // Catat hanya jika terdapat perubahan pengaturan.
        if (!empty($dataSesudahLog)) {
            audit_log(
                'UPDATE',
                'Admin memperbarui setelan website.',
                'pengaturan',
                null,
                $dataSebelumLog,
                $dataSesudahLog,
                $userId
            );
        }

        // Catat hanya jika terdapat perubahan pengaturan.
        if (!empty($perubahan)) {
            audit_log(
                'UPDATE',
                'Admin memperbarui setelan website.',
                'pengaturan',
                null,
                null,
                $perubahan,
                $userId
            );
        }

        $this->session->set_flashdata(
            'success',
            'Setelan website berhasil disimpan.'
        );

        redirect('admin/setelan/website');
    }

    private function _require_admin()
    {
        $loggedIn = (bool) $this->session->userdata('is_logged_in');
        $role = (string) $this->session->userdata('role');

        if (!$loggedIn || !in_array($role, ['admin', 'superadmin'], TRUE)) {
            $this->session->set_flashdata('auth_error', 'Silakan masuk menggunakan akun administrator.');
            redirect('login');
            exit;
        }
    }

    public function _valid_google_maps($value)
    {
        $value = trim((string) $value);

        // Kosong diperbolehkan.
        if ($value === '') {
            return TRUE;
        }

        // Pastikan diawali HTTP/HTTPS.
        if (!preg_match('#^https?://#i', $value)) {
            $this->form_validation->set_message(
                '_valid_google_maps',
                'Tautan Google Maps harus diawali https:// atau http://.'
            );

            return FALSE;
        }

        // Validasi domain Google.
        if (!preg_match(
            '#^https?://([a-z0-9-]+\.)*google\.com(?::[0-9]+)?(/|$|\?)#i',
            $value
        )) {
            $this->form_validation->set_message(
                '_valid_google_maps',
                'Tautan harus berasal dari domain Google Maps.'
            );

            return FALSE;
        }

        return TRUE;
    }
}

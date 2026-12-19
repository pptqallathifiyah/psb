<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Kelola_pendaftar extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in') || !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            redirect('admin/login');
            return;
        }
        $this->load->model('admin/Kelola_pendaftar_model', 'kelola_model');
        $this->load->helper('wilayah');
        // Satu sumber opsi dan aturan jenjang sekolah untuk formulir santri dan admin.
        $this->load->model('santri/Pendaftaran_model', 'pendaftaran_model');
    }

    private function filters()
    {
        $f = [
            'tahun_ajaran' => $this->input->get('tahun_ajaran', true),
            'gelombang'    => $this->input->get('gelombang', true),
            'jenjang'      => $this->input->get('jenjang', true),
            'status'       => $this->input->get('status', true),
            'q'            => $this->input->get('q', true),
        ];
        foreach ($f as $k => $v) {
            $f[$k] = trim((string) ($v ?? ''));
        }
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['status'], ['', 'proses', 'diterima', 'tidak_diterima', 'dibatalkan'], true)) $f['status'] = '';
        if ($f['gelombang'] !== '' && !ctype_digit($f['gelombang'])) $f['gelombang'] = '';
        return $f;
    }

    /** Halaman daftar yang harus dipulihkan setelah membuka detail atau edit. */
    private function return_page()
    {
        $page = (string) $this->input->get_post('page', true);
        return ctype_digit($page) ? max(1, (int) $page) : 1;
    }

    public function index()
    {
        $filterState = $this->remember_admin_filters('kelola_pendaftar', [
            'tahun_ajaran' => '', 'gelombang' => '', 'jenjang' => '', 'status' => '', 'q' => '',
        ], '10');
        $f = $filterState['filters'];
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['status'], ['', 'proses', 'diterima', 'tidak_diterima', 'dibatalkan'], true)) $f['status'] = '';
        if ($f['gelombang'] !== '' && !ctype_digit($f['gelombang'])) $f['gelombang'] = '';

        // Pilihan jumlah data per halaman
        $allowedPerPage = ['10', '25', '50', '100', 'all'];
        $perPage = $filterState['per_page'];

        // Hitung total data sesuai filter
        $total = $this->kelola_model->count_filtered($f);

        // Halaman aktif
        $currentPage = max(1, (int) $this->input->get('page'));

        // Bangun pagination bersama
        $pagination = build_pagination(
            $total,
            $perPage,
            $currentPage,
            site_url('admin/kelola-pendaftar'),
            $f
        );

        // Ambil data sesuai pagination
        $rows = $this->kelola_model->get_filtered(
            $f,
            $pagination['limit'],
            $pagination['offset']
        );

        $data = [
            'settings'    => $this->settings,
            'title'       => 'Kelola Pendaftar',
            'active_menu' => 'kelola-pendaftar',
            'filters'     => $f,
            'options'     => $this->kelola_model->filter_options(),
            'rows'        => $rows,

            // Pagination
            'pagination'  => $pagination,
            'total'       => $pagination['total'],
            'per_page'    => $pagination['per_page'],
            'offset'      => $pagination['offset'],
            'dari'        => $pagination['from'],
            'sampai'      => $pagination['to'],
            'page'        => $pagination['page'],
            'total_pages' => $pagination['total_pages'],
        ];

        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/pendaftar/kelola_pendaftar/index', $data);
        $this->load->view('admin/layouts/footer', $data);
    }

    public function detail($id = 0)
    {
        $returnPage = $this->return_page();
        $detail = $this->kelola_model->get_detail((int) $id);
        if (!$detail) {
            show_404();
            return;
        }

        $data = [
            'settings'    => $this->settings,
            'title'       => 'Detail Pendaftar',
            'active_menu' => 'kelola-pendaftar',
            'item'        => $detail,
            'return_page' => $returnPage,
        ];

        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/pendaftar/kelola_pendaftar/detail', $data);
        $this->load->view('admin/layouts/footer', $data);
    }

    /* ---------- Opsi isian (samakan dengan controller santri) ---------- */
    private function opsi()
    {
        return $this->pendaftaran_model->opsi;
    }

    /** Digunakan form_validation agar pilihan admin selalu mengikuti opsi formulir santri. */
    public function pilihan_form_valid($value, $field)
    {
        if ($value === '' || $value === null) return true;
        $options = $this->opsi();
        $values = $options[$field] ?? [];
        if (array_key_exists((string) $value, $values)) return true;
        if ($field === 'penghasilan' && is_numeric($value)) {
            foreach (array_keys($values) as $optionValue) {
                if (is_numeric($optionValue) && (float) $optionValue === (float) $value) return true;
            }
        }
        $this->form_validation->set_message('pilihan_form_valid', '{field} tidak sesuai pilihan yang tersedia.');
        return false;
    }

    public function status_wali_valid($value)
    {
        if ($value === '') return true;
        $ayahHidup = $this->input->post('status_ayah', true) === 'hidup';
        $ibuHidup = $this->input->post('status_ibu', true) === 'hidup';
        $valid = ($value === 'lainnya')
            || ($value === 'sama_ayah' && $ayahHidup)
            || ($value === 'sama_ibu' && $ibuHidup);
        if (!$valid) $this->form_validation->set_message('status_wali_valid', 'Wali hanya dapat disamakan dengan orang tua yang masih hidup.');
        return $valid;
    }

    public function jenjang_sekolah_valid($value)
    {
        if ($value === '' || $value === null) return true;
        $jenjang = trim((string) $this->input->post('jenjang', true));
        $expected = $jenjang === 'MTs' ? 'SD/MI' : 'SMP/MTs';
        if ($value !== $expected) $this->form_validation->set_message('jenjang_sekolah_valid', 'Jenjang sekolah asal harus mengikuti jenjang pendaftar.');
        return $value === $expected;
    }

    public function email_unique_for_user($email, $userId)
    {
        if ($email === '') return true;
        $used = $this->db->where('email', strtolower(trim($email)))
            ->where('id !=', (int) $userId)
            ->count_all_results('users') > 0;
        if ($used) $this->form_validation->set_message('email_unique_for_user', 'Email sudah digunakan akun lain.');
        return !$used;
    }

    public function tanggal_form_valid($value)
    {
        if ($value === '') return true;
        $date = DateTime::createFromFormat('Y-m-d', $value);
        $valid = $date && $date->format('Y-m-d') === $value && $value <= date('Y-m-d') && $value >= '1900-01-01';
        if (!$valid) $this->form_validation->set_message('tanggal_form_valid', '{field} tidak valid.');
        return $valid;
    }

    private function ortu_keys($k)
    {
        return ['nama_' . $k, 'nik_' . $k, 'tanggal_lahir_' . $k, 'tempat_lahir_' . $k, 'pendidikan_' . $k, 'pekerjaan_' . $k, 'penghasilan_' . $k, 'no_wa_' . $k];
    }

    public function kabupaten_kota_form_valid($value)
    {
        $value = trim((string) $value);
        if ($value === '' || psb_kabupaten_kota_valid($value)) return true;
        $this->form_validation->set_message('kabupaten_kota_form_valid', '{field} harus dipilih dari daftar kabupaten/kota.');
        return false;
    }

    /* Ambil POST; string kosong -> NULL ("0" tetap dipertahankan) */
    private function pick(array $keys)
    {
        $out = [];
        foreach ($keys as $k) {
            $v = trim((string) $this->input->post($k, true));
            $out[$k] = ($v === '') ? null : $v;
        }
        return $out;
    }

    /* Tampilkan kembali isian POST jika validasi gagal */
    private function overlay(array $item)
    {
        foreach (['biodata_santri', 'alamat_santri', 'data_orang_tua', 'data_sekolah_asal'] as $t) {
            foreach (array_keys($_POST) as $k) {
                $item[$t][$k] = $this->input->post($k, true);
            }
        }
        foreach (['nama_lengkap', 'email', 'no_wa', 'jenjang'] as $k) {
            if (isset($_POST[$k])) $item[$k] = $this->input->post($k, true);
        }
        return $item;
    }

    public function edit($id = 0)
    {
        $returnPage = $this->return_page();
        $item = $this->kelola_model->get_detail((int) $id);
        if (!$item) {
            show_404();
            return;
        }

        $dataSebelumAudit = [
            'nama_lengkap' => $item['nama_lengkap'] ?? null,
            'email'        => $item['email'] ?? null,
            'no_wa'        => $item['no_wa'] ?? null,
            'jenjang'      => $item['jenjang'] ?? null,
        ];

        if ($this->input->method(true) === 'POST') {
            $fv = $this->form_validation;
            $namaSekolahPost = trim((string) $this->input->post('nama_sekolah', true));
            $statusAyahPost = (string) $this->input->post('status_ayah', true);
            $statusIbuPost = (string) $this->input->post('status_ibu', true);
            $statusWaliPost = (string) $this->input->post('status_wali', true);

            $fv->set_rules('nama_lengkap', 'Nama lengkap', 'trim|min_length[3]|max_length[150]');
            $fv->set_rules('email', 'Email', 'trim|valid_email|max_length[190]|callback_email_unique_for_user[' . (int) ($item['user_id'] ?? 0) . ']');
            $fv->set_rules('no_wa', 'Nomor WhatsApp', 'trim|min_length[9]|max_length[25]|regex_match[/^[0-9+() .-]+$/]');
            $fv->set_rules('jenjang', 'Jenjang', 'in_list[MTs,SMA]');
            $fv->set_rules('nik', 'NIK', 'trim|regex_match[/^\d{16}$/]', ['regex_match' => 'NIK harus 16 digit angka.']);
            $fv->set_rules('nomor_kk', 'Nomor KK', 'trim|regex_match[/^\d{16}$/]', ['regex_match' => 'Nomor KK harus 16 digit angka.']);
            $fv->set_rules('tempat_lahir', 'Kabupaten/kota tempat lahir', 'trim|callback_kabupaten_kota_form_valid');
            $fv->set_rules('tanggal_lahir', 'Tanggal lahir', 'callback_tanggal_form_valid');
            foreach (['jenis_kelamin', 'agama', 'kewarganegaraan'] as $field) {
                $fv->set_rules($field, ucfirst(str_replace('_', ' ', $field)), 'callback_pilihan_form_valid[' . $field . ']');
            }
            $fv->set_rules('kebutuhan_khusus', 'Kebutuhan khusus', 'callback_pilihan_form_valid[kebutuhan_khusus]');
            $fv->set_rules('anak_ke', 'Anak ke', 'trim|integer|greater_than[0]|less_than[31]');
            $fv->set_rules('jumlah_saudara', 'Jumlah saudara', 'trim|integer|greater_than_equal_to[0]|less_than[31]');
            $fv->set_rules('kode_pos', 'Kode pos', 'trim|regex_match[/^\d{5}$/]', ['regex_match' => 'Kode pos harus 5 digit angka.']);
            foreach (['provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan', 'alamat_jalan'] as $field) $fv->set_rules($field, ucfirst(str_replace('_', ' ', $field)), 'trim');
            $fv->set_rules('rt', 'RT', 'trim|regex_match[/^\d{1,3}$/]');
            $fv->set_rules('rw', 'RW', 'trim|regex_match[/^\d{1,3}$/]');
            foreach (['status_ayah', 'status_ibu'] as $field) $fv->set_rules($field, ucfirst(str_replace('_', ' ', $field)), 'callback_pilihan_form_valid[status_hidup]');
            foreach (['nama_ayah' => 'Nama ayah', 'nama_ibu' => 'Nama ibu'] as $field => $label) $fv->set_rules($field, $label, 'trim|max_length[150]');
            foreach (['ayah', 'ibu'] as $k) {
                if (($k === 'ayah' && $statusAyahPost === 'hidup') || ($k === 'ibu' && $statusIbuPost === 'hidup')) {
                    $fv->set_rules('nik_' . $k, 'NIK ' . $k, 'trim|regex_match[/^\d{16}$/]', ['regex_match' => 'NIK ' . $k . ' harus 16 digit angka.']);
                    $fv->set_rules('tanggal_lahir_' . $k, 'Tanggal lahir ' . $k, 'callback_tanggal_form_valid');
                    $fv->set_rules('tempat_lahir_' . $k, 'Kabupaten/kota tempat lahir ' . $k, 'trim|callback_kabupaten_kota_form_valid');
                    foreach (['pendidikan_', 'pekerjaan_'] as $prefix) $fv->set_rules($prefix . $k, ucfirst(str_replace('_', ' ', $prefix)) . $k, 'callback_pilihan_form_valid[' . rtrim($prefix, '_') . ']');
                }
                $fv->set_rules('no_wa_' . $k, 'WhatsApp ' . $k, 'trim|regex_match[/^08\d{8,12}$/]');
                $fv->set_rules('penghasilan_' . $k, 'Penghasilan ' . $k, 'callback_pilihan_form_valid[penghasilan]');
            }
            $fv->set_rules('status_wali', 'Status wali', 'callback_status_wali_valid');
            if ($statusWaliPost === 'lainnya') {
                $fv->set_rules('nama_wali', 'Nama wali', 'trim|max_length[150]');
                $fv->set_rules('hubungan_wali', 'Hubungan dengan wali', 'trim|required|max_length[100]');
                $fv->set_rules('nik_wali', 'NIK wali', 'trim|regex_match[/^\d{16}$/]', ['regex_match' => 'NIK wali harus 16 digit angka.']);
                $fv->set_rules('tanggal_lahir_wali', 'Tanggal lahir wali', 'callback_tanggal_form_valid');
                $fv->set_rules('tempat_lahir_wali', 'Kabupaten/kota tempat lahir wali', 'trim|callback_kabupaten_kota_form_valid');
                foreach (['pendidikan_wali' => 'pendidikan', 'pekerjaan_wali' => 'pekerjaan'] as $field => $option) $fv->set_rules($field, ucfirst(str_replace('_', ' ', $field)), 'callback_pilihan_form_valid[' . $option . ']');
                $fv->set_rules('no_wa_wali', 'WhatsApp wali', 'trim|regex_match[/^08\d{8,12}$/]');
                $fv->set_rules('penghasilan_wali', 'Penghasilan wali', 'callback_pilihan_form_valid[penghasilan]');
            }
            $fv->set_rules('npsn', 'NPSN', 'trim|regex_match[/^\d{8}$/]', ['regex_match' => 'NPSN harus 8 digit angka.']);
            $fv->set_rules('nama_sekolah', 'Nama sekolah', 'trim|max_length[200]');
            $fv->set_rules('jenjang_sekolah', 'Jenjang sekolah', 'callback_jenjang_sekolah_valid');
            $fv->set_rules('status_sekolah', 'Status sekolah', 'callback_pilihan_form_valid[status_sekolah]');
            foreach (['provinsi_sekolah', 'kabupaten_sekolah', 'kecamatan_sekolah'] as $field) $fv->set_rules($field, ucfirst(str_replace('_', ' ', $field)), 'trim');
            $fv->set_rules('tahun_lulus', 'Tahun lulus', 'exact_length[4]|integer|greater_than_equal_to[1990]|less_than_equal_to[' . ((int) date('Y') + 1) . ']');
            if (preg_match('/' . ($this->pendaftaran_model->pola_madrasah) . '/i', $namaSekolahPost)) $fv->set_rules('nsm', 'NSM', 'trim|regex_match[/^\d{12}$/]', ['regex_match' => 'NSM harus 12 digit angka.']);

            if ($fv->run()) {
                $biodata = $this->pick(['nik', 'nomor_kk', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'kewarganegaraan', 'anak_ke', 'jumlah_saudara', 'hobi', 'kebutuhan_khusus']);
                $alamat  = $this->pick(['provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan', 'rt', 'rw', 'kode_pos', 'alamat_jalan']);
                $sekolah = $this->pick(['nama_sekolah', 'npsn', 'nsm', 'jenjang_sekolah', 'status_sekolah', 'provinsi_sekolah', 'kabupaten_sekolah', 'kecamatan_sekolah', 'tahun_lulus']);

                /* Orang tua: bagian ayah/ibu hanya disimpan jika berstatus hidup */
                $orang = $this->pick(['status_ayah', 'status_ibu', 'status_wali']);
                $orang['hubungan_wali'] = null;
                $orang['nama_ayah'] = $this->pick(['nama_ayah'])['nama_ayah'];
                $orang['nama_ibu']  = $this->pick(['nama_ibu'])['nama_ibu'];
                foreach (['ayah', 'ibu'] as $k) {
                    foreach ($this->ortu_keys($k) as $f) {
                        if ($f === 'nama_' . $k) continue;
                        $orang[$f] = ($orang['status_' . $k] === 'hidup') ? $this->pick([$f])[$f] : null;
                    }
                }

                /* Wali: salin dari ayah/ibu, isi sendiri, atau kosong */
                $sw  = $orang['status_wali'];
                $src = ($sw === 'sama_ayah' && $orang['status_ayah'] === 'hidup') ? 'ayah'
                     : (($sw === 'sama_ibu' && $orang['status_ibu'] === 'hidup') ? 'ibu' : null);
                if (($sw === 'sama_ayah' || $sw === 'sama_ibu') && !$src) {
                    $orang['status_wali'] = null;
                }
                if ($src) {
                    $orang['hubungan_wali'] = $src === 'ayah' ? 'Ayah kandung' : 'Ibu kandung';
                } elseif ($sw === 'lainnya') {
                    $orang['hubungan_wali'] = $this->pick(['hubungan_wali'])['hubungan_wali'];
                }
                foreach ($this->ortu_keys('wali') as $f) {
                    $base = str_replace('_wali', '', $f);
                    if ($src) {
                        $orang[$f] = $orang[$base . '_' . $src];
                    } elseif ($sw === 'lainnya') {
                        $orang[$f] = $this->pick([$f])[$f];
                    } else {
                        $orang[$f] = null;
                    }
                }

                $ok = $this->kelola_model->update_core((int) $id, [
                    'user_id'        => (int) ($item['user_id'] ?? 0),
                    'pendaftaran_id' => (int) $id,
                    'nama_lengkap'   => trim((string) $this->input->post('nama_lengkap', true)),
                    'email'          => strtolower(trim((string) $this->input->post('email', true))),
                    'no_wa'          => trim((string) $this->input->post('no_wa', true)),
                    'jenjang'        => trim((string) $this->input->post('jenjang', true)),
                    'biodata'        => $biodata,
                    'alamat'         => $alamat,
                    'orang_tua'      => $orang,
                    'sekolah'        => $sekolah,
                ]);

                if ($ok) {
                    $itemSesudah = $this->kelola_model->get_detail((int) $id);

                    audit_log(
                        'UPDATE',
                        'Admin memperbarui data pendaftar ' .
                            ($itemSesudah['nama_lengkap'] ?? $dataSebelumAudit['nama_lengkap'] ?? '') . '.',
                        'pendaftaran',
                        (int) $id,
                        $dataSebelumAudit,
                        [
                            'nama_lengkap' => $itemSesudah['nama_lengkap'] ?? null,
                            'email'        => $itemSesudah['email'] ?? null,
                            'no_wa'        => $itemSesudah['no_wa'] ?? null,
                            'jenjang'      => $itemSesudah['jenjang'] ?? null,
                            'bagian_diperbarui' => [
                                'identitas_calon_santri',
                                'biodata_santri',
                                'alamat_santri',
                                'data_orang_tua',
                                'data_sekolah_asal'
                            ]
                        ]
                    );
                }
                $pesanSimpan = $ok
                    ? 'Data pendaftar berhasil diperbarui.'
                    : 'Data pendaftar gagal diperbarui: ' . $this->kelola_model->last_update_error_message();
                $this->session->set_flashdata($ok ? 'success' : 'error', $pesanSimpan);
                redirect('admin/kelola-pendaftar/detail/' . (int) $id . '?page=' . $returnPage);
                return;
            }

            $item = $this->overlay($this->kelola_model->get_detail((int) $id));
        }

        $data = [
            'settings'      => $this->settings,
            'title'         => 'Edit Pendaftar',
            'active_menu'   => 'kelola-pendaftar',
            'item'          => $item,
            'return_page'   => $returnPage,
            'opsi'          => $this->opsi(),
            'opsi_jenjang_sekolah' => $this->pendaftaran_model->opsi_jenjang_sekolah($item['jenjang'] ?? ''),
            'pola_madrasah' => $this->pendaftaran_model->pola_madrasah,
        ];

        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/pendaftar/kelola_pendaftar/edit', $data);
        $this->load->view('admin/layouts/footer', $data);
    }

    public function reset_password($id = 0)
    {
        $item = $this->kelola_model->get_detail((int) $id);
        if (!$item) {
            show_404();
            return;
        }
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode tidak diizinkan.', 405);
            return;
        }

        $this->form_validation->set_rules('password_baru', 'Password baru', 'required|min_length[8]|max_length[72]');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            redirect('admin/kelola-pendaftar/detail/' . (int) $id);
            return;
        }

        $ok = $this->kelola_model->reset_password((int) $item['user_id'], $this->input->post('password_baru', false));
        if ($ok) {
            audit_log(
                'RESET_PASSWORD',
                'Admin mereset password akun pendaftar ' .
                    ($item['nama_lengkap'] ?? '') . '.',
                'users',
                (int) $item['user_id']
            );
        }
        $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Password akun berhasil direset.' : 'Gagal mereset password.');
        redirect('admin/kelola-pendaftar/detail/' . (int) $id);
    }

    /* ------------------------------------------------------------------
     * Ekspor Excel (data lengkap calon santri)
     * ----------------------------------------------------------------*/

    /**
     * Definisi kolom Excel.
     * Tiap grup: [judul grup, warna gelap (judul grup), warna terang (header kolom), daftar kolom].
     * Tiap kolom: [header, key data, tipe, lebar].
     */
    private function export_columns()
    {
        $orang = function ($k) {
            return [
                ['Status', 'status_' . $k, 'label', 16],
                ['Nama Lengkap', 'nama_' . $k, 'name', 28],
                ['NIK', 'nik_' . $k, 'string', 20],
                ['Tempat Lahir', 'tempat_lahir_' . $k, 'text', 24],
                ['Tanggal Lahir', 'tanggal_lahir_' . $k, 'date', 14],
                ['Pendidikan', 'pendidikan_' . $k, 'text', 16],
                ['Pekerjaan', 'pekerjaan_' . $k, 'text', 20],
                ['Penghasilan', 'penghasilan_' . $k, 'money', 16],
                ['No. WhatsApp', 'no_wa_' . $k, 'string', 16],
            ];
        };

        return [
            ['IDENTITAS & PENDAFTARAN', '1F4E79', 'DDEBF7', [
                ['No.', '_no', 'no', 6],
                ['No. Pendaftaran', 'no_pendaftaran', 'text', 22],
                ['Nama Lengkap', 'nama_lengkap', 'name', 30],
                ['NISN', 'nisn', 'string', 14],
                ['Email', 'email', 'text', 30],
                ['No. WhatsApp', 'no_wa', 'string', 16],
                ['Jenjang', 'jenjang', 'center', 10],
                ['Tahun Ajaran', 'tahun_ajaran', 'center', 13],
                ['Gelombang', 'gelombang', 'int', 11],
                ['Tanggal Daftar', 'created_at', 'datetime', 18],
                ['Tanggal Kirim', 'tanggal_kirim', 'datetime', 18],
            ]],
            ['STATUS SELEKSI', '7F6000', 'FFF2CC', [
                ['Status Pendaftaran', 'status_pendaftaran', 'label', 18],
                ['Hasil Administrasi', 'hasil_administrasi', 'label', 18],
                ['Hasil Tes', 'hasil_tes', 'label', 18],
                ['Status Akhir', 'status_akhir', 'label', 16],
                ['Tanggal Diterima', 'tanggal_diterima', 'datetime', 18],
            ]],
            ['BIODATA SANTRI', '375623', 'E2EFDA', [
                ['NIK', 'nik', 'string', 20],
                ['No. KK', 'nomor_kk', 'string', 20],
                ['Tempat Lahir', 'tempat_lahir', 'text', 24],
                ['Tanggal Lahir', 'tanggal_lahir', 'date', 14],
                ['Jenis Kelamin', 'jenis_kelamin', 'jk', 14],
                ['Agama', 'agama', 'text', 12],
                ['Kewarganegaraan', 'kewarganegaraan', 'text', 16],
                ['Anak Ke', 'anak_ke', 'int', 9],
                ['Jumlah Saudara', 'jumlah_saudara', 'int', 14],
                ['Hobi', 'hobi', 'text', 20],
                ['Kebutuhan Khusus', 'kebutuhan_khusus', 'text', 20],
            ]],
            ['ALAMAT SANTRI', '7030A0', 'E4DFEC', [
                ['Alamat Lengkap', 'alamat_lengkap', 'wrap', 50],
                ['Alamat Jalan', 'alamat_jalan', 'text', 28],
                ['RT', 'rt', 'string', 6],
                ['RW', 'rw', 'string', 6],
                ['Desa/Kelurahan', 'desa_kelurahan', 'text', 20],
                ['Kecamatan', 'kecamatan', 'text', 18],
                ['Kabupaten/Kota', 'kabupaten_kota', 'text', 22],
                ['Provinsi', 'provinsi', 'text', 18],
                ['Kode Pos', 'kode_pos', 'string', 10],
            ]],
            ['DATA AYAH', 'C55A11', 'FCE4D6', $orang('ayah')],
            ['DATA IBU', 'A61C5D', 'F4D6E4', $orang('ibu')],
            ['DATA WALI', '1F6F78', 'D5ECEF', $orang('wali')],
            ['ASAL SEKOLAH', '404040', 'E7E6E6', [
                ['Nama Sekolah', 'nama_sekolah', 'text', 32],
                ['NPSN', 'npsn', 'string', 12],
                ['NSM', 'nsm', 'string', 16],
                ['Jenjang Sekolah', 'jenjang_sekolah', 'text', 16],
                ['Status Sekolah', 'status_sekolah', 'label', 14],
                ['Kecamatan', 'kecamatan_sekolah', 'text', 18],
                ['Kabupaten/Kota', 'kabupaten_sekolah', 'text', 22],
                ['Provinsi', 'provinsi_sekolah', 'text', 18],
                ['Tahun Lulus', 'tahun_lulus', 'int', 12],
            ]],
        ];
    }

    /** Gabungkan komponen alamat menjadi satu baris. */
    private function gabung_alamat(array $r)
    {
        $parts = [];
        $jalan = trim((string) ($r['alamat_jalan'] ?? ''));
        if ($jalan !== '') $parts[] = $jalan;

        $rt = trim((string) ($r['rt'] ?? ''));
        $rw = trim((string) ($r['rw'] ?? ''));
        if ($rt !== '' || $rw !== '') {
            $parts[] = 'RT ' . ($rt !== '' ? $rt : '-') . '/RW ' . ($rw !== '' ? $rw : '-');
        }

        $susunan = [['desa_kelurahan', 'Desa/Kel. '], ['kecamatan', 'Kec. '], ['kabupaten_kota', ''], ['provinsi', ''], ['kode_pos', '']];
        foreach ($susunan as $s) {
            $v = trim((string) ($r[$s[0]] ?? ''));
            if ($v !== '') $parts[] = $s[1] . $v;
        }

        return implode(', ', $parts);
    }

    /**
     * Ekspor data lengkap calon santri ke Excel.
     * Parameter GET (opsional): tahun_ajaran, gelombang, jenjang. Kosong = semua.
     */
    public function ekspor_excel()
    {
        $autoload = FCPATH . 'vendor/autoload.php';
        if (!is_file($autoload)) {
            show_error('Composer autoload tidak ditemukan. Instal phpoffice/phpspreadsheet terlebih dahulu.', 500);
            return;
        }
        require_once $autoload;

        if (!class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
            show_error('PhpSpreadsheet belum terpasang.', 500);
            return;
        }

        // 1. Filter ekspor (hanya tahun ajaran, gelombang, jenjang).
        $f = [
            'tahun_ajaran' => trim((string) $this->input->get('tahun_ajaran', true)),
            'gelombang'    => trim((string) $this->input->get('gelombang', true)),
            'jenjang'      => trim((string) $this->input->get('jenjang', true)),
        ];
        if ($f['gelombang'] !== '' && !ctype_digit($f['gelombang'])) $f['gelombang'] = '';
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';

        $rows = $this->kelola_model->export_lengkap($f);
        if (empty($rows)) {
            $this->session->set_flashdata('error', 'Tidak ada data pendaftar untuk filter ekspor yang dipilih.');
            redirect('admin/kelola-pendaftar');
            return;
        }

        audit_log(
            'EXPORT',
            'Admin mengekspor data lengkap calon santri ke Excel sebanyak ' .
                count($rows) . ' data.',
            'pendaftaran',
            null,
            null,
            [
                'format'       => 'XLSX',
                'jumlah_data'  => count($rows),
                'tahun_ajaran' => $f['tahun_ajaran'],
                'gelombang'    => $f['gelombang'],
                'jenjang'      => $f['jenjang']
            ]
        );

        // 2. Susun kolom.
        $groups = $this->export_columns();
        $flat   = [];
        $spans  = [];
        $idx    = 0;
        foreach ($groups as $g) {
            $start = $idx + 1;
            foreach ($g[3] as $c) {
                $idx++;
                $flat[] = [
                    'header' => $c[0], 'key' => $c[1], 'type' => $c[2], 'width' => $c[3],
                    'letter' => \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx),
                ];
            }
            $spans[] = [
                'title' => $g[0], 'dark' => $g[1], 'light' => $g[2],
                'from'  => \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($start),
                'to'    => \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($idx),
            ];
        }
        $lastCol = $flat[count($flat) - 1]['letter'];

        $rowTitle = 1;   // nama pondok
        $rowSub   = 2;   // judul laporan
        $rowInfo  = 3;   // keterangan filter
        $rowGroup = 5;   // band grup
        $rowHead  = 6;   // header kolom
        $rowFirst = 7;   // data pertama
        $rowLast  = $rowFirst + count($rows) - 1;

        $book  = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $book->getActiveSheet();
        $sheet->setTitle('Data Calon Santri');
        $sheet->setShowGridlines(false);
        $book->getDefaultStyle()->getFont()->setName('Arial')->setSize(12);

        $book->getProperties()
            ->setCreator('Panitia PSB')
            ->setTitle('Data Lengkap Calon Santri')
            ->setSubject('Ekspor data calon santri');

        // 3. Judul & keterangan filter.
        $pondok = trim((string) ($this->settings['nama_pesantren'] ?? ''));
        $infoFilter = [
            'Tahun ajaran: ' . ($f['tahun_ajaran'] !== '' ? $f['tahun_ajaran'] : 'Semua'),
            'Gelombang: ' . ($f['gelombang'] !== '' ? $f['gelombang'] : 'Semua'),
            'Jenjang: ' . ($f['jenjang'] !== '' ? $f['jenjang'] : 'Semua'),
            'Total: ' . count($rows) . ' pendaftar',
            'Diekspor: ' . date('d/m/Y H:i'),
        ];
        $sheet->setCellValueExplicit('A' . $rowTitle, $pondok !== '' ? mb_strtoupper($pondok, 'UTF-8') : 'PENERIMAAN SANTRI BARU', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValueExplicit('A' . $rowSub, 'DATA LENGKAP CALON SANTRI', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
        $sheet->setCellValueExplicit('A' . $rowInfo, implode('   |   ', $infoFilter), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);

        // Banner judul: dua baris hijau tua (nama pondok + judul), satu baris hijau muda (keterangan).
        $fillSolid = \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID;
        $sheet->getStyle('A' . $rowTitle . ':' . $lastCol . $rowSub)->getFill()->setFillType($fillSolid)->getStartColor()->setRGB('064E3B');
        $sheet->getStyle('A' . $rowInfo . ':' . $lastCol . $rowInfo)->getFill()->setFillType($fillSolid)->getStartColor()->setRGB('D1FAE5');

        $sheet->getStyle('A' . $rowTitle)->getFont()->setName('Arial')->setBold(true)->setSize(22)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A' . $rowSub)->getFont()->setName('Arial')->setBold(true)->setSize(16)->getColor()->setRGB('A7F3D0');
        $sheet->getStyle('A' . $rowInfo)->getFont()->setName('Arial')->setSize(12)->getColor()->setRGB('065F46');
        $sheet->getStyle('A' . $rowTitle . ':A' . $rowInfo)->getAlignment()
            ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT)
            ->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)
            ->setIndent(1);

        // Garis hijau di bawah banner.
        $sheet->getStyle('A' . $rowInfo . ':' . $lastCol . $rowInfo)->getBorders()->getBottom()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM)->getColor()->setRGB('059669');

        $sheet->getRowDimension($rowTitle)->setRowHeight(36);
        $sheet->getRowDimension($rowSub)->setRowHeight(28);
        $sheet->getRowDimension($rowInfo)->setRowHeight(24);
        $sheet->getRowDimension($rowInfo + 1)->setRowHeight(10);

        // 4. Band grup + header kolom.
        foreach ($spans as $s) {
            $range = $s['from'] . $rowGroup . ':' . $s['to'] . $rowGroup;
            $sheet->setCellValueExplicit($s['from'] . $rowGroup, $s['title'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            if ($s['from'] !== $s['to']) $sheet->mergeCells($range);
            $st = $sheet->getStyle($range);
            $st->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB($s['dark']);
            $st->getFont()->setName('Arial')->setBold(true)->setSize(12)->getColor()->setRGB('FFFFFF');
            $st->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $st->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('FFFFFF');

            $hr = $s['from'] . $rowHead . ':' . $s['to'] . $rowHead;
            $hs = $sheet->getStyle($hr);
            $hs->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB($s['light']);
            $hs->getFont()->setName('Arial')->setBold(true)->setSize(12)->getColor()->setRGB('1F2937');
            $hs->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)->setWrapText(true);
            $hs->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('94A3B8');
        }
        foreach ($flat as $c) {
            $sheet->setCellValueExplicit($c['letter'] . $rowHead, $c['header'], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->getColumnDimension($c['letter'])->setWidth(round($c['width'] * 1.15, 1)); // sedikit lebih lebar untuk font 12
        }
        $sheet->getRowDimension($rowGroup)->setRowHeight(28);
        $sheet->getRowDimension($rowHead)->setRowHeight(40);

        // 5. Isi data.
        $labelMap = ['sama_ayah' => 'Sama dengan ayah', 'sama_ibu' => 'Sama dengan ibu'];
        foreach ($rows as $i => $row) {
            $r = $rowFirst + $i;
            $row['_no'] = $i + 1;
            $row['alamat_lengkap'] = $this->gabung_alamat($row);

            foreach ($flat as $c) {
                $v = $row[$c['key']] ?? null;
                if ($v === null || $v === '') continue;
                $addr = $c['letter'] . $r;

                switch ($c['type']) {
                    case 'no':
                    case 'int':
                        if (is_numeric($v)) $sheet->setCellValueExplicit($addr, (int) $v, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
                        break;
                    case 'money':
                        if (is_numeric($v)) $sheet->setCellValueExplicit($addr, (float) $v, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
                        break;
                    case 'date':
                    case 'datetime':
                        if (strpos((string) $v, '0000-00-00') === 0) break;
                        try {
                            $sheet->setCellValueExplicit($addr, \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel(new \DateTime((string) $v)), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC);
                        } catch (\Exception $e) {
                            $sheet->setCellValueExplicit($addr, (string) $v, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        }
                        break;
                    case 'name':
                        $sheet->setCellValueExplicit($addr, mb_convert_case(mb_strtolower(trim((string) $v), 'UTF-8'), MB_CASE_TITLE, 'UTF-8'), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        break;
                    case 'jk':
                        $sheet->setCellValueExplicit($addr, $v === 'L' ? 'Laki-laki' : ($v === 'P' ? 'Perempuan' : (string) $v), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        break;
                    case 'label':
                        $t = $labelMap[$v] ?? ucfirst(str_replace('_', ' ', (string) $v));
                        $sheet->setCellValueExplicit($addr, $t, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                        break;
                    default: // text, string, center, wrap (selalu teks, aman dari formula & nol di depan tetap ada)
                        $sheet->setCellValueExplicit($addr, (string) $v, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                }
            }
        }

        // 6. Format kolom data.
        $align = \PhpOffice\PhpSpreadsheet\Style\Alignment::class;
        foreach ($flat as $c) {
            $range = $c['letter'] . $rowFirst . ':' . $c['letter'] . $rowLast;
            $st = $sheet->getStyle($range);
            switch ($c['type']) {
                case 'date':
                    $st->getNumberFormat()->setFormatCode('dd/mm/yyyy');
                    $st->getAlignment()->setHorizontal($align::HORIZONTAL_CENTER);
                    break;
                case 'datetime':
                    $st->getNumberFormat()->setFormatCode('dd/mm/yyyy hh:mm');
                    $st->getAlignment()->setHorizontal($align::HORIZONTAL_CENTER);
                    break;
                case 'money':
                    $st->getNumberFormat()->setFormatCode('"Rp" #,##0');
                    $st->getAlignment()->setHorizontal($align::HORIZONTAL_RIGHT);
                    break;
                case 'no':
                case 'int':
                case 'center':
                    $st->getAlignment()->setHorizontal($align::HORIZONTAL_CENTER);
                    break;
                case 'wrap':
                    $st->getAlignment()->setHorizontal($align::HORIZONTAL_LEFT)->setWrapText(true);
                    break;
                default:
                    $st->getAlignment()->setHorizontal($align::HORIZONTAL_LEFT);
            }
        }

        $body = $sheet->getStyle('A' . $rowFirst . ':' . $lastCol . $rowLast);
        $body->getFont()->setName('Arial')->setSize(12);
        $body->getAlignment()->setVertical($align::VERTICAL_CENTER);
        $body->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('CBD5E1');

        // Baris selang-seling.
        for ($r = $rowFirst + 1; $r <= $rowLast; $r += 2) {
            $sheet->getStyle('A' . $r . ':' . $lastCol . $r)->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('F8FAFC');
        }

        // 7. Filter, freeze, cetak.
        $sheet->setAutoFilter('A' . $rowHead . ':' . $lastCol . $rowLast);
        $sheet->freezePane('D' . $rowFirst); // No., No. Pendaftaran, Nama tetap terlihat
        $sheet->getPageSetup()
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A3)
            ->setFitToWidth(1)->setFitToHeight(0);
        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd($rowGroup, $rowHead);
        $sheet->getSheetView()->setZoomScale(85);

        // 8. Kirim file.
        $nama = ['data-calon-santri'];
        if ($f['tahun_ajaran'] !== '') $nama[] = $f['tahun_ajaran'];
        if ($f['gelombang'] !== '')    $nama[] = 'gel' . $f['gelombang'];
        if ($f['jenjang'] !== '')      $nama[] = $f['jenjang'];
        $nama[] = date('Ymd-His');
        $filename = preg_replace('/[^A-Za-z0-9_\-]/', '-', implode('_', $nama)) . '.xlsx';

        if (ob_get_length()) ob_end_clean();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0, no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($book);
        $writer->save('php://output');
        $book->disconnectWorksheets();
        unset($book);
        exit;
    }

    /** Identitas pondok diambil dari $this->settings (sudah dimuat oleh MY_Controller). */
    private function get_identitas_pondok()
    {
        $settings = $this->settings;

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

    public function formulir_pdf($id = 0)
    {
        $this->load->helper('psb_pdf');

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

        // Ambil data pendaftaran beserta seluruh detailnya
        $item = $this->kelola_model->get_detail((int) $id);

        if (!$item) {
            show_404();
            return;
        }

        // Identitas pondok
        $item['identitas_pondok'] = $this->get_identitas_pondok();

        // View bersama (dimuat sebagai string untuk Dompdf)
        $html = $this->load->view(
            'shared/formulir_pdf',
            ['item' => $item, 'settings' => $this->settings],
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

        audit_log(
            'EXPORT',
            'Admin membuka formulir pendaftaran PDF milik ' .
                ($item['nama_lengkap'] ?? '') . '.',
            'pendaftaran',
            (int) $id,
            null,
            [
                'format'         => 'PDF',
                'no_pendaftaran' => $item['no_pendaftaran'] ?? null,
                'nama_lengkap'   => $item['nama_lengkap'] ?? null
            ]
        );

        $nomor = preg_replace(
            '/[^A-Za-z0-9\_-]/',
            '-',
            $item['no_pendaftaran'] ?? $id
        );

        psb_stream_pdf($pdf, 'Formulir-' . $nomor . '.pdf');
    }
}

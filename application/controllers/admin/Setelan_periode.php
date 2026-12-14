<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setelan_periode extends MY_Controller
{
    /** Kolom tanggal opsional. */
    private $optional_date_fields = [
        'tanggal_mulai_seleksi_administrasi',
        'tanggal_selesai_seleksi_administrasi',
        'tanggal_mulai_daftar_ulang',
        'tanggal_selesai_daftar_ulang',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('admin/Setelan_periode_model');

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            return;
        }
        if (!in_array((string) $this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            show_error('Anda tidak memiliki izin untuk mengakses halaman ini.', 403, 'Akses Ditolak');
        }
        if (!$this->db->table_exists('periode_pendaftaran')) {
            show_error('Tabel periode_pendaftaran tidak ditemukan.', 500);
        }
    }

    /* ------------------------------------------------------------------
     * Halaman
     * ----------------------------------------------------------------*/

    /** Daftar periode. */
    public function index()
    {
        // Kompatibilitas tautan lama: /periode?edit=ID
        $legacy_edit = (int) $this->input->get('edit');
        if ($legacy_edit > 0) {
            redirect('admin/setelan/periode/edit/' . $legacy_edit);
            return;
        }

        $data = $this->layout_data('Periode Pendaftaran');
        $data['periods'] = $this->Setelan_periode_model->get_all();

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/setelan/periode/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /** Form periode baru. */
    public function tambah()
    {
        $data = $this->layout_data('Tambah Periode');
        $data['is_edit'] = false;
        $data['period']  = $this->apply_old_input($this->blank_period());
        $data['errors']  = (array) $this->session->flashdata('form_errors');

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/setelan/periode/form', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /** Form ubah periode. */
    public function edit($id = 0)
    {
        $id = (int) $id;
        $period = $id > 0 ? $this->Setelan_periode_model->get_by_id($id) : null;

        if (!$period) {
            $this->session->set_flashdata('error', 'Data periode tidak ditemukan.');
            redirect('admin/setelan/periode');
            return;
        }

        $data = $this->layout_data('Ubah Periode');
        $data['is_edit'] = true;
        $data['period']  = $this->apply_old_input($period);
        $data['errors']  = (array) $this->session->flashdata('form_errors');

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/setelan/periode/form', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /* ------------------------------------------------------------------
     * Aksi
     * ----------------------------------------------------------------*/

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $id = (int) $this->input->post('id');

        // Ambil snapshot sebelum perubahan.
        $periodeSebelum = $id > 0
            ? $this->Setelan_periode_model->get_by_id($id)
            : null;

        $this->rules();

        if (!$this->form_validation->run()) {
            $this->back_to_form(
                $id,
                array_values($this->form_validation->error_array())
            );
            return;
        }

        $d = [
            'nama_periode' => trim((string) $this->input->post('nama_periode', TRUE)),
            'tahun_ajaran' => trim((string) $this->input->post('tahun_ajaran', TRUE)),
            'gelombang' => (int) $this->input->post('gelombang'),
            'tanggal_mulai' => $this->input->post('tanggal_mulai', TRUE),
            'tanggal_selesai' => $this->input->post('tanggal_selesai', TRUE),
            'tanggal_mulai_seleksi_administrasi' => $this->optional_date('tanggal_mulai_seleksi_administrasi'),
            'tanggal_selesai_seleksi_administrasi' => $this->optional_date('tanggal_selesai_seleksi_administrasi'),
            'tanggal_mulai_daftar_ulang' => $this->optional_date('tanggal_mulai_daftar_ulang'),
            'tanggal_selesai_daftar_ulang' => $this->optional_date('tanggal_selesai_daftar_ulang'),
            'biaya_pendaftaran' => (float) $this->input->post('biaya_pendaftaran'),
            'biaya_daftar_ulang' => (float) $this->input->post('biaya_daftar_ulang'),
            'status' => $this->input->post('status', TRUE),
            'deskripsi' => trim((string) $this->input->post('deskripsi', TRUE)),
            'catatan_admin' => trim((string) $this->input->post('catatan_admin', TRUE)),
            'updated_by' => (int) $this->session->userdata('user_id') ?: null,
        ];

        $errors = [];

        if ($d['tanggal_selesai'] < $d['tanggal_mulai']) {
            $errors[] = 'Tanggal selesai pendaftaran tidak boleh mendahului tanggal mulai.';
        }

        if (
            $d['tanggal_mulai_seleksi_administrasi'] &&
            $d['tanggal_selesai_seleksi_administrasi'] &&
            $d['tanggal_selesai_seleksi_administrasi'] < $d['tanggal_mulai_seleksi_administrasi']
        ) {
            $errors[] = 'Tanggal selesai seleksi administrasi tidak boleh mendahului tanggal mulai.';
        }

        if (
            $d['tanggal_mulai_daftar_ulang'] &&
            $d['tanggal_selesai_daftar_ulang'] &&
            $d['tanggal_selesai_daftar_ulang'] < $d['tanggal_mulai_daftar_ulang']
        ) {
            $errors[] = 'Tanggal selesai daftar ulang tidak boleh mendahului tanggal mulai.';
        }

        if ($this->Setelan_periode_model->combination_exists(
            $d['tahun_ajaran'],
            $d['gelombang'],
            $id
        )) {
            $errors[] = 'Tahun ajaran dan gelombang tersebut sudah digunakan oleh periode lain.';
        }

        if ($errors) {
            $this->back_to_form($id, $errors);
            return;
        }

        if ($id > 0) {
            $ok = $this->Setelan_periode_model->update($id, $d);
            $message = 'Periode pendaftaran berhasil diperbarui.';
        } else {
            $d['created_by'] = (int) $this->session->userdata('user_id') ?: null;
            $ok = $this->Setelan_periode_model->insert($d);
            $message = 'Periode pendaftaran berhasil ditambahkan.';
        }

        if (!$ok) {
            $this->back_to_form(
                $id,
                ['Periode gagal disimpan. Periksa log aplikasi dan relasi database.']
            );
            return;
        }

        $userId = (int) $this->session->userdata('user_id');

        // Ambil ID dan data periode setelah penyimpanan.
        $periodeId = $id > 0
            ? $id
            : (int) $this->db->insert_id();

        $periodeSesudah = $this->Setelan_periode_model->get_by_id($periodeId);

        if ($periodeSesudah) {
            $dataSesudah = (array) $periodeSesudah;

            $dataSebelum = $periodeSebelum
                ? (array) $periodeSebelum
                : null;

            audit_log(
                $id > 0 ? 'UPDATE' : 'CREATE',
                ($id > 0
                    ? 'Admin memperbarui periode pendaftaran "'
                    : 'Admin menambahkan periode pendaftaran "') .
                    $periodeSesudah->nama_periode . '".',
                'periode_pendaftaran',
                $periodeId,
                $dataSebelum,
                $dataSesudah,
                $userId
            );
        }

        $this->session->set_flashdata('success', $message);
        redirect('admin/setelan/periode');
    }

    /** Tampilkan / sembunyikan periode (AJAX POST). Autentikasi dan role sudah dicek di constructor. */
    public function toggle_tampilkan($id = null)
    {
        if (
            !$this->input->is_ajax_request() ||
            strtoupper($this->input->method()) !== 'POST'
        ) {
            show_404();
            return;
        }

        $id = (int) $id;
        $tampilkan = $this->input->post('tampilkan');

        if ($id <= 0 || !in_array((string) $tampilkan, ['0', '1'], true)) {
            return $this->_json_tampilkan([
                'success' => false,
                'message' => 'Permintaan tidak valid.'
            ], 400);
        }

        $periodeSebelum = $this->Setelan_periode_model->get_by_id($id);

        if (!$periodeSebelum) {
            return $this->_json_tampilkan([
                'success' => false,
                'message' => 'Data periode tidak ditemukan.'
            ], 404);
        }

        // Periode yang sebelumnya ditampilkan.
        $periodeAktifSebelum = $this->Setelan_periode_model->get_periode_tampil();

        $result = $this->Setelan_periode_model->set_tampilkan(
            $id,
            (int) $tampilkan
        );

        if (!$result) {
            return $this->_json_tampilkan([
                'success' => false,
                'message' => 'Gagal memperbarui tampilan periode.'
            ], 500);
        }

        $periodeSesudah = $this->Setelan_periode_model->get_by_id($id);
        $periodeAktifSesudah = $this->Setelan_periode_model->get_periode_tampil();

        $userId = (int) $this->session->userdata('user_id');

        audit_log(
            'UPDATE',
            'Admin ' . ((int) $tampilkan === 1
                ? 'menampilkan'
                : 'menyembunyikan') .
                ' periode pendaftaran "' . $periodeSebelum->nama_periode . '".',
            'periode_pendaftaran',
            $id,
            [
                'periode' => (array) $periodeSebelum,
                'periode_aktif_sebelumnya' => $periodeAktifSebelum
                    ? (array) $periodeAktifSebelum
                    : null
            ],
            [
                'periode' => $periodeSesudah
                    ? (array) $periodeSesudah
                    : null,
                'periode_aktif_sesudah' => $periodeAktifSesudah
                    ? (array) $periodeAktifSesudah
                    : null
            ],
            $userId
        );

        return $this->_json_tampilkan([
            'success' => true,
            'message' => (int) $tampilkan === 1
                ? 'Periode berhasil ditampilkan.'
                : 'Periode berhasil disembunyikan.',
            'id' => $id,
            'tampilkan' => (int) $tampilkan
        ]);
    }

    private function _json_tampilkan($data, $status = 200)
    {
        if ($this->config->item('csrf_protection')) {
            $data['csrf_name'] = $this->security->get_csrf_token_name();
            $data['csrf_hash'] = $this->security->get_csrf_hash();
        }

        return $this->output
            ->set_status_header($status)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($data));
    }

    public function hapus($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $id = (int) $id;

        $periode = $this->Setelan_periode_model->get_by_id($id);

        if (!$id || !$periode) {
            $this->session->set_flashdata(
                'error',
                'Data periode tidak ditemukan atau sudah dihapus.'
            );

            redirect('admin/setelan/periode');
            return;
        }

        $result = $this->Setelan_periode_model->delete($id);

        if ($result['status']) {
            audit_log(
                'DELETE',
                'Admin menghapus periode pendaftaran "' .
                    $periode->nama_periode . '".',
                'periode_pendaftaran',
                $id,
                (array) $periode,
                null,
                (int) $this->session->userdata('user_id')
            );
        }

        $this->session->set_flashdata(
            $result['status'] ? 'success' : 'error',
            $result['message']
        );

        redirect('admin/setelan/periode');
    }

    /* ------------------------------------------------------------------
     * Validasi
     * ----------------------------------------------------------------*/

    private function rules()
    {
        $this->form_validation->set_rules('nama_periode', 'Nama periode', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('tahun_ajaran', 'Tahun ajaran', 'required|trim|max_length[20]');
        $this->form_validation->set_rules('gelombang', 'Gelombang', 'required|integer|greater_than_equal_to[1]|less_than_equal_to[255]');
        $this->form_validation->set_rules('tanggal_mulai', 'Tanggal mulai pendaftaran', 'required|callback_valid_date');
        $this->form_validation->set_rules('tanggal_selesai', 'Tanggal selesai pendaftaran', 'required|callback_valid_date');
        foreach ($this->optional_date_fields as $field) {
            $this->form_validation->set_rules($field, ucfirst(str_replace('_', ' ', $field)), 'callback_optional_valid_date');
        }
        $this->form_validation->set_rules('biaya_pendaftaran', 'Biaya pendaftaran', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('biaya_daftar_ulang', 'Biaya daftar ulang', 'required|numeric|greater_than_equal_to[0]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[belum_dibuka,dibuka,ditutup]');
    }

    public function valid_date($value)
    {
        $date = DateTime::createFromFormat('!Y-m-d', (string) $value);
        $valid = $date && $date->format('Y-m-d') === $value;
        if (!$valid) $this->form_validation->set_message('valid_date', '{field} harus berupa tanggal yang valid.');
        return $valid;
    }

    public function optional_valid_date($value)
    {
        if ($value === '' || $value === null) return TRUE;
        $valid = $this->valid_date($value);
        if (!$valid) $this->form_validation->set_message('optional_valid_date', '{field} harus berupa tanggal yang valid.');
        return $valid;
    }

    /* ------------------------------------------------------------------
     * Helper
     * ----------------------------------------------------------------*/

    private function layout_data($title)
    {
        return [
            'settings'     => $this->settings,
            'admin_name'   => $this->session->userdata('nama_lengkap') ?: $this->session->userdata('username') ?: 'Administrator',
            'admin_role'   => $this->session->userdata('role') ?: 'admin',
            'title'   => $title,
            'active_menu'  => 'periode-pendaftaran',
            'active_group' => 'setelan',
        ];
    }

    private function blank_period()
    {
        return (object) [
            'id' => '', 'nama_periode' => '', 'tahun_ajaran' => '', 'gelombang' => 1,
            'tanggal_mulai' => '', 'tanggal_selesai' => '',
            'tanggal_mulai_seleksi_administrasi' => '', 'tanggal_selesai_seleksi_administrasi' => '',
            'tanggal_mulai_daftar_ulang' => '', 'tanggal_selesai_daftar_ulang' => '',
            'biaya_pendaftaran' => '0', 'biaya_daftar_ulang' => '0',
            'status' => 'belum_dibuka', 'deskripsi' => '', 'catatan_admin' => '',
        ];
    }

    /** Timpa data dengan isian terakhir (jika validasi sebelumnya gagal). */
    private function apply_old_input($period)
    {
        $old = $this->session->flashdata('form_old');
        if (is_array($old)) {
            foreach ($old as $key => $val) {
                if (property_exists($period, $key) && is_scalar($val)) {
                    $period->$key = (string) $val;
                }
            }
        }
        return $period;
    }

    /** Kembali ke form dengan pesan error dan isian yang sudah diketik. */
    private function back_to_form($id, array $errors)
    {
        $old = [];
        foreach ((array) $this->input->post(NULL, TRUE) as $key => $val) {
            if (is_scalar($val) && $key !== $this->security->get_csrf_token_name()) {
                $old[$key] = (string) $val;
            }
        }
        $this->session->set_flashdata('form_errors', $errors);
        $this->session->set_flashdata('form_old', $old);
        redirect($id > 0 ? 'admin/setelan/periode/edit/' . $id : 'admin/setelan/periode/tambah');
    }

    private function optional_date($key)
    {
        $value = trim((string) $this->input->post($key, TRUE));
        return $value === '' ? null : $value;
    }
}
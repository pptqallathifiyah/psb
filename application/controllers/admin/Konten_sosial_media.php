<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Konten_sosial_media extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('admin/Sosial_media_model');

        // Sesuaikan hanya jika nama session autentikasi di proyek berbeda.
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }

        $role = (string) $this->session->userdata('role');
        if (!in_array($role, ['admin', 'superadmin'], true)) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }
    }

    /* ------------------------------------------------------------------
     * Halaman
     * ----------------------------------------------------------------*/

    /** Daftar sosial media (dengan pencarian dan filter status). */
    public function index()
    {
        // Kompatibilitas tautan lama: ?edit=ID
        $legacyEdit = (int) $this->input->get('edit');
        if ($legacyEdit > 0) {
            redirect('admin/konten/sosial-media/edit/' . $legacyEdit);
            return;
        }

        $filters = $this->remember_admin_filters('konten_sosial_media', ['keyword' => '', 'status' => ''])['filters'];
        $keyword = $filters['keyword'];
        $status = $filters['status'];
        if (!in_array($status, ['', 'aktif', 'nonaktif'], true)) {
            $status = '';
        }

        $data = $this->layout_data('Sosial Media');
        $data['keyword'] = $keyword;
        $data['status_filter'] = $status;
        $data['items'] = $this->Sosial_media_model->get_all($keyword, $status);
        $data['total'] = $this->Sosial_media_model->count_all();
        $data['total_aktif'] = $this->Sosial_media_model->count_by_status(1);
        $data['total_nonaktif'] = $this->Sosial_media_model->count_by_status(0);

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/konten/sosial_media/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /** Form tambah. */
    public function tambah()
    {
        $item = (object) [
            'id' => 0,
            'nama_platform' => '',
            'url' => '',
            'icon' => '',
            'urutan' => (int) $this->Sosial_media_model->count_all() + 1,
            'aktif' => 1,
        ];

        $data = $this->layout_data('Tambah Sosial Media');
        $data['is_edit'] = false;
        $data['item'] = $this->apply_old_input($item);
        $data['errors'] = (array) $this->session->flashdata('form_errors');

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/konten/sosial_media/form', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /** Form ubah. */
    public function edit($id = 0)
    {
        $id = (int) $id;
        $item = $id > 0 ? $this->Sosial_media_model->get_by_id($id) : null;

        if (!$item) {
            $this->session->set_flashdata('error', 'Data sosial media tidak ditemukan.');
            redirect('admin/konten/sosial-media');
            return;
        }

        $data = $this->layout_data('Ubah Sosial Media');
        $data['is_edit'] = true;
        $data['item'] = $this->apply_old_input($item);
        $data['errors'] = (array) $this->session->flashdata('form_errors');

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/konten/sosial_media/form', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /* ------------------------------------------------------------------
     * Aksi
     * ----------------------------------------------------------------*/

    public function simpan()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $id = (int) $this->input->post('id');
        $existing = $id > 0 ? $this->Sosial_media_model->get_by_id($id) : null;

        if ($id > 0 && !$existing) {
            show_404();
            return;
        }

        $this->form_validation->set_rules('nama_platform', 'Nama platform', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('url', 'URL akun', 'required|trim|max_length[500]|callback_valid_url');
        $this->form_validation->set_rules('icon', 'Nama ikon', 'trim|max_length[100]');
        $this->form_validation->set_rules('urutan', 'Urutan tampil', 'required|integer|greater_than_equal_to[0]');

        if (!$this->form_validation->run()) {
            $this->back_to_form($id, array_values($this->form_validation->error_array()));
            return;
        }

        // Snapshot sebelum perubahan
        $dataSebelum = null;

        if ($existing) {
            $dataSebelum = [
                'nama_platform' => $existing->nama_platform,
                'url' => $existing->url,
                'icon' => $existing->icon,
                'urutan' => (int) $existing->urutan,
                'aktif' => (int) $existing->aktif,
            ];
        }

        $payload = [
            'nama_platform' => trim((string) $this->input->post('nama_platform', true)),
            'url' => trim((string) $this->input->post('url', true)),
            'icon' => trim((string) $this->input->post('icon', true)) ?: null,
            'urutan' => (int) $this->input->post('urutan'),
            'aktif' => $this->input->post('aktif') === '1' ? 1 : 0,
        ];

        $saved = $id > 0
            ? $this->Sosial_media_model->update($id, $payload)
            : $this->Sosial_media_model->insert($payload);

        if (!$saved) {
            $this->back_to_form($id, ['Data sosial media gagal disimpan. Periksa koneksi database lalu coba lagi.']);
            return;
        }

        // Ambil ID dan data terbaru
        $referensiId = $id > 0 ? $id : (int) $this->db->insert_id();
        $itemSesudah = $this->Sosial_media_model->get_by_id($referensiId);

        $dataSesudah = $itemSesudah ? [
            'nama_platform' => $itemSesudah->nama_platform,
            'url' => $itemSesudah->url,
            'icon' => $itemSesudah->icon,
            'urutan' => (int) $itemSesudah->urutan,
            'aktif' => (int) $itemSesudah->aktif,
        ] : $payload;

        audit_log(
            $id > 0 ? 'UPDATE' : 'CREATE',
            $id > 0
                ? 'Admin memperbarui sosial media: '.$payload['nama_platform']
                : 'Admin menambahkan sosial media: '.$payload['nama_platform'],
            'sosial_media',
            $referensiId,
            $dataSebelum,
            $dataSesudah,
            (int) $this->session->userdata('user_id')
        );

        $this->session->set_flashdata(
            'success',
            $id > 0 ? 'Sosial media berhasil diperbarui.' : 'Sosial media berhasil ditambahkan.'
        );

        redirect('admin/konten/sosial-media');
    }

    public function ubah_status($id = null)
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $id = (int) $id;
        $item = $this->Sosial_media_model->get_by_id($id);

        if (!$item) {
            show_404();
            return;
        }

        $aktifSebelum = (int) $item->aktif;
        $aktifSesudah = $aktifSebelum ? 0 : 1;

        if ($this->Sosial_media_model->update($id, ['aktif' => $aktifSesudah])) {

            if ($aktifSebelum !== $aktifSesudah) {
                audit_log(
                    'UPDATE',
                    'Admin '.($aktifSesudah ? 'mengaktifkan' : 'menonaktifkan').' sosial media: '.$item->nama_platform,
                    'sosial_media',
                    $id,
                    [
                        'aktif' => $aktifSebelum,
                    ],
                    [
                        'aktif' => $aktifSesudah,
                    ],
                    (int) $this->session->userdata('user_id')
                );
            }

            $this->session->set_flashdata(
                'success',
                $aktifSesudah ? 'Sosial media diaktifkan.' : 'Sosial media dinonaktifkan.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Status sosial media gagal diubah.'
            );
        }

        redirect('admin/konten/sosial-media');
    }

    public function hapus($id = null)
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $id = (int) $id;
        $item = $this->Sosial_media_model->get_by_id($id);

        if (!$item) {
            show_404();
            return;
        }

        // Snapshot sebelum penghapusan
        $dataSebelum = [
            'nama_platform' => $item->nama_platform,
            'url' => $item->url,
            'icon' => $item->icon,
            'urutan' => (int) $item->urutan,
            'aktif' => (int) $item->aktif,
        ];

        if ($this->Sosial_media_model->delete($id)) {

            audit_log(
                'DELETE',
                'Admin menghapus sosial media: '.$item->nama_platform,
                'sosial_media',
                $id,
                $dataSebelum,
                null,
                (int) $this->session->userdata('user_id')
            );

            $this->session->set_flashdata(
                'success',
                'Data sosial media berhasil dihapus.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Data sosial media gagal dihapus.'
            );
        }

        redirect('admin/konten/sosial-media');
    }

    /* ------------------------------------------------------------------
     * Validasi
     * ----------------------------------------------------------------*/

    public function valid_url($value)
    {
        if (filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower((string) parse_url($value, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return true;
        }
        $this->form_validation->set_message('valid_url', '{field} harus berupa tautan lengkap yang diawali http:// atau https://.');
        return false;
    }

    /* ------------------------------------------------------------------
     * Helper
     * ----------------------------------------------------------------*/

    private function layout_data($title)
    {
        return [
            'settings' => $this->settings,
            'title' => $title,
            'active_menu' => 'sosial-media',
            'active_group' => 'konten',
        ];
    }

    /** Timpa data dengan isian terakhir jika validasi sebelumnya gagal. */
    private function apply_old_input($item)
    {
        $old = $this->session->flashdata('form_old');
        if (is_array($old)) {
            foreach (['nama_platform', 'url', 'icon', 'urutan'] as $key) {
                if (isset($old[$key]) && is_scalar($old[$key])) {
                    $item->$key = (string) $old[$key];
                }
            }
            // Checkbox yang tidak dicentang tidak ikut terkirim.
            $item->aktif = (isset($old['aktif']) && $old['aktif'] === '1') ? 1 : 0;
        }
        return $item;
    }

    /** Kembali ke form dengan daftar error dan isian yang sudah diketik. */
    private function back_to_form($id, array $errors)
    {
        $old = [];
        foreach ((array) $this->input->post(null, true) as $key => $val) {
            if (is_scalar($val) && $key !== $this->security->get_csrf_token_name()) {
                $old[$key] = (string) $val;
            }
        }
        $this->session->set_flashdata('form_errors', $errors);
        $this->session->set_flashdata('form_old', $old);
        redirect($id > 0 ? 'admin/konten/sosial-media/edit/' . $id : 'admin/konten/sosial-media/tambah');
    }
}

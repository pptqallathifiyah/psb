<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Profil_model');

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            return;
        }

        $role = (string) $this->session->userdata('role');
        if (!in_array($role, ['admin', 'superadmin'], true)) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
        }
    }

    private function current_user_id()
    {
        // Sesuaikan hanya jika sistem login menyimpan ID dengan nama session berbeda.
        return (int) ($this->session->userdata('user_id') ?: $this->session->userdata('id'));
    }

    private function layout_data($title, $active_menu)
    {
        return [
            'title' => $title,
            'page_title' => $title,

            // Gunakan nama lengkap sebagai identitas admin.
            'admin_name' => $this->session->userdata('nama_lengkap')
                ?: $this->session->userdata('username')
                ?: 'Administrator',

            'admin_role' => $this->session->userdata('role') ?: 'admin',
            'active_menu' => $active_menu,
            'active_group' => 'profil',
        ];
    }

    public function index()
    {
        $id = $this->current_user_id();
        if ($id < 1) {
            show_error('Sesi pengguna tidak memiliki ID yang valid. Periksa konfigurasi session login.', 401);
            return;
        }

        $user = $this->Profil_model->get_user($id);
        if (!$user) {
            show_error('Data akun tidak ditemukan.', 404);
            return;
        }

        $data = array_merge($this->layout_data('Profil Admin', 'profil-admin'), [
            'user' => $user,
        ]);

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/profil/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function simpan()
    {
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $id = $this->current_user_id();
        $user = $this->Profil_model->get_user($id);
        if (!$user) {
            show_error('Data akun tidak ditemukan.', 404);
            return;
        }

        $username = trim((string) $this->input->post('username', true));
        $nama_lengkap = trim((string) $this->input->post('nama_lengkap', true));
        $email = trim((string) $this->input->post('email', true));
        $no_hp = trim((string) $this->input->post('no_hp', true));

        $this->form_validation->set_data([
            'username' => $username,
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'no_hp' => $no_hp,
        ]);
        $this->form_validation->set_rules('username', 'Username', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('nama_lengkap', 'Nama lengkap', 'required|min_length[3]|max_length[150]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[190]');
        $this->form_validation->set_rules('no_hp', 'Nomor HP', 'trim|max_length[25]|regex_match[/^[0-9+() .-]*$/]');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('error', strip_tags(validation_errors("", " ")) ?: 'Periksa kembali data profil.');
            redirect('admin/profil');
            return;
        }

        if ($this->Profil_model->username_exists($username, $id)) {
            $this->session->set_flashdata('error', 'Username sudah digunakan akun lain.');
            redirect('admin/profil');
            return;
        }

        if ($email !== '' && $this->Profil_model->email_exists($email, $id)) {
            $this->session->set_flashdata('error', 'Email sudah digunakan akun lain.');
            redirect('admin/profil');
            return;
        }

        $saved = $this->Profil_model->update_profile(
            $id,
            $username,
            $nama_lengkap,
            $email !== '' ? $email : null,
            $no_hp !== '' ? $no_hp : null
        );
        if ($saved) {
            // Sinkronisasi identitas admin setelah profil diperbarui.
            $this->session->set_userdata([
                'username'      => $username,
                'nama_lengkap'  => $nama_lengkap,
                'admin_name'    => $nama_lengkap,
                'nama'          => $nama_lengkap,
                'name'          => $nama_lengkap,
            ]);

            $this->session->set_flashdata(
                'success',
                'Profil berhasil diperbarui.'
            );
        } else {
            $this->session->set_flashdata('error', 'Profil gagal diperbarui atau tidak ada perubahan.');
        }
        redirect('admin/profil');
    }

    public function ganti_password()
    {
        $id = $this->current_user_id();
        if ($id < 1) {
            show_error('Sesi pengguna tidak memiliki ID yang valid. Periksa konfigurasi session login.', 401);
            return;
        }

        $user = $this->Profil_model->get_user($id);
        if (!$user) {
            show_error('Data akun tidak ditemukan.', 404);
            return;
        }

        $data = array_merge($this->layout_data('Ganti Password', 'ganti-password'), [
            'user' => $user,
        ]);

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/profil/ganti_password', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function simpan_password()
    {
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
            return;
        }

        $id = $this->current_user_id();
        $user = $this->Profil_model->get_user($id);
        if (!$user) {
            show_error('Data akun tidak ditemukan.', 404);
            return;
        }

        $current = (string) $this->input->post('password_lama', false);
        $new = (string) $this->input->post('password_baru', false);
        $confirm = (string) $this->input->post('konfirmasi_password', false);

        if ($current === '' || $new === '' || $confirm === '') {
            $this->session->set_flashdata('error', 'Semua kolom password wajib diisi.');
            redirect('admin/profil/ganti-password');
            return;
        }
        if (!password_verify($current, $user->password_hash)) {
            $this->session->set_flashdata('error', 'Password lama tidak sesuai.');
            redirect('admin/profil/ganti-password');
            return;
        }
        if (strlen($new) < 8) {
            $this->session->set_flashdata('error', 'Password baru minimal 8 karakter.');
            redirect('admin/profil/ganti-password');
            return;
        }
        if ($new === $current) {
            $this->session->set_flashdata('error', 'Password baru harus berbeda dari password lama.');
            redirect('admin/profil/ganti-password');
            return;
        }
        if ($new !== $confirm) {
            $this->session->set_flashdata('error', 'Konfirmasi password baru tidak sama.');
            redirect('admin/profil/ganti-password');
            return;
        }

        $hash = password_hash($new, PASSWORD_DEFAULT);
        if ($this->Profil_model->update_password($id, $hash)) {
            $this->session->set_flashdata('success', 'Password berhasil diganti. Gunakan password baru pada login berikutnya.');
        } else {
            $this->session->set_flashdata('error', 'Password gagal diperbarui. Silakan coba kembali.');
        }
        redirect('admin/profil/ganti-password');
    }
}

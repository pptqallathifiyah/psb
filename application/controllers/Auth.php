
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->model('admin/Setelan_periode_model', 'periode_model');
        $this->load->library(['session', 'form_validation', 'maintenance']);
        $this->load->helper(['url', 'form', 'security', 'audit_log', 'wilayah']);
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            $this->_redirect_by_role($this->session->userdata('role'));
            return;
        }

        $this->load->library('maintenance');
        $data['maintenance'] = $this->maintenance->info();

        $data = [
            'title' => 'Masuk',
            'error' => $this->session->flashdata('auth_error'),
            'success' => $this->session->flashdata('auth_success'),
            'old_username' => $this->session->flashdata('old_username'),
        ];

        $this->render('auth/login', $data);
    }

    public function register()
    {
        if ($this->session->userdata('user_id')) {
            $this->_redirect_by_role($this->session->userdata('role'));
            return;
        }

        $statusPendaftaran = $this->periode_model->get_status_pendaftaran();

        $data = [
            'title' => 'Daftar Akun',
            'error' => $this->session->flashdata('auth_error'),
            'errors' => $this->session->flashdata('register_errors') ?: [],
            'old' => $this->session->flashdata('register_old') ?: [],
            'status_pendaftaran' => $statusPendaftaran
        ];

        $this->render('auth/register', $data);
    }

    public function login_process()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        // Santri login menggunakan NISN; akun admin dapat menggunakan username.
        $this->form_validation->set_rules(
            'nisn',
            'NISN / Username',
            'required|trim|max_length[100]',
            [
                'required' => '%s wajib diisi.',
                'max_length' => '%s terlalu panjang.'
            ]
        );

        $this->form_validation->set_rules(
            'password',
            'Password',
            'required',
            ['required' => '%s wajib diisi.']
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'auth_error',
                strip_tags(validation_errors(' ', ' '))
            );

            $this->session->set_flashdata(
                'old_username',
                $this->input->post('nisn', TRUE)
            );

            redirect('login');
            return;
        }

        $nisn = trim((string) $this->input->post('nisn', TRUE));
        $password = (string) $this->input->post('password');

        $attemptKey = $this->Auth_model->login_attempt_key($nisn, $this->input->ip_address());
        $lockRemaining = $this->Auth_model->login_lock_remaining($attemptKey);
        if ($lockRemaining > 0) {
            $this->session->set_flashdata(
                'auth_error',
                'Terlalu banyak percobaan masuk. Silakan coba lagi dalam ' . (int) ceil($lockRemaining / 60) . ' menit.'
            );
            $this->session->set_flashdata('old_username', $nisn);
            redirect('login');
            return;
        }

        $user = $this->Auth_model->find_by_username($nisn);

        if (!$user || !password_verify($password, $user->password_hash)) {
            $this->Auth_model->record_login_failure($attemptKey);
            $this->session->set_flashdata(
                'auth_error',
                'NISN atau password tidak sesuai.'
            );

            $this->session->set_flashdata('old_username', $nisn);
            redirect('login');
            return;
        }

        $this->Auth_model->clear_login_attempts($attemptKey);

        if ($user->status_akun !== 'aktif') {
            $this->session->set_flashdata(
                'auth_error',
                'Akun sedang tidak aktif. Silakan hubungi panitia.'
            );

            redirect('login');
            return;
        }

        $this->load->library('maintenance');

        if (
            $this->maintenance->is_active() &&
            !Maintenance::is_admin_role($user->role)
        ) {
            $this->session->set_flashdata(
                'auth_error',
                'Website sedang maintenance. Hanya administrator yang dapat masuk saat ini.'
            );

            redirect('login');
            return;
        }

        // Mencegah session fixation setelah autentikasi berhasil.
        $this->session->sess_regenerate(TRUE);

        $this->session->set_userdata([
            'user_id' => (int) $user->id,
            'nama_lengkap' => $user->nama_lengkap,
            'username' => $user->username,
            'role' => $user->role,
            'email' => $user->email,
            'is_logged_in' => TRUE,
        ]);

        $this->Auth_model->update_last_login((int) $user->id);

        // Audit log login berhasil.
        audit_log(
            'LOGIN',
            'Pengguna berhasil login sebagai ' . $user->role . '.',
            'users',
            (int) $user->id
        );

        if ($user->role === 'calon_santri' && empty($user->password_changed_at)) {
            $this->session->set_flashdata(
                'password_warning',
                'Password awal akunmu masih menggunakan NISN. Demi keamanan, sebaiknya ganti password melalui menu Profil.'
            );
        }

        $this->_redirect_by_role($user->role);
    }

    public function register_process()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $statusPendaftaran = $this->periode_model->get_status_pendaftaran();

        if (!$statusPendaftaran['terbuka']) {
            $this->session->set_flashdata(
                'auth_error',
                $statusPendaftaran['pesan'] . '. ' . $statusPendaftaran['deskripsi']
            );

            redirect('register');
            return;
        }

        $old = [
            'nisn' => trim((string) $this->input->post('nisn', TRUE)),
            'nama_lengkap' => trim((string) $this->input->post('nama_lengkap', TRUE)),
            'tempat_lahir' => trim((string) $this->input->post('tempat_lahir', TRUE)),
            'tanggal_lahir' => trim((string) $this->input->post('tanggal_lahir', TRUE)),
            'no_wa' => trim((string) $this->input->post('no_wa', TRUE)),
            'email' => trim((string) $this->input->post('email', TRUE)),
            'jenjang' => trim((string) $this->input->post('jenjang', TRUE)),
        ];

        $this->form_validation->set_rules(
            'nisn',
            'NISN',
            'required|trim|regex_match[/^[0-9]{10}$/]',
            [
                'required' => '%s wajib diisi.',
                'regex_match' => '%s harus terdiri dari 10 digit angka.'
            ]
        );

        $this->form_validation->set_rules(
            'nama_lengkap',
            'Nama lengkap',
            'required|trim|min_length[3]|max_length[150]',
            [
                'required' => '%s wajib diisi.',
                'min_length' => '%s minimal 3 karakter.',
                'max_length' => '%s maksimal 150 karakter.'
            ]
        );

        $this->form_validation->set_rules(
            'tempat_lahir',
            'Kabupaten/kota tempat lahir',
            'required|trim|max_length[150]|callback_kabupaten_kota_valid',
            ['required' => '%s wajib diisi.', 'max_length' => '%s maksimal 150 karakter.']
        );

        $this->form_validation->set_rules(
            'tanggal_lahir',
            'Tanggal lahir',
            'required|callback_birth_date_valid',
            ['required' => '%s wajib diisi.']
        );

        $this->form_validation->set_rules(
            'no_wa',
            'Nomor WhatsApp',
            'required|trim|min_length[9]|max_length[25]|regex_match[/^[0-9+() .-]+$/]',
            [
                'required' => '%s wajib diisi.',
                'min_length' => '%s tidak valid.',
                'max_length' => '%s terlalu panjang.',
                'regex_match' => '%s hanya boleh berisi angka dan tanda + ( ) - atau spasi.'
            ]
        );

        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|trim|valid_email|max_length[190]|is_unique[users.email]',
            [
                'required' => '%s wajib diisi.',
                'valid_email' => 'Format %s tidak valid.',
                'max_length' => '%s terlalu panjang.',
                'is_unique' => 'Email sudah digunakan akun lain.'
            ]
        );

        $this->form_validation->set_rules(
            'jenjang',
            'Jenjang pilihan',
            'required|in_list[MTs,SMA]',
            [
                'required' => 'Silakan pilih jenjang.',
                'in_list' => 'Jenjang yang dipilih tidak valid.'
            ]
        );

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata(
                'register_errors',
                $this->form_validation->error_array()
            );

            $this->session->set_flashdata('register_old', $old);
            redirect('register');
            return;
        }

        if ($this->Auth_model->candidate_identity_exists($old['nisn'], $old['jenjang'])) {
            $this->session->set_flashdata('register_errors', [
                'nisn' => 'NISN ini sudah memiliki akun untuk jenjang tersebut. Silakan login atau hubungi panitia.'
            ]);
            $this->session->set_flashdata('register_old', $old);
            redirect('register');
            return;
        }

        /*
         * Password awal = NISN.
         * Password tetap disimpan sebagai hash, bukan teks biasa.
         * Disarankan peserta diminta mengganti password setelah login pertama.
         */
        $payload = [
            'nisn' => $old['nisn'],
            'nama_lengkap' => $old['nama_lengkap'],
            'no_wa' => preg_replace('/\s+/', '', $old['no_wa']),
            'email' => strtolower($old['email']),
            'jenjang' => $old['jenjang'],
            'tempat_lahir' => $old['tempat_lahir'],
            'tanggal_lahir' => $old['tanggal_lahir'],
            'periode_id' => (int) ($statusPendaftaran['periode']->id ?? 0),
            'password_hash' => password_hash($old['nisn'], PASSWORD_DEFAULT),
        ];

        $result = $this->Auth_model->register_candidate($payload);

        if (!$result['success']) {
            $this->session->set_flashdata('auth_error', $result['message']);
            $this->session->set_flashdata('register_old', $old);
            redirect('register');
            return;
        }

        // Audit log registrasi akun berhasil.
        // Password tidak dimasukkan ke dalam audit log.
        audit_log(
            'REGISTER',
            'Pendaftaran akun santri baru atas nama ' . $old['nama_lengkap'] . '.',
            'calon_santri',
            null,
            null,
            [
                'nama_lengkap' => $old['nama_lengkap'],
                'nisn' => $old['nisn'],
                'email' => strtolower($old['email']),
                'jenjang' => $old['jenjang']
            ]
        );

        // Proses antrean email setelah transaksi registrasi berhasil.
        $this->load->helper('psb_email');

        $emailResult = psb_proses_antrean_email(10);

        if (!empty($emailResult['gagal'])) {
            log_message(
                'error',
                'Email notifikasi registrasi gagal dikirim untuk user ID: ' . (int) $result['user_id']
            );

            $this->session->set_flashdata(
                'email_warning',
                'Akun berhasil dibuat, tetapi email notifikasi belum berhasil dikirim. Silakan periksa kembali email kamu nanti.'
            );
        }

        $this->session->set_flashdata(
            'auth_success',
            'Registrasi berhasil. Silakan login menggunakan NISN sebagai username dan password.'
        );

        redirect('login');
    }

    public function logout()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('login');
            return;
        }

        $userId = (int) $this->session->userdata('user_id');
        $nama = $this->session->userdata('nama_lengkap');

        // Audit log logout sebelum session dihancurkan.
        audit_log(
            'LOGOUT',
            'Pengguna ' . ($nama ?: 'ID ' . $userId) . ' berhasil logout.',
            'users',
            $userId
        );

        $this->session->sess_destroy();

        redirect('login');
    }

    public function birth_date_valid($value)
    {
        $value = trim((string) $value);
        $date = DateTime::createFromFormat('Y-m-d', $value);
        $valid = $date && $date->format('Y-m-d') === $value && $value >= '1900-01-01' && $value <= date('Y-m-d');

        if (!$valid) {
            $this->form_validation->set_message('birth_date_valid', 'Tanggal lahir tidak valid.');
            return false;
        }

        return true;
    }

    public function kabupaten_kota_valid($value)
    {
        if (psb_kabupaten_kota_valid($value)) return true;
        $this->form_validation->set_message('kabupaten_kota_valid', 'Pilih kabupaten/kota dari daftar wilayah yang tersedia.');
        return false;
    }

    private function _redirect_by_role($role)
    {
        if (in_array($role, ['admin', 'superadmin'], TRUE)) {
            redirect('admin/dashboard');
            return;
        }

        redirect('santri/dashboard');
    }
}

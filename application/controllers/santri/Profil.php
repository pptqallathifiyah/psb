<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Profil calon santri: edit info akun (tabel users) + ubah password.
 * URL: santri/profil, santri/profil/simpan (POST), santri/profil/password (POST)
 */
class Profil extends MY_Controller
{
    const MAX_GAGAL   = 5;    // batas salah password lama berturut-turut
    const KUNCI_MENIT = 10;   // lama penguncian sementara

    private $uid;
    private $user;
    private $calon;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('santri/Profil_model', 'pf');
        $this->load->library('session');
        $this->load->helper(['url', 'form', 'security']);

        $this->uid = (int) $this->session->userdata('user_id');
        if (!$this->uid || $this->session->userdata('role') !== 'calon_santri') {
            redirect('login');
        }

        $this->user = $this->pf->get_user($this->uid);
        if (!$this->user || $this->user->status_akun !== 'aktif') {
            $this->session->sess_destroy();
            redirect('login');
        }

        $this->calon = $this->pf->get_calon($this->uid);   // boleh null; halaman tetap jalan
    }

    /* ------------------------------------------------------------------
     * Halaman profil
     * ------------------------------------------------------------------ */
    
    public function index()
    {
        $data = [
            'judul_halaman'  => 'Profil Saya',
            'user'   => $this->user,
            'calon'  => $this->calon,
            'errors' => $this->session->flashdata('errors') ?: [],
            'old'    => $this->session->flashdata('old') ?: [],
        ];

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/profil/index', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }


    /* ------------------------------------------------------------------
     * Simpan info akun
     * ------------------------------------------------------------------ */
    
    public function simpan()
    {
        $this->wajib_post();

        // Hanya dua kolom kontak yang dapat diperbarui dari profil santri.
        // Field identitas yang dikirim manual oleh browser tidak pernah dibaca.
        $in = [
            'email' => strtolower(trim((string) $this->input->post('email', true))),
            'no_hp' => $this->normalisasi_hp((string) $this->input->post('no_hp', true)),
        ];

        $errors = $this->validasi_profil($in);

        if ($errors) {
            $this->session->set_flashdata('errors', $errors);
            $this->session->set_flashdata('old', $in);
            $this->session->set_flashdata('error', 'Periksa kembali isian yang ditandai.');
            redirect('santri/profil#akun');
            return;
        }

        // Deteksi perubahan berdasarkan data users.
        $before = [];
        $after  = [];

        foreach ($in as $key => $value) {
            $lama = (string) ($this->user->$key ?? '');

            if ($lama !== $value) {
                $before[$key] = $lama;
                $after[$key]  = $value;
            }
        }

        if (!$after) {
            $this->session->set_flashdata(
                'info',
                'Tidak ada perubahan yang perlu disimpan.'
            );
            redirect('santri/profil#akun');
            return;
        }

        // Update kontak akun dan salinannya di calon_santri melalui satu transaksi.
        if (!$this->pf->update_profil($this->uid, $before, $after)) {
            $this->session->set_flashdata('old', $in);
            $this->session->set_flashdata(
                'error',
                'Gagal menyimpan perubahan. Coba lagi.'
            );
            redirect('santri/profil#akun');
            return;
        }

        // Sinkronisasi session.
        foreach (['email'] as $key) {
            if (
                isset($after[$key]) &&
                $this->session->userdata($key) !== null
            ) {
                $this->session->set_userdata($key, $after[$key]);
            }
        }

        if (
            isset($after['no_hp']) &&
            $this->session->userdata('no_hp') !== null
        ) {
            $this->session->set_userdata('no_hp', $after['no_hp']);
        }

        $this->session->set_flashdata(
            'success',
            'Email dan nomor WhatsApp berhasil diperbarui.'
        );

        redirect('santri/profil#akun');
    }


    /* ------------------------------------------------------------------
     * Ubah password
     * ------------------------------------------------------------------ */
    public function password()
    {
        $this->wajib_post();

        // Penguncian sementara bila terlalu sering salah memasukkan password lama
        $kunci = (int) $this->session->userdata('pwd_lock_until');
        if ($kunci > time()) {
            $sisa = (int) ceil(($kunci - time()) / 60);
            $this->session->set_flashdata('error', 'Terlalu banyak percobaan. Coba lagi dalam ' . $sisa . ' menit.');
            redirect('santri/profil#password');
        }

        // Password tidak boleh di-trim / xss-clean agar tidak berubah
        $lama    = (string) $this->input->post('password_lama', false);
        $baru    = (string) $this->input->post('password_baru', false);
        $konfirm = (string) $this->input->post('password_konfirmasi', false);

        $errors = [];
        if ($lama === '') {
            $errors['password_lama'] = 'Password saat ini wajib diisi.';
        }
        if ($baru === '') {
            $errors['password_baru'] = 'Password baru wajib diisi.';
        } elseif (strlen($baru) < 8) {
            $errors['password_baru'] = 'Password baru minimal 8 karakter.';
        } elseif (strlen($baru) > 72) {
            $errors['password_baru'] = 'Password baru maksimal 72 karakter.';
        } elseif (!preg_match('/[A-Za-z]/', $baru) || !preg_match('/\d/', $baru)) {
            $errors['password_baru'] = 'Password baru harus mengandung huruf dan angka.';
        } elseif ($lama !== '' && hash_equals($lama, $baru)) {
            $errors['password_baru'] = 'Password baru tidak boleh sama dengan password saat ini.';
        }
        if ($konfirm === '' || !hash_equals($baru, $konfirm)) {
            $errors['password_konfirmasi'] = 'Konfirmasi password tidak cocok.';
        }

        // Verifikasi password saat ini (setelah isian lain beres, agar salah ketik form tidak dihitung sebagai percobaan)
        if (!$errors) {
            $hash = $this->pf->get_password_hash($this->uid);
            if (!$hash || !password_verify($lama, $hash)) {
                $gagal = (int) $this->session->userdata('pwd_fail') + 1;
                if ($gagal >= self::MAX_GAGAL) {
                    $this->session->set_userdata('pwd_lock_until', time() + self::KUNCI_MENIT * 60);
                    $this->session->set_userdata('pwd_fail', 0);
                    $this->pf->catat('profil.password_terkunci', $this->uid, 'Percobaan ganti password gagal berulang; dikunci sementara.');
                } else {
                    $this->session->set_userdata('pwd_fail', $gagal);
                }
                $errors['password_lama'] = 'Password saat ini salah.';
            }
        }

        if ($errors) {
            $this->session->set_flashdata('errors', $errors);
            $this->session->set_flashdata('error', 'Password belum diubah. Periksa isian yang ditandai.');
            redirect('santri/profil#password');
        }

        if (!$this->pf->ubah_password($this->uid, $baru)) {
            $this->session->set_flashdata('error', 'Gagal mengubah password. Coba lagi.');
            redirect('santri/profil#password');
        }

        $this->session->unset_userdata(['pwd_fail', 'pwd_lock_until']);
        $this->session->sess_regenerate(true);   // ganti ID sesi setelah perubahan kredensial

        $this->session->set_flashdata('success', 'Password berhasil diubah.');
        redirect('santri/profil#password');
    }

    /* ------------------------------------------------------------------
     * Helper privat
     * ------------------------------------------------------------------ */

    private function wajib_post()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
        }
    }

    /** 0812..., +62812..., 62812... -> 0812... */
    private function normalisasi_hp($v)
    {
        $v = preg_replace('/[\s\-\.\(\)]/', '', $v);
        if (strpos($v, '+62') === 0) {
            return '0' . substr($v, 3);
        }
        if (strpos($v, '62') === 0) {
            return '0' . substr($v, 2);
        }
        return $v;
    }

    private function validasi_profil(array $in)
    {
        $e = [];

        $m = $in['email'];
        if ($m === '') {
            $e['email'] = 'Email wajib diisi.';
        } elseif (strlen($m) > 190 || !filter_var($m, FILTER_VALIDATE_EMAIL)) {
            $e['email'] = 'Format email tidak valid.';
        } elseif ($this->pf->sudah_dipakai('email', $m, $this->uid)) {
            $e['email'] = 'Email sudah dipakai akun lain.';
        }

        if ($in['no_hp'] === '') {
            $e['no_hp'] = 'Nomor WhatsApp wajib diisi.';
        } elseif (!preg_match('/^08\d{8,12}$/', $in['no_hp'])) {
            $e['no_hp'] = 'Nomor tidak valid. Contoh: 081234567890.';
        }

        return $e;
    }
}

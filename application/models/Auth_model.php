
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();

        // Helper terpusat untuk seluruh notifikasi PSB.
        $this->load->helper('psb_notifikasi');
    }

    public function find_by_username($username)
    {
        $admin = $this->db
            ->select('id, nama_lengkap, username, email, password_hash, role, status_akun')
            ->from('users')
            ->where('username', $username)
            ->where_in('role', ['admin', 'superadmin'])
            ->limit(1)
            ->get()
            ->row();

        if ($admin) {
            return $admin;
        }

        $candidates = $this->db
            ->select('u.id, u.nama_lengkap, u.username, u.email, u.password_hash, u.role, u.status_akun, u.password_changed_at, cs.periode_id AS account_period_id')
            ->from('users u')
            ->join('calon_santri cs', 'cs.user_id = u.id')
            ->where('cs.nisn', $username)
            ->where('u.role', 'calon_santri')
            ->get()
            ->result();

        if (count($candidates) <= 1) {
            return $candidates ? $candidates[0] : null;
        }

        // Jika NISN terpakai pada lebih dari satu jenjang, pilih hanya akun
        // yang terhubung eksplisit dengan periode pendaftaran aktif.
        $period = $this->db
            ->where('tampilkan', 1)
            ->where('status', 'dibuka')
            ->where('tanggal_mulai <=', date('Y-m-d'))
            ->where('tanggal_selesai >=', date('Y-m-d'))
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('periode_pendaftaran')
            ->row();

        if (!$period) {
            return null;
        }

        $matches = array_values(array_filter($candidates, function ($candidate) use ($period) {
            return (int) ($candidate->account_period_id ?? 0) === (int) $period->id;
        }));

        return count($matches) === 1 ? $matches[0] : null;
    }

    public function candidate_identity_exists($nisn, $jenjang)
    {
        return $this->db
            ->where('nisn', $nisn)
            ->where('jenjang', $jenjang)
            ->count_all_results('calon_santri') > 0;
    }

    public function login_attempt_key($username, $ipAddress)
    {
        return hash('sha256', strtolower(trim((string) $username)) . '|' . (string) $ipAddress);
    }

    public function login_lock_remaining($key)
    {
        $row = $this->db->get_where('auth_login_attempts', ['login_key' => $key])->row();
        if (!$row || empty($row->locked_until)) {
            return 0;
        }

        return max(0, strtotime($row->locked_until) - time());
    }

    public function record_login_failure($key)
    {
        if (mt_rand(1, 100) === 1) {
            $this->db->query(
                'DELETE FROM auth_login_attempts WHERE window_started_at < DATE_SUB(NOW(), INTERVAL 7 DAY) LIMIT 500'
            );
        }

        $this->db->query(
            'INSERT IGNORE INTO auth_login_attempts (login_key, attempt_count, window_started_at) VALUES (?, 0, NOW())',
            [$key]
        );

        $this->db->trans_begin();
        $row = $this->db->query(
            'SELECT attempt_count, window_started_at FROM auth_login_attempts WHERE login_key = ? FOR UPDATE',
            [$key]
        )->row();

        if (!$row) {
            $this->db->trans_rollback();
            return 0;
        }

        $expired = strtotime($row->window_started_at) < (time() - 900);
        $attempts = $expired ? 1 : ((int) $row->attempt_count + 1);
        $lockedUntil = $attempts >= 5 ? date('Y-m-d H:i:s', time() + 900) : null;

        $this->db->where('login_key', $key)->update('auth_login_attempts', [
            'attempt_count' => $attempts,
            'window_started_at' => $expired ? date('Y-m-d H:i:s') : $row->window_started_at,
            'locked_until' => $lockedUntil,
        ]);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return 0;
        }

        $this->db->trans_commit();
        return $attempts;
    }

    public function clear_login_attempts($key)
    {
        return $this->db->delete('auth_login_attempts', ['login_key' => $key]);
    }

    /**
     * Registrasi akun calon santri.
     *
     * Penyimpanan akun, biodata calon santri, dan notifikasi
     * dilakukan dalam satu transaksi database.
     */
    public function register_candidate(array $data)
    {
        $this->db->trans_begin();

        $periodeId = (int) ($data['periode_id'] ?? 0);
        $periodeAktif = $this->db->query(
            'SELECT status, tampilkan, tanggal_mulai, tanggal_selesai
             FROM periode_pendaftaran WHERE id = ? FOR UPDATE',
            [$periodeId]
        )->row_array();
        $today = date('Y-m-d');
        if (
            !$periodeAktif || $periodeId <= 0 || $periodeAktif['status'] !== 'dibuka' ||
            (int) $periodeAktif['tampilkan'] !== 1 ||
            $today < $periodeAktif['tanggal_mulai'] || $today > $periodeAktif['tanggal_selesai']
        ) {
            $this->db->trans_rollback();
            return [
                'success' => FALSE,
                'message' => 'Periode pendaftaran sudah berubah atau ditutup. Muat ulang halaman dan periksa informasi periode terbaru.'
            ];
        }

        // Username calon santri menggunakan NISN.
        $userData = [
            'username'      => $data['nisn'],
            'nama_lengkap'  => $data['nama_lengkap'],
            'email'         => $data['email'],
            'no_hp'         => $data['no_wa'],
            'password_hash' => $data['password_hash'],
            'role'          => 'calon_santri',
            'status_akun'   => 'aktif',
        ];

        $insertUser = $this->db->insert('users', $userData);

        if (!$insertUser || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return [
                'success' => FALSE,
                'message' => 'Registrasi belum berhasil. NISN atau email mungkin sudah digunakan. Periksa kembali data kamu.'
            ];
        }

        $userId = (int) $this->db->insert_id();

        if ($userId <= 0) {
            $this->db->trans_rollback();

            return [
                'success' => FALSE,
                'message' => 'Registrasi belum berhasil. Silakan coba kembali.'
            ];
        }

        $candidateData = [
            'user_id'     => $userId,
            'nisn'        => $data['nisn'],
            'nama_lengkap'=> $data['nama_lengkap'],
            'no_wa'       => $data['no_wa'],
            'email'       => $data['email'],
            'jenjang'     => $data['jenjang'],
            'tempat_lahir' => $data['tempat_lahir'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'periode_id'  => (int) $data['periode_id'],
        ];

        $insertCandidate = $this->db->insert(
            'calon_santri',
            $candidateData
        );

        if (!$insertCandidate || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return [
                'success' => FALSE,
                'message' => 'Registrasi belum berhasil. NISN atau email mungkin sudah terdaftar. Periksa kembali data kamu.'
            ];
        }

        /*
         * Simpan notifikasi melalui helper terpusat.
         *
         * Notifikasi tidak lagi menyusun judul dan isi pesan
         * secara manual di dalam Auth_model.
         */
        $notifikasiBerhasil = psb_notif_registrasi([
            'user_id'      => $userId,
            'nama'         => $data['nama_lengkap'],
            'nisn'         => $data['nisn'],
            'jenjang'      => $data['jenjang'],
        ]);

        if (!$notifikasiBerhasil || $this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return [
                'success' => FALSE,
                'message' => 'Registrasi belum berhasil diselesaikan. Silakan coba kembali.'
            ];
        }

        // Pastikan semua operasi database berhasil sebelum selesai.
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();

            return [
                'success' => FALSE,
                'message' => 'Terjadi kendala saat menyimpan registrasi. Silakan coba kembali.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'success' => FALSE,
                'message' => 'Terjadi kendala saat menyimpan registrasi. Silakan coba kembali.'
            ];
        }

        return [
            'success' => TRUE,
            'user_id' => $userId
        ];
    }

    public function update_last_login($userId)
    {
        return $this->db
            ->where('id', $userId)
            ->update('users', [
                'last_login_at' => date('Y-m-d H:i:s')
            ]);
    }

    public function write_audit_log(
        $userId,
        $aksi,
        $table,
        $referenceId,
        $description,
        $ipAddress = NULL,
        $userAgent = NULL
    ) {

        if (!$this->db->table_exists('audit_logs')) {
            return FALSE;
        }

        return $this->db->insert('audit_logs', [
            'user_id'        => $userId,
            'aksi'           => $aksi,
            'tabel_referensi'=> $table,
            'referensi_id'   => $referenceId,
            'deskripsi'      => $description,
            'ip_address'     => $ipAddress,
            'user_agent'     => $userAgent,
        ]);
    }
}

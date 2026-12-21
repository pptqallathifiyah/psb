<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('psb_notifikasi');
    }

    /** Data akun TANPA password_hash. */
    public function get_user($uid)
    {
        return $this->db
            ->select('id, username, nama_lengkap, email, no_hp, role, status_akun, last_login_at, password_changed_at, created_at')
            ->get_where('users', ['id' => (int) $uid])->row();
    }

    public function get_calon($uid)
    {
        return $this->db->get_where('calon_santri', ['user_id' => (int) $uid])->row();
    }

    public function get_password_hash($uid)
    {
        $r = $this->db->select('password_hash')->get_where('users', ['id' => (int) $uid])->row();
        return $r ? $r->password_hash : null;
    }

    /** Cek email sudah dipakai akun lain. */
    public function sudah_dipakai($kolom, $nilai, $uid)
    {
        if ($kolom !== 'email') {
            return true;
        }
        return $this->db->where($kolom, $nilai)->where('id !=', (int) $uid)->count_all_results('users') > 0;
    }

    /**
     * Update hanya email dan nomor WhatsApp; identitas/username tidak dapat diubah.
     */
    
    public function update_profil($uid, array $before, array $after)
    {
        $uid = (int) $uid;

        $allowed = ['email', 'no_hp'];
        if (
            $uid <= 0 ||
            empty($after) ||
            array_diff(array_keys($after), $allowed) ||
            array_diff(array_keys($before), $allowed)
        ) {
            return false;
        }

        $this->db->trans_begin();

        try {
            // 1. Update tabel users.
            $this->db
                ->where('id', $uid)
                ->update('users', $after);

            if ($this->db->trans_status() === false) {
                throw new RuntimeException('Gagal memperbarui tabel users.');
            }

            // 2. Siapkan hanya kolom kontak yang disalin ke calon_santri.
            $calon = [];
            if (array_key_exists('email', $after)) {
                $calon['email'] = $after['email'];
            }

            if (array_key_exists('no_hp', $after)) {
                $calon['no_wa'] = $after['no_hp'];
            }

            // 3. Update tabel calon_santri.
            $hasCandidate = $this->db
                ->where('user_id', $uid)
                ->count_all_results('calon_santri') > 0;

            if (!empty($calon) && $hasCandidate) {
                $this->db
                    ->where('user_id', $uid)
                    ->update('calon_santri', $calon);

                if ($this->db->trans_status() === false) {
                    throw new RuntimeException(
                        'Gagal memperbarui tabel calon_santri.'
                    );
                }

            }

            $aksiAkun = [];
            if (array_key_exists('email', $after)) $aksiAkun[] = 'alamat email akun diperbarui';
            if (array_key_exists('no_hp', $after)) $aksiAkun[] = 'nomor WhatsApp akun diperbarui';
            if ($aksiAkun) {
                $akun = $this->get_user($uid);
                if (!$akun || !psb_notif_keamanan_akun([
                    'user_id' => $uid,
                    'nama' => $akun->nama_lengkap,
                    'aksi' => implode(' dan ', $aksiAkun),
                ])) {
                    throw new RuntimeException('Gagal membuat notifikasi perubahan kontak akun.');
                }
            }

            // 4. Catat aktivitas.
            $this->catat(
                'profil.update',
                $uid,
                'Calon santri memperbarui email dan nomor WhatsApp.',
                $before,
                $after
            );

            if ($this->db->trans_status() === false) {
                throw new RuntimeException('Transaksi profil gagal.');
            }

            $this->db->trans_commit();

            return true;

        } catch (Throwable $e) {
            $this->db->trans_rollback();

            log_message(
                'error',
                'Gagal update profil calon santri: ' . $e->getMessage()
            );

            return false;
        }
    }

    public function ubah_password($uid, $passwordBaru)
    {
        $uid = (int) $uid;
        $this->db->trans_begin();

        $this->db->where('id', $uid)->update('users', [
            'password_hash'       => password_hash($passwordBaru, PASSWORD_DEFAULT),
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);

        // Jangan pernah mencatat password / hash di audit log
        $this->catat('profil.password', $uid, 'Calon santri mengubah password.');

        $user = $this->get_user($uid);
        if (!$user || !psb_notif_keamanan_akun([
            'user_id' => $uid,
            'nama' => $user->nama_lengkap,
            'aksi' => 'kata sandi akun diubah',
        ])) {
            $this->db->trans_rollback();
            return false;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        return $this->db->trans_commit();
    }

    /** Catatan audit (tabel audit_logs). */
    public function catat($aksi, $uid, $deskripsi, $sebelum = null, $sesudah = null)
    {
        $this->db->insert('audit_logs', [
            'user_id'         => (int) $uid,
            'aksi'            => $aksi,
            'tabel_referensi' => 'users',
            'referensi_id'    => (int) $uid,
            'deskripsi'       => $deskripsi,
            'data_sebelum'    => $sebelum ? json_encode($sebelum, JSON_UNESCAPED_UNICODE) : null,
            'data_sesudah'    => $sesudah ? json_encode($sesudah, JSON_UNESCAPED_UNICODE) : null,
            'ip_address'      => $this->input->ip_address(),
            'user_agent'      => substr((string) $this->input->user_agent(), 0, 500),
        ]);
    }
}

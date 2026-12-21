<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('psb_notifikasi');
    }

    public function get_user($id)
    {
        return $this->db->select('id, username, nama_lengkap, email, no_hp, password_hash, role, status_akun, last_login_at, password_changed_at, created_at, updated_at')
            ->from('users')->where('id', (int) $id)->limit(1)->get()->row();
    }

    public function username_exists($username, $except_id)
    {
        return $this->db->from('users')->where('username', $username)->where('id !=', (int) $except_id)->count_all_results() > 0;
    }

    public function email_exists($email, $except_id)
    {
        return $this->db->from('users')->where('email', $email)->where('id !=', (int) $except_id)->count_all_results() > 0;
    }

    public function update_profile($id, $username, $nama_lengkap, $email, $no_hp)
    {
        $before = $this->get_user($id);
        if (!$before) return false;
        $this->db->trans_begin();
        $this->db->where('id', (int) $id)->update('users', [
            'username' => $username,
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'no_hp' => $no_hp,
        ]);
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }
        if ((string) $before->email !== (string) $email && !psb_notif_keamanan_akun([
            'user_id' => (int) $id,
            'nama' => $nama_lengkap,
            'aksi' => 'alamat email akun admin diperbarui',
            'url_tujuan' => 'admin/profil',
        ])) {
            $this->db->trans_rollback();
            return false;
        }
        return $this->db->trans_commit();
    }

    public function update_password($id, $hash)
    {
        $user = $this->get_user($id);
        if (!$user) return false;
        $this->db->trans_begin();
        $this->db->where('id', (int) $id)->update('users', [
            'password_hash' => $hash,
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);
        if ($this->db->trans_status() === false || !psb_notif_keamanan_akun([
            'user_id' => (int) $id,
            'nama' => $user->nama_lengkap,
            'aksi' => 'kata sandi akun admin diubah',
            'url_tujuan' => 'admin/profil/ganti-password',
        ])) {
            $this->db->trans_rollback();
            return false;
        }
        return $this->db->trans_commit();
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil_model extends CI_Model
{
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
        $this->db->where('id', (int) $id)->update('users', [
            'username' => $username,
            'nama_lengkap' => $nama_lengkap,
            'email' => $email,
            'no_hp' => $no_hp,
        ]);
        return $this->db->affected_rows() >= 0 && !$this->db->error()['code'];
    }

    public function update_password($id, $hash)
    {
        $this->db->where('id', (int) $id)->update('users', [
            'password_hash' => $hash,
            'password_changed_at' => date('Y-m-d H:i:s'),
        ]);
        return !$this->db->error()['code'];
    }
}

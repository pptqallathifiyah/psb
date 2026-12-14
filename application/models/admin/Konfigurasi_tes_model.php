<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Konfigurasi_tes_model extends CI_Model
{
    public function get_all_periods()
    {
        return $this->db
            ->select('pp.id AS periode_id, pp.nama_periode, pp.tahun_ajaran, pp.gelombang, pp.tanggal_mulai AS periode_mulai, pp.tanggal_selesai AS periode_selesai, pp.status AS status_periode, js.id AS jadwal_id, js.nama_seleksi, js.tanggal_mulai AS tes_mulai, js.tanggal_selesai AS tes_selesai, js.google_form_url, js.petunjuk, js.status AS status_tes, js.ditampilkan')
            ->from('periode_pendaftaran pp')
            ->join('jadwal_seleksi js', 'js.periode_id = pp.id', 'left')
            ->order_by('pp.tahun_ajaran', 'DESC')
            ->order_by('pp.gelombang', 'ASC')
            ->get()->result_array();
    }

    public function get_period($periode_id)
    {
        return $this->db->where('id', (int) $periode_id)->get('periode_pendaftaran')->row_array();
    }

    public function get_by_period($periode_id)
    {
        return $this->db->where('periode_id', (int) $periode_id)->get('jadwal_seleksi')->row_array();
    }

    public function save_for_period($periode_id, array $data, $user_id = null)
    {
        $existing = $this->get_by_period($periode_id);
        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $data['diperbarui_oleh'] = $user_id ?: null;
            $data['updated_at'] = $now;
            return $this->db->where('id', (int) $existing['id'])->update('jadwal_seleksi', $data);
        }
        $data['periode_id'] = (int) $periode_id;
        $data['dibuat_oleh'] = $user_id ?: null;
        $data['diperbarui_oleh'] = $user_id ?: null;
        $data['created_at'] = $now;
        return $this->db->insert('jadwal_seleksi', $data);
    }
}

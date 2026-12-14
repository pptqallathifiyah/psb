
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Mencatat aktivitas pengguna ke tabel audit_logs.
 *
 * @param string     $aksi
 * @param string     $deskripsi
 * @param string|null $tabel_referensi
 * @param int|null    $referensi_id
 * @param mixed       $data_sebelum
 * @param mixed       $data_sesudah
 * @param int|null    $user_id
 *
 * @return int|false ID audit log jika berhasil, false jika gagal.
 */
if (!function_exists('audit_log')) {
    function audit_log(
        $aksi,
        $deskripsi = null,
        $tabel_referensi = null,
        $referensi_id = null,
        $data_sebelum = null,
        $data_sesudah = null,
        $user_id = null
    ) {
        $CI =& get_instance();

        // Pastikan database tersedia
        if (!$CI->db) {
            return false;
        }

        // Ambil user ID dari session jika tidak diberikan
        if ($user_id === null) {
            $user_id = $CI->session->userdata('user_id');
        }

        // Encode data sebelum dan sesudah menjadi JSON
        $encode_json = function ($data) {
            if ($data === null) {
                return null;
            }

            $json = json_encode(
                $data,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            );

            return ($json !== false) ? $json : null;
        };

        $data = [
            'user_id'         => $user_id ?: null,
            'aksi'            => substr(trim($aksi), 0, 100),
            'tabel_referensi' => $tabel_referensi
                ? substr($tabel_referensi, 0, 100)
                : null,
            'referensi_id'    => $referensi_id ?: null,
            'deskripsi'       => $deskripsi,
            'data_sebelum'    => $encode_json($data_sebelum),
            'data_sesudah'    => $encode_json($data_sesudah),
            'ip_address'      => $CI->input->ip_address(),
            'user_agent'      => substr(
                $CI->input->user_agent() ?: '',
                0,
                500
            ),
        ];

        // Simpan audit log
        $insert = $CI->db->insert('audit_logs', $data);

        if (!$insert) {
            return false;
        }

        return $CI->db->insert_id();
    }
}

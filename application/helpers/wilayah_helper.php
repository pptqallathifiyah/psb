<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('psb_kabupaten_kota_valid')) {
    /** Pastikan nama kabupaten/kota berasal dari referensi aktif, bukan input bebas. */
    function psb_kabupaten_kota_valid($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return false;
        }

        $CI = &get_instance();
        $CI->load->database();
        if (!$CI->db->table_exists('ref_wilayah')) {
            return false;
        }

        return $CI->db
            ->where('name', $name)
            ->where('level', 2)
            ->where('is_active', 1)
            ->count_all_results('ref_wilayah') > 0;
    }
}

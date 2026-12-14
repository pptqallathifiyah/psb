<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Membaca status maintenance dari tabel `pengaturan`.
 * Aktif jika: maintenance = 1 DAN (maintenance_sampai kosong ATAU belum lewat).
 * Setelah waktu selesai lewat, website otomatis terbuka tanpa perlu menyimpan ulang setelan.
 */
class Maintenance
{
    private $CI;
    private $cache = NULL;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    public function info()
    {
        if ($this->cache !== NULL) {
            return $this->cache;
        }

        $info = [
            'enabled'        => FALSE,
            'active'         => FALSE,
            'sampai'         => '',
            'sampai_ts'      => NULL,
            'nama_pesantren' => '',
            'logo'           => '',
            'setelan'        => [],
        ];

        $keys = ['maintenance', 'maintenance_sampai', 'nama_website', 'nama_pesantren', 'logo', 'favicon',
                 'alamat_jalan', 'alamat', 'rt', 'rw', 'desa', 'kecamatan', 'kabupaten', 'provinsi', 'kode_pos',
                 'no_wa', 'email', 'maps'];

        $this->CI->load->database();
        $debug = $this->CI->db->db_debug;
        $this->CI->db->db_debug = FALSE; // query gagal = website tetap jalan (fail-open)
        $query = $this->CI->db->select('kunci, nilai')->from('pengaturan')->where_in('kunci', $keys)->get();
        $this->CI->db->db_debug = $debug;

        if ($query === FALSE) {
            return $this->cache = $info;
        }

        $rows = [];
        foreach ($query->result_array() as $row) {
            $rows[$row['kunci']] = (string) $row['nilai'];
        }

        $info['setelan'] = $rows;
        $info['enabled'] = (isset($rows['maintenance']) && $rows['maintenance'] === '1');
        if (!empty($rows['nama_pesantren']))    $info['nama_pesantren'] = $rows['nama_pesantren'];
        if (!empty($rows['logo']))              $info['logo'] = $rows['logo'];

        if (!empty($rows['maintenance_sampai'])) {
            $ts = strtotime($rows['maintenance_sampai']);
            if ($ts !== FALSE) {
                $info['sampai']    = $rows['maintenance_sampai'];
                $info['sampai_ts'] = $ts;
            }
        }

        $info['active'] = $info['enabled'] && ($info['sampai_ts'] === NULL || time() < $info['sampai_ts']);

        return $this->cache = $info;
    }

    public function is_active()
    {
        $info = $this->info();
        return $info['active'];
    }

    public static function is_admin_role($role)
    {
        return in_array($role, ['admin', 'superadmin'], TRUE);
    }
}
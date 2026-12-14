<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    /**
     * Mengambil opsi filter tahun ajaran dan gelombang.
     */
    public function get_filter_options()
    {
        $tahunAjaran = $this->db
            ->distinct()
            ->select('tahun_ajaran')
            ->from('periode_pendaftaran')
            ->order_by('tahun_ajaran', 'DESC')
            ->get()
            ->result_array();

        $gelombang = $this->db
            ->distinct()
            ->select('gelombang')
            ->from('periode_pendaftaran')
            ->order_by('gelombang', 'ASC')
            ->get()
            ->result_array();

        return [
            'tahun_ajaran' => array_column($tahunAjaran, 'tahun_ajaran'),
            'gelombang'    => array_column($gelombang, 'gelombang'),
        ];
    }

    /**
     * Kondisi filter periode.
     */
    private function _apply_period_filter($filter)
    {
        if (!empty($filter['tahun_ajaran'])) {
            $this->db->where('pp.tahun_ajaran', $filter['tahun_ajaran']);
        }

        if (!empty($filter['gelombang'])) {
            $this->db->where('pp.gelombang', $filter['gelombang']);
        }
    }

    /**
     * Mengambil data dashboard.
     */
    public function get_dashboard_data($filter = [])
    {
        $filter = array_merge([
            'tahun_ajaran' => '',
            'gelombang'    => '',
        ], $filter);

        $data = [
            'total_akun_santri'   => 0,
            'total_pendaftaran'   => 0,
            'menunggu_verifikasi' => 0,
            'diterima'            => 0,
            'tidak_diterima'      => 0,
            'daftar_ulang_proses' => 0,
            'periode_aktif'       => NULL,
            'pendaftaran_terbaru' => [],
            'tren_bulanan'        => [],
        ];

        // Total akun calon santri (global).
        $data['total_akun_santri'] = (int) $this->db
            ->where('role', 'calon_santri')
            ->count_all_results('users');

        // Total pendaftaran.
        $this->db->from('pendaftaran p');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id');
        $this->_apply_period_filter($filter);
        $data['total_pendaftaran'] = (int) $this->db->count_all_results();

        // Menunggu verifikasi.
        $this->db->from('pendaftaran p');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id');
        $this->db->where('p.status_pendaftaran', 'terkirim');
        $this->_apply_period_filter($filter);
        $data['menunggu_verifikasi'] = (int) $this->db->count_all_results();

        // Diterima.
        $this->db->from('pendaftaran p');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id');
        $this->db->where('p.status_akhir', 'diterima');
        $this->_apply_period_filter($filter);
        $data['diterima'] = (int) $this->db->count_all_results();

        // Tidak diterima.
        $this->db->from('pendaftaran p');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id');
        $this->db->where('p.status_akhir', 'tidak_diterima');
        $this->_apply_period_filter($filter);
        $data['tidak_diterima'] = (int) $this->db->count_all_results();

        // Proses daftar ulang.
        $this->db->from('daftar_ulang du');
        $this->db->join('pendaftaran p', 'p.id = du.pendaftaran_id');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id');
        $this->db->where_in('du.status', ['belum_mulai', 'proses']);
        $this->_apply_period_filter($filter);
        $data['daftar_ulang_proses'] = (int) $this->db->count_all_results();

        // Periode aktif: sesuaikan dengan filter jika dipilih.
        $this->db
            ->select('id, nama_periode, tahun_ajaran, gelombang, tanggal_mulai, tanggal_selesai, status')
            ->from('periode_pendaftaran')
            ->where('status', 'dibuka');

        if (!empty($filter['tahun_ajaran'])) {
            $this->db->where('tahun_ajaran', $filter['tahun_ajaran']);
        }

        if (!empty($filter['gelombang'])) {
            $this->db->where('gelombang', $filter['gelombang']);
        }

        $data['periode_aktif'] = $this->db
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get()
            ->row();

        // Enam pendaftaran terbaru.
        $this->db
            ->select('
                p.id,
                p.no_pendaftaran,
                p.status_pendaftaran,
                p.status_akhir,
                p.created_at,
                cs.nama_lengkap,
                cs.nisn,
                cs.jenjang,
                pp.tahun_ajaran,
                pp.gelombang
            ')
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id', 'inner')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id', 'inner');

        $this->_apply_period_filter($filter);

        $data['pendaftaran_terbaru'] = $this->db
            ->order_by('p.created_at', 'DESC')
            ->limit(6)
            ->get()
            ->result();

        // Tren pendaftaran enam bulan terakhir.
        $monthStart = new DateTime('first day of this month 00:00:00');
        $monthStart->modify('-5 months');

        $startDate = $monthStart->format('Y-m-01 00:00:00');

        $this->db
            ->select("DATE_FORMAT(p.created_at, '%Y-%m') AS bulan, COUNT(*) AS total", FALSE)
            ->from('pendaftaran p')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('p.created_at >=', $startDate);

        $this->_apply_period_filter($filter);

        $rows = $this->db
            ->group_by("DATE_FORMAT(p.created_at, '%Y-%m')", FALSE)
            ->order_by('bulan', 'ASC')
            ->get()
            ->result();

        $counts = [];

        foreach ($rows as $row) {
            $counts[$row->bulan] = (int) $row->total;
        }

        $monthNames = [
            '01' => 'Jan', '02' => 'Feb', '03' => 'Mar',
            '04' => 'Apr', '05' => 'Mei', '06' => 'Jun',
            '07' => 'Jul', '08' => 'Agu', '09' => 'Sep',
            '10' => 'Okt', '11' => 'Nov', '12' => 'Des',
        ];

        for ($i = 0; $i < 6; $i++) {
            $month = clone $monthStart;
            $month->modify('+' . $i . ' months');

            $key = $month->format('Y-m');

            $data['tren_bulanan'][] = [
                'label' => $monthNames[$month->format('m')] . ' ' . $month->format('y'),
                'total' => isset($counts[$key]) ? $counts[$key] : 0,
            ];
        }

        return $data;
    }
}
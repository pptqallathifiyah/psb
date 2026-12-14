
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Data_pendaftar_model extends CI_Model
{
    private $table = 'pendaftaran p';

    /**
     * Kategori status akhir:
     * - tidak_diterima: gagal administrasi atau tes
     * - diterima: lolos semua tahap dan daftar ulang lengkap
     * - proses: selain dua kondisi di atas
     */
    private function status_case()
    {
        return "
            CASE
                WHEN p.hasil_administrasi = 'tidak_lolos'
                    OR p.hasil_tes = 'tidak_lolos'
                    OR p.status_akhir = 'tidak_diterima'
                    THEN 'tidak_diterima'

                WHEN p.status_akhir = 'diterima'
                    AND p.hasil_administrasi = 'lolos'
                    AND p.hasil_tes = 'lolos'
                    AND du.status = 'lengkap'
                    THEN 'diterima'

                ELSE 'proses'
            END
        ";
    }

    /**
     * Opsi filter tahun ajaran dan gelombang.
     */
    public function filter_options()
    {
        $tahun = $this->db
            ->distinct()
            ->select('pp.tahun_ajaran')
            ->from('pendaftaran p')
            ->join(
                'periode_pendaftaran pp',
                'pp.id = p.periode_id'
            )
            ->order_by('pp.tahun_ajaran', 'DESC')
            ->get()
            ->result_array();

        $gelombang = $this->db
            ->distinct()
            ->select('pp.tahun_ajaran, pp.gelombang')
            ->from('periode_pendaftaran pp')
            ->join(
                'pendaftaran p',
                'p.periode_id = pp.id'
            )
            ->order_by('pp.tahun_ajaran', 'DESC')
            ->order_by('pp.gelombang', 'ASC')
            ->get()
            ->result_array();

        return [
            'tahun_ajaran' => $tahun,
            'gelombang'    => $gelombang
        ];
    }

    /**
     * Menerapkan seluruh filter dan global search.
     */
    private function apply_filters($filters)
    {
        // Filter tahun ajaran.
        if (!empty($filters['tahun_ajaran'])) {
            $this->db->where(
                'pp.tahun_ajaran',
                $filters['tahun_ajaran']
            );
        }

        // Filter gelombang.
        if (!empty($filters['gelombang'])) {
            $this->db->where(
                'pp.gelombang',
                (int) $filters['gelombang']
            );
        }

        // Filter jenjang.
        if (!empty($filters['jenjang'])) {
            $this->db->where(
                'cs.jenjang',
                $filters['jenjang']
            );
        }

        // Filter status akhir.
        if (!empty($filters['status'])) {
            $this->db->where(
                $this->status_case() . ' = ' . $this->db->escape($filters['status']),
                null,
                false
            );
        }

        /**
         * GLOBAL SEARCH
         *
         * Pencarian dilakukan pada seluruh kolom relevan
         * dari tabel-tabel yang berelasi dengan pendaftaran.
         *
         * Menggunakan OR LIKE agar cukup satu kolom cocok
         * untuk menampilkan data.
         */
        $keyword = trim((string) ($filters['q'] ?? ''));

        if ($keyword !== '') {
            $this->db->group_start();

                // =====================================
                // TABEL: PENDAFTARAN
                // =====================================
                $this->db->like('p.no_pendaftaran', $keyword);
                $this->db->or_like('p.status_pendaftaran', $keyword);
                $this->db->or_like('p.hasil_administrasi', $keyword);
                $this->db->or_like('p.hasil_tes', $keyword);
                $this->db->or_like('p.status_akhir', $keyword);
                $this->db->or_like('p.tanggal_kirim', $keyword);
                $this->db->or_like('p.created_at', $keyword);

                // =====================================
                // TABEL: CALON_SANTRI
                // =====================================
                $this->db->or_like('cs.nisn', $keyword);
                $this->db->or_like('cs.nama_lengkap', $keyword);
                $this->db->or_like('cs.no_wa', $keyword);
                $this->db->or_like('cs.email', $keyword);
                $this->db->or_like('cs.jenjang', $keyword);

                // =====================================
                // TABEL: PERIODE_PENDAFTARAN
                // =====================================
                $this->db->or_like('pp.tahun_ajaran', $keyword);
                $this->db->or_like('pp.gelombang', $keyword);

                // =====================================
                // TABEL: ALAMAT_SANTRI
                // =====================================
                $this->db->or_like('a.alamat_jalan', $keyword);
                $this->db->or_like('a.desa_kelurahan', $keyword);
                $this->db->or_like('a.kecamatan', $keyword);
                $this->db->or_like('a.kabupaten_kota', $keyword);
                $this->db->or_like('a.provinsi', $keyword);

                // =====================================
                // TABEL: DAFTAR_ULANG
                // =====================================
                $this->db->or_like('du.status', $keyword);

                // =====================================
                // TABEL: USERS
                // Kolom yang diketahui dari relasi.
                // =====================================
                $this->db->or_like('u.id', $keyword);

            $this->db->group_end();
        }
    }

    /**
     * Query dasar data pendaftar.
     */
    private function base_query()
    {
        $this->db->from($this->table)
            ->join(
                'calon_santri cs',
                'cs.id = p.calon_santri_id'
            )
            ->join(
                'periode_pendaftaran pp',
                'pp.id = p.periode_id'
            )
            ->join(
                'users u',
                'u.id = cs.user_id',
                'left'
            )
            ->join(
                'alamat_santri a',
                'a.pendaftaran_id = p.id',
                'left'
            )
            ->join(
                'daftar_ulang du',
                'du.pendaftaran_id = p.id',
                'left'
            );
    }

    /**
     * Menghitung total data berdasarkan filter.
     */
    public function count_filtered($filters)
    {
        $this->db->select(
            'COUNT(DISTINCT p.id) AS total',
            false
        );

        $this->base_query();
        $this->apply_filters($filters);

        $result = $this->db->get()->row();

        return $result ? (int) $result->total : 0;
    }

    /**
     * Mengambil data pendaftar berdasarkan pagination.
     *
     * $limit = null berarti mengambil seluruh data.
     */
    public function get_filtered($filters, $limit = 10, $offset = 0)
    {
        $this->db->select("
            p.id AS pendaftaran_id,
            p.no_pendaftaran,
            p.status_pendaftaran,
            p.hasil_administrasi,
            p.hasil_tes,
            p.status_akhir,
            p.tanggal_kirim,
            p.created_at,

            cs.id AS calon_santri_id,
            cs.nisn,
            cs.nama_lengkap,
            cs.no_wa,
            cs.email,
            cs.jenjang,

            pp.tahun_ajaran,
            pp.gelombang,

            a.alamat_jalan,
            a.desa_kelurahan,
            a.kecamatan,
            a.kabupaten_kota,
            a.provinsi,

            du.status AS status_daftar_ulang,

            " . $this->status_case() . " AS kategori_status
        ", false);

        $this->base_query();
        $this->apply_filters($filters);

        // Pendaftaran terbaru lebih dahulu.
        $this->db
            ->order_by('p.tanggal_kirim', 'DESC')
            ->order_by('p.created_at', 'DESC')
            ->order_by('p.id', 'DESC');

        // Pilihan Semua tidak menggunakan LIMIT.
        if ($limit !== null) {
            $this->db->limit(
                max(1, (int) $limit),
                max(0, (int) $offset)
            );
        }

        return $this->db->get()->result_array();
    }
}

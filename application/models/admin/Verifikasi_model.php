
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Verifikasi_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Daftar pendaftaran yang menunggu atau sudah dikonfirmasi.
     * Modul ini tidak memeriksa dokumen dan tidak menentukan kelulusan.
     */
    public function get_filtered($filters = [], $limit = 100, $offset = 0)
    {
        $this->db
            ->select([
                'p.id AS pendaftaran_id',
                'p.no_pendaftaran',
                'p.status_pendaftaran',
                'p.tanggal_kirim',
                'p.tanggal_verifikasi_mulai',
                'cs.nama_lengkap',
                'cs.nisn',
                'cs.jenjang',
                'pp.tahun_ajaran',
                'pp.gelombang'
            ])
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where_in('p.status_pendaftaran', ['terkirim', 'diverifikasi']);

        if (!empty($filters['tahun_ajaran'])) {
            $this->db->where('pp.tahun_ajaran', $filters['tahun_ajaran']);
        }

        if (!empty($filters['gelombang'])) {
            $this->db->where('pp.gelombang', (int) $filters['gelombang']);
        }

        if (!empty($filters['jenjang'])) {
            $this->db->where('cs.jenjang', $filters['jenjang']);
        }

        if (!empty($filters['status'])) {
            if (in_array($filters['status'], ['terkirim', 'diverifikasi'], true)) {
                $this->db->where('p.status_pendaftaran', $filters['status']);
            }
        }

        if (!empty($filters['q'])) {
            $q = trim($filters['q']);

            $this->db
                ->group_start()
                    ->like('cs.nama_lengkap', $q)
                    ->or_like('cs.nisn', $q)
                    ->or_like('p.no_pendaftaran', $q)
                ->group_end();
        }

        return $this->db
            ->order_by(
                "FIELD(p.status_pendaftaran, 'terkirim', 'diverifikasi')",
                '',
                false
            )
            ->order_by('p.tanggal_kirim', 'DESC')
            ->limit((int) $limit, (int) $offset)
            ->get()
            ->result_array();
    }

    /**
     * Ambil detail pendaftaran untuk halaman konfirmasi penerimaan.
     */
    public function get_detail($pendaftaran_id)
    {
        return $this->db
            ->select([
                'p.id AS pendaftaran_id',
                'p.no_pendaftaran',
                'p.status_pendaftaran',
                'p.tanggal_kirim',
                'p.tanggal_verifikasi_mulai',
                'cs.nama_lengkap',
                'cs.nisn',
                'cs.jenjang',
                'cs.no_wa',
                'cs.email',
                'pp.tahun_ajaran',
                'pp.gelombang',
                'pp.nama_periode'
            ])
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('p.id', (int) $pendaftaran_id)
            ->where_in('p.status_pendaftaran', ['terkirim', 'diverifikasi'])
            ->get()
            ->row_array();
    }

    /**
     * Konfirmasi bahwa formulir telah diterima admin.
     *
     * Hanya memperbarui status_pendaftaran dan mencatat riwayat.
     * Tidak mengubah hasil_administrasi, hasil_tes, atau status_akhir.
     */
    
    public function konfirmasi_penerimaan($pendaftaran_id, $admin_id)
    {
        $pendaftaran_id = (int) $pendaftaran_id;
        $admin_id       = (int) $admin_id;

        if ($pendaftaran_id < 1 || $admin_id < 1) {
            return [
                'success' => false,
                'message' => 'Data pendaftaran atau admin tidak valid.'
            ];
        }

        $this->db->trans_begin();

        // Ambil dan kunci data pendaftaran beserta identitas santri.
        $row = $this->db
            ->query(
                'SELECT
                    p.id,
                    p.status_pendaftaran,
                    p.no_pendaftaran,
                    cs.user_id,
                    cs.nama_lengkap,
                    cs.jenjang
                FROM pendaftaran p
                JOIN calon_santri cs ON cs.id = p.calon_santri_id
                WHERE p.id = ?
                LIMIT 1
                FOR UPDATE',
                [$pendaftaran_id]
            )
            ->row_array();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Gagal mengambil data pendaftaran.'
            ];
        }

        if (!$row || $row['status_pendaftaran'] !== 'terkirim') {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Pendaftaran tidak ditemukan, belum dikirim, atau sudah dikonfirmasi.'
            ];
        }

        $now = date('Y-m-d H:i:s');

        // Perbarui status penerimaan formulir.
        $updated = $this->db
            ->where('id', $pendaftaran_id)
            ->where('status_pendaftaran', 'terkirim')
            ->update('pendaftaran', [
                'status_pendaftaran'       => 'diverifikasi',
                'tanggal_verifikasi_mulai' => $now,
                'diperbarui_oleh'          => $admin_id
            ]);

        if (!$updated || $this->db->affected_rows() !== 1) {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Status pendaftaran berubah atau gagal diperbarui. Silakan muat ulang halaman.'
            ];
        }

        // Simpan riwayat perubahan status.
        $riwayat = $this->db->insert('riwayat_status', [
            'pendaftaran_id' => $pendaftaran_id,
            'status_lama'    => 'terkirim',
            'status_baru'    => 'diverifikasi',
            'tahap'          => 'verifikasi_penerimaan',
            'catatan'        => 'Admin mengonfirmasi bahwa formulir pendaftaran telah diterima dan akan memasuki tahap seleksi administrasi.',
            'diubah_oleh'    => $admin_id,
            'created_at'     => $now
        ]);

        if (!$riwayat || $this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Riwayat konfirmasi penerimaan gagal disimpan.'
            ];
        }

        // Kirim notifikasi kepada santri.
        $notifBerhasil = psb_notif_konfirmasi_penerimaan([
            'user_id'        => (int) $row['user_id'],
            'nama_lengkap'   => $row['nama_lengkap'],
            'no_pendaftaran' => $row['no_pendaftaran'],
            'jenjang'        => $row['jenjang']
        ]);

        if (!$notifBerhasil) {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Konfirmasi dibatalkan karena notifikasi kepada santri gagal disimpan.'
            ];
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Konfirmasi penerimaan gagal disimpan.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'success' => false,
                'message' => 'Gagal menyimpan konfirmasi penerimaan.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Formulir berhasil dikonfirmasi. Notifikasi telah dikirim kepada santri.'
        ];
    }
}


<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    /**
     * Mengambil linimasa riwayat pendaftaran calon santri.
     */
    public function get_linimasa_pendaftaran($pendaftaranId)
    {
        $pendaftaranId = (int) $pendaftaranId;

        if ($pendaftaranId <= 0) {
            return [];
        }

        // Riwayat perubahan status pendaftaran.
        $riwayat = $this->db
            ->select('
                rs.id,
                rs.pendaftaran_id,
                rs.status_lama,
                rs.status_baru,
                rs.tahap,
                rs.catatan,
                rs.diubah_oleh,
                rs.created_at,
                u.nama_lengkap AS nama_pengubah,
                u.role AS role_pengubah
            ')
            ->from('riwayat_status rs')
            ->join('users u', 'u.id = rs.diubah_oleh', 'left')
            ->where('rs.pendaftaran_id', $pendaftaranId)
            ->order_by('rs.created_at', 'ASC')
            ->order_by('rs.id', 'ASC')
            ->get()
            ->result();

        // Informasi pembuatan akun calon santri.
        $akun = $this->db
            ->select('u.created_at')
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('users u', 'u.id = cs.user_id')
            ->where('p.id', $pendaftaranId)
            ->limit(1)
            ->get()
            ->row();

        // Tambahkan aktivitas pembuatan akun.
        if ($akun && !empty($akun->created_at)) {
            $riwayat[] = (object) [
                'id'            => 0,
                'pendaftaran_id' => $pendaftaranId,
                'status_lama'   => null,
                'status_baru'   => null,
                'tahap'         => 'akun_dibuat',
                'catatan'       => 'Akun pendaftaran berhasil dibuat.',
                'diubah_oleh'   => null,
                'created_at'    => $akun->created_at,
                'nama_pengubah' => null,
                'role_pengubah' => null,
            ];
        }

        // Urutkan seluruh aktivitas berdasarkan waktu.
        usort($riwayat, function ($a, $b) {
            $waktuA = strtotime($a->created_at);
            $waktuB = strtotime($b->created_at);

            if ($waktuA === $waktuB) {
                return $a->id <=> $b->id;
            }

            return $waktuA <=> $waktuB;
        });

        return $riwayat;
    }

    /**
     * Mengambil akun calon santri yang aktif.
     */
    public function get_user_aktif($userId)
    {
        return $this->db
            ->where('id', (int) $userId)
            ->where('role', 'calon_santri')
            ->where('status_akun', 'aktif')
            ->limit(1)
            ->get('users')
            ->row();
    }

    /**
     * Mengambil data calon santri berdasarkan user ID.
     */
    public function get_calon_santri($userId)
    {
        return $this->db
            ->where('user_id', (int) $userId)
            ->limit(1)
            ->get('calon_santri')
            ->row();
    }

    /**
     * Mengambil periode pendaftaran yang sedang aktif.
     */
    public function get_periode_aktif()
    {
        $hariIni = date('Y-m-d');

        return $this->db
            ->where('tampilkan', 1)
            ->where('status', 'dibuka')
            ->where('tanggal_mulai <=', $hariIni)
            ->where('tanggal_selesai >=', $hariIni)
            ->order_by('tanggal_mulai', 'ASC')
            ->limit(1)
            ->get('periode_pendaftaran')
            ->row();
    }

    /**
     * Mengambil pendaftaran terakhir milik calon santri.
     */
    public function get_pendaftaran_terakhir($calonSantriId)
    {
        return $this->db
            ->select('
                p.*,
                pp.nama_periode,
                pp.tahun_ajaran,
                pp.gelombang,
                pp.tanggal_mulai,
                pp.tanggal_selesai,
                pp.status AS status_periode
            ')
            ->from('pendaftaran p')
            ->join(
                'periode_pendaftaran pp',
                'pp.id = p.periode_id',
                'left'
            )
            ->where('p.calon_santri_id', (int) $calonSantriId)
            ->order_by('p.id', 'DESC')
            ->limit(1)
            ->get()
            ->row();
    }

    /**
     * Mengambil pengumuman yang masih berlaku.
     */
    
    public function get_pengumuman()
    {
        $sekarang = date('Y-m-d H:i:s');
        $hariIni  = date('Y-m-d');

        return $this->db
            ->where('status', 'terbit')
            ->where_in('audiens', ['publik', 'pendaftar'])
            ->where('tanggal_pengumuman <=', $hariIni)
            ->group_start()
                ->where('diterbitkan_pada IS NULL', null, false)
                ->or_where('diterbitkan_pada <=', $sekarang)
            ->group_end()
            ->group_start()
                ->where('berakhir_pada IS NULL', null, false)
                ->or_where('berakhir_pada >=', $sekarang)
            ->group_end()
            ->order_by('prioritas', 'DESC')
            ->order_by('tanggal_pengumuman', 'DESC')
            ->order_by('id', 'DESC')
            ->limit(4)
            ->get('pengumuman_psb')
            ->result();
    }

    /**
     * Mengambil notifikasi milik pengguna.
     */
    public function get_notifikasi($userId)
    {
        return $this->db
            ->where('user_id', (int) $userId)
            ->order_by('created_at', 'DESC')
            ->limit(5)
            ->get('notifikasi')
            ->result();
    }

    /**
     * Menghitung notifikasi yang belum dibaca.
     */
    public function get_jumlah_notifikasi_belum_dibaca($userId)
    {
        return $this->db
            ->where('user_id', (int) $userId)
            ->where('dibaca_pada IS NULL', null, false)
            ->count_all_results('notifikasi');
    }

    /**
     * Mengambil jadwal seleksi dan mengatur status peserta otomatis.
     *
     * terdaftar -> dapat_mengakses
     * terdaftar/dapat_mengakses yang sudah melewati jadwal -> tidak_hadir
     * dikonfirmasi_mengerjakan tetap dipertahankan.
     */
    public function get_jadwal_seleksi($pendaftaranId)
    {
        $pendaftaranId = (int) $pendaftaranId;

        if ($pendaftaranId <= 0) {
            return [];
        }

        // Tandai peserta yang belum mulai sampai jadwal berakhir.
        $this->db
            ->set('status_peserta', 'tidak_hadir')
            ->where('pendaftaran_id', $pendaftaranId)
            ->where_in('status_peserta', [
                'terdaftar',
                'dapat_mengakses'
            ])
            ->where('hasil', 'menunggu')
            ->where(
                'jadwal_seleksi_id IN (
                    SELECT id
                    FROM jadwal_seleksi
                    WHERE tanggal_selesai < NOW()
                )',
                null,
                false
            )
            ->update('peserta_tes');

        // Berikan akses otomatis ketika jadwal sedang berlangsung.
        $this->db->query(
            "
            UPDATE peserta_tes AS pt
            INNER JOIN jadwal_seleksi AS js
                ON js.id = pt.jadwal_seleksi_id
            SET pt.status_peserta = 'dapat_mengakses'
            WHERE pt.pendaftaran_id = ?
                AND pt.status_peserta = 'terdaftar'
                AND pt.hasil = 'menunggu'
                AND js.ditampilkan = 1
                AND js.status = 'dibuka'
                AND NOW() BETWEEN js.tanggal_mulai AND js.tanggal_selesai
            ",
            [$pendaftaranId]
        );

        // Ambil jadwal peserta.
        return $this->db
            ->select("
                js.*,
                pt.id AS peserta_tes_id,
                pt.status_peserta,
                pt.hasil AS hasil_peserta,
                pt.waktu_mulai,
                pt.waktu_selesai,

                (
                    SELECT pr.status
                    FROM pengajuan_reset_tes pr
                    WHERE pr.peserta_tes_id = pt.id
                    ORDER BY pr.id DESC
                    LIMIT 1
                ) AS status_pengajuan_reset,

                (
                    SELECT pr.catatan_admin
                    FROM pengajuan_reset_tes pr
                    WHERE pr.peserta_tes_id = pt.id
                    ORDER BY pr.id DESC
                    LIMIT 1
                ) AS catatan_penolakan_reset,

                CASE
                    WHEN pt.status_peserta = 'dapat_mengakses'
                        AND js.ditampilkan = 1
                        AND js.status = 'dibuka'
                        AND NOW() BETWEEN js.tanggal_mulai AND js.tanggal_selesai
                    THEN 1

                    WHEN pt.status_peserta = 'dikonfirmasi_mengerjakan'
                    THEN 1

                    ELSE 0
                END AS akses_tes
            ", false)
            ->from('peserta_tes pt')
            ->join(
                'jadwal_seleksi js',
                'js.id = pt.jadwal_seleksi_id'
            )
            ->where('pt.pendaftaran_id', $pendaftaranId)
            ->where('js.ditampilkan', 1)
            ->where('pt.hasil', 'menunggu')
            ->group_start()
                ->where_in('js.status', ['terjadwal', 'dibuka'])
                ->or_where('pt.status_peserta', 'dikonfirmasi_mengerjakan')
            ->group_end()
            ->where_in('pt.status_peserta', [
                'terdaftar',
                'dapat_mengakses',
                'dikonfirmasi_mengerjakan'
            ])
            ->order_by('js.tanggal_mulai', 'ASC')
            ->limit(5)
            ->get()
            ->result();
    }

    /**
     * Mengambil hasil tes yang sudah selesai.
     */
    public function get_hasil_seleksi($pendaftaranId)
    {
        $pendaftaranId = (int) $pendaftaranId;

        if ($pendaftaranId <= 0) {
            return [];
        }

        return $this->db
            ->select('
                js.nama_seleksi,
                js.tanggal_mulai,
                pt.status_peserta,
                pt.hasil AS hasil_peserta,
                pt.waktu_mulai,
                pt.waktu_selesai
            ')
            ->from('peserta_tes pt')
            ->join(
                'jadwal_seleksi js',
                'js.id = pt.jadwal_seleksi_id'
            )
            ->where('pt.pendaftaran_id', $pendaftaranId)
            ->where('js.ditampilkan', 1)
            ->where('pt.status_peserta', 'selesai')
            ->order_by('pt.waktu_selesai', 'DESC')
            ->get()
            ->result();
    }

    /**
     * Memvalidasi dan memulai tes milik calon santri.
     *
     * Return:
     * success, invalid, unavailable, database_error.
     */
    public function buka_tes($pesertaId, $userId)
    {
        $pesertaId = (int) $pesertaId;
        $userId    = (int) $userId;

        if ($pesertaId <= 0 || $userId <= 0) {
            return [
                'status'  => 'invalid',
                'message' => 'Data peserta tidak valid.'
            ];
        }

        $this->db->trans_begin();

        // Kunci baris peserta agar dua request bersamaan
        // tidak dapat memulai tes yang sama.
        $lock = $this->db->query(
            "SELECT id FROM peserta_tes WHERE id = ? FOR UPDATE",
            [$pesertaId]
        )->row();

        if (!$lock) {
            $this->db->trans_rollback();

            return [
                'status'  => 'invalid',
                'message' => 'Data peserta tidak ditemukan.'
            ];
        }

        $peserta = $this->db
            ->select('
                pt.id,
                pt.status_peserta,
                pt.hasil,
                p.status_pendaftaran,
                p.hasil_administrasi,
                p.status_akhir,
                js.status AS status_jadwal,
                js.ditampilkan,
                js.tanggal_mulai,
                js.tanggal_selesai,
                js.google_form_url,
                NOW() AS waktu_server
            ', false)
            ->from('peserta_tes pt')
            ->join(
                'jadwal_seleksi js',
                'js.id = pt.jadwal_seleksi_id'
            )
            ->join(
                'pendaftaran p',
                'p.id = pt.pendaftaran_id'
            )
            ->join(
                'calon_santri cs',
                'cs.id = p.calon_santri_id'
            )
            ->join(
                'users u',
                'u.id = cs.user_id'
            )
            ->where('pt.id', $pesertaId)
            ->where('cs.user_id', $userId)
            ->where('u.role', 'calon_santri')
            ->where('u.status_akun', 'aktif')
            ->limit(1)
            ->get()
            ->row();

        if (!$peserta) {
            $this->db->trans_rollback();

            return [
                'status'  => 'invalid',
                'message' => 'Data peserta tidak ditemukan.'
            ];
        }

        // Validasi status pendaftaran.
        if (
            $peserta->status_pendaftaran === 'dibatalkan' ||
            $peserta->status_akhir !== 'proses' ||
            $peserta->hasil_administrasi !== 'lolos'
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Pendaftaran tidak memenuhi persyaratan tes.'
            ];
        }

        if (
            $peserta->status_peserta !== 'dapat_mengakses' ||
            $peserta->hasil !== 'menunggu'
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Akses tes tidak tersedia atau sudah digunakan.'
            ];
        }

        // Pemeriksaan jadwal dilakukan langsung melalui kondisi SQL.
        $jadwalValid = $this->db->query(
            "
            SELECT id
            FROM jadwal_seleksi
            WHERE id = (
                SELECT jadwal_seleksi_id
                FROM peserta_tes
                WHERE id = ?
            )
            AND ditampilkan = 1
            AND status = 'dibuka'
            AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai
            LIMIT 1
            ",
            [$pesertaId]
        )->row();

        $formUrl = trim((string) $peserta->google_form_url);

        if (
            !$jadwalValid ||
            !filter_var($formUrl, FILTER_VALIDATE_URL) ||
            !preg_match('~^https://(docs\.google\.com|forms\.gle)/~i', $formUrl)
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Jadwal tes belum dibuka atau sudah berakhir.'
            ];
        }

        // Update atomik: waktu_mulai hanya diisi jika masih NULL.
        $this->db->query(
            "
            UPDATE peserta_tes
            SET
                status_peserta = 'dikonfirmasi_mengerjakan',
                waktu_mulai = COALESCE(waktu_mulai, NOW())
            WHERE id = ?
                AND status_peserta = 'dapat_mengakses'
                AND hasil = 'menunggu'
            ",
            [$pesertaId]
        );

        if ($this->db->affected_rows() !== 1) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Akses tes sudah berubah. Silakan muat ulang halaman.'
            ];
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'status'  => 'database_error',
                'message' => 'Terjadi kesalahan saat memproses akses tes.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'status'  => 'database_error',
                'message' => 'Gagal menyimpan status akses tes.'
            ];
        }
        
        return [
            'status'   => 'success',
            'message'  => 'Akses tes berhasil dibuka.',
            'form_url' => $formUrl
        ];
    }

    /**
     * Mengonfirmasi bahwa santri telah menyelesaikan tes.
     */
    public function selesai_tes($pesertaId, $userId)
    {
        $pesertaId = (int) $pesertaId;
        $userId    = (int) $userId;

        if ($pesertaId <= 0 || $userId <= 0) {
            return [
                'status'  => 'invalid',
                'message' => 'Data peserta tidak valid.'
            ];
        }

        $this->db->trans_begin();

        // Kunci peserta untuk mencegah perubahan status bersamaan.
        $peserta = $this->db->query(
            "
            SELECT
                pt.id,
                pt.status_peserta,
                pt.hasil,
                p.status_pendaftaran,
                p.status_akhir,
                p.hasil_administrasi
            FROM peserta_tes pt
            JOIN pendaftaran p
                ON p.id = pt.pendaftaran_id
            JOIN calon_santri cs
                ON cs.id = p.calon_santri_id
            JOIN users u
                ON u.id = cs.user_id
            WHERE pt.id = ?
            AND cs.user_id = ?
            AND u.role = 'calon_santri'
            AND u.status_akun = 'aktif'
            LIMIT 1
            FOR UPDATE
            ",
            [$pesertaId, $userId]
        )->row();

        if (!$peserta) {
            $this->db->trans_rollback();

            return [
                'status'  => 'invalid',
                'message' => 'Data peserta tidak ditemukan.'
            ];
        }

        if (
            $peserta->status_peserta !== 'dikonfirmasi_mengerjakan' ||
            $peserta->hasil !== 'menunggu' ||
            $peserta->hasil_administrasi !== 'lolos' ||
            $peserta->status_akhir !== 'proses' ||
            $peserta->status_pendaftaran === 'dibatalkan'
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Tes tidak dapat dikonfirmasi selesai.'
            ];
        }

        $this->db
            ->where('id', $pesertaId)
            ->where('status_peserta', 'dikonfirmasi_mengerjakan')
            ->where('hasil', 'menunggu')
            ->update('peserta_tes', [
                'status_peserta' => 'selesai',
                'waktu_selesai'  => date('Y-m-d H:i:s')
            ]);

        if (
            $this->db->trans_status() === false ||
            $this->db->affected_rows() !== 1
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'database_error',
                'message' => 'Gagal menyimpan konfirmasi penyelesaian tes.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'status'  => 'database_error',
                'message' => 'Gagal menyimpan konfirmasi penyelesaian tes.'
            ];
        }

        return [
            'status'  => 'success',
            'message' => 'Konfirmasi penyelesaian tes berhasil dikirim. Silakan menunggu pemeriksaan panitia.'
        ];
    }

    /**
     * Mengajukan reset akses tes oleh santri.
     */
    public function ajukan_reset_tes($pesertaId, $userId, $alasan)
    {
        $pesertaId = (int) $pesertaId;
        $userId    = (int) $userId;
        $alasan    = trim((string) $alasan);

        if (
            $pesertaId <= 0 ||
            $userId <= 0 ||
            $alasan === '' ||
            mb_strlen($alasan) > 1000
        ) {
            return [
                'status'  => 'invalid',
                'message' => 'Alasan pengajuan wajib diisi dan maksimal 1.000 karakter.'
            ];
        }

        $this->db->trans_begin();

        $peserta = $this->db->query(
            "
            SELECT
                pt.id,
                pt.status_peserta,
                pt.hasil,
                p.status_pendaftaran,
                p.status_akhir,
                p.hasil_administrasi
            FROM peserta_tes pt
            JOIN pendaftaran p
                ON p.id = pt.pendaftaran_id
            JOIN calon_santri cs
                ON cs.id = p.calon_santri_id
            JOIN users u
                ON u.id = cs.user_id
            WHERE pt.id = ?
            AND cs.user_id = ?
            AND u.role = 'calon_santri'
            AND u.status_akun = 'aktif'
            LIMIT 1
            FOR UPDATE
            ",
            [$pesertaId, $userId]
        )->row();

        if (!$peserta) {
            $this->db->trans_rollback();

            return [
                'status'  => 'invalid',
                'message' => 'Data peserta tidak ditemukan.'
            ];
        }

        if (
            $peserta->status_peserta !== 'dikonfirmasi_mengerjakan' ||
            $peserta->hasil !== 'menunggu' ||
            $peserta->hasil_administrasi !== 'lolos' ||
            $peserta->status_akhir !== 'proses' ||
            $peserta->status_pendaftaran === 'dibatalkan'
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Pengajuan reset tidak tersedia untuk status tes ini.'
            ];
        }

        $pengajuanAktif = $this->db
            ->where('peserta_tes_id', $pesertaId)
            ->where('status', 'menunggu')
            ->limit(1)
            ->get('pengajuan_reset_tes')
            ->row();

        if ($pengajuanAktif) {
            $this->db->trans_rollback();

            return [
                'status'  => 'unavailable',
                'message' => 'Pengajuan reset sebelumnya masih menunggu pemeriksaan admin.'
            ];
        }

        $this->db->insert('pengajuan_reset_tes', [
            'peserta_tes_id' => $pesertaId,
            'alasan'         => $alasan,
            'status'         => 'menunggu'
        ]);

        if (
            $this->db->trans_status() === false ||
            $this->db->affected_rows() !== 1
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => 'database_error',
                'message' => 'Pengajuan reset gagal disimpan.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'status'  => 'database_error',
                'message' => 'Pengajuan reset gagal disimpan.'
            ];
        }

        return [
            'status'  => 'success',
            'message' => 'Pengajuan reset berhasil dikirim dan sedang menunggu pemeriksaan admin.'
        ];
    }
}

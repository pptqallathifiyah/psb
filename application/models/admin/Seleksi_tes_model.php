
<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Seleksi_tes_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('psb_notifikasi');
    }

    public function get_schedules()
    {
        return $this->db
            ->select('
                js.id,
                js.periode_id,
                js.nama_seleksi,
                js.tanggal_mulai,
                js.tanggal_selesai,
                js.status AS status_jadwal,
                js.google_form_url,
                js.petunjuk,
                pp.nama_periode,
                pp.tahun_ajaran,
                pp.gelombang,
                pp.status AS status_periode
            ')
            ->from('jadwal_seleksi js')
            ->join('periode_pendaftaran pp', 'pp.id = js.periode_id')
            ->order_by('js.tanggal_mulai', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_schedule($id)
    {
        return $this->db
            ->select('
                js.id,
                js.periode_id,
                js.nama_seleksi,
                js.tanggal_mulai,
                js.tanggal_selesai,
                js.status AS status_jadwal,
                js.google_form_url,
                js.petunjuk,
                pp.nama_periode,
                pp.tahun_ajaran,
                pp.gelombang
            ')
            ->from('jadwal_seleksi js')
            ->join('periode_pendaftaran pp', 'pp.id = js.periode_id')
            ->where('js.id', (int) $id)
            ->get()
            ->row_array();
    }

    private function participant_query($f)
    {
        $this->db
            ->from('peserta_tes pt')
            ->join('jadwal_seleksi js', 'js.id = pt.jadwal_seleksi_id')
            ->join('pendaftaran p', 'p.id = pt.pendaftaran_id')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('pt.jadwal_seleksi_id', (int) $f['jadwal_id']);

        if ($f['jenjang'] !== '') {
            $this->db->where('cs.jenjang', $f['jenjang']);
        }

        if ($f['status_peserta'] !== '') {
            $this->db->where('pt.status_peserta', $f['status_peserta']);
        }

        if ($f['hasil'] !== '') {
            $this->db->where('pt.hasil', $f['hasil']);
        }

        if ($f['q'] !== '') {
            $this->db
                ->group_start()
                    ->like('cs.nama_lengkap', $f['q'])
                    ->or_like('cs.nisn', $f['q'])
                    ->or_like('p.no_pendaftaran', $f['q'])
                ->group_end();
        }
    }

    public function count_participants($f)
    {
        $this->participant_query($f);

        return (int) $this->db->count_all_results();
    }

    public function get_participants($f, $limit = 10, $offset = 0)
    {
        $this->db->select('
            pt.id AS peserta_tes_id,
            pt.jadwal_seleksi_id,
            pt.pendaftaran_id,
            pt.status_peserta,
            pt.waktu_mulai,
            pt.waktu_selesai,
            pt.hasil,
            pt.catatan,
            p.no_pendaftaran,
            p.hasil_administrasi,
            p.status_akhir,
            p.status_pendaftaran,
            cs.nama_lengkap,
            cs.nisn,
            cs.jenjang,
            cs.no_wa,
            pp.tahun_ajaran,
            pp.gelombang
        ');

        $this->participant_query($f);

        $this->db->order_by('cs.nama_lengkap', 'ASC');

        // Limit null berarti tampilkan seluruh data.
        if ($limit !== null) {
            $this->db->limit(
                max(1, (int) $limit),
                max(0, (int) $offset)
            );
        }

        return $this->db->get()->result_array();
    }

    public function get_participant($id)
    {
        return $this->db
            ->select('
                pt.*,
                p.no_pendaftaran,
                p.periode_id,
                p.hasil_administrasi,
                p.hasil_tes AS hasil_tes_pendaftaran,
                p.status_akhir,
                p.status_pendaftaran,
                cs.user_id,
                cs.nama_lengkap,
                cs.nisn,
                cs.jenjang,
                pp.tahun_ajaran,
                pp.gelombang
            ')
            ->from('peserta_tes pt')
            ->join('pendaftaran p', 'p.id = pt.pendaftaran_id')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('pt.id', (int) $id)
            ->get()
            ->row_array();
    }

    public function get_stats($jadwal_id)
    {
        $row = $this->db
            ->select("
                COUNT(*) AS total,
                SUM(pt.status_peserta = 'terdaftar') AS terdaftar,
                SUM(pt.status_peserta = 'dapat_mengakses') AS dapat_mengakses,
                SUM(pt.status_peserta = 'dikonfirmasi_mengerjakan') AS mengerjakan,
                SUM(pt.status_peserta = 'tidak_hadir') AS tidak_hadir,
                SUM(pt.status_peserta = 'selesai') AS selesai,
                SUM(pt.hasil = 'lolos') AS lolos,
                SUM(pt.hasil = 'tidak_lolos') AS tidak_lolos
            ", false)
            ->from('peserta_tes pt')
            ->where('pt.jadwal_seleksi_id', (int) $jadwal_id)
            ->get()
            ->row_array();

        return $row ?: [];
    }

    public function sync_eligible_participants($jadwal_id, $user_id)
    {
        $jadwal_id = (int) $jadwal_id;

        $schedule = $this->get_schedule($jadwal_id);

        if (!$schedule) {
            return [
                'ok' => false,
                'message' => 'Jadwal tes tidak ditemukan.'
            ];
        }

        if (in_array($schedule['status_jadwal'], ['draft', 'ditutup'], true)) {
            return [
                'ok' => false,
                'message' => 'Jadwal berstatus Draft atau Ditutup. Ubah status jadwal terlebih dahulu jika peserta perlu disinkronkan.'
            ];
        }

        $eligible = $this->db
            ->select('p.id, p.hasil_tes')
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->where('p.periode_id', (int) $schedule['periode_id'])
            ->where('p.hasil_administrasi', 'lolos')
            ->where('p.status_akhir', 'proses')
            ->where_in(
                'p.status_pendaftaran',
                ['terkirim', 'diverifikasi', 'selesai']
            )
            ->get()
            ->result_array();

        $added = 0;
        $updated = 0;

        $this->db->trans_begin();

        foreach ($eligible as $candidate) {
            $existing = $this->db
                ->where('jadwal_seleksi_id', $jadwal_id)
                ->where('pendaftaran_id', (int) $candidate['id'])
                ->get('peserta_tes')
                ->row_array();

            if (!$existing) {
                $this->db->insert('peserta_tes', [
                    'jadwal_seleksi_id' => $jadwal_id,
                    'pendaftaran_id' => (int) $candidate['id'],
                    'status_peserta' => 'terdaftar',
                    'hasil' => 'menunggu'
                ]);

                if ($this->db->affected_rows() > 0) {
                    $added++;
                }
            }

            if ($candidate['hasil_tes'] === 'belum_dijadwalkan') {
                $this->db
                    ->where('id', (int) $candidate['id'])
                    ->update('pendaftaran', [
                        'hasil_tes' => 'terjadwal',
                        'diperbarui_oleh' => $user_id ?: null
                    ]);

                if ($this->db->trans_status() !== false) {
                    $updated++;
                }
            }

            if ($this->db->trans_status() === false) {
                break;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Sinkronisasi gagal. Periksa log database.'
            ];
        }

        $this->db->trans_commit();

        return [
            'ok' => true,
            'added' => $added,
            'updated' => $updated,
            'message' => 'Sinkronisasi selesai: ' . $added .
                ' peserta baru ditambahkan; ' . $updated .
                ' status pendaftaran diperbarui. Peserta yang sudah ada tidak diduplikasi.'
        ];
    }

    
    public function save_result(array $participant, array $payload, $user_id)
    {
        $participant_id = (int) ($participant['id'] ?? 0);
        $pendaftaran_id = (int) ($participant['pendaftaran_id'] ?? 0);
        $user_id = (int) $user_id;

        if ($participant_id <= 0 || $pendaftaran_id <= 0) {
            return false;
        }

        // Validasi payload yang diperbolehkan.
        $hasil = $payload['hasil'] ?? null;
        $catatan = $payload['catatan'] ?? null;

        $valid_hasil = ['menunggu', 'lolos', 'tidak_lolos'];
        if (!in_array($hasil, $valid_hasil, true)) {
            return false;
        }

        if ($catatan !== null && !is_string($catatan)) {
            return false;
        }

        $catatan = $catatan !== null && trim($catatan) !== ''
            ? trim($catatan)
            : null;

        $this->db->trans_begin();

        // Kunci data peserta untuk mencegah perubahan bersamaan.
        $this->db->query(
            'SELECT id FROM peserta_tes WHERE id = ? FOR UPDATE',
            [$participant_id]
        );

        // Kunci data pendaftaran.
        $this->db->query(
            'SELECT id FROM pendaftaran WHERE id = ? FOR UPDATE',
            [$pendaftaran_id]
        );

        // Ambil ulang data terbaru setelah penguncian.
        $current = $this->get_participant($participant_id);

        if (
            !$current ||
            (int) $current['pendaftaran_id'] !== $pendaftaran_id
        ) {
            $this->db->trans_rollback();
            return false;
        }

        // Pastikan peserta masih memenuhi persyaratan seleksi.
        if (
            ($current['hasil_administrasi'] ?? null) !== 'lolos' ||
            ($current['status_akhir'] ?? null) !== 'proses' ||
            ($current['status_pendaftaran'] ?? null) === 'dibatalkan'
        ) {
            $this->db->trans_rollback();
            return false;
        }

        // Hasil final hanya dapat diberikan kepada peserta yang selesai tes.
        if (
            $hasil !== 'menunggu' &&
            ($current['status_peserta'] ?? null) !== 'selesai'
        ) {
            $this->db->trans_rollback();
            return false;
        }

        $hasil_lama = $current['hasil'];
        $hasil_berubah = $hasil_lama !== $hasil;
        $now = date('Y-m-d H:i:s');

        // Hanya perbarui hasil dan catatan yang menjadi kewenangan admin.
        $data_peserta = [
            'hasil'   => $hasil,
            'catatan' => $catatan
        ];

        $this->db
            ->where('id', $participant_id)
            ->update('peserta_tes', $data_peserta);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        // Sinkronkan hasil tes ke tabel pendaftaran.
        $registration = [
            'hasil_tes' => $hasil === 'menunggu' ? 'terjadwal' : $hasil,
            'diperbarui_oleh' => $user_id ?: null
        ];

        if ($hasil !== 'menunggu') {
            $registration['tanggal_keputusan_tes'] = $now;

            if ($hasil === 'lolos') {
                $registration['status_akhir'] = 'diterima';
                $registration['tanggal_diterima'] = $now;
                $registration['alasan_tidak_lolos_tes'] = null;
            } else {
                $registration['status_akhir'] = 'tidak_diterima';
                $registration['tanggal_diterima'] = null;
                $registration['alasan_tidak_lolos_tes'] = $catatan;
            }
        }

        $this->db
            ->where('id', $pendaftaran_id)
            ->update('pendaftaran', $registration);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        // Catat perubahan hasil tes tanpa mengubah riwayat status pengerjaan.
        $this->db->insert('riwayat_status', [
            'pendaftaran_id' => $pendaftaran_id,
            'status_lama' => $current['status_akhir'],
            'status_baru' => isset($registration['status_akhir'])
                ? $registration['status_akhir']
                : $current['status_akhir'],
            'tahap' => 'seleksi_tes',
            'catatan' => 'Hasil tes diperbarui: ' .
                        $hasil_lama . ' menjadi ' . $hasil,
            'diubah_oleh' => $user_id ?: null
        ]);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        // Kirim notifikasi hanya ketika hasil berubah menjadi keputusan final.
        $hasil_final = in_array($hasil, ['lolos', 'tidak_lolos'], true);

        if ($hasil_final && $hasil_berubah) {
            $notifikasiBerhasil = psb_notif_hasil_tes([
                'user_id' => (int) $current['user_id'],
                'nama_lengkap' => $current['nama_lengkap'],
                'no_pendaftaran' => $current['no_pendaftaran'],
                'jenjang' => $current['jenjang'],
                'periode_id' => (int) $current['periode_id'],
                'hasil' => $hasil,
                'catatan' => $hasil === 'tidak_lolos'
                    ? $catatan
                    : null
            ]);

            if (!$notifikasiBerhasil) {
                $this->db->trans_rollback();
                return false;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();
            return false;
        }

        return true;
    }
    
    /**
     * Mengembalikan akses tes peserta.
     */
    public function reset_akses_tes($pesertaId, $userId, $alasan = '')
    {
        $pesertaId = (int) $pesertaId;
        $userId    = (int) $userId;
        $alasan    = trim((string) $alasan);

        if ($pesertaId <= 0 || $userId <= 0 || $alasan === '') {
            return [
                'status'  => false,
                'message' => 'Data reset akses tidak valid.'
            ];
        }

        if (strlen($alasan) > 500) {
            return [
                'status'  => false,
                'message' => 'Alasan reset maksimal 500 karakter.'
            ];
        }

        $this->db->trans_begin();

        // Kunci baris peserta agar tidak diubah bersamaan.
        $peserta = $this->db->query(
            "
            SELECT
                pt.id,
                pt.status_peserta,
                pt.hasil,
                pt.jadwal_seleksi_id,
                p.status_akhir,
                p.status_pendaftaran,
                p.hasil_administrasi,
                js.status AS status_jadwal,
                js.ditampilkan,
                js.tanggal_mulai,
                js.tanggal_selesai
            FROM peserta_tes pt
            JOIN pendaftaran p
                ON p.id = pt.pendaftaran_id
            JOIN jadwal_seleksi js
                ON js.id = pt.jadwal_seleksi_id
            WHERE pt.id = ?
            LIMIT 1
            FOR UPDATE
            ",
            [$pesertaId]
        )->row();

        if (!$peserta) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => 'Peserta tes tidak ditemukan.'
            ];
        }

        // Validasi kelayakan peserta.
        if (
            !in_array(
                $peserta->status_peserta,
                ['dikonfirmasi_mengerjakan', 'tidak_hadir'],
                true
            ) ||
            $peserta->hasil !== 'menunggu' ||
            $peserta->status_akhir !== 'proses' ||
            $peserta->status_pendaftaran === 'dibatalkan' ||
            $peserta->hasil_administrasi !== 'lolos'
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => 'Peserta tidak memenuhi syarat untuk reset akses.'
            ];
        }

        // Pastikan jadwal masih dibuka dan sedang berlangsung.
        $jadwalAktif = $this->db->query(
            "
            SELECT id
            FROM jadwal_seleksi
            WHERE id = ?
            AND ditampilkan = 1
            AND status = 'dibuka'
            AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai
            LIMIT 1
            ",
            [$peserta->jadwal_seleksi_id]
        )->row();

        if (!$jadwalAktif) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => 'Reset hanya dapat dilakukan saat jadwal tes masih berlangsung.'
            ];
        }

        // Kembalikan status agar peserta dapat mengakses tes kembali.
        $this->db
            ->where('id', $pesertaId)
            ->where_in('status_peserta', [
                'dikonfirmasi_mengerjakan',
                'tidak_hadir'
            ])
            ->update('peserta_tes', [
                'status_peserta' => 'dapat_mengakses',
                'waktu_mulai'    => null,
                'waktu_selesai'  => null
            ]);

        if (
            $this->db->trans_status() === false ||
            $this->db->affected_rows() !== 1
        ) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => 'Gagal mengembalikan akses tes.'
            ];
        }

        // Catat alasan reset dalam riwayat status.
        $this->db->insert('riwayat_status', [
            'pendaftaran_id' => $this->db
                ->select('pendaftaran_id')
                ->where('id', $pesertaId)
                ->get('peserta_tes')
                ->row()
                ->pendaftaran_id,
            'status_lama' => $peserta->status_akhir,
            'status_baru' => $peserta->status_akhir,
            'tahap'        => 'seleksi_tes',
            'catatan'      => 'Reset akses tes oleh admin. Status peserta sebelumnya: ' .
                $peserta->status_peserta . '. Alasan: ' . $alasan,
            'diubah_oleh'  => $userId
        ]);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => 'Gagal mencatat riwayat reset akses.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'status'  => false,
                'message' => 'Transaksi reset akses gagal disimpan.'
            ];
        }

        return [
            'status'  => true,
            'message' => 'Akses tes berhasil dikembalikan. Peserta dapat membuka tes kembali.'
        ];
    }

    /**
     * Mengambil daftar pengajuan reset akses tes.
     */
    public function get_pengajuan_reset_tes($status = '')
    {
        $this->db
            ->select('
                pr.id AS pengajuan_id,
                pr.peserta_tes_id,
                pr.alasan,
                pr.status AS status_pengajuan,
                pr.catatan_admin,
                pr.diproses_oleh,
                pr.diproses_pada,
                pr.dibuat_pada,

                pt.jadwal_seleksi_id,
                pt.pendaftaran_id,
                pt.status_peserta,
                pt.hasil,
                pt.waktu_mulai,
                pt.waktu_selesai,

                p.no_pendaftaran,
                p.status_akhir,
                p.status_pendaftaran,
                p.hasil_administrasi,

                cs.nama_lengkap,
                cs.nisn,
                cs.jenjang,

                js.nama_seleksi,
                js.tanggal_mulai,
                js.tanggal_selesai,
                js.status AS status_jadwal,

                pp.nama_periode,
                pp.tahun_ajaran,
                pp.gelombang
            ')
            ->from('pengajuan_reset_tes pr')
            ->join('peserta_tes pt', 'pt.id = pr.peserta_tes_id')
            ->join('pendaftaran p', 'p.id = pt.pendaftaran_id')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('jadwal_seleksi js', 'js.id = pt.jadwal_seleksi_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id');

        if (in_array($status, ['menunggu', 'disetujui', 'ditolak'], true)) {
            $this->db->where('pr.status', $status);
        }

        return $this->db
            ->order_by('
                CASE WHEN pr.status = "menunggu" THEN 0 ELSE 1 END
            ', '', false)
            ->order_by('pr.dibuat_pada', 'DESC')
            ->get()
            ->result_array();
    }

    /**
     * Mengambil statistik pengajuan reset akses.
     */
    public function get_stats_pengajuan_reset_tes()
    {
        $row = $this->db
            ->select("
                COUNT(*) AS total,
                SUM(status = 'menunggu') AS menunggu,
                SUM(status = 'disetujui') AS disetujui,
                SUM(status = 'ditolak') AS ditolak
            ", false)
            ->get('pengajuan_reset_tes')
            ->row_array();

        return $row ?: [
            'total' => 0,
            'menunggu' => 0,
            'disetujui' => 0,
            'ditolak' => 0
        ];
    }

    /**
     * Memproses persetujuan atau penolakan pengajuan reset.
     *
     * Persetujuan dan reset akses dilakukan dalam satu transaksi.
     */
    public function proses_pengajuan_reset_tes(
        $pengajuanId,
        $userId,
        $keputusan,
        $catatanAdmin = ''
    ) {
        $pengajuanId = (int) $pengajuanId;
        $userId      = (int) $userId;
        $keputusan   = trim((string) $keputusan);
        $catatanAdmin = trim((string) $catatanAdmin);

        if (
            $pengajuanId <= 0 ||
            $userId <= 0 ||
            !in_array($keputusan, ['disetujui', 'ditolak'], true)
        ) {
            return [
                'status' => false,
                'message' => 'Data keputusan pengajuan tidak valid.'
            ];
        }

        if ($keputusan === 'ditolak' && $catatanAdmin === '') {
            return [
                'status' => false,
                'message' => 'Catatan penolakan wajib diisi.'
            ];
        }

        if (function_exists('mb_strlen')) {
            if (mb_strlen($catatanAdmin) > 1000) {
                return [
                    'status' => false,
                    'message' => 'Catatan admin maksimal 1.000 karakter.'
                ];
            }
        } elseif (strlen($catatanAdmin) > 1000) {
            return [
                'status' => false,
                'message' => 'Catatan admin maksimal 1.000 karakter.'
            ];
        }

        $this->db->trans_begin();

        // Kunci pengajuan agar tidak diproses bersamaan.
        $pengajuan = $this->db->query(
            "
            SELECT
                pr.id,
                pr.peserta_tes_id,
                pr.alasan,
                pr.status,
                pt.pendaftaran_id,
                pt.jadwal_seleksi_id,
                pt.status_peserta,
                pt.hasil,
                pt.waktu_mulai,
                p.status_akhir,
                p.status_pendaftaran,
                p.hasil_administrasi,
                cs.nama_lengkap,
                cs.user_id,
                cs.nisn,
                js.nama_seleksi,
                js.status AS status_jadwal,
                js.ditampilkan,
                js.tanggal_mulai,
                js.tanggal_selesai
            FROM pengajuan_reset_tes pr
            JOIN peserta_tes pt
                ON pt.id = pr.peserta_tes_id
            JOIN pendaftaran p
                ON p.id = pt.pendaftaran_id
            JOIN calon_santri cs
                ON cs.id = p.calon_santri_id
            JOIN jadwal_seleksi js
                ON js.id = pt.jadwal_seleksi_id
            WHERE pr.id = ?
            LIMIT 1
            FOR UPDATE
            ",
            [$pengajuanId]
        )->row();

        if (!$pengajuan) {
            $this->db->trans_rollback();

            return [
                'status' => false,
                'message' => 'Pengajuan reset tidak ditemukan.'
            ];
        }

        if ($pengajuan->status !== 'menunggu') {
            $this->db->trans_rollback();

            return [
                'status' => false,
                'message' => 'Pengajuan ini sudah pernah diproses.'
            ];
        }

        // Jika disetujui, validasi ulang kelayakan reset.
        if ($keputusan === 'disetujui') {
            $pesertaLayak = (
                $pengajuan->status_peserta === 'dikonfirmasi_mengerjakan' &&
                $pengajuan->hasil === 'menunggu' &&
                $pengajuan->status_akhir === 'proses' &&
                $pengajuan->status_pendaftaran !== 'dibatalkan' &&
                $pengajuan->hasil_administrasi === 'lolos'
            );

            if (!$pesertaLayak) {
                $this->db->trans_rollback();

                return [
                    'status' => false,
                    'message' => 'Peserta sudah tidak memenuhi syarat untuk mendapatkan reset akses.'
                ];
            }

            $jadwalAktif = $this->db->query(
                "
                SELECT id
                FROM jadwal_seleksi
                WHERE id = ?
                    AND ditampilkan = 1
                    AND status = 'dibuka'
                    AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai
                LIMIT 1
                FOR UPDATE
                ",
                [(int) $pengajuan->jadwal_seleksi_id]
            )->row();

            if (!$jadwalAktif) {
                $this->db->trans_rollback();

                return [
                    'status' => false,
                    'message' => 'Jadwal tes sudah tidak berlangsung. Pengajuan tidak dapat disetujui.'
                ];
            }

            // Kembalikan akses peserta.
            $this->db
                ->where('id', (int) $pengajuan->peserta_tes_id)
                ->where('status_peserta', 'dikonfirmasi_mengerjakan')
                ->where('hasil', 'menunggu')
                ->update('peserta_tes', [
                    'status_peserta' => 'dapat_mengakses',
                    'waktu_mulai' => null,
                    'waktu_selesai' => null
                ]);

            if (
                $this->db->trans_status() === false ||
                $this->db->affected_rows() !== 1
            ) {
                $this->db->trans_rollback();

                return [
                    'status' => false,
                    'message' => 'Gagal mengembalikan akses peserta.'
                ];
            }

            // Catat perubahan pada riwayat status pendaftaran.
            $this->db->insert('riwayat_status', [
                'pendaftaran_id' => (int) $pengajuan->pendaftaran_id,
                'status_lama' => $pengajuan->status_akhir,
                'status_baru' => $pengajuan->status_akhir,
                'tahap' => 'seleksi_tes',
                'catatan' => 'Pengajuan reset akses tes disetujui admin. ' .
                    'Status peserta sebelumnya: dikonfirmasi_mengerjakan. ' .
                    'Alasan santri: ' . $pengajuan->alasan,
                'diubah_oleh' => $userId
            ]);
        }

        // Perbarui status pengajuan.
        $this->db
            ->where('id', $pengajuanId)
            ->where('status', 'menunggu')
            ->update('pengajuan_reset_tes', [
                'status' => $keputusan,
                'catatan_admin' => $catatanAdmin !== '' ? $catatanAdmin : null,
                'diproses_oleh' => $userId,
                'diproses_pada' => date('Y-m-d H:i:s')
            ]);

        if (
            $this->db->trans_status() === false ||
            $this->db->affected_rows() !== 1
        ) {
            $this->db->trans_rollback();

            return [
                'status' => false,
                'message' => 'Gagal menyimpan keputusan pengajuan.'
            ];
        }

        $aksiReset = $keputusan === 'disetujui'
            ? 'pengajuan reset akses tes disetujui oleh panitia'
            : 'pengajuan reset akses tes ditolak oleh panitia';
        if (!psb_notif_keamanan_akun([
            'user_id' => (int) $pengajuan->user_id,
            'nama' => $pengajuan->nama_lengkap,
            'aksi' => $aksiReset,
            'url_tujuan' => 'santri/dashboard',
        ])) {
            $this->db->trans_rollback();
            return [
                'status' => false,
                'message' => 'Keputusan tidak disimpan karena notifikasi kepada santri gagal dibuat.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'status' => false,
                'message' => 'Transaksi pemrosesan pengajuan gagal disimpan.'
            ];
        }

        return [
            'status' => true,
            'message' => $keputusan === 'disetujui'
                ? 'Pengajuan berhasil disetujui. Akses tes peserta telah dikembalikan.'
                : 'Pengajuan berhasil ditolak.'
        ];
    }
}

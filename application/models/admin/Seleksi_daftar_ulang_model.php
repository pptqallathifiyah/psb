
<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Seleksi_daftar_ulang_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('psb_notifikasi');
    }

    private function apply_filters($f)
    {
        if (!empty($f['periode_id'])) {
            $this->db->where('p.periode_id', (int) $f['periode_id']);
        }

        if (!empty($f['jenjang'])) {
            $this->db->where('cs.jenjang', $f['jenjang']);
        }

        if (!empty($f['status'])) {
            $this->db->where('du.status', $f['status']);
        }

        if (!empty($f['q'])) {
            $this->db
                ->group_start()
                    ->like('cs.nama_lengkap', $f['q'])
                    ->or_like('cs.nisn', $f['q'])
                    ->or_like('p.no_pendaftaran', $f['q'])
                    ->or_like('cs.no_wa', $f['q'])
                ->group_end();
        }
    }

    private function base_rows_query()
    {
        $this->db->from('daftar_ulang du');
        $this->db->join('pendaftaran p', 'p.id = du.pendaftaran_id');
        $this->db->join('calon_santri cs', 'cs.id = p.calon_santri_id');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id');
    }

    public function get_periods()
    {
        return $this->db
            ->order_by('tanggal_mulai', 'DESC')
            ->get('periode_pendaftaran')
            ->result_array();
    }

    public function get_period($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get('periode_pendaftaran')
            ->row_array();
    }

    public function count_rows($f)
    {
        $this->base_rows_query();
        $this->apply_filters($f);

        return (int) $this->db->count_all_results();
    }

    public function get_rows($f, $limit = 10, $offset = 0)
    {
        $this->db->select('
            du.id AS daftar_ulang_id,
            du.status AS status_daftar_ulang,
            du.tanggal_kedatangan,
            du.tanggal_selesai,
            p.id AS pendaftaran_id,
            p.no_pendaftaran,
            p.status_akhir,
            p.hasil_tes,
            cs.nama_lengkap,
            cs.nisn,
            cs.jenjang,
            cs.no_wa,
            pp.tahun_ajaran,
            pp.gelombang,
            pp.nama_periode
        ');

        $this->base_rows_query();
        $this->apply_filters($f);

        $this->db
            ->order_by('du.updated_at', 'DESC')
            ->order_by('du.id', 'DESC');

        // Limit null berarti tampilkan semua data.
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db
            ->get()
            ->result_array();
    }

    public function get_stats($f = [])
    {
        $this->db->select("
            COUNT(*) AS total,
            SUM(du.status = 'belum_mulai') AS belum_mulai,
            SUM(du.status = 'proses') AS proses,
            SUM(du.status = 'lengkap') AS lengkap
        ", false);

        $this->base_rows_query();
        $this->apply_filters($f);

        $row = $this->db->get()->row_array();

        return $row ?: [
            'total' => 0,
            'belum_mulai' => 0,
            'proses' => 0,
            'lengkap' => 0
        ];
    }

    
    public function sync_accepted($periode_id, $user_id)
    {
        $periode_id = (int) $periode_id;
        $user_id = (int) $user_id;

        if ($periode_id <= 0) {
            return [
                'ok' => false,
                'message' => 'Periode pendaftaran tidak valid.'
            ];
        }

        $this->db->trans_begin();

        // Ambil pendaftar yang benar-benar lolos seleksi tes.
        $eligible = $this->db
            ->select('
                p.id,
                p.no_pendaftaran,
                cs.user_id,
                cs.nama_lengkap,
                cs.jenjang
            ')
            ->from('pendaftaran p')
            ->join('peserta_tes pt', 'pt.pendaftaran_id = p.id')
            ->join('jadwal_seleksi js', 'js.id = pt.jadwal_seleksi_id')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->where('p.periode_id', $periode_id)
            ->where('js.periode_id', $periode_id)
            ->where('p.hasil_administrasi', 'lolos')
            ->where('p.hasil_tes', 'lolos')
            ->where('p.status_akhir', 'diterima')
            ->where('pt.hasil', 'lolos')
            ->where('pt.status_peserta', 'selesai')
            ->where('p.status_pendaftaran !=', 'dibatalkan')
            ->group_by('p.id')
            ->get()
            ->result_array();

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Gagal mengambil data pendaftar yang memenuhi syarat.'
            ];
        }

        $added = 0;

        foreach ($eligible as $row) {
            $pendaftaran_id = (int) $row['id'];

            // Kunci data pendaftaran selama pemeriksaan dan sinkronisasi.
            $pendaftaran = $this->db
                ->query(
                    'SELECT id FROM pendaftaran WHERE id = ? FOR UPDATE',
                    [$pendaftaran_id]
                )
                ->row_array();

            if (!$pendaftaran) {
                continue;
            }

            // Hasil tes dapat berubah setelah daftar kandidat awal dibaca.
            // Periksa ulang setelah pendaftar terkunci sebelum membuat daftar ulang.
            $masihLayak = $this->db->query(
                "SELECT p.id FROM pendaftaran p
                 JOIN peserta_tes pt ON pt.pendaftaran_id = p.id
                 JOIN jadwal_seleksi js ON js.id = pt.jadwal_seleksi_id
                 WHERE p.id = ? AND p.periode_id = ? AND js.periode_id = ?
                   AND p.hasil_administrasi = 'lolos' AND p.hasil_tes = 'lolos'
                   AND p.status_akhir = 'diterima' AND pt.hasil = 'lolos'
                   AND pt.status_peserta = 'selesai'
                 LIMIT 1",
                [$pendaftaran_id, $periode_id, $periode_id]
            )->row_array();
            if (!$masihLayak) {
                continue;
            }

            // Cegah data daftar ulang dibuat dua kali.
            $exists = $this->db
                ->where('pendaftaran_id', $pendaftaran_id)
                ->limit(1)
                ->get('daftar_ulang')
                ->row_array();

            if ($exists) {
                continue;
            }

            // Buat data daftar ulang baru.
            $inserted = $this->db->insert('daftar_ulang', [
                'pendaftaran_id' => $pendaftaran_id,
                'status'         => 'belum_mulai',
                'diproses_oleh'  => $user_id > 0 ? $user_id : null
            ]);

            if (!$inserted || $this->db->affected_rows() !== 1) {
                $this->db->trans_rollback();

                return [
                    'ok' => false,
                    'message' => 'Gagal membuat data daftar ulang untuk pendaftaran ' .
                        $row['no_pendaftaran'] . '.'
                ];
            }

            $added++;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Sinkronisasi gagal. Periksa struktur database dan log aplikasi.'
            ];
        }

        if (!$this->db->trans_commit()) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Gagal menyimpan hasil sinkronisasi ke database.'
            ];
        }

        return [
            'ok' => true,
            'added' => $added,
            'message' => 'Sinkronisasi selesai. ' . $added .
                ' data daftar ulang baru dibuat; data yang sudah ada tidak digandakan.'
        ];
    }

    public function get_detail($id)
    {
        return $this->db
            ->select('
                du.id AS daftar_ulang_id,
                du.pendaftaran_id,
                du.status AS status_daftar_ulang,
                du.tanggal_kedatangan,
                du.tanggal_selesai,
                du.catatan AS catatan_daftar_ulang,
                p.no_pendaftaran,
                p.status_pendaftaran,
                p.status_akhir,
                p.hasil_tes,
                p.hasil_administrasi,
                p.periode_id,
                cs.user_id,
                cs.nama_lengkap,
                cs.nisn,
                cs.jenjang,
                cs.email,
                cs.no_wa,
                pp.tahun_ajaran,
                pp.gelombang,
                pp.nama_periode,
                pp.biaya_daftar_ulang,
                b.nik,
                b.tempat_lahir,
                b.tanggal_lahir,
                b.jenis_kelamin,
                a.alamat_jalan,
                a.desa_kelurahan,
                a.kecamatan,
                a.kabupaten_kota,
                a.provinsi,
                ot.nama_ayah,
                ot.nama_ibu,
                ot.nama_wali
            ')
            ->from('daftar_ulang du')
            ->join('pendaftaran p', 'p.id = du.pendaftaran_id')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->join('biodata_santri b', 'b.pendaftaran_id = p.id', 'left')
            ->join('alamat_santri a', 'a.pendaftaran_id = p.id', 'left')
            ->join('data_orang_tua ot', 'ot.pendaftaran_id = p.id', 'left')
            ->where('du.id', (int) $id)
            ->get()
            ->row_array();
    }

    public function get_checklist($daftar_ulang_id)
    {
        $row = $this->get_detail($daftar_ulang_id);

        if (!$row) {
            return [];
        }

        return $this->db
            ->select('
                j.id AS jenis_berkas_id,
                j.kode,
                j.nama_berkas,
                j.deskripsi,
                j.wajib,
                j.urutan,
                bdu.id AS checklist_id,
                bdu.diterima,
                bdu.tanggal_diterima,
                bdu.catatan
            ')
            ->from('jenis_berkas_daftar_ulang j')
            ->join(
                'berkas_daftar_ulang bdu',
                'bdu.jenis_berkas_id = j.id AND bdu.daftar_ulang_id = ' .
                    (int) $daftar_ulang_id,
                'left',
                false
            )
            ->where('j.aktif', 1)
            ->order_by('j.urutan', 'ASC')
            ->order_by('j.nama_berkas', 'ASC')
            ->get()
            ->result_array();
    }

    public function save_checklist($id, $items, $user_id)
    {
        $id = (int) $id;
        $detail = $this->get_detail($id);

        if (!$detail) {
            return [
                'ok' => false,
                'message' => 'Data daftar ulang tidak ditemukan.'
            ];
        }

        $statusLama = $detail['status_daftar_ulang'];

        if (($detail['status_akhir'] ?? '') !== 'diterima') {
            return [
                'ok' => false,
                'message' => 'Checklist hanya dapat diperbarui untuk pendaftar yang lolos tes dan berstatus diterima.'
            ];
        }

        $valid_types = $this->db
            ->select('id')
            ->where('aktif', 1)
            ->get('jenis_berkas_daftar_ulang')
            ->result_array();

        $valid_ids = array_map('intval', array_column($valid_types, 'id'));

        $this->db->trans_begin();
        $locked = $this->db->query(
            'SELECT id FROM daftar_ulang WHERE id = ? FOR UPDATE',
            [$id]
        )->row_array();
        $detail = $locked ? $this->get_detail($id) : null;
        if ($detail) {
            $this->db->query('SELECT id FROM pendaftaran WHERE id = ? FOR UPDATE', [(int) $detail['pendaftaran_id']]);
            $detail = $this->get_detail($id);
        }
        if (!$detail || ($detail['status_akhir'] ?? '') !== 'diterima') {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Status pendaftar berubah atau tidak lagi memenuhi syarat daftar ulang. Muat ulang halaman.'];
        }
        $statusLama = $detail['status_daftar_ulang'];

        foreach ($valid_ids as $jenis_id) {
            $payload = isset($items[$jenis_id]) && is_array($items[$jenis_id])
                ? $items[$jenis_id]
                : [];

            $accepted = isset($payload['diterima']) &&
                (string) $payload['diterima'] === '1' ? 1 : 0;

            $note = isset($payload['catatan'])
                ? trim((string) $payload['catatan'])
                : '';

            $existing = $this->db
                ->where('daftar_ulang_id', $id)
                ->where('jenis_berkas_id', $jenis_id)
                ->get('berkas_daftar_ulang')
                ->row_array();

            $data = [
                'diterima' => $accepted,
                'tanggal_diterima' => $accepted ? date('Y-m-d H:i:s') : null,
                'catatan' => $note !== '' ? $note : null,
                'diperiksa_oleh' => $user_id ?: null
            ];

            if ($existing) {
                $this->db
                    ->where('id', (int) $existing['id'])
                    ->update('berkas_daftar_ulang', $data);
            } else {
                $data['daftar_ulang_id'] = $id;
                $data['jenis_berkas_id'] = $jenis_id;

                $this->db->insert('berkas_daftar_ulang', $data);
            }

            if ($this->db->trans_status() === false) {
                break;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Checklist gagal disimpan. Periksa log aplikasi.'
            ];
        }

        $this->refresh_status_from_checklist($id);

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Gagal memperbarui status daftar ulang.'
            ];
        }

        $detailBaru = $this->get_detail($id);
        $statusBaru = $detailBaru
            ? $detailBaru['status_daftar_ulang']
            : $statusLama;

        if (!$this->sync_registration_completion($detail, $statusBaru, $user_id)) {
            $this->db->trans_rollback();
            return [
                'ok' => false,
                'message' => 'Status pendaftaran gagal disinkronkan dengan checklist daftar ulang.'
            ];
        }

        // Notifikasi hanya ketika status berubah menjadi lengkap.
        if ($statusLama !== 'lengkap' && $statusBaru === 'lengkap') {
            $notifBerhasil = psb_notif_daftar_ulang_lengkap([
                'user_id' => (int) $detail['user_id'],
                'nama_lengkap' => $detail['nama_lengkap'],
                'no_pendaftaran' => $detail['no_pendaftaran'],
                'jenjang' => $detail['jenjang']
            ]);

            if (!$notifBerhasil) {
                $this->db->trans_rollback();

                return [
                    'ok' => false,
                    'message' => 'Checklist dibatalkan karena notifikasi daftar ulang lengkap gagal disimpan.'
                ];
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Checklist gagal disimpan. Periksa log aplikasi.'
            ];
        }

        $this->db->trans_commit();

        return [
            'ok' => true,
            'message' => 'Checklist berkas daftar ulang berhasil disimpan.'
        ];
    }

    private function refresh_status_from_checklist($id)
    {
        $detail = $this->get_detail($id);
        $required = (int) $this->db
            ->where('aktif', 1)
            ->where('wajib', 1)
            ->count_all_results('jenis_berkas_daftar_ulang');

        $receivedRow = $this->db
            ->select('COUNT(*) AS n', false)
            ->from('berkas_daftar_ulang b')
            ->join(
                'jenis_berkas_daftar_ulang j',
                'j.id = b.jenis_berkas_id'
            )
            ->where('b.daftar_ulang_id', (int) $id)
            ->where('j.aktif', 1)
            ->where('j.wajib', 1)
            ->where('b.diterima', 1)
            ->get()
            ->row();

        $received = $receivedRow ? (int) $receivedRow->n : 0;

        $paymentComplete = $this->payment_requirement_met(
            (int) $id,
            (float) ($detail['biaya_daftar_ulang'] ?? 0)
        );

        if ($received >= $required && $paymentComplete) {
            $this->db
                ->where('id', (int) $id)
                ->update('daftar_ulang', [
                    'status' => 'lengkap',
                    'tanggal_selesai' => date('Y-m-d H:i:s')
                ]);
        } else {
            $this->db
                ->where('id', (int) $id)
                ->update('daftar_ulang', [
                    'status' => 'proses',
                    'tanggal_selesai' => null
                ]);
        }
    }

    private function payment_requirement_met($id, $requiredAmount)
    {
        if ($requiredAmount <= 0) {
            return true;
        }

        $paid = $this->db
            ->select("COALESCE(SUM(CASE WHEN status IN ('dibayar','dibebaskan') THEN nominal ELSE 0 END), 0) AS jumlah", false)
            ->where('daftar_ulang_id', (int) $id)
            ->where('jenis_biaya', 'daftar_ulang')
            ->get('pembayaran')
            ->row();

        return $paid && (float) $paid->jumlah >= $requiredAmount;
    }

    private function sync_registration_completion(array $detail, $statusDaftarUlang, $userId)
    {
        $pendaftaranId = (int) ($detail['pendaftaran_id'] ?? 0);
        $statusPendaftaran = (string) ($detail['status_pendaftaran'] ?? '');
        if ($pendaftaranId <= 0) {
            return false;
        }

        if ($statusDaftarUlang === 'lengkap' && $statusPendaftaran !== 'selesai') {
            $next = 'selesai';
        } elseif ($statusDaftarUlang !== 'lengkap' && $statusPendaftaran === 'selesai') {
            $next = 'diverifikasi';
        } else {
            return true;
        }

        $updated = $this->db
            ->where('id', $pendaftaranId)
            ->where('status_akhir', 'diterima')
            ->update('pendaftaran', [
                'status_pendaftaran' => $next,
                'diperbarui_oleh' => $userId ?: null,
            ]);

        if (!$updated || $this->db->trans_status() === false) {
            return false;
        }

        return $this->db->insert('riwayat_status', [
            'pendaftaran_id' => $pendaftaranId,
            'status_lama' => $statusPendaftaran,
            'status_baru' => $next,
            'tahap' => 'daftar_ulang',
            'catatan' => $next === 'selesai'
                ? 'Daftar ulang dinyatakan lengkap: dokumen wajib dan kewajiban pembayaran terpenuhi.'
                : 'Status daftar ulang dibuka kembali karena dokumen atau pembayaran perlu diperiksa ulang.',
            'diubah_oleh' => $userId ?: null,
        ]);
    }

    
    public function save_status($id, $status, $catatan, $tanggal, $user_id)
    {
        $id = (int) $id;

        if ($id <= 0 || !in_array($status, ['belum_mulai', 'proses', 'lengkap'], true)) {
            return [
                'ok' => false,
                'message' => 'Status daftar ulang tidak valid.'
            ];
        }

        // Validasi tanggal sebelum transaksi.
        if ($tanggal !== '') {
            $dt = DateTime::createFromFormat('Y-m-d\TH:i', $tanggal);

            if (!$dt || $dt->format('Y-m-d\TH:i') !== $tanggal) {
                return [
                    'ok' => false,
                    'message' => 'Format tanggal kedatangan tidak valid.'
                ];
            }

            $tanggalKedatangan = $dt->format('Y-m-d H:i:s');
        } else {
            $tanggalKedatangan = null;
        }

        $this->db->trans_begin();

        // Kunci baris agar perubahan status tidak diproses bersamaan.
        $lock = $this->db->query(
            'SELECT id FROM daftar_ulang WHERE id = ? FOR UPDATE',
            [$id]
        );

        if (!$lock || !$lock->row()) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Data daftar ulang tidak ditemukan.'
            ];
        }

        // Ambil detail setelah baris terkunci.
        $detail = $this->get_detail($id);

        if (!$detail) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Data daftar ulang tidak ditemukan.'
            ];
        }

        $statusLama = $detail['status_daftar_ulang'];
        $pendaftaranId = (int) $detail['pendaftaran_id'];

        // Validasi berkas wajib jika status akan dibuat lengkap.
        if ($status === 'lengkap') {
            $missing = $this->db
                ->select('COUNT(*) AS n', false)
                ->from('jenis_berkas_daftar_ulang j')
                ->join(
                    'berkas_daftar_ulang b',
                    'b.jenis_berkas_id = j.id AND b.daftar_ulang_id = ' . $id,
                    'left',
                    false
                )
                ->where('j.aktif', 1)
                ->where('j.wajib', 1)
                ->group_start()
                    ->where('b.diterima', 0)
                    ->or_where('b.id IS NULL', null, false)
                ->group_end()
                ->get()
                ->row();

            if (!$missing || (int) $missing->n > 0) {
                $this->db->trans_rollback();

                return [
                    'ok' => false,
                    'message' => 'Status tidak dapat dibuat lengkap karena masih ada berkas wajib yang belum diterima.'
                ];
            }

            if (!$this->payment_requirement_met($id, (float) ($detail['biaya_daftar_ulang'] ?? 0))) {
                $this->db->trans_rollback();
                return [
                    'ok' => false,
                    'message' => 'Status belum dapat dibuat lengkap karena pembayaran daftar ulang belum lunas atau dibebaskan.'
                ];
            }
        }

        // Kunci data pendaftaran.
        $p = $this->db->query(
            'SELECT id, status_pendaftaran, status_akhir
            FROM pendaftaran
            WHERE id = ?
            FOR UPDATE',
            [$pendaftaranId]
        )->row_array();

        if (!$p) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Data pendaftaran tidak ditemukan.'
            ];
        }

        // Pendaftaran yang sudah ditolak tidak boleh diselesaikan.
        if ($status === 'lengkap' && $p['status_akhir'] !== 'diterima') {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Pendaftaran tidak lagi memenuhi syarat penyelesaian daftar ulang.'
            ];
        }

        $data = [
            'status' => $status,
            'catatan' => $catatan !== '' ? $catatan : null,
            'diproses_oleh' => $user_id ?: null,
            'tanggal_kedatangan' => $tanggalKedatangan,
            'tanggal_selesai' => $status === 'lengkap'
                ? date('Y-m-d H:i:s')
                : null
        ];

        $this->db
            ->where('id', $id)
            ->update('daftar_ulang', $data);

        // Sinkronisasi status pendaftaran.
        if ($status === 'lengkap' && $p['status_pendaftaran'] !== 'selesai') {
            $this->db
                ->where('id', $pendaftaranId)
                ->where('status_akhir', 'diterima')
                ->update('pendaftaran', [
                    'status_pendaftaran' => 'selesai',
                    'diperbarui_oleh' => $user_id ?: null
                ]);

            $this->db->insert('riwayat_status', [
                'pendaftaran_id' => $pendaftaranId,
                'status_lama' => $p['status_pendaftaran'],
                'status_baru' => 'selesai',
                'tahap' => 'daftar_ulang',
                'catatan' => 'Daftar ulang dinyatakan lengkap oleh panitia.',
                'diubah_oleh' => $user_id ?: null
            ]);
        } elseif (
            $status !== 'lengkap'
            && $p['status_pendaftaran'] === 'selesai'
            && $p['status_akhir'] === 'diterima'
        ) {
            $this->db
                ->where('id', $pendaftaranId)
                ->update('pendaftaran', [
                    'status_pendaftaran' => 'diverifikasi',
                    'diperbarui_oleh' => $user_id ?: null
                ]);

            $this->db->insert('riwayat_status', [
                'pendaftaran_id' => $pendaftaranId,
                'status_lama' => 'selesai',
                'status_baru' => 'diverifikasi',
                'tahap' => 'daftar_ulang',
                'catatan' => 'Status daftar ulang dibuka kembali untuk koreksi.',
                'diubah_oleh' => $user_id ?: null
            ]);
        }

        // Notifikasi hanya ketika terjadi perubahan menuju lengkap.
        if ($statusLama !== 'lengkap' && $status === 'lengkap') {
            $notifBerhasil = psb_notif_daftar_ulang_lengkap([
                'user_id' => (int) $detail['user_id'],
                'nama_lengkap' => $detail['nama_lengkap'],
                'no_pendaftaran' => $detail['no_pendaftaran'],
                'jenjang' => $detail['jenjang']
            ]);

            if (!$notifBerhasil) {
                $this->db->trans_rollback();

                return [
                    'ok' => false,
                    'message' => 'Perubahan status dibatalkan karena notifikasi daftar ulang lengkap gagal disimpan.'
                ];
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();

            return [
                'ok' => false,
                'message' => 'Informasi daftar ulang gagal diperbarui.'
            ];
        }

        $this->db->trans_commit();

        return [
            'ok' => true,
            'message' => 'Informasi daftar ulang berhasil diperbarui.'
        ];
    }

    public function get_payments($id)
    {
        return $this->db
            ->select('p.*, u.nama_lengkap AS nama_petugas')
            ->from('pembayaran p')
            ->join('users u', 'u.id = p.dicatat_oleh', 'left')
            ->where('p.daftar_ulang_id', (int) $id)
            ->order_by('p.created_at', 'DESC')
            ->get()
            ->result_array();
    }

    public function get_payment_summary($id)
    {
        $row = $this->db
            ->select("
                COALESCE(SUM(CASE WHEN status = 'dibayar' THEN nominal ELSE 0 END), 0) AS dibayar,
                COALESCE(SUM(CASE WHEN status = 'belum_bayar' THEN nominal ELSE 0 END), 0) AS belum_bayar,
                COALESCE(SUM(CASE WHEN status = 'dibebaskan' THEN nominal ELSE 0 END), 0) AS dibebaskan
            ", false)
            ->where('daftar_ulang_id', (int) $id)
            ->get('pembayaran')
            ->row_array();

        return $row ?: [
            'dibayar' => 0,
            'belum_bayar' => 0,
            'dibebaskan' => 0
        ];
    }

    public function save_payment($id, $input, $user_id)
    {
        $id = (int) $id;
        $types = ['daftar_ulang', 'lainnya'];
        $statuses = ['belum_bayar', 'dibayar', 'dibebaskan', 'dibatalkan'];
        $methods = ['tunai', 'transfer', 'lainnya'];

        $nominal = str_replace(',', '.', (string) $input['nominal']);

        if (
            !in_array($input['jenis_biaya'], $types, true) ||
            !in_array($input['status'], $statuses, true) ||
            !in_array($input['metode'], $methods, true)
        ) {
            return [
                'ok' => false,
                'message' => 'Jenis biaya, status pembayaran, atau metode tidak valid.'
            ];
        }

        if (!is_numeric($nominal) || (float) $nominal < 0) {
            return [
                'ok' => false,
                'message' => 'Nominal harus berupa angka nol atau lebih.'
            ];
        }

        $date = null;

        if ($input['tanggal_bayar'] !== '') {
            $dt = DateTime::createFromFormat(
                'Y-m-d\TH:i',
                $input['tanggal_bayar']
            );

            if (
                !$dt ||
                $dt->format('Y-m-d\TH:i') !== $input['tanggal_bayar']
            ) {
                return [
                    'ok' => false,
                    'message' => 'Tanggal pembayaran tidak valid.'
                ];
            }

            $date = $dt->format('Y-m-d H:i:s');
        }

        if ($input['status'] === 'dibayar' && !$date) {
            $date = date('Y-m-d H:i:s');
        }

        $receipt = null;

        if ($input['status'] === 'dibayar') {
            $receipt = 'DU-' . date('ymd') . '-' .
                strtoupper(substr(bin2hex(random_bytes(5)), 0, 8));
        }

        $this->db->trans_begin();
        $this->db->query('SELECT id FROM daftar_ulang WHERE id = ? FOR UPDATE', [$id]);
        $detailLama = $this->get_detail($id);
        if ($detailLama) {
            $this->db->query('SELECT id FROM pendaftaran WHERE id = ? FOR UPDATE', [(int) $detailLama['pendaftaran_id']]);
            $detailLama = $this->get_detail($id);
        }
        if (!$detailLama || ($detailLama['status_akhir'] ?? '') !== 'diterima') {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Pembayaran hanya dapat dicatat untuk pendaftar yang diterima.'];
        }

        $this->db->insert('pembayaran', [
            'daftar_ulang_id' => $id,
            'nomor_kwitansi' => $receipt,
            'jenis_biaya' => $input['jenis_biaya'],
            'keterangan' => $input['keterangan'] !== ''
                ? $input['keterangan']
                : null,
            'nominal' => (float) $nominal,
            'status' => $input['status'],
            'metode' => $input['metode'],
            'tanggal_bayar' => $date,
            'dicatat_oleh' => $user_id ?: null,
            'catatan' => $input['catatan'] !== ''
                ? $input['catatan']
                : null
        ]);

        if ($this->db->affected_rows() < 1) {
            $this->db->trans_rollback();
            return [
                'ok' => false,
                'message' => 'Pembayaran gagal disimpan.'
            ];
        }

        $payment_id = (int) $this->db->insert_id();

        $this->refresh_status_from_checklist($id);
        $detailBaru = $this->get_detail($id);
        if (!$detailBaru || !$this->sync_registration_completion($detailLama, $detailBaru['status_daftar_ulang'], $user_id)) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Pembayaran tersimpan gagal disinkronkan dengan status daftar ulang.'];
        }

        if ($detailLama['status_daftar_ulang'] !== 'lengkap' && $detailBaru['status_daftar_ulang'] === 'lengkap') {
            $notified = psb_notif_daftar_ulang_lengkap([
                'user_id' => (int) $detailLama['user_id'],
                'nama_lengkap' => $detailLama['nama_lengkap'],
                'no_pendaftaran' => $detailLama['no_pendaftaran'],
                'jenjang' => $detailLama['jenjang'],
            ]);
            if (!$notified) {
                $this->db->trans_rollback();
                return ['ok' => false, 'message' => 'Pembayaran dibatalkan karena notifikasi kelulusan daftar ulang gagal disimpan.'];
            }
        }

        if ($this->db->trans_status() === false || !$this->db->trans_commit()) {
            $this->db->trans_rollback();
            return ['ok' => false, 'message' => 'Pembayaran gagal disimpan secara lengkap.'];
        }

        return [
            'ok' => true,
            'payment_id' => $payment_id,
            'tanggal_bayar' => $date,
            'nomor_kwitansi' => $receipt,
            'message' => 'Catatan pembayaran berhasil ditambahkan.'
        ];
    }
}


<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Seleksi_administrasi_model extends CI_Model
{
    private $last_error = 'Terjadi kesalahan saat menyimpan keputusan.';

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('psb_notifikasi');
    }

    public function last_error()
    {
        return $this->last_error;
    }

    private function apply_filters($f)
    {
        if ($f['tahun_ajaran'] !== '') {
            $this->db->where('pp.tahun_ajaran', $f['tahun_ajaran']);
        }

        if ($f['gelombang'] !== '') {
            $this->db->where('pp.gelombang', (int) $f['gelombang']);
        }

        if ($f['jenjang'] !== '') {
            $this->db->where('cs.jenjang', $f['jenjang']);
        }

        if ($f['hasil'] !== '') {
            $this->db->where('p.hasil_administrasi', $f['hasil']);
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

    public function filter_options()
    {
        return [
            'tahun' => $this->db
                ->select('tahun_ajaran')
                ->distinct()
                ->from('periode_pendaftaran')
                ->order_by('tahun_ajaran', 'DESC')
                ->get()
                ->result_array(),

            'gelombang' => $this->db
                ->select('gelombang')
                ->distinct()
                ->from('periode_pendaftaran')
                ->order_by('gelombang', 'ASC')
                ->get()
                ->result_array()
        ];
    }

    private function base_query($f)
    {
        $this->db
            ->from('pendaftaran p')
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
            );

        // Hanya pendaftaran yang sudah dikirim
        // atau sudah memasuki proses verifikasi.
        $this->db->where_in(
            'p.status_pendaftaran',
            ['diverifikasi', 'selesai']
        );

        $this->apply_filters($f);
    }

    public function count_filtered($f)
    {
        $this->base_query($f);

        return (int) $this->db->count_all_results();
    }

    public function get_filtered($f, $limit = 10, $offset = 0)
    {
        $this->db->select(
            "p.id AS pendaftaran_id,
            p.no_pendaftaran,
            p.status_pendaftaran,
            p.hasil_administrasi,
            p.status_akhir,
            p.tanggal_verifikasi_mulai,
            cs.id AS calon_santri_id,
            cs.nama_lengkap,
            cs.nisn,
            cs.jenjang,
            pp.tahun_ajaran,
            pp.gelombang,
            CONCAT_WS(', ', a.desa_kelurahan, a.kecamatan, a.kabupaten_kota) AS alamat,
            (SELECT COUNT(*) FROM berkas_pendaftaran bp
                WHERE bp.pendaftaran_id = p.id) AS jumlah_berkas,
            (SELECT COUNT(*) FROM berkas_pendaftaran bp2
                WHERE bp2.pendaftaran_id = p.id
                AND bp2.status_verifikasi = 'valid') AS berkas_valid",
            false
        );

        $this->base_query($f);

        $this->db
            ->order_by(
                "FIELD(p.hasil_administrasi, 'menunggu', 'lolos', 'tidak_lolos')",
                '',
                false
            )
            ->order_by('p.tanggal_kirim', 'DESC');

        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db->get()->result_array();
    }

    public function get_detail($id)
    {
        $this->db->select('
            p.id AS pendaftaran_id,
            p.status_pendaftaran,
            p.hasil_administrasi,
            p.hasil_tes,
            p.status_akhir,
            p.tanggal_kirim,
            p.catatan_admin,
            cs.id AS calon_santri_id,
            cs.user_id,
            cs.nama_lengkap,
            cs.nisn,
            cs.no_wa,
            cs.email,
            cs.jenjang,
            pp.tahun_ajaran,
            pp.gelombang,
            pp.nama_periode,
            b.nik,
            b.nomor_kk,
            b.tempat_lahir,
            b.tanggal_lahir,
            b.jenis_kelamin,
            b.agama,
            b.kewarganegaraan,
            b.anak_ke,
            b.jumlah_saudara,
            b.hobi,
            b.kebutuhan_khusus,
            b.foto_path,
            a.alamat_jalan,
            a.rt,
            a.rw,
            a.desa_kelurahan,
            a.kecamatan,
            a.kabupaten_kota,
            a.provinsi,
            a.kode_pos,
            ot.nama_ayah,
            ot.pekerjaan_ayah,
            ot.no_wa_ayah,
            ot.nama_ibu,
            ot.pekerjaan_ibu,
            ot.no_wa_ibu,
            ot.nama_wali,
            ot.no_wa_wali,
            ss.nama_sekolah,
            ss.npsn,
            ss.jenjang_sekolah,
            ss.tahun_lulus
        ');

        $this->db->from('pendaftaran p');
        $this->db->join(
            'calon_santri cs',
            'cs.id = p.calon_santri_id'
        );
        $this->db->join(
            'periode_pendaftaran pp',
            'pp.id = p.periode_id'
        );
        $this->db->join(
            'biodata_santri b',
            'b.pendaftaran_id = p.id',
            'left'
        );
        $this->db->join(
            'alamat_santri a',
            'a.pendaftaran_id = p.id',
            'left'
        );
        $this->db->join(
            'data_orang_tua ot',
            'ot.pendaftaran_id = p.id',
            'left'
        );
        $this->db->join(
            'data_sekolah_asal ss',
            'ss.pendaftaran_id = p.id',
            'left'
        );

        $this->db->where('p.id', (int) $id);

        return $this->db->get()->row_array();
    }

    public function get_documents($id)
    {
        return $this->db
            ->select(
                'bp.*, jb.kode, jb.nama_berkas, jb.wajib,
                jb.format_diizinkan, jb.ukuran_maks_mb'
            )
            ->from('berkas_pendaftaran bp')
            ->join(
                'jenis_berkas_pendaftaran jb',
                'jb.id = bp.jenis_berkas_id'
            )
            ->where('bp.pendaftaran_id', (int) $id)
            ->order_by('jb.urutan', 'ASC')
            ->order_by('bp.id', 'ASC')
            ->get()
            ->result_array();
    }

    public function get_history($id)
    {
        return $this->db
            ->select('r.*, u.nama_lengkap AS nama_admin')
            ->from('riwayat_status r')
            ->join(
                'users u',
                'u.id = r.diubah_oleh',
                'left'
            )
            ->where('r.pendaftaran_id', (int) $id)
            ->order_by('r.created_at', 'DESC')
            ->limit(20)
            ->get()
            ->result_array();
    }

    public function verify_document(
        $pendaftaran_id,
        $berkas_id,
        $status,
        $catatan,
        $admin_id
    ) {
        $pendaftaran_id = (int) $pendaftaran_id;
        $berkas_id = (int) $berkas_id;

        if ($pendaftaran_id <= 0 || $berkas_id <= 0 || !in_array($status, ['menunggu', 'valid', 'tidak_valid'], true)) {
            return false;
        }

        $this->db->trans_begin();
        $lockedRegistration = $this->db->query(
            'SELECT p.status_pendaftaran, p.hasil_administrasi, cs.user_id, cs.nama_lengkap, p.no_pendaftaran
             FROM pendaftaran p JOIN calon_santri cs ON cs.id = p.calon_santri_id
             WHERE p.id = ? FOR UPDATE',
            [$pendaftaran_id]
        )->row_array();
        $lockedDocument = $this->db->query(
            'SELECT b.*, j.nama_berkas FROM berkas_pendaftaran b
             LEFT JOIN jenis_berkas_pendaftaran j ON j.id = b.jenis_berkas_id
             WHERE b.id = ? AND b.pendaftaran_id = ? FOR UPDATE',
            [$berkas_id, $pendaftaran_id]
        )->row_array();

        if (!$lockedRegistration || !$lockedDocument ||
            $lockedRegistration['status_pendaftaran'] !== 'diverifikasi' ||
            $lockedRegistration['hasil_administrasi'] !== 'menunggu') {
            $this->db->trans_rollback();
            return false;
        }
        $doc = $lockedDocument;
        $pendaftaran = $lockedRegistration;

        $this->db
            ->where([
                'id' => $berkas_id,
                'pendaftaran_id' => $pendaftaran_id
            ])
            ->update('berkas_pendaftaran', [
                'status_verifikasi' => $status,
                'catatan_verifikasi' => $catatan !== '' ? $catatan : null,
                'diverifikasi_oleh' => $admin_id ?: null,
                'diverifikasi_pada' => date('Y-m-d H:i:s')
            ]);

        if ($status === 'tidak_valid' && ($doc['status_verifikasi'] ?? '') !== 'tidak_valid') {
            $notificationSaved = psb_notif_berkas_perlu_perbaikan([
                'user_id' => (int) $pendaftaran['user_id'],
                'nama' => $pendaftaran['nama_lengkap'],
                'no_pendaftaran' => $pendaftaran['no_pendaftaran'],
                'nama_berkas' => $doc['nama_berkas'] ?? 'Dokumen pendaftaran',
                'catatan' => $catatan,
            ]);
            if (!$notificationSaved) {
                $this->db->trans_rollback();
                return false;
            }
        }
        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            return false;
        }

        if (!$this->db->trans_commit()) { $this->db->trans_rollback(); return false; }
        return true;
    }

    public function decide($id, $hasil, $alasan, $admin_id)
    {
        $id = (int) $id;
        $admin_id = $admin_id ? (int) $admin_id : null;

        if (!in_array($hasil, ['lolos', 'tidak_lolos'], true)) {
            $this->last_error = 'Hasil seleksi administrasi tidak valid.';
            return false;
        }

        $p = $this->db
            ->select('
                p.*,
                cs.user_id,
                cs.nama_lengkap,
                cs.nisn,
                cs.jenjang,
                pp.tahun_ajaran,
                pp.gelombang
            ')
            ->from('pendaftaran p')
            ->join(
                'calon_santri cs',
                'cs.id = p.calon_santri_id'
            )
            ->join(
                'periode_pendaftaran pp',
                'pp.id = p.periode_id'
            )
            ->where('p.id', $id)
            ->get()
            ->row_array();

        if (!$p) {
            $this->last_error = 'Data pendaftaran tidak ditemukan.';
            return false;
        }

        $hasil_lama = isset($p['hasil_administrasi'])
            ? $p['hasil_administrasi']
            : null;

        if ($p['status_pendaftaran'] !== 'diverifikasi' || $p['status_akhir'] === 'dibatalkan') {
            $this->last_error = 'Pendaftaran tidak berada pada tahap seleksi administrasi yang sah.';
            return false;
        }
        if ($hasil_lama === $hasil && !empty($p['tanggal_keputusan_administrasi'])) {
            $this->last_error = 'Keputusan yang sama sudah tersimpan.';
            return false;
        }

        $this->db->trans_begin();
        $locked = $this->db->query(
            'SELECT status_pendaftaran, hasil_administrasi FROM pendaftaran WHERE id = ? FOR UPDATE',
            [$id]
        )->row_array();
        if (!$locked || $locked['status_pendaftaran'] !== 'diverifikasi' || $locked['hasil_administrasi'] !== 'menunggu') {
            $this->db->trans_rollback();
            $this->last_error = 'Tahap pendaftaran berubah. Muat ulang sebelum memberi keputusan.';
            return false;
        }
        $hasil_lama = $locked['hasil_administrasi'];

        $invalid = (int) $this->db->where('pendaftaran_id', $id)->where('status_verifikasi', 'tidak_valid')->count_all_results('berkas_pendaftaran');
        $detailOrtu = $this->db->select('status_ayah,status_ibu,status_wali')->where('pendaftaran_id',$id)->get('data_orang_tua')->row_array() ?: [];
        $ayahHidup = isset($detailOrtu['status_ayah']) && $detailOrtu['status_ayah'] === 'hidup';
        $ibuHidup = isset($detailOrtu['status_ibu']) && $detailOrtu['status_ibu'] === 'hidup';
        $waliSendiri = (!$ayahHidup && !$ibuHidup && !empty($detailOrtu['status_ayah']) && !empty($detailOrtu['status_ibu'])) || (($detailOrtu['status_wali'] ?? '') === 'lainnya');
        $jenisBerkas = $this->db->where('aktif',1)->get('jenis_berkas_pendaftaran')->result_array();
        $missing = 0;
        foreach ($jenisBerkas as $jenis) {
            $kode = strtolower((string)$jenis['kode']);
            $wajib = ((int)$jenis['wajib'] === 1);
            if ($kode === 'ktp_ayah') $wajib = $ayahHidup;
            elseif ($kode === 'ktp_ibu') $wajib = $ibuHidup;
            elseif ($kode === 'ktp_wali') $wajib = $waliSendiri;
            if (!$wajib) continue;
            $berkas = $this->db->where('pendaftaran_id',$id)->where('jenis_berkas_id',(int)$jenis['id'])->where('status_verifikasi','valid')->count_all_results('berkas_pendaftaran');
            if (!$berkas) $missing++;
        }

        if ($hasil === 'lolos' && ($invalid > 0 || $missing > 0)) {
            $this->db->trans_rollback();
            $this->last_error =
                'Belum dapat meloloskan: pastikan seluruh berkas wajib sudah diunggah dan dinyatakan valid.';
            return false;
        }

        $data = [
            'status_akhir' => ($hasil === 'tidak_lolos' ? 'tidak_diterima' : 'proses'),
            'hasil_tes' => ($hasil === 'tidak_lolos' ? 'belum_dijadwalkan' : 'belum_dijadwalkan'),
            'tanggal_keputusan_tes' => null,
            'tanggal_diterima' => null,
            'alasan_tidak_lolos_tes' => null,
            'hasil_administrasi' => $hasil,
            'tanggal_keputusan_administrasi' => date('Y-m-d H:i:s'),
            'diperbarui_oleh' => $admin_id,
            'alasan_tidak_lolos_administrasi' =>
                $hasil === 'tidak_lolos' ? $alasan : null,
            'status_pendaftaran' => 'diverifikasi'
        ];

        if ($hasil === 'tidak_lolos') {
            $data['status_akhir'] = 'tidak_diterima';
        }

        $this->db
            ->where('id', $id)
            ->where('status_pendaftaran', 'diverifikasi')
            ->where('hasil_administrasi', 'menunggu')
            ->update('pendaftaran', $data);

        if ($this->db->trans_status() === false || $this->db->affected_rows() !== 1) {
            $this->db->trans_rollback();
            $this->last_error =
                'Database menolak pembaruan keputusan seleksi administrasi.';
            return false;
        }

        $this->db->insert('riwayat_status', [
            'pendaftaran_id' => $id,
            'status_lama' => $hasil_lama,
            'status_baru' => $hasil,
            'tahap' => 'administrasi',
            'catatan' => $hasil === 'tidak_lolos'
                ? $alasan
                : 'Keputusan seleksi administrasi: lolos.',
            'diubah_oleh' => $admin_id,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        // Kirim notifikasi hanya jika keputusan benar-benar berubah.
        if ($hasil_lama !== $hasil) {
            $notifikasiBerhasil = psb_notif_hasil_administrasi([
                'user_id' => (int) $p['user_id'],
                'nama_lengkap' => $p['nama_lengkap'],
                'no_pendaftaran' => $p['no_pendaftaran'],
                'jenjang' => $p['jenjang'],
                'hasil' => $hasil,
                'alasan' => $hasil === 'tidak_lolos' ? $alasan : null
            ]);

            if (!$notifikasiBerhasil) {
                $this->db->trans_rollback();
                $this->last_error =
                    'Keputusan gagal disimpan karena notifikasi tidak berhasil dibuat.';
                return false;
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->last_error =
                'Database menolak penyimpanan keputusan. Periksa log CodeIgniter.';
            return false;
        }

        $this->db->trans_commit();

        $this->last_error = '';

        return true;
    }

    
    public function get_document_by_id($id)
    {
        return $this->db
            ->select('id, pendaftaran_id, nama_file_asli, nama_file_simpan, path_file, mime_type')
            ->from('berkas_pendaftaran')
            ->where('id', (int) $id)
            ->limit(1)
            ->get()
            ->row_array();
    }
}

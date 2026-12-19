<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftaran_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();

        $this->load->helper([
            'psb_notifikasi',
            'psb_teks',
        ]);

        $this->opsi['agama'] = $this->load_reference_options('ref_agama');
        $this->opsi['pendidikan'] = $this->load_reference_options('ref_pendidikan');
        $this->opsi['pekerjaan'] = $this->load_reference_options('ref_pekerjaan');
        $this->opsi['penghasilan'] = $this->load_income_reference_options();
    }

    private function load_reference_options($table)
    {
        if (!$this->db->table_exists($table)) {
            return [];
        }

        $options = [];
        foreach ($this->db->where('is_active', 1)->order_by('sort_order', 'ASC')->get($table)->result() as $row) {
            $options[(string) $row->name] = (string) $row->name;
        }

        return $options;
    }

    private function load_income_reference_options()
    {
        if (!$this->db->table_exists('ref_rentang_penghasilan')) return [];
        $options = [];
        foreach ($this->db->where('is_active', 1)->where('numeric_value IS NOT NULL', NULL, FALSE)->order_by('sort_order', 'ASC')->get('ref_rentang_penghasilan')->result() as $row) {
            $value = rtrim(rtrim(number_format((float) $row->numeric_value, 2, '.', ''), '0'), '.');
            if ($value === '') $value = '0';
            $options[$value] = (string) $row->name;
        }
        return $options;
    }

    /** Kode jenis berkas KTP yang kewajibannya mengikuti status ayah/ibu/wali. */
    public $kode_ktp = ['ktp_ayah', 'ktp_ibu', 'ktp_wali'];

    /** Pola nama madrasah (dipakai PHP dan JavaScript agar konsisten). */
    public $pola_madrasah = '(^|[^a-z])(mi|min|mts|mtsn|mtss|madrasah|ibtidaiyah|tsanawiyah)([^a-z]|$)';

    /** Kolom yang boleh disimpan per tabel (whitelist). */
    private $tables = [
        'biodata_santri' => [
            'nik', 'nomor_kk', 'jenis_kelamin',
            'agama', 'kewarganegaraan', 'anak_ke', 'jumlah_saudara', 'hobi', 'kebutuhan_khusus',
        ],
        'alamat_santri' => [
            'alamat_jalan', 'rt', 'rw', 'desa_kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos',
        ],
        'data_orang_tua' => [
            'status_ayah', 'nama_ayah', 'nik_ayah', 'tempat_lahir_ayah', 'tanggal_lahir_ayah',
            'pendidikan_ayah', 'pekerjaan_ayah', 'penghasilan_ayah', 'no_wa_ayah',
            'status_ibu', 'nama_ibu', 'nik_ibu', 'tempat_lahir_ibu', 'tanggal_lahir_ibu',
            'pendidikan_ibu', 'pekerjaan_ibu', 'penghasilan_ibu', 'no_wa_ibu',
            'status_wali', 'nama_wali', 'hubungan_wali', 'nik_wali', 'tempat_lahir_wali',
            'tanggal_lahir_wali', 'pendidikan_wali', 'pekerjaan_wali', 'penghasilan_wali', 'no_wa_wali',
        ],
        'data_sekolah_asal' => [
            'nama_sekolah', 'npsn', 'nsm', 'jenjang_sekolah', 'status_sekolah', 'provinsi_sekolah',
            'kabupaten_sekolah', 'kecamatan_sekolah', 'tahun_lulus',
        ],
    ];

    /**
     * Kolom wajib per tabel (dicek saat pendaftaran dikirim).
     * Data orang tua/wali dan berkas dicek terpisah karena bergantung pada status.
     */
    private $wajib = [
        'biodata_santri'    => ['nik', 'nomor_kk', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'agama', 'kewarganegaraan'],
        'alamat_santri'     => ['alamat_jalan', 'provinsi', 'kabupaten_kota', 'kecamatan', 'desa_kelurahan', 'kode_pos'],
        'data_sekolah_asal' => ['nama_sekolah', 'jenjang_sekolah', 'status_sekolah', 'provinsi_sekolah', 'kabupaten_sekolah', 'kecamatan_sekolah', 'tahun_lulus'],
    ];

    private $bagian_tabel = [
        'biodata_santri'    => 'biodata',
        'alamat_santri'     => 'alamat',
        'data_orang_tua'    => 'orang-tua',
        'data_sekolah_asal' => 'sekolah-asal',
    ];

    private $label = [
        'nik' => 'NIK', 'nomor_kk' => 'Nomor KK', 'tempat_lahir' => 'Kabupaten/kota tempat lahir',
        'tanggal_lahir' => 'Tanggal lahir', 'jenis_kelamin' => 'Jenis kelamin', 'agama' => 'Agama',
        'kewarganegaraan' => 'Kewarganegaraan', 'alamat_jalan' => 'Alamat', 'desa_kelurahan' => 'Desa/kelurahan',
        'kecamatan' => 'Kecamatan', 'kabupaten_kota' => 'Kabupaten/kota', 'provinsi' => 'Provinsi', 'kode_pos' => 'Kode pos',
        'nama_sekolah' => 'Nama sekolah', 'npsn' => 'NPSN', 'nsm' => 'NSM', 'jenjang_sekolah' => 'Jenjang sekolah',
        'status_sekolah' => 'Status sekolah', 'provinsi_sekolah' => 'Provinsi sekolah',
        'kabupaten_sekolah' => 'Kabupaten/kota sekolah', 'kecamatan_sekolah' => 'Kecamatan sekolah', 'tahun_lulus' => 'Tahun lulus',
    ];

    /** Daftar pilihan yang dipakai view dan validasi controller. */
    public $opsi = [
        'jenis_kelamin'   => ['L' => 'Laki-laki', 'P' => 'Perempuan'],
        'agama'           => [],
        'kewarganegaraan' => ['Indonesia' => 'Indonesia', 'Asing' => 'Warga Negara Asing'],
        'kebutuhan_khusus' => [
            'Tidak ada' => 'Tidak ada', 'Disabilitas fisik' => 'Disabilitas fisik', 'Disabilitas sensorik' => 'Disabilitas sensorik',
            'Disabilitas intelektual' => 'Disabilitas intelektual', 'Disabilitas mental' => 'Disabilitas mental', 'Lainnya' => 'Lainnya',
        ],
        'penghasilan' => [],
        'status_sekolah'  => ['negeri' => 'Negeri', 'swasta' => 'Swasta', 'lainnya' => 'Lainnya'],
        'status_hidup'    => ['hidup' => 'Hidup', 'wafat' => 'Wafat', 'tidak_diketahui' => 'Tidak diketahui'],
        'status_wali'     => ['sama_ayah' => 'Sama dengan ayah kandung', 'sama_ibu' => 'Sama dengan ibu kandung', 'lainnya' => 'Lainnya'],
    ];

    /* ------------------------------------------------------------------
     * Aturan bisnis
     * ------------------------------------------------------------------ */

    /** Pilihan jenjang sekolah asal mengikuti jenjang yang dipilih saat daftar. */
    public function opsi_jenjang_sekolah($jenjang)
    {
        if ($jenjang === 'MTs') {
            return ['SD/MI' => 'SD/MI'];
        }
        if ($jenjang === 'SMA') {
            return ['SMP/MTs' => 'SMP/MTs'];
        }
        return ['SD/MI' => 'SD/MI', 'SMP/MTs' => 'SMP/MTs'];
    }

    public function is_madrasah($namaSekolah)
    {
        return (bool) preg_match('/' . $this->pola_madrasah . '/i', (string) $namaSekolah);
    }

    /**
     * Turunan aturan dari status ayah/ibu/wali yang tersimpan.
     * - wali wajib bila status ayah dan ibu sudah diisi dan keduanya tidak hidup
     * - wali punya data sendiri bila wajib atau dipilih "lainnya"
     * - KTP wajib mengikuti status masing-masing
     */
    public function aturan_ortu(array $ot)
    {
        $a = isset($ot['status_ayah']) ? (string) $ot['status_ayah'] : '';
        $i = isset($ot['status_ibu']) ? (string) $ot['status_ibu'] : '';
        $w = isset($ot['status_wali']) ? (string) $ot['status_wali'] : '';

        $ayahHidup   = ($a === 'hidup');
        $ibuHidup    = ($i === 'hidup');
        $statusAda   = ($a !== '' && $i !== '');
        $waliWajib   = $statusAda && !$ayahHidup && !$ibuHidup;
        $waliSendiri = $waliWajib || $w === 'lainnya';

        return [
            'ayah_hidup'    => $ayahHidup,
            'ibu_hidup'     => $ibuHidup,
            'status_ada'    => $statusAda,
            'wali_wajib'    => $waliWajib,
            'wali_sendiri'  => $waliSendiri,
            'ktp'           => [
                'ktp_ayah' => $ayahHidup,
                'ktp_ibu'  => $ibuHidup,
                'ktp_wali' => $waliSendiri,
            ],
        ];
    }

    /* ------------------------------------------------------------------
     * Helper internal
     * ------------------------------------------------------------------ */

    /**
     * Jalankan operasi database tanpa menampilkan halaman error CI.
     * Jika gagal, kembalikan FALSE dan catat ke log.
     */
    private function aman(callable $fn)
    {
        $prev = $this->db->db_debug;
        $this->db->db_debug = FALSE;

        try {
            $hasil = $fn();
        } catch (Throwable $e) {
            log_message('error', 'Pendaftaran_model: ' . $e->getMessage());
            $this->db->trans_rollback();
            $hasil = FALSE;
        }

        $this->db->db_debug = $prev;
        return $hasil;
    }

    private function nomor_baru()
    {
        for ($i = 0; $i < 5; $i++) {
            $no = 'PSB-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(4)));
            $ada = $this->db->where('no_pendaftaran', $no)->count_all_results('pendaftaran');
            if ($ada === 0) {
                return $no;
            }
        }
        return 'PSB-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(6)));
    }

    /* ------------------------------------------------------------------
     * Pembacaan data
     * ------------------------------------------------------------------ */

    public function get_calon_by_user($uid)
    {
        return $this->db->get_where('calon_santri', ['user_id' => (int) $uid])->row();
    }

    public function get_periode_aktif()
    {
        $hari = date('Y-m-d');
        return $this->db
            ->where('tampilkan', 1)
            ->where('status', 'dibuka')
            ->where('tanggal_mulai <=', $hari)
            ->where('tanggal_selesai >=', $hari)
            ->order_by('tanggal_mulai', 'DESC')
            ->limit(1)
            ->get('periode_pendaftaran')
            ->row();
    }

    /**
     * Daftar pendaftaran milik calon santri.
     * Kolom dipilih eksplisit agar p.id tidak tertimpa pp.id (periode).
     */
    public function get_pendaftaran($cid)
    {
        return $this->db
            ->select('p.*, pp.nama_periode, pp.tahun_ajaran, pp.gelombang, pp.tanggal_mulai, pp.tanggal_selesai, pp.status AS status_periode')
            ->from('pendaftaran p')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('p.calon_santri_id', (int) $cid)
            ->order_by('p.created_at', 'DESC')
            ->get()
            ->result();
    }

    public function get_detail($id)
    {
        $out = [];
        foreach (array_keys($this->tables) as $tabel) {
            $row = $this->db->get_where($tabel, ['pendaftaran_id' => (int) $id])->row_array();
            $out[$tabel] = $row ? $row : [];
        }
        return $out;
    }

    public function get_jenis_berkas()
    {
        return $this->db
            ->where('aktif', 1)
            ->order_by('urutan', 'ASC')
            ->order_by('nama_berkas', 'ASC')
            ->get('jenis_berkas_pendaftaran')
            ->result();
    }

    /** Berkas milik satu pendaftaran, diindeks berdasarkan jenis_berkas_id. */
    public function get_berkas($id)
    {
        $rows = $this->db
            ->select('b.*, j.kode, j.nama_berkas, j.wajib, j.format_diizinkan, j.ukuran_maks_mb')
            ->from('berkas_pendaftaran b')
            ->join('jenis_berkas_pendaftaran j', 'j.id = b.jenis_berkas_id')
            ->where('b.pendaftaran_id', (int) $id)
            ->get()
            ->result();

        $out = [];
        foreach ($rows as $r) {
            $out[$r->jenis_berkas_id] = $r;
        }
        return $out;
    }

    /** Satu berkas, hanya jika pendaftarannya milik calon santri tersebut. */
    public function get_berkas_milik($bid, $cid)
    {
        return $this->db
            ->select('b.*')
            ->from('berkas_pendaftaran b')
            ->join('pendaftaran p', 'p.id = b.pendaftaran_id')
            ->where('b.id', (int) $bid)
            ->where('p.calon_santri_id', (int) $cid)
            ->get()
            ->row();
    }

    public function is_draft_owned($id, $cid)
    {
        return $this->db->where([
            'id'                 => (int) $id,
            'calon_santri_id'    => (int) $cid,
            'status_pendaftaran' => 'draft',
        ])->count_all_results('pendaftaran') > 0;
    }

    /** Data wajib orang tua/wali yang belum terisi (bergantung pada status). */
    private function kurang_orang_tua(array $ot)
    {
        $kurang = [];
        $ada = function ($k) use ($ot) {
            return isset($ot[$k]) && $ot[$k] !== '' && $ot[$k] !== null;
        };
        $rinci = [
            'nik'            => 'NIK',
            'tanggal_lahir'  => 'Tanggal lahir',
            'pendidikan'     => 'Pendidikan',
            'pekerjaan'      => 'Pekerjaan',
        ];

        foreach (['ayah' => 'ayah kandung', 'ibu' => 'ibu kandung'] as $k => $nama) {
            if (!$ada('status_' . $k)) {
                $kurang[] = 'Status ' . $nama;
            }
            if (!$ada('nama_' . $k)) {
                $kurang[] = 'Nama ' . $nama;
            }
            if (isset($ot['status_' . $k]) && $ot['status_' . $k] === 'hidup') {
                foreach ($rinci as $kolom => $label) {
                    if (!$ada($kolom . '_' . $k)) {
                        $kurang[] = $label . ' ' . $nama;
                    }
                }
            }
        }

        $aturan = $this->aturan_ortu($ot);
        if ($aturan['wali_sendiri']) {
            if (!$ada('nama_wali')) {
                $kurang[] = 'Nama wali';
            }
            if (!$ada('hubungan_wali')) {
                $kurang[] = 'Hubungan dengan wali';
            }
            foreach ($rinci as $kolom => $label) {
                if (!$ada($kolom . '_wali')) {
                    $kurang[] = $label . ' wali';
                }
            }
        }

        return $kurang;
    }

    /**
     * Data wajib yang belum lengkap, dikelompokkan per bagian formulir.
     * Hasil: ['biodata' => [...], 'alamat' => [...], 'orang-tua' => [...], 'sekolah-asal' => [...], 'berkas' => [...]]
     */
    public function kelengkapan($id)
    {
        $detail = $this->get_detail($id);
        $out = ['biodata' => [], 'alamat' => [], 'orang-tua' => [], 'sekolah-asal' => [], 'berkas' => []];

        foreach ($this->wajib as $tabel => $kolom) {
            foreach ($kolom as $c) {
                $nilai = isset($detail[$tabel][$c]) ? $detail[$tabel][$c] : null;
                if ($nilai === null || $nilai === '') {
                    $out[$this->bagian_tabel[$tabel]][] = isset($this->label[$c]) ? $this->label[$c] : ucfirst(str_replace('_', ' ', $c));
                }
            }
        }

        $ot = $detail['data_orang_tua'];
        $out['orang-tua'] = $this->kurang_orang_tua($ot);

        
        // Berkas: KTP mengikuti status orang tua/wali.
        $aturan    = $this->aturan_ortu($ot);
        $terunggah = $this->get_berkas($id);

        foreach ($this->get_jenis_berkas() as $j) {
            $kode = strtolower(trim((string) $j->kode));

            if (in_array($kode, $this->kode_ktp, true)) {
                // Kewajiban KTP ditentukan oleh status orang tua/wali.
                $wajib = !empty($aturan['ktp'][$kode]);
            } else {
                // Berkas non-KTP mengikuti pengaturan panitia.
                $wajib = ((int) $j->wajib === 1);
            }

            if ($wajib && empty($terunggah[$j->id])) {
                $out['berkas'][] = $j->nama_berkas;
            }
        }

        return $out;
    }

    /* ------------------------------------------------------------------
     * Penulisan data
     * ------------------------------------------------------------------ */

    public function buat_draft($cid, $pid, $uid)
    {
        $cid = (int) $cid;
        $pid = (int) $pid;
        $uid = (int) $uid;

        return $this->aman(function () use ($cid, $pid, $uid) {
            $this->db->trans_begin();

            // Lock akun calon agar permintaan paralel tidak membuat dua draft.
            $calon = $this->db->query(
                'SELECT id, tempat_lahir, tanggal_lahir FROM calon_santri WHERE id = ? AND user_id = ? FOR UPDATE',
                [$cid, $uid]
            )->row();

            if (!$calon) {
                $this->db->trans_rollback();
                return false;
            }

            $draftAktif = $this->db
                ->where('calon_santri_id', $cid)
                ->where('status_pendaftaran', 'draft')
                ->order_by('id', 'DESC')
                ->limit(1)
                ->get('pendaftaran')
                ->row();

            if ($draftAktif) {
                $this->db->trans_commit();
                return ['id' => (int) $draftAktif->id, 'existing' => true];
            }

            $lama = $this->db->get_where('pendaftaran', [
                'calon_santri_id' => $cid,
                'periode_id' => $pid,
            ])->row();

            if ($lama) {
                $this->db->trans_commit();
                return ['id' => (int) $lama->id, 'existing' => true];
            }

            $this->db->insert('pendaftaran', [
                'calon_santri_id'    => $cid,
                'periode_id'         => $pid,
                'no_pendaftaran'     => $this->nomor_baru(),
                'status_pendaftaran' => 'draft',
                'hasil_administrasi' => 'menunggu',
                'hasil_tes'          => 'belum_dijadwalkan',
                'status_akhir'       => 'proses',
                'dibuat_oleh'        => $uid,
            ]);
            $id = (int) $this->db->insert_id();

            // Salin identitas lahir dari akun ke draft; santri tidak dapat mengubahnya.
            $biodataIdentity = $this->db->insert('biodata_santri', [
                'pendaftaran_id' => $id,
                'tempat_lahir' => $calon->tempat_lahir,
                'tanggal_lahir' => $calon->tanggal_lahir,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            $ok = $id > 0 && $biodataIdentity && $this->db->insert('riwayat_status', [
                'pendaftaran_id' => $id,
                'status_lama'    => null,
                'status_baru'    => 'draft',
                'tahap'          => 'pendaftaran',
                'catatan'        => 'Draft pendaftaran dibuat.',
                'diubah_oleh'    => $uid,
            ]);

            if (!$ok || $this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return FALSE;
            }

            if (!$this->db->trans_commit()) {
                $this->db->trans_rollback();
                return false;
            }
            return ['id' => $id, 'existing' => false];
        });
    }

    public function simpan_detail($id, $tabel, array $input)
    {
        if (!isset($this->tables[$tabel])) {
            return false;
        }

        $id = (int) $id;
        $data = [];
        foreach ($this->tables[$tabel] as $kolom) {
            if (array_key_exists($kolom, $input)) {
                $nilai = is_string($input[$kolom]) ? trim($input[$kolom]) : $input[$kolom];
                $data[$kolom] = ($nilai === '') ? null : $nilai;
            }
        }

        if (!$data) {
            return true; // tidak ada kolom yang perlu diubah
        }

        return $this->aman(function () use ($id, $tabel, $data) {
            $ada = $this->db
                ->where('pendaftaran_id', $id)
                ->count_all_results($tabel) > 0;

            if ($ada) {
                $ok = $this->db
                    ->where('pendaftaran_id', $id)
                    ->update($tabel, $data);
            } else {
                $data['pendaftaran_id'] = $id;
                $ok = $this->db->insert($tabel, $data);
            }

            if ($ok === false) {
                $error = $this->db->error();

                log_message(
                    'error',
                    '[SIMPAN DETAIL] Tabel: ' . $tabel .
                    ' | ID pendaftaran: ' . $id .
                    ' | Kode error: ' . ($error['code'] ?? '') .
                    ' | Pesan: ' . ($error['message'] ?? '')
                );
            }

            return $ok;
        });
    }

    /**
     * Simpan (insert/replace) satu berkas.
     * Mengembalikan ['ok' => bool, 'old_path' => path file lama atau null].
     */
    public function simpan_berkas($pid, $jid, array $row)
    {
        $pid = (int) $pid;
        $jid = (int) $jid;

        $lama = $this->db->get_where('berkas_pendaftaran', ['pendaftaran_id' => $pid, 'jenis_berkas_id' => $jid])->row();

        $ok = $this->aman(function () use ($lama, $row) {
            if ($lama) {
                return $this->db->where('id', $lama->id)->update('berkas_pendaftaran', $row);
            }
            return $this->db->insert('berkas_pendaftaran', $row);
        });

        return $ok
            ? ['ok' => true, 'old_path' => $lama ? $lama->path_file : null]
            : ['ok' => false, 'old_path' => null];
    }

    /** Hapus catatan berkas, kembalikan path file yang harus dihapus (atau null). */
    public function hapus_berkas($pid, $bid)
    {
        $b = $this->db->get_where('berkas_pendaftaran', ['id' => (int) $bid, 'pendaftaran_id' => (int) $pid])->row();
        if (!$b) {
            return null;
        }

        $ok = $this->aman(function () use ($b) {
            return $this->db->delete('berkas_pendaftaran', ['id' => $b->id]);
        });

        return $ok ? $b->path_file : null;
    }


    public function kirim($id, $cid, $uid)
    {
        $id  = (int) $id;
        $cid = (int) $cid;
        $uid = (int) $uid;

        if (!$this->is_draft_owned($id, $cid)) {
            return [
                'ok'      => false,
                'message' => 'Pendaftaran tidak ditemukan atau sudah dikirim.'
            ];
        }
        
        $kurang = [];

        foreach ($this->kelengkapan($id) as $item) {
            $kurang = array_merge($kurang, $item);
        }

        if ($kurang) {
            return [
                'ok'      => false,
                'message' => 'Lengkapi data wajib: ' . implode(', ', $kurang) . '.'
            ];
        }

        /*
        * Ambil identitas pendaftaran dan pemilik akun.
        * user_id notifikasi harus berasal dari calon santri
        * pemilik pendaftaran, bukan dari parameter pemanggil saja.
        */
        $info = $this->db
            ->select('
                p.id AS pendaftaran_id,
                p.calon_santri_id,
                p.no_pendaftaran,
                p.periode_id,
                p.status_pendaftaran,
                cs.user_id,
                cs.nama_lengkap,
                cs.nisn,
                cs.jenjang,
                pp.tahun_ajaran,
                pp.gelombang,
                pp.status AS status_periode,
                pp.tampilkan,
                pp.tanggal_mulai AS periode_mulai,
                pp.tanggal_selesai AS periode_selesai
            ')
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('p.id', $id)
            ->where('p.calon_santri_id', $cid)
            ->where('p.status_pendaftaran', 'draft')
            ->limit(1)
            ->get()
            ->row_array();

        if (!$info || empty($info['user_id'])) {
            return [
                'ok'      => false,
                'message' => 'Data pendaftaran tidak ditemukan. Silakan muat ulang halaman.'
            ];
        }

        $today = date('Y-m-d');
        if (
            $info['status_periode'] !== 'dibuka' ||
            (int) $info['tampilkan'] !== 1 ||
            $today < $info['periode_mulai'] ||
            $today > $info['periode_selesai']
        ) {
            return [
                'ok' => false,
                'message' => 'Periode pendaftaran sudah ditutup atau tidak lagi aktif. Formulir draft ini tidak dapat dikirim.'
            ];
        }

        $judulNotif = psb_judul_kirim();
        $isiNotif   = psb_isi_kirim(
            $info['tahun_ajaran'],
            $info['gelombang']
        );

        /*
        * Proses pengiriman pendaftaran, riwayat status,
        * dan notifikasi berada dalam satu transaksi.
        */
        $ok = $this->aman(function () use (
            $id,
            $cid,
            $uid,
            $info,
            $judulNotif,
            $isiNotif
        ) {
            $this->db->trans_begin();

            $periodLocked = $this->db->query(
                'SELECT status, tampilkan, tanggal_mulai, tanggal_selesai
                 FROM periode_pendaftaran WHERE id = ? FOR UPDATE',
                [(int) $info['periode_id']]
            )->row_array();
            $hariIni = date('Y-m-d');
            if (
                !$periodLocked || $periodLocked['status'] !== 'dibuka' ||
                (int) $periodLocked['tampilkan'] !== 1 ||
                $hariIni < $periodLocked['tanggal_mulai'] ||
                $hariIni > $periodLocked['tanggal_selesai']
            ) {
                $this->db->trans_rollback();
                return false;
            }

            // Ubah status hanya jika masih draft dan pemiliknya sesuai.
            $this->db
                ->where([
                    'id'                 => $id,
                    'calon_santri_id'    => $cid,
                    'status_pendaftaran' => 'draft',
                ])
                ->update('pendaftaran', [
                    'status_pendaftaran' => 'terkirim',
                    'tanggal_kirim'      => date('Y-m-d H:i:s'),
                    'diperbarui_oleh'    => $uid,
                ]);

            $berubah = $this->db->affected_rows() === 1;

            if (!$berubah || $this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            }

            // Catat riwayat perubahan status.
            $riwayatBerhasil = $this->db->insert('riwayat_status', [
                'pendaftaran_id' => $id,
                'status_lama'    => 'draft',
                'status_baru'    => 'terkirim',
                'tahap'          => 'pendaftaran',
                'catatan'        => 'Pendaftaran dikirim calon santri.',
                'diubah_oleh'    => $uid,
            ]);

            if (!$riwayatBerhasil || $this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            }

            $notifikasiBerhasil = psb_notif_pendaftaran_terkirim([
                'user_id'      => (int) $info['user_id'],
                'nama_lengkap' => $info['nama_lengkap'],
                'no_pendaftaran' => $info['no_pendaftaran'],
                'jenjang'      => $info['jenjang'],
                'tahun_ajaran' => $info['tahun_ajaran'],
                'gelombang'    => $info['gelombang'],
            ]);

            if (!$notifikasiBerhasil || $this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            }

            // Pastikan seluruh query berhasil sebelum commit.
            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                return false;
            }

            if (!$this->db->trans_commit()) {
                $this->db->trans_rollback();
                return false;
            }

            return true;
        });

        return $ok
            ? [
                'ok'      => true,
                'message' => 'Pendaftaran berhasil dikirim.'
            ]
            : [
                'ok'      => false,
                'message' => 'Gagal mengirim pendaftaran. Silakan coba lagi.'
            ];
    }

    /** Data untuk email konfirmasi (hanya milik calon santri yang bersangkutan). */
    public function get_info_kirim($id, $cid)
    {
        return $this->db
            ->select('cs.nama_lengkap, u.email, p.no_pendaftaran, pp.tahun_ajaran, pp.gelombang')
            ->from('pendaftaran p')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id')
            ->join('users u', 'u.id = cs.user_id')
            ->where('p.id', (int) $id)
            ->where('p.calon_santri_id', (int) $cid)
            ->get()
            ->row_array();
    }

    /**
     * Memeriksa apakah ada berkas yang ditolak
     * pada satu pendaftaran.
     */
    public function has_rejected_docs($pendaftaran_id)
    {
        $pendaftaran_id = (int) $pendaftaran_id;

        if ($pendaftaran_id <= 0) {
            return false;
        }

        return $this->db
            ->where('pendaftaran_id', $pendaftaran_id)
            ->where('status_verifikasi', 'ditolak')
            ->count_all_results('berkas_pendaftaran') > 0;
    }

    
    /**
     * Memastikan pendaftaran milik santri yang sedang login
     * masih boleh diedit.
     *
     * Pengeditan diizinkan untuk:
     * - Pendaftaran berstatus draft; atau
     * - Pendaftaran yang sudah dikirim dan dikembalikan
     *   karena ada berkas yang ditolak.
     *
     * Seleksi administrasi harus tetap menunggu.
     */
    public function is_editable_owned($pendaftaran_id, $user_id)
    {
        $pendaftaran_id = (int) $pendaftaran_id;
        $user_id = (int) $user_id;

        if ($pendaftaran_id <= 0 || $user_id <= 0) {
            return false;
        }

        $row = $this->db
            ->select('
                p.id,
                p.status_pendaftaran,
                p.hasil_administrasi
            ')
            ->from('pendaftaran p')
            ->join(
                'calon_santri cs',
                'cs.id = p.calon_santri_id'
            )
            ->where('p.id', $pendaftaran_id)
            ->where('cs.user_id', $user_id)
            ->limit(1)
            ->get()
            ->row();

        if (!$row) {
            return false;
        }

        // Pendaftaran draft boleh diedit.
        if ($row->status_pendaftaran === 'draft') {
            return true;
        }

        // Setelah dikirim, hanya boleh diedit jika berkas ditolak
        // dan seleksi administrasi belum diputuskan.
        if (
            $row->status_pendaftaran === 'diverifikasi' &&
            $row->hasil_administrasi === 'menunggu' &&
            $this->has_rejected_docs($pendaftaran_id)
        ) {
            return true;
        }

        return false;
    }

    /**
     * Mengambil satu data pendaftaran berdasarkan ID dan pemiliknya.
     * Mencegah santri mengakses pendaftaran milik akun lain.
     */
    public function get_pendaftaran_milik($pendaftaran_id, $calon_santri_id)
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
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id')
            ->where('p.id', (int) $pendaftaran_id)
            ->where('p.calon_santri_id', (int) $calon_santri_id)
            ->limit(1)
            ->get()
            ->row();
    }

    /**
     * Memeriksa apakah pendaftaran boleh dicetak menjadi PDF.
     *
     * Status yang tidak boleh dicetak:
     * - status_pendaftaran: draft, terkirim, dibatalkan
     * - hasil_administrasi: tidak_lolos
     * - hasil_tes: tidak_lolos
     * - status_akhir: tidak_diterima, dibatalkan
     */
    public function is_boleh_cetak($pendaftaran)
    {
        if (!$pendaftaran) {
            return false;
        }

        $status_pendaftaran_dilarang = [
            'draft',
            'terkirim',
            'dibatalkan',
        ];

        $status_akhir_dilarang = [
            'tidak_diterima',
            'dibatalkan',
        ];

        if (in_array($pendaftaran->status_pendaftaran, $status_pendaftaran_dilarang, true)) {
            return false;
        }

        if ($pendaftaran->hasil_administrasi === 'tidak_lolos') {
            return false;
        }

        if ($pendaftaran->hasil_tes === 'tidak_lolos') {
            return false;
        }

        if (in_array($pendaftaran->status_akhir, $status_akhir_dilarang, true)) {
            return false;
        }

        return true;
    }
}

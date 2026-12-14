<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_DB_query_builder $db
 * @property CI_Session          $session
 * @property CI_Upload           $upload
 * @property CI_Input            $input
 * @property CI_Output           $output
 * @property CI_Security         $security
 * @property Pendaftaran_model   $pm
 */
class Pendaftaran extends MY_Controller
{
    private $uid;
    private $calon;

    /** URL bagian formulir => tabel tujuan. */
    private $bagian_map = [
        'biodata'      => 'biodata_santri',
        'alamat'       => 'alamat_santri',
        'orang-tua'    => 'data_orang_tua',
        'sekolah-asal' => 'data_sekolah_asal',
    ];

    public function __construct()
    {
        parent::__construct();

        $this->load->database();
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'form', 'security', 'wilayah']);
        $this->load->model('santri/Pendaftaran_model', 'pm');

        $this->uid = (int) $this->session->userdata('user_id');
        if (!$this->uid || $this->session->userdata('role') !== 'calon_santri') {
            redirect('login');
        }

        $user = $this->db->get_where('users', ['id' => $this->uid])->row();
        if (!$user || $user->status_akun !== 'aktif') {
            $this->session->sess_destroy();
            redirect('login');
        }

        $this->calon = $this->pm->get_calon_by_user($this->uid);
        if (!$this->calon) {
            show_error('Profil calon santri tidak ditemukan.', 404);
        }
    }

    /* ==================================================================
     * Halaman utama
     * ================================================================== */

    public function index()
    {
        $periode = $this->pm->get_periode_aktif();
        $list    = $this->pm->get_pendaftaran($this->calon->id);

        // Prioritaskan pendaftaran pada periode aktif, jika tidak ada pakai yang terbaru.
        $p = null;
        if ($periode) {
            foreach ($list as $r) {
                if ((int) $r->periode_id === (int) $periode->id) {
                    $p = $r;
                    break;
                }
            }
        }
        if (!$p && !empty($list)) {
            $p = $list[0];
        }

        $detail = $p ? $this->pm->get_detail($p->id) : [];

        $data = [
            'judul_halaman'               => 'Pendaftaran Santri Baru',
            'calon'               => $this->calon,
            'periode_aktif'       => $periode,
            'pendaftaran'         => $p,
            'riwayat_pendaftaran' => $list,
            'detail'              => $detail,
            'kelengkapan'         => $p ? $this->pm->kelengkapan($p->id) : [],
            'jenis_berkas'        => $this->pm->get_jenis_berkas(),
            'berkas'              => $p ? $this->pm->get_berkas($p->id) : [],
            'readonly'            => $p && $p->status_pendaftaran !== 'draft' && !($p->status_pendaftaran === 'diverifikasi' && ($p->hasil_administrasi ?? '') === 'menunggu' && $this->pm->has_rejected_docs($p->id)),
            'opsi'                => $this->pm->opsi,
            'opsi_jenjang_sekolah' => $this->pm->opsi_jenjang_sekolah($this->calon->jenjang),
            'pola_madrasah'       => $this->pm->pola_madrasah,
            'aturan_ortu'         => $this->pm->aturan_ortu(isset($detail['data_orang_tua']) ? $detail['data_orang_tua'] : []),
            'old_input'           => $this->session->flashdata('old_input') ?: [],
            'flash_success'       => $this->session->flashdata('success'),
            'flash_error'         => $this->session->flashdata('error'),
            'csrf_name'           => $this->security->get_csrf_token_name(),
            'csrf_hash'           => $this->security->get_csrf_hash(),
        ];

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/pendaftaran/index', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }

    /* ==================================================================
     * Proses formulir
     * ================================================================== */

    public function mulai()
    {
        $this->wajib_post();

        $periode = $this->pm->get_periode_aktif();
        if (!$periode) {
            $this->session->set_flashdata('error', 'Belum ada periode pendaftaran yang dibuka.');
            $this->kembali();
        }

        $hasil = $this->pm->buat_draft($this->calon->id, $periode->id, $this->uid);
        if ($hasil) {
            $this->session->set_flashdata('success', $hasil['existing'] ? 'Pendaftaran periode ini sudah tersedia.' : 'Draft pendaftaran berhasil dibuat.');
        } else {
            $this->session->set_flashdata('error', 'Draft pendaftaran gagal dibuat. Silakan coba lagi.');
        }
        $this->kembali();
    }

    public function simpan($bagian = '')
    {
        $this->wajib_post();

        if (!isset($this->bagian_map[$bagian])) {
            show_404();
        }

        $id = (int) $this->input->post('pendaftaran_id');
        if (
            !$this->pm->is_editable_owned(
                $id,
                (int) $this->session->userdata('user_id')
            )
        ) {
            show_error('Pendaftaran tidak dapat diubah.', 403);
        }

        $data = $this->input->post(NULL, FALSE) ?: [];
        unset($data['pendaftaran_id'], $data[$this->security->get_csrf_token_name()]);
        $data = $this->bersihkan($data);

        $galat = [];

        // Data orang tua/wali: bersihkan isian yang tidak berlaku dan salin data wali bila "sama dengan".
        if ($bagian === 'orang-tua') {
            $data = $this->olah_orang_tua($data, $galat);
        }

        // NSM tidak ikut terkirim bila bukan madrasah (input dinonaktifkan di browser).
        if ($bagian === 'sekolah-asal' && !isset($data['nsm'])) {
            $data['nsm'] = '';
        }

        $galat = array_merge($galat, $this->validasi($bagian, $data));
        if ($galat) {
            $this->session->set_flashdata('old_input', $data);
            $this->session->set_flashdata('error', "Periksa kembali isian berikut:\n- " . implode("\n- ", $galat));
            $this->kembali($bagian);
        }

        if (isset($data['tahun_lulus']) && $data['tahun_lulus'] !== '') {
            $data['tahun_lulus'] = (int) $data['tahun_lulus'];
        }

        $ok = $this->pm->simpan_detail($id, $this->bagian_map[$bagian], $data);
        if ($ok) {
            $this->session->set_flashdata('success', 'Data berhasil disimpan.');
        } else {
            $this->session->set_flashdata('old_input', $data);
            $this->session->set_flashdata('error', 'Data gagal disimpan. Silakan coba lagi.');
        }
        $this->kembali($bagian);
    }

    
    public function kirim()
    {
        $this->wajib_post();

        $id = (int) $this->input->post('pendaftaran_id');

        if ($id <= 0) {
            $this->session->set_flashdata(
                'error',
                'Data pendaftaran tidak valid.'
            );
            $this->kembali('kirim');
            return;
        }

        if ($this->input->post('konfirmasi') !== '1') {
            $this->session->set_flashdata(
                'error',
                'Centang pernyataan sebelum mengirim.'
            );
            $this->kembali('kirim');
            return;
        }

        $hasil = $this->pm->kirim(
            $id,
            (int) $this->calon->id,
            (int) $this->uid
        );

        if (!is_array($hasil) || empty($hasil['ok'])) {
            $this->session->set_flashdata(
                'error',
                $hasil['message'] ?? 'Pendaftaran gagal dikirim. Silakan coba kembali.'
            );
            $this->kembali('kirim');
            return;
        }

        if ($hasil['ok']) {
            $this->load->helper('psb_email');

            $email = psb_proses_antrean_email(10);

            $this->session->set_flashdata(
                'success',
                'Pendaftaran berhasil dikirim. Konfirmasi tersedia di notifikasi akun.' .
                ($email['terkirim'] > 0
                    ? ' Email konfirmasi juga telah dikirim.'
                    : ' Email akan dicoba kembali apabila pengiriman mengalami kendala.')
            );

            $this->kembali();
        }
    }

    /** Email dikirim setelah data tersimpan; kegagalan email tidak membatalkan pendaftaran. */
    private function kirim_email_konfirmasi($pendaftaranId)
    {
        $info = $this->pm->get_info_kirim($pendaftaranId, $this->calon->id);
        if (!$info) {
            return false;
        }
        $this->load->library('email_psb');
        return $this->email_psb->kirim_pendaftaran($info);
    }

    /* ==================================================================
     * Berkas
     * ================================================================== */

    public function unggah_berkas()
    {
        $this->wajib_post();

        $id  = (int) $this->input->post('pendaftaran_id');
        $jid = (int) $this->input->post('jenis_berkas_id');

        if (
            !$this->pm->is_editable_owned(
                $id,
                (int) $this->session->userdata('user_id')
            )
        ) {
            show_error('Akses ditolak.', 403);
        }

        $jenis = $this->db->get_where('jenis_berkas_pendaftaran', ['id' => $jid, 'aktif' => 1])->row();
        if (!$jenis || empty($_FILES['berkas']['name'])) {
            $this->session->set_flashdata('error', 'Pilih file yang akan diunggah.');
            $this->kembali('berkas');
        }

        // KTP ayah/ibu/wali hanya bisa diunggah jika berlaku menurut status di data orang tua/wali.
        if (in_array(strtolower((string) $jenis->kode), $this->pm->kode_ktp, true)) {
            $detail = $this->pm->get_detail($id);
            $aturan = $this->pm->aturan_ortu($detail['data_orang_tua']);
            if (empty($aturan['ktp'][strtolower((string) $jenis->kode)])) {
                $this->session->set_flashdata('error', $jenis->nama_berkas . ' tidak diperlukan berdasarkan status orang tua/wali. Simpan data orang tua/wali terlebih dahulu.');
                $this->kembali('berkas');
            }
        }

        $path = FCPATH . 'uploads/psb/berkas/';
        if (!$this->siapkan_folder($path)) {
            $this->session->set_flashdata('error', 'Folder unggahan tidak dapat dibuat atau tidak dapat ditulis. Hubungi panitia.');
            $this->kembali('berkas');
        }

        $format = $jenis->format_diizinkan ?: 'pdf,jpg,jpeg,png';
        $tipe   = [];
        foreach (explode(',', strtolower($format)) as $f) {
            $f = preg_replace('/[^a-z0-9]/', '', $f);
            if ($f !== '') {
                $tipe[] = $f;
            }
        }
        if (!$tipe) {
            $tipe = ['pdf', 'jpg', 'jpeg', 'png'];
        }

        $this->upload->initialize([
            'upload_path'   => $path,
            'allowed_types' => implode('|', $tipe),
            'max_size'      => max(1, (int) $jenis->ukuran_maks_mb) * 1024,
            'encrypt_name'  => TRUE,
            'detect_mime'   => TRUE,
        ], TRUE);

        if (!$this->upload->do_upload('berkas')) {
            $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', '')));
            $this->kembali('berkas');
        }

        $f = $this->upload->data();
        $row = [
            'pendaftaran_id'     => $id,
            'jenis_berkas_id'    => $jid,
            'nama_file_asli'     => $f['client_name'],
            'nama_file_simpan'   => $f['file_name'],
            'path_file'          => 'uploads/psb/berkas/' . $f['file_name'],
            'mime_type'          => $f['file_type'],
            'ukuran_byte'        => (int) round($f['file_size'] * 1024),
            'status_verifikasi'  => 'menunggu',
            'catatan_verifikasi' => null,
            'diverifikasi_oleh'  => null,
            'diverifikasi_pada'  => null,
        ];

        $hasil = $this->pm->simpan_berkas($id, $jid, $row);
        if (!$hasil['ok']) {
            @unlink($path . $f['file_name']); // jangan tinggalkan file yatim
            $this->session->set_flashdata('error', 'Berkas gagal disimpan. Silakan coba lagi.');
            $this->kembali('berkas');
        }

        $this->hapus_file($hasil['old_path']);
        $this->session->set_flashdata('success', 'Berkas berhasil diunggah.');
        $this->kembali('berkas');
    }

    public function hapus_berkas($bid = 0)
    {
        $this->wajib_post();

        $id = (int) $this->input->post('pendaftaran_id');
        if (!$this->pm->is_editable_owned($id, (int) $this->session->userdata('user_id'))) {
            show_error('Akses ditolak.', 403);
        }

        $lama = $this->pm->hapus_berkas($id, (int) $bid);
        if ($lama !== null) {
            $this->hapus_file($lama);
            $this->session->set_flashdata('success', 'Berkas dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Berkas tidak ditemukan.');
        }
        $this->kembali('berkas');
    }

    /** Tampilkan berkas milik sendiri (folder unggahan tidak diakses langsung). */
    
    public function berkas($bid = 0)
    {
        // 1. Ambil berkas milik calon santri yang sedang login.
        $b = $this->pm->get_berkas_milik(
            (int) $bid,
            $this->calon->id
        );

        if (!$b) {
            show_404();
            return;
        }

        // 2. Validasi direktori penyimpanan.
        $dasar = realpath(FCPATH . 'uploads/psb/berkas');

        if ($dasar === false) {
            show_404();
            return;
        }

        $pathTersimpan = str_replace('\\', '/', (string) $b->path_file);

        if (
            $pathTersimpan === '' ||
            strpos($pathTersimpan, '/') === 0 ||
            preg_match('/^[a-zA-Z]:/', $pathTersimpan) ||
            preg_match('#(^|/)\.\.?(/|$)#', $pathTersimpan)
        ) {
            show_404();
            return;
        }

        $file = realpath(FCPATH . $pathTersimpan);

        // 3. Pastikan file berada di dalam direktori berkas PSB.
        $prefix = rtrim($dasar, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;

        if (
            $file === false ||
            strpos($file, $prefix) !== 0 ||
            !is_file($file) ||
            !is_readable($file)
        ) {
            show_404();
            return;
        }

        // 4. Deteksi MIME berdasarkan isi file sebenarnya.
        if (!function_exists('finfo_open')) {
            show_error('Ekstensi PHP Fileinfo belum tersedia.', 500);
            return;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);

        if ($finfo === false) {
            show_error('Tidak dapat mendeteksi format berkas.', 500);
            return;
        }

        $mime = finfo_file($finfo, $file);
        finfo_close($finfo);

        $mimeDiizinkan = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/webp',
        ];

        if (!in_array($mime, $mimeDiizinkan, true)) {
            show_error('Format berkas tidak didukung.', 415);
            return;
        }

        // 5. Amankan nama file untuk HTTP header.
        $nama = basename(
            str_replace('\\', '/', (string) $b->nama_file_asli)
        );

        $nama = preg_replace('/[^a-zA-Z0-9._ -]/', '_', $nama);
        $nama = str_replace(['"', "\r", "\n"], '_', $nama);

        if ($nama === '' || $nama === '.' || $nama === '..') {
            $nama = 'dokumen';
        }

        // 6. Kirim file secara inline.
        if (ob_get_level() > 0) {
            ob_end_clean();
        }

        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . $nama . '"');
        header('Content-Length: ' . filesize($file));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');

        readfile($file);
        exit;
    }

    /* ==================================================================
     * Endpoint wilayah lokal untuk dropdown alamat santri.
     * ================================================================== */

    public function wilayah_api()
    {
        $path = trim((string) $this->input->get('path', FALSE), '/');
        if (!preg_match('~^(provinces|regencies|districts|villages)(?:/([0-9]+(?:\.[0-9]+)*))?\.json$~', $path, $matches)) {
            return $this->json_galat(400, 'Path wilayah tidak valid.');
        }

        $levelByKind = ['provinces' => 1, 'regencies' => 2, 'districts' => 3, 'villages' => 4];
        $kind = $matches[1];
        $level = $levelByKind[$kind];
        $parent = null;

        if ($level === 1) {
            // Tidak ada lookup induk untuk level provinsi.
        } else {
            $parentCode = $matches[2] ?? '';
            if ($parentCode === '') {
                return $this->json_galat(400, 'Kode wilayah induk wajib diisi.');
            }
            $parent = $this->db->select('id')->where('code', $parentCode)->where('level', $level - 1)->where('is_active', 1)->limit(1)->get('ref_wilayah')->row_array();
            if (!$parent) {
                return $this->json_ok('{"data":[]}');
            }
        }

        // Bangun query daftar setelah lookup induk selesai. CI3 memakai satu
        // state Query Builder per koneksi; menyiapkannya lebih awal membuat
        // SELECT/FROM-nya terbawa ke query lookup induk.
        $query = $this->db->select('child.code, child.name')->from('ref_wilayah child');
        if ($level === 1) {
            $query->where('child.level', 1)->where('child.is_active', 1);
        } else {
            $query->where('child.parent_id', $parent['id'])->where('child.level', $level)->where('child.is_active', 1);
        }

        $rows = $query->order_by('child.name', 'ASC')->get()->result_array();
        return $this->json_ok(json_encode(['data' => $rows], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function wajib_post()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }
    }

    /** Redirect ke halaman pendaftaran (opsional dengan anchor). */
    private function kembali($anchor = '')
    {
        redirect(site_url('santri/pendaftaran') . ($anchor !== '' ? '#' . $anchor : ''));
    }

    private function json_ok($body)
    {
        return $this->output
            ->set_status_header(200)
            ->set_content_type('application/json', 'utf-8')
            ->set_header('Cache-Control: private, max-age=86400')
            ->set_output($body);
    }

    private function json_galat($kode, $pesan)
    {
        return $this->output
            ->set_status_header($kode)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode(['error' => $pesan]));
    }

    private function siapkan_folder($path)
    {
        if (!is_dir($path) && !@mkdir($path, 0755, true)) {
            return false;
        }
        // Blokir akses langsung (Apache). Berkas dilayani lewat method berkas().
        if (!is_file($path . '.htaccess')) {
            @file_put_contents($path . '.htaccess', "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n");
        }
        if (!is_file($path . 'index.html')) {
            @file_put_contents($path . 'index.html', '<!DOCTYPE html><title>403</title>');
        }
        return is_writable($path);
    }

    private function hapus_file($relatif)
    {
        if (!$relatif) {
            return;
        }
        $dasar = realpath(FCPATH . 'uploads/psb/berkas');
        $file  = realpath(FCPATH . $relatif);
        if ($dasar && $file && strpos($file, $dasar) === 0 && is_file($file)) {
            @unlink($file);
        }
    }

    /** Rapikan input: trim, rapatkan spasi, normalkan angka dan nomor WhatsApp. */
    private function bersihkan(array $data)
    {
        $angka = ['nik', 'nomor_kk', 'npsn', 'nsm', 'kode_pos', 'rt', 'rw'];
        $out   = [];

        foreach ($data as $k => $v) {
            if (!is_scalar($v)) {
                continue;
            }
            $v = trim((string) $v);
            $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $v);
            $v = preg_replace('/[ \t]+/', ' ', $v);

            if (in_array($k, $angka, true) || strpos($k, 'nik_') === 0) {
                $v = preg_replace('/\s+/', '', $v);
            } elseif (strpos($k, 'no_wa_') === 0) {
                $v = preg_replace('/[\s\-\.\(\)]/', '', $v);
                $v = preg_replace('/^\+?62/', '0', $v);
            }

            $batas = ($k === 'alamat_jalan') ? 500 : 255;
            $out[$k] = mb_substr($v, 0, $batas);
        }

        return $out;
    }

    /**
     * Terapkan aturan status ayah/ibu/wali sebelum validasi dan penyimpanan:
     * - ayah/ibu selain "hidup": hanya nama dan status yang disimpan, isian lain dikosongkan
     * - wali "sama dengan ayah/ibu": data wali disalin dari data ayah/ibu
     * - wali wajib (ayah dan ibu tidak hidup): status wali otomatis "lainnya"
     * - tanpa wali: seluruh isian wali dikosongkan
     */
    private function olah_orang_tua(array $d, array &$galat)
    {
        $rinci    = ['nik', 'tempat_lahir', 'tanggal_lahir', 'pendidikan', 'pekerjaan', 'penghasilan', 'no_wa'];
        $statusOk = array_keys($this->pm->opsi['status_hidup']);
        $hidup    = ['ayah' => false, 'ibu' => false];

        foreach (['ayah' => 'ayah kandung', 'ibu' => 'ibu kandung'] as $k => $nama) {
            $s = isset($d['status_' . $k]) ? $d['status_' . $k] : '';
            if ($s !== '' && !in_array($s, $statusOk, true)) {
                $galat[] = 'Status ' . $nama . ' tidak valid';
                $s = '';
            }
            $d['status_' . $k] = $s;
            $hidup[$k] = ($s === 'hidup');

            if (!$hidup[$k]) {
                foreach ($rinci as $f) {
                    $d[$f . '_' . $k] = '';
                }
            }
        }

        $sw = isset($d['status_wali']) ? $d['status_wali'] : '';
        if (!in_array($sw, ['', 'sama_ayah', 'sama_ibu', 'lainnya'], true)) {
            $galat[] = 'Status wali tidak valid';
            $sw = '';
        }
        if ($sw === 'sama_ayah' && !$hidup['ayah']) {
            $galat[] = 'Wali "sama dengan ayah kandung" hanya bisa dipilih jika ayah kandung berstatus hidup';
            $sw = '';
        }
        if ($sw === 'sama_ibu' && !$hidup['ibu']) {
            $galat[] = 'Wali "sama dengan ibu kandung" hanya bisa dipilih jika ibu kandung berstatus hidup';
            $sw = '';
        }

        $statusAda = ($d['status_ayah'] !== '' && $d['status_ibu'] !== '');
        if ($statusAda && !$hidup['ayah'] && !$hidup['ibu'] && $sw === '') {
            $sw = 'lainnya';
        }
        $d['status_wali'] = $sw;

        $rinciWali = array_merge(['nama'], $rinci);
        if ($sw === 'sama_ayah' || $sw === 'sama_ibu') {
            $sumber = ($sw === 'sama_ayah') ? 'ayah' : 'ibu';
            foreach ($rinciWali as $f) {
                $d[$f . '_wali'] = isset($d[$f . '_' . $sumber]) ? $d[$f . '_' . $sumber] : '';
            }
            $d['hubungan_wali'] = $sumber === 'ayah' ? 'Ayah kandung' : 'Ibu kandung';
        } elseif ($sw === '') {
            foreach ($rinciWali as $f) {
                $d[$f . '_wali'] = '';
            }
            $d['hubungan_wali'] = '';
        }

        return $d;
    }

    /** Validasi format (isian kosong diabaikan; kelengkapan dicek saat kirim). */
    private function validasi($bagian, array $d)
    {
        $e   = [];
        $opsi = $this->pm->opsi;

        $isi = function ($f) use ($d) {
            return isset($d[$f]) && $d[$f] !== '';
        };
        $format = function ($f, $label, $regex) use (&$e, $d, $isi) {
            if ($isi($f) && !preg_match($regex, $d[$f])) {
                $e[] = $label;
            }
        };
        $pilihan = function ($f, $label, array $daftar) use (&$e, $d, $isi) {
            if ($isi($f) && !array_key_exists($d[$f], $daftar)) {
                $e[] = $label . ' tidak valid';
            }
        };
        $tanggal = function ($f, $label) use (&$e, $d, $isi) {
            if (!$isi($f)) {
                return;
            }
            $dt = DateTime::createFromFormat('Y-m-d', $d[$f]);
            $ok = $dt && $dt->format('Y-m-d') === $d[$f] && $d[$f] <= date('Y-m-d') && $d[$f] >= '1900-01-01';
            if (!$ok) {
                $e[] = $label . ' tidak valid';
            }
        };

        switch ($bagian) {
            case 'biodata':
                $format('nik', 'NIK harus 16 digit angka', '/^[0-9]{16}$/');
                $format('nomor_kk', 'Nomor KK harus 16 digit angka', '/^[0-9]{16}$/');
                $tanggal('tanggal_lahir', 'Tanggal lahir');
                $pilihan('jenis_kelamin', 'Jenis kelamin', $opsi['jenis_kelamin']);
                $pilihan('agama', 'Agama', $opsi['agama']);
                $pilihan('kewarganegaraan', 'Kewarganegaraan', $opsi['kewarganegaraan']);
                $pilihan('kebutuhan_khusus', 'Kebutuhan khusus', $opsi['kebutuhan_khusus']);
                $format('anak_ke', 'Anak ke- harus angka 1-30', '/^([1-9]|[12][0-9]|30)$/');
                $format('jumlah_saudara', 'Jumlah saudara harus angka 0-30', '/^([0-9]|[12][0-9]|30)$/');
                break;

            case 'alamat':
                $format('rt', 'RT harus angka (maks. 3 digit)', '/^[0-9]{1,3}$/');
                $format('rw', 'RW harus angka (maks. 3 digit)', '/^[0-9]{1,3}$/');
                $format('kode_pos', 'Kode pos harus 5 digit angka', '/^[0-9]{5}$/');
                break;

            case 'orang-tua':
                foreach (['ayah', 'ibu', 'wali'] as $orang) {
                    $kota = 'tempat_lahir_' . $orang;
                    if ($isi($kota) && !psb_kabupaten_kota_valid($d[$kota])) {
                        $e[] = 'Kabupaten/kota tempat lahir ' . $orang . ' harus dipilih dari daftar wilayah.';
                    }
                }
                if ($isi('hubungan_wali') && mb_strlen($d['hubungan_wali']) > 100) {
                    $e[] = 'Hubungan dengan wali maksimal 100 karakter';
                }
                foreach ([
                    'ayah' => 'ayah kandung',
                    'ibu'  => 'ibu kandung',
                    'wali' => 'wali',
                ] as $k => $nama) {
                    $format('nik_' . $k, 'NIK ' . $nama . ' harus 16 digit angka', '/^[0-9]{16}$/');
                    $format('no_wa_' . $k, 'WhatsApp ' . $nama . ' tidak valid (contoh: 081234567890)', '/^08[0-9]{8,12}$/');
                    $tanggal('tanggal_lahir_' . $k, 'Tanggal lahir ' . $nama);
                    $pilihan('pendidikan_' . $k, 'Pendidikan ' . $nama, $opsi['pendidikan']);
                    $pilihan('pekerjaan_' . $k, 'Pekerjaan ' . $nama, $opsi['pekerjaan']);
                    $pilihan('penghasilan_' . $k, 'Penghasilan ' . $nama, $opsi['penghasilan']);
                }
                break;

            case 'sekolah-asal':
                $format('npsn', 'NPSN harus 8 digit angka', '/^[0-9]{8}$/');
                $format('nsm', 'NSM harus 12 digit angka', '/^[0-9]{12}$/');
                $pilihan('jenjang_sekolah', 'Jenjang sekolah', $this->pm->opsi_jenjang_sekolah($this->calon->jenjang));
                $pilihan('status_sekolah', 'Status sekolah', $opsi['status_sekolah']);
                if ($isi('tahun_lulus')) {
                    $tahun = $d['tahun_lulus'];
                    if (!preg_match('/^[0-9]{4}$/', $tahun) || (int) $tahun < 1990 || (int) $tahun > (int) date('Y') + 1) {
                        $e[] = 'Tahun lulus tidak valid';
                    }
                }
                break;
        }

        return $e;
    }
}

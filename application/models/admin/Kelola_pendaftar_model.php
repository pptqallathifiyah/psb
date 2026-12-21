<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Kelola_pendaftar_model extends CI_Model
{
    private $last_update_error_message = 'Data tidak berhasil disimpan. Periksa isian lalu coba kembali.';

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('psb_notifikasi');
    }

    public function last_update_error_message()
    {
        return $this->last_update_error_message;
    }

    private function explain_update_error($error)
    {
        $code = (int) ($error['code'] ?? 0);
        if ($code <= 0) {
            return 'Server database tidak memberikan detail kesalahan. Periksa log aplikasi dan pastikan database hosting mengizinkan transaksi.';
        }
        $messages = [
            1048 => 'Ada kolom wajib di database yang menerima data kosong. Periksa kembali data santri dan konfigurasi database.',
            1054 => 'Struktur database hosting belum sesuai dengan aplikasi. Periksa kolom tabel pendaftaran dan jalankan pembaruan database yang diperlukan.',
            1062 => 'Email tersebut sudah digunakan oleh akun lain. Masukkan email berbeda atau kosongkan email jika memang tidak tersedia.',
            1146 => 'Tabel yang dibutuhkan tidak ditemukan pada database hosting. Periksa kelengkapan struktur database.',
            1406 => 'Salah satu isian melebihi kapasitas kolom database. Periksa dan ringkas isian yang terlalu panjang.',
            1366 => 'Format salah satu nilai tidak sesuai dengan tipe kolom database. Periksa pilihan dan format data pada formulir.',
            1265 => 'Salah satu nilai tidak sesuai dengan pilihan yang diizinkan database. Periksa nilai dropdown dan referensi.',
            1451 => 'Data ini masih terhubung dengan data lain dan tidak dapat diperbarui saat ini.',
            1452 => 'Referensi salah satu data tidak ditemukan. Periksa pilihan wilayah atau data referensi pada database.',
            1205 => 'Database sedang menunggu proses lain terlalu lama. Coba simpan kembali beberapa saat lagi.',
            1213 => 'Penyimpanan berbenturan dengan proses database lain. Coba simpan kembali.',
            2002 => 'Aplikasi tidak dapat terhubung ke database. Periksa konfigurasi dan ketersediaan database hosting.',
            2003 => 'Server database tidak merespons. Coba kembali beberapa saat lagi atau hubungi pengelola hosting.',
            2006 => 'Koneksi ke database terputus saat menyimpan. Coba kembali; jika berulang, periksa layanan database hosting.',
            2013 => 'Koneksi ke database terputus saat menyimpan. Coba kembali; jika berulang, periksa layanan database hosting.',
            1044 => 'Akun database tidak memiliki izin yang diperlukan untuk menyimpan perubahan.',
            1045 => 'Database menolak akses aplikasi. Periksa pengguna dan hak akses database pada konfigurasi hosting.',
        ];

        return $messages[$code] ?? 'Database menolak penyimpanan (kode ' . ($code ?: 'tidak diketahui') . '). Periksa log aplikasi atau hubungi pengelola sistem.';
    }

    private function abort_update_transaction($operation, $error, $previousDbDebug)
    {
        $code = (int) ($error['code'] ?? 0);
        if ($code > 0) {
            $this->last_update_error_message = 'Gagal menyimpan ' . $operation . '. ' . $this->explain_update_error($error);
        } else {
            $this->last_update_error_message = 'Database gagal menyimpan ' . $operation . ', tetapi tidak memberikan kode kesalahan. Periksa log aplikasi dan struktur tabel terkait di hosting.';
        }

        log_message(
            'error',
            'Kelola_pendaftar_model::update_core gagal pada ' . $operation . '. Kode database: ' . ($error['code'] ?? 'unknown')
        );
        $this->db->trans_rollback();
        $this->db->db_debug = $previousDbDebug;
        return false;
    }

    public function count_filtered($f)
    {
        $this->db->from('pendaftaran p');
        $this->apply_filters($f);

        return (int) $this->db->count_all_results();
    }

    private function apply_filters($f)
    {
        $this->db->join('calon_santri cs', 'cs.id = p.calon_santri_id');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id', 'left');
        if (!empty($f['tahun_ajaran'])) $this->db->where('pp.tahun_ajaran', $f['tahun_ajaran']);
        if (!empty($f['gelombang']) && ctype_digit((string)$f['gelombang'])) $this->db->where('pp.gelombang', (int)$f['gelombang']);
        if (!empty($f['jenjang']) && in_array($f['jenjang'], ['MTs','SMA'], true)) $this->db->where('cs.jenjang', $f['jenjang']);
        if (!empty($f['status']) && in_array($f['status'], ['proses','diterima','tidak_diterima','dibatalkan'], true)) $this->db->where('p.status_akhir', $f['status']);
        if (!empty($f['q'])) $this->db->group_start()->like('cs.nama_lengkap', $f['q'])->or_like('cs.nisn', $f['q'])->or_like('p.no_pendaftaran', $f['q'])->group_end();
    }

    public function get_filtered($f, $limit = 10, $offset = 0)
    {
        $this->db->select('
            p.id,
            p.no_pendaftaran,
            p.status_pendaftaran,
            p.hasil_administrasi,
            p.hasil_tes,
            p.status_akhir,
            p.created_at,
            cs.id AS calon_santri_id,
            cs.user_id,
            cs.nisn,
            cs.nama_lengkap,
            cs.email,
            cs.no_wa,
            cs.jenjang,
            pp.tahun_ajaran,
            pp.gelombang
        ');

        $this->apply_filters($f);

        $this->db->order_by('cs.nama_lengkap', 'ASC');

        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }

        return $this->db
            ->get('pendaftaran p')
            ->result_array();
    }

    public function filter_options()
    {
        return [
            'tahun_ajaran' => $this->db->distinct()->select('tahun_ajaran')->where('tahun_ajaran IS NOT NULL', null, false)->order_by('tahun_ajaran', 'DESC')->get('periode_pendaftaran')->result_array(),
            'gelombang' => $this->db->distinct()->select('gelombang')->where('gelombang IS NOT NULL', null, false)->order_by('gelombang', 'ASC')->get('periode_pendaftaran')->result_array(),
        ];
    }

    public function get_detail($id)
    {
        $this->db->select('p.*, cs.id AS calon_santri_id, cs.user_id, cs.nisn, cs.nama_lengkap, cs.email, cs.no_wa, cs.jenjang, u.username, u.no_hp, u.status_akun, pp.nama_periode, pp.tahun_ajaran, pp.gelombang');
        $this->db->join('calon_santri cs', 'cs.id = p.calon_santri_id');
        $this->db->join('users u', 'u.id = cs.user_id', 'left');
        $this->db->join('periode_pendaftaran pp', 'pp.id = p.periode_id', 'left');
        $row = $this->db->where('p.id', (int)$id)->get('pendaftaran p')->row_array();
        if (!$row) return null;
        foreach (['biodata_santri','alamat_santri','data_orang_tua','data_sekolah_asal'] as $table) {
            $row[$table] = $this->db->where('pendaftaran_id', (int)$id)->get($table)->row_array() ?: [];
        }
        $row['berkas'] = $this->db->select('b.*, j.nama_berkas, j.wajib')->from('berkas_pendaftaran b')->join('jenis_berkas_pendaftaran j','j.id=b.jenis_berkas_id','left')->where('b.pendaftaran_id',(int)$id)->order_by('j.urutan','ASC')->get()->result_array();
        return $row;
    }

    public function update_core($id, $data)
    {
        $this->last_update_error_message = 'Data tidak berhasil disimpan. Periksa isian lalu coba kembali.';
        $previousDbDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        if (!$this->db->trans_begin()) {
            $error = $this->db->error();
            $this->last_update_error_message = ((int) ($error['code'] ?? 0) > 0)
                ? $this->explain_update_error($error)
                : 'Database gagal memulai transaksi penyimpanan. Pastikan transaksi diizinkan dan tabel terkait menggunakan InnoDB, lalu coba kembali.';
            log_message('error', 'Kelola_pendaftar_model::update_core gagal memulai transaksi. Kode database: ' . ($error['code'] ?? 'unknown'));
            $this->db->db_debug = $previousDbDebug;
            return false;
        }
        $candidateUpdate = [
            'nama_lengkap' => $data['nama_lengkap'], 'email' => $data['email'], 'no_wa' => $data['no_wa'], 'jenjang' => $data['jenjang'],
            'updated_at' => date('Y-m-d H:i:s')
        ];
        // Kolom email memiliki indeks unik; string kosong ("") tetap dianggap
        // nilai yang sama oleh MySQL. Simpan email opsional yang kosong sebagai NULL.
        $email = trim((string) ($data['email'] ?? ''));
        $email = $email === '' ? null : strtolower($email);
        $candidateUpdate['email'] = $email;
        $biodata = $data['biodata'];
        foreach (['tempat_lahir', 'tanggal_lahir'] as $identityField) {
            if (!empty($biodata[$identityField])) {
                $candidateUpdate[$identityField] = $biodata[$identityField];
            } else {
                // Empty optional admin fields mean “leave the identity unchanged”.
                unset($biodata[$identityField]);
            }
        }
        $this->db->where('id', (int)$id)->update('calon_santri', $candidateUpdate);
        if ($this->db->trans_status() === false) {
            return $this->abort_update_transaction('identitas calon santri', $this->db->error(), $previousDbDebug);
        }
        $user_id = (int)$data['user_id'];
        if ($user_id > 0) {
            $userBefore = $this->db->select('email, no_hp')->get_where('users', ['id' => $user_id])->row();
            $this->db->where('id', $user_id)->update('users', [
                'nama_lengkap' => $data['nama_lengkap'], 'email' => $email, 'no_hp' => $data['no_wa'], 'updated_at' => date('Y-m-d H:i:s')
            ]);
            if ($this->db->trans_status() === false) {
                return $this->abort_update_transaction('email atau kontak akun santri', $this->db->error(), $previousDbDebug);
            }
            $aksiKontak = [];
            if ($userBefore && (string) $userBefore->email !== (string) $email) $aksiKontak[] = 'alamat email akun diperbarui oleh panitia';
            if ($userBefore && (string) $userBefore->no_hp !== (string) $data['no_wa']) $aksiKontak[] = 'nomor WhatsApp akun diperbarui oleh panitia';
            if ($aksiKontak && !psb_notif_keamanan_akun([
                'user_id' => $user_id,
                'nama' => $data['nama_lengkap'],
                'aksi' => implode(' dan ', $aksiKontak),
            ])) {
                return $this->abort_update_transaction('notifikasi perubahan kontak akun', $this->db->error(), $previousDbDebug);
            }
        }
        $pid = (int)$data['pendaftaran_id'];
        foreach ([
            ['biodata_santri', $biodata, 'biodata santri'],
            ['alamat_santri', $data['alamat'], 'alamat santri'],
            ['data_orang_tua', $data['orang_tua'], 'data orang tua atau wali'],
            ['data_sekolah_asal', $data['sekolah'], 'data sekolah asal'],
        ] as $bagian) {
            if (!$this->upsert($bagian[0], $pid, $bagian[1])) {
                return $this->abort_update_transaction($bagian[2], $this->db->error(), $previousDbDebug);
            }
        }
        if ($this->db->trans_status() === false) {
            return $this->abort_update_transaction('data pendaftar', $this->db->error(), $previousDbDebug);
        }

        $committed = $this->db->trans_commit();
        $this->db->db_debug = $previousDbDebug;

        if (!$committed) {
            $error = $this->db->error();
            $this->last_update_error_message = $this->explain_update_error($error);
            if ((int) ($error['code'] ?? 0) <= 0) {
                $this->last_update_error_message = 'Database tidak berhasil mengakhiri transaksi penyimpanan dan tidak memberikan kode kesalahan. Periksa log aplikasi dan pengaturan transaksi database hosting.';
            }
            log_message('error', 'Kelola_pendaftar_model::update_core gagal commit. Kode database: ' . ($error['code'] ?? 'unknown') . '. ' . $this->last_update_error_message);
        }

        return (bool) $committed;
    }

    private function upsert($table, $pid, $values)
    {
        $exists = $this->db->where('pendaftaran_id', $pid)->count_all_results($table) > 0;
        if ($this->db->trans_status() === false) return false;
        $values['updated_at'] = date('Y-m-d H:i:s');
        if ($exists) $this->db->where('pendaftaran_id', $pid)->update($table, $values);
        else { $values['pendaftaran_id'] = $pid; $values['created_at'] = date('Y-m-d H:i:s'); $this->db->insert($table, $values); }
        return $this->db->trans_status() !== false;
    }

    public function reset_password($user_id, $password)
    {
        $user_id = (int) $user_id;
        $user = $this->db->select('nama_lengkap')->get_where('users', ['id' => $user_id])->row();
        if (!$user || $user_id < 1) return false;

        $this->db->trans_begin();
        $this->db->where('id', $user_id)->update('users', [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'password_changed_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        if ($this->db->trans_status() === false || !psb_notif_keamanan_akun([
            'user_id' => $user_id,
            'nama' => $user->nama_lengkap,
            'aksi' => 'kata sandi akun direset oleh panitia PSB',
        ])) {
            $this->db->trans_rollback();
            return false;
        }

        return $this->db->trans_commit();
    }

    public function export_rows($f)
    {
        $this->db->select('p.no_pendaftaran, cs.nisn, cs.nama_lengkap, cs.email, cs.no_wa, cs.jenjang, pp.tahun_ajaran, pp.gelombang, p.status_pendaftaran, p.hasil_administrasi, p.hasil_tes, p.status_akhir, p.created_at');
        $this->apply_filters($f);
        return $this->db->order_by('p.created_at','DESC')->get('pendaftaran p')->result_array();
    }

    /*
    * TEMPEL method ini ke dalam class Kelola_pendaftar_model
    * (application/models/admin/Kelola_pendaftar_model.php).
    * Method export_rows() lama boleh dibiarkan, tidak lagi dipakai oleh ekspor Excel.
    */

    /**
     * Data lengkap calon santri untuk ekspor Excel:
     * pendaftaran + calon santri + periode + biodata + alamat + orang tua/wali + asal sekolah.
     *
     * @param array $f ['tahun_ajaran' => string, 'gelombang' => string, 'jenjang' => string] (kosong = semua)
     * @return array
     */
    public function export_lengkap(array $f)
    {
        $cols = [
            // Pendaftaran
            'p.id', 'p.no_pendaftaran', 'p.status_pendaftaran', 'p.hasil_administrasi', 'p.hasil_tes',
            'p.status_akhir', 'p.tanggal_kirim', 'p.tanggal_diterima', 'p.created_at',
            // Periode
            'pp.tahun_ajaran', 'pp.gelombang',
            // Calon santri
            'cs.nisn', 'cs.nama_lengkap', 'cs.email', 'cs.no_wa', 'cs.jenjang',
            // Biodata
            'b.nik', 'b.nomor_kk', 'b.tempat_lahir', 'b.tanggal_lahir', 'b.jenis_kelamin',
            'b.agama', 'b.kewarganegaraan', 'b.anak_ke', 'b.jumlah_saudara', 'b.hobi', 'b.kebutuhan_khusus',
            // Alamat
            'a.alamat_jalan', 'a.rt', 'a.rw', 'a.desa_kelurahan', 'a.kecamatan', 'a.kabupaten_kota',
            'a.provinsi', 'a.kode_pos',
            // Asal sekolah
            's.nama_sekolah', 's.npsn', 's.nsm', 's.jenjang_sekolah', 's.status_sekolah',
            's.kecamatan_sekolah', 's.kabupaten_sekolah', 's.provinsi_sekolah', 's.tahun_lulus',
        ];

        // Orang tua & wali (kolom berpola sama untuk ayah, ibu, wali)
        foreach (['ayah', 'ibu', 'wali'] as $k) {
            foreach (['status', 'nama', 'tempat_lahir', 'tanggal_lahir', 'nik', 'pendidikan', 'pekerjaan', 'penghasilan', 'no_wa'] as $field) {
                $cols[] = 'o.' . $field . '_' . $k;
            }
        }
        $cols[] = 'o.hubungan_wali';

        $this->db->select(implode(', ', $cols))
            ->from('pendaftaran p')
            ->join('calon_santri cs', 'cs.id = p.calon_santri_id', 'inner')
            ->join('periode_pendaftaran pp', 'pp.id = p.periode_id', 'inner')
            ->join('biodata_santri b', 'b.pendaftaran_id = p.id', 'left')
            ->join('alamat_santri a', 'a.pendaftaran_id = p.id', 'left')
            ->join('data_orang_tua o', 'o.pendaftaran_id = p.id', 'left')
            ->join('data_sekolah_asal s', 's.pendaftaran_id = p.id', 'left');

        if (!empty($f['tahun_ajaran'])) {
            $this->db->where('pp.tahun_ajaran', $f['tahun_ajaran']);
        }
        if (isset($f['gelombang']) && $f['gelombang'] !== '') {
            $this->db->where('pp.gelombang', (int) $f['gelombang']);
        }
        if (!empty($f['jenjang'])) {
            $this->db->where('cs.jenjang', $f['jenjang']);
        }

        return $this->db
            ->order_by('pp.tahun_ajaran', 'DESC')
            ->order_by('pp.gelombang', 'ASC')
            ->order_by('cs.jenjang', 'ASC')
            ->order_by('cs.nama_lengkap', 'ASC')
            ->get()
            ->result_array();
    }
}

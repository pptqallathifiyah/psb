<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Email_psb
{
    const DARI_EMAIL = 'no-reply@psb.allathifiyyah.com';
    const DARI_NAMA  = 'Admin PSB Al Lathifiyah';
    const LOGO_PATH  = 'assets/img/main-logo.png'; // sesuaikan lokasi logo

    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Kirim email konfirmasi pendaftaran.
     * $info: nama_lengkap, email, no_pendaftaran, tahun_ajaran, gelombang
     */
    public function kirim_pendaftaran(array $info)
    {
        $tujuan = trim((string) ($info['email'] ?? ''));
        if (!filter_var($tujuan, FILTER_VALIDATE_EMAIL)) {
            log_message('error', 'Email_psb: alamat email tujuan tidak valid.');
            return false;
        }

        $this->CI->load->helper('psb_teks');

        $data = [
            'nama'           => mb_strtoupper(trim((string) $info['nama_lengkap']), 'UTF-8'),
            'no_pendaftaran' => (string) $info['no_pendaftaran'],
            'isi'            => psb_isi_kirim($info['tahun_ajaran'], $info['gelombang']),
            'tanggal'        => psb_tanggal_indonesia(time()),
            'url_dashboard'  => site_url('santri/pendaftaran'),
            'logo_url'       => base_url(self::LOGO_PATH),
        ];

        try {
            $this->CI->load->library('email');
            $mail = $this->CI->email;
            $mail->clear(TRUE);
            $data['logo_url'] = $this->pasang_logo_inline($mail);
            $mail->from(self::DARI_EMAIL, self::DARI_NAMA);
            $mail->to($tujuan);
            $mail->subject('PSB Al Lathifiyah - Kirim Pendaftaran');
            $mail->set_header('Auto-Submitted', 'auto-generated');
            $mail->message($this->CI->load->view('emails/pendaftaran_terkirim', $data, TRUE));
            $mail->set_alt_message($this->teks_biasa($data));

            if (!$mail->send(FALSE)) {
                log_message('error', 'Email_psb gagal: ' . $mail->print_debugger(['headers']));
                return false;
            }
            return true;
        } catch (Throwable $e) {
            log_message('error', 'Email_psb error: ' . $e->getMessage());
            return false;
        }
    }

    private function teks_biasa(array $d)
    {
        return psb_judul_kirim() . "\n" . $d['tanggal'] . "\n\n"
            . "Kepada Yth. Saudara/i\n" . $d['nama'] . "\n\n"
            . $d['isi'] . "\nNomor pendaftaran: " . $d['no_pendaftaran'] . "\n\n"
            . "\nPanitia PSB PPTQ Al Lathifiyah Marzuqi\n\n"
            . "Email otomatis. Mohon tidak membalas pesan ini.";
    }

    /**
     * Kirim email notifikasi PSB.
     *
     * @param string $tujuan Alamat email penerima
     * @param string $judul  Subjek email
     * @param string $pesan  Isi HTML notifikasi
     * @param string $nama   Nama penerima
     * @return bool
     */
    public function kirim_notifikasi($tujuan, $judul, $pesan, $nama = 'Santri')
    {
        $tujuan = trim((string) $tujuan);
        $judul  = trim((string) $judul);
        $pesan  = trim((string) $pesan);
        $nama   = trim((string) $nama);

        if (
            !filter_var($tujuan, FILTER_VALIDATE_EMAIL) ||
            $judul === '' ||
            $pesan === ''
        ) {
            log_message('error', 'Email_psb: data email notifikasi tidak valid.');
            return false;
        }

        if ($nama === '') $nama = 'Santri';

        // Antrean lama menyimpan sapaan dan tanda tangan di dalam isi pesan.
        // Bersihkan juga saat kirim ulang agar email lama tidak mengulangnya.
        $pesan = $this->isi_notifikasi_email($pesan);

        try {
            $this->CI->load->library('email');

            $mail = $this->CI->email;
            $mail->clear(true);

            $mail->from(self::DARI_EMAIL, self::DARI_NAMA);
            $mail->to($tujuan);
            $mail->subject($judul);

            $mail->set_header('Auto-Submitted', 'auto-generated');
            $mail->set_header('X-Auto-Response-Suppress', 'All');

            // Data template email.
            $data = [
                'judul'         => $judul,
                'pesan'         => $pesan,
                'nama'          => $nama,
                'url_dashboard' => site_url('santri/dashboard'),
                'logo_url'      => base_url(self::LOGO_PATH),
            ];
            $data['logo_url'] = $this->pasang_logo_inline($mail);

            $html = $this->CI->load->view(
                'emails/notifikasi_psb',
                $data,
                true
            );

            $mail->message($html);

            // Alternatif email dalam format teks biasa.
            $pesanTeks = str_replace(
                ['</p>', '<br>', '<br/>', '<br />', '</li>'],
                ["\n\n", "\n", "\n", "\n", "\n"],
                $pesan
            );

            $pesanTeks = html_entity_decode(
                strip_tags($pesanTeks),
                ENT_QUOTES,
                'UTF-8'
            );

            $alt = "Kepada Yth. Saudara/i\n" . $nama . "\n\n"
                . trim($pesanTeks)
                . "\n\nPanitia PSB PPTQ Al Lathifiyah Marzuqi\n"
                . "Pesan otomatis. Mohon tidak membalas email ini.";

            $mail->set_alt_message($alt);

            if (!$mail->send(false)) {
                log_message(
                    'error',
                    'Email_psb gagal mengirim notifikasi: ' .
                    $mail->print_debugger(['headers'])
                );

                return false;
            }

            return true;

        } catch (Throwable $e) {
            log_message(
                'error',
                'Email_psb exception: ' . $e->getMessage()
            );

            return false;
        }
    }

    /** Buang salam, sapaan, dan tanda tangan lama yang kini disediakan layout. */
    public function isi_notifikasi_email($pesan)
    {
        $patterns = [
            '~<p\\b[^>]*>\\s*Assalamu.*?</p>~isu',
            '~<p\\b[^>]*>\\s*Yth\\.\\s*<strong>.*?</strong>,?\\s*</p>~isu',
            '~<p\\b[^>]*>\\s*Demikian pemberitahuan ini disampaikan\\..*?</p>~isu',
            '~<p\\b[^>]*>\\s*Wassalamu.*?</p>~isu',
        ];
        return trim((string) preg_replace($patterns, '', (string) $pesan));
    }

    /** Lampirkan logo sebagai CID agar klien email tidak perlu mengakses URL publik. */
    private function pasang_logo_inline($mail)
    {
        $path = FCPATH . self::LOGO_PATH;
        if (is_file($path) && is_readable($path)) {
            $mail->attach($path, 'inline', 'psb-logo.png');
            $cid = $mail->attachment_cid($path);
            if ($cid) return 'cid:' . $cid;
        }

        log_message('error', 'Email PSB: logo inline tidak dapat dilampirkan.');
        return base_url(self::LOGO_PATH);
    }

    /**
     * Memproses antrean email PSB.
     *
     * Hanya dipanggil setelah transaksi utama berhasil COMMIT.
     *
     * @param int $limit Jumlah maksimum email dalam satu proses.
     * @return array
     */
    public function proses_antrean($limit = 10)
    {
        $limit = max(1, min(50, (int) $limit));

        $hasil = [
            'diproses' => 0,
            'terkirim' => 0,
            'gagal'    => 0,
        ];

        // Pulihkan klaim yang tertinggal akibat proses PHP/hosting berhenti.
        $this->CI->db
            ->where('status', 'processing')
            ->where('updated_at <', date('Y-m-d H:i:s', time() - 900))
            ->update('notifikasi_email', [
                'status' => 'gagal',
                'pesan_error' => 'Proses email sebelumnya terhenti; antrean dipulihkan untuk percobaan ulang.',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        // Ambil email menunggu dan email gagal yang belum mencapai batas percobaan.
        $antrean = $this->CI->db
            ->select('id')
            ->from('notifikasi_email')
            ->group_start()
                ->where('status', 'pending')
                ->or_group_start()
                    ->where('status', 'gagal')
                    ->where('percobaan <', 5)
                    ->where('updated_at <= DATE_SUB(NOW(), INTERVAL 15 MINUTE)', null, false)
                ->group_end()
            ->group_end()
            ->order_by('created_at', 'ASC')
            ->order_by('id', 'ASC')
            ->limit($limit)
            ->get()
            ->result_array();

        foreach ($antrean as $item) {
            $id = (int) $item['id'];

            // Klaim antrean secara atomik agar tidak diproses dua kali.
            $claimed = $this->CI->db
                ->where('id', $id)
                ->group_start()
                    ->where('status', 'pending')
                    ->or_group_start()
                        ->where('status', 'gagal')
                        ->where('percobaan <', 5)
                        ->where('updated_at <= DATE_SUB(NOW(), INTERVAL 15 MINUTE)', null, false)
                    ->group_end()
                ->group_end()
                ->update('notifikasi_email', [
                    'status'     => 'processing',
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            if (!$claimed || $this->CI->db->affected_rows() !== 1) {
                continue;
            }

            $hasil['diproses']++;

            // Ambil data antrean yang sudah diklaim.
            $email = $this->CI->db
                ->where('id', $id)
                ->where('status', 'processing')
                ->limit(1)
                ->get('notifikasi_email')
                ->row_array();

            if (!$email) {
                $hasil['gagal']++;
                continue;
            }

            // Ambil nama penerima berdasarkan akun santri.
            $santri = $this->CI->db
                ->select('nama_lengkap')
                ->where('user_id', (int) $email['user_id'])
                ->limit(1)
                ->get('calon_santri')
                ->row_array();

            $namaPenerima = mb_strtoupper(
                trim((string) ($santri['nama_lengkap'] ?? 'SANTRI')),
                'UTF-8'
            );

            $berhasil = $this->kirim_notifikasi(
                $email['email_tujuan'],
                $email['subjek'],
                $email['pesan'],
                $namaPenerima
            );

            if ($berhasil) {
                $updated = $this->CI->db
                    ->where('id', $id)
                    ->where('status', 'processing')
                    ->update('notifikasi_email', [
                        'status'       => 'terkirim',
                        'percobaan'    => (int) $email['percobaan'] + 1,
                        'pesan_error'  => null,
                        'dikirim_pada' => date('Y-m-d H:i:s'),
                        'updated_at'   => date('Y-m-d H:i:s'),
                    ]);

                if ($updated && $this->CI->db->affected_rows() === 1) {
                    $hasil['terkirim']++;
                } else {
                    $hasil['gagal']++;
                    log_message(
                        'error',
                        'Email PSB: email berhasil dikirim tetapi status antrean gagal diperbarui. ID: ' . $id
                    );
                }
            } else {
                $this->CI->db
                    ->where('id', $id)
                    ->where('status', 'processing')
                    ->update('notifikasi_email', [
                        'status'      => 'gagal',
                        'percobaan'   => (int) $email['percobaan'] + 1,
                        'pesan_error' => 'Pengiriman melalui SMTP gagal. Periksa application/logs.',
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);

                $hasil['gagal']++;
            }
        }

        return $hasil;
    }

    /** Kirim satu email dari dashboard dengan klaim atomik. */
    public function kirim_ulang($id)
    {
        $id = (int) $id;
        if ($id < 1) return ['ok' => false, 'message' => 'Email tidak ditemukan.'];

        $claimed = $this->CI->db
            ->where('id', $id)
            ->where_in('status', ['pending', 'gagal', 'terkirim'])
            ->update('notifikasi_email', [
                'status' => 'processing',
                'percobaan' => 0,
                'pesan_error' => null,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$claimed || $this->CI->db->affected_rows() !== 1) {
            return ['ok' => false, 'message' => 'Email sudah berubah status atau sedang diproses. Muat ulang halaman.'];
        }

        $email = $this->CI->db->where('id', $id)->where('status', 'processing')->get('notifikasi_email')->row_array();
        if (!$email) return ['ok' => false, 'message' => 'Data email tidak dapat dibaca setelah diklaim.'];

        $santri = $this->CI->db
            ->select('nama_lengkap')
            ->where('user_id', (int) $email['user_id'])
            ->limit(1)
            ->get('calon_santri')
            ->row_array();
        $nama = trim((string) ($santri['nama_lengkap'] ?? 'Santri'));
        $berhasil = $this->kirim_notifikasi(
            $email['email_tujuan'],
            $email['subjek'],
            $email['pesan'],
            $nama
        );

        $now = date('Y-m-d H:i:s');
        $updated = $this->CI->db
            ->where('id', $id)
            ->where('status', 'processing')
            ->update('notifikasi_email', $berhasil ? [
                'status' => 'terkirim',
                'percobaan' => 1,
                'pesan_error' => null,
                'dikirim_pada' => $now,
                'updated_at' => $now,
            ] : [
                'status' => 'gagal',
                'percobaan' => 1,
                'pesan_error' => 'Pengiriman ulang melalui SMTP gagal. Periksa log aplikasi.',
                'updated_at' => $now,
            ]);

        if (!$updated || $this->CI->db->affected_rows() !== 1) {
            log_message('error', 'Email PSB: hasil kirim ulang tidak dapat disimpan. ID: ' . $id);
            return ['ok' => false, 'message' => 'Pengiriman selesai tetapi status antrean gagal diperbarui. Periksa log aplikasi.'];
        }

        return $berhasil
            ? ['ok' => true, 'message' => 'Email berhasil dikirim.']
            : ['ok' => false, 'message' => 'Pengiriman gagal. Email tetap masuk antrean percobaan ulang otomatis.'];
    }

}

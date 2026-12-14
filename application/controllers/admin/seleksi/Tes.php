<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Tes extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in') || !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            redirect('admin/login');
            return;
        }
        $this->load->model('admin/Seleksi_tes_model', 'tes_model');
    }

    private function filters()
    {
        $f = [
            'jadwal_id'      => trim((string) $this->input->get('jadwal_id', true)),
            'jenjang'        => trim((string) $this->input->get('jenjang', true)),
            'status_peserta' => trim((string) $this->input->get('status_peserta', true)),
            'hasil'          => trim((string) $this->input->get('hasil', true)),
            'q'              => trim((string) $this->input->get('q', true)),
        ];
        if ($f['jadwal_id'] !== '' && !ctype_digit($f['jadwal_id'])) $f['jadwal_id'] = '';
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['status_peserta'], ['', 'terdaftar', 'dapat_mengakses', 'dikonfirmasi_mengerjakan', 'tidak_hadir', 'selesai'], true)) $f['status_peserta'] = '';
        if (!in_array($f['hasil'], ['', 'menunggu', 'lolos', 'tidak_lolos'], true)) $f['hasil'] = '';
        return $f;
    }

    public function index()
    {
        $filterState = $this->remember_admin_filters('seleksi_tes', [
            'jadwal_id' => '', 'jenjang' => '', 'status_peserta' => '', 'hasil' => '', 'q' => '',
        ], '10');
        $f      = $filterState['filters'];
        if ($f['jadwal_id'] !== '' && !ctype_digit($f['jadwal_id'])) $f['jadwal_id'] = '';
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['status_peserta'], ['', 'terdaftar', 'dapat_mengakses', 'dikonfirmasi_mengerjakan', 'tidak_hadir', 'selesai'], true)) $f['status_peserta'] = '';
        if (!in_array($f['hasil'], ['', 'menunggu', 'lolos', 'tidak_lolos'], true)) $f['hasil'] = '';
        $jadwal = $this->tes_model->get_schedules();

        if ($f['jadwal_id'] === '' && !empty($jadwal)) {
            $f['jadwal_id'] = (string) $jadwal[0]['id'];
        }

        // Ambil konfigurasi pagination.
        $per_page = $filterState['per_page'];
        $page     = max(1, (int) $this->input->get('page', true));

        $total = $f['jadwal_id'] !== ''
            ? $this->tes_model->count_participants($f)
            : 0;

        // Parameter URL untuk mempertahankan seluruh filter.
        $params = [
            'jadwal_id'      => $f['jadwal_id'],
            'jenjang'        => $f['jenjang'],
            'status_peserta' => $f['status_peserta'],
            'hasil'          => $f['hasil'],
            'q'              => $f['q'],
        ];

        $pagination = build_pagination(
            $total,
            $per_page,
            $page,
            site_url('admin/seleksi/tes'),
            $params
        );

        $selected_schedule = $f['jadwal_id'] !== ''
            ? $this->tes_model->get_schedule((int) $f['jadwal_id'])
            : null;

        $data = [
            'settings'          => $this->settings,
            'title'             => 'Seleksi Tes',
            'active_menu'       => 'tes-seleksi',
            'filters'           => $f,
            'schedules'         => $jadwal,
            'selected_schedule' => $selected_schedule,

            'stats' => $f['jadwal_id'] !== ''
                ? $this->tes_model->get_stats((int) $f['jadwal_id'])
                : [],

            'rows' => ($f['jadwal_id'] !== '' && $selected_schedule)
                ? $this->tes_model->get_participants(
                    $f,
                    $pagination['limit'],
                    $pagination['offset']
                )
                : [],

            'total'      => $pagination['total'],
            'offset'     => $pagination['offset'],
            'pagination' => $pagination,

            'pagination_top' => pagination_top([
                'action'      => site_url('admin/seleksi/tes'),
                'filters'     => $params,
                'per_page'    => $pagination['per_page'],
                'keyword'     => 'q',
                'placeholder' => 'Cari nama, NISN, atau nomor pendaftaran...',
            ]),

            'pagination_bottom' => pagination_bottom($pagination),

            'flash_success' => $this->session->flashdata('success'),
            'flash_error'   => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/tes/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function sinkronkan()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $jadwal_id = (int) $this->input->post('jadwal_id');
        $schedule  = $this->tes_model->get_schedule($jadwal_id);

        if (!$schedule) {
            show_404();
            return;
        }

        $user_id = (int) $this->session->userdata('user_id');

        $result = $this->tes_model->sync_eligible_participants(
            $jadwal_id,
            $user_id
        );

        if ($result['ok']) {
            audit_log(
                'SYNC',
                'Admin menyinkronkan peserta yang memenuhi syarat ke jadwal tes "' .
                    $schedule['nama_seleksi'] . '".',
                'peserta_tes',
                $jadwal_id,
                null,
                [
                    'jadwal_seleksi_id' => $jadwal_id,
                    'nama_seleksi' => $schedule['nama_seleksi'],
                    'periode_id' => (int) $schedule['periode_id'],
                    'peserta_ditambahkan' => $result['added'] ?? 0,
                    'pendaftaran_diperbarui' => $result['updated'] ?? 0
                ],
                $user_id
            );
        }

        $this->session->set_flashdata(
            $result['ok'] ? 'success' : 'error',
            $result['message']
        );

        redirect('admin/seleksi/tes?jadwal_id=' . $jadwal_id);
    }

    public function simpan($peserta_id = 0)
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $peserta_id = (int) $peserta_id;
        $jadwal_id  = (int) $this->input->post('jadwal_id');

        $peserta = $this->tes_model->get_participant($peserta_id);

        if (!$peserta) {
            show_404();
            return;
        }

        $back = 'admin/seleksi/tes?jadwal_id=' . $jadwal_id;

        $hasil   = $this->input->post('hasil', true);
        $catatan = trim((string) $this->input->post('catatan', true));

        $valid_hasil = ['menunggu', 'lolos', 'tidak_lolos'];

        if (!in_array($hasil, $valid_hasil, true)) {
            $this->session->set_flashdata(
                'error',
                'Hasil tes tidak valid.'
            );

            redirect($back);
            return;
        }

        if (
            $hasil !== 'menunggu' &&
            $peserta['status_peserta'] !== 'selesai'
        ) {
            $this->session->set_flashdata(
                'error',
                'Peserta harus menyelesaikan tes sebelum hasil akhir ditetapkan.'
            );

            redirect($back);
            return;
        }

        $payload = [
            'hasil'   => $hasil,
            'catatan' => $catatan !== '' ? $catatan : null,
        ];

        $user_id = (int) $this->session->userdata('user_id');

        $ok = $this->tes_model->save_result(
            $peserta,
            $payload,
            $user_id
        );

        if ($ok) {
            $pesertaSesudah = $this->tes_model->get_participant($peserta_id);

            $hasilBerubah = ($peserta['hasil'] ?? null) !== $hasil;

            $keputusanFinal = in_array(
                $hasil,
                ['lolos', 'tidak_lolos'],
                true
            );

            $aksi = ($keputusanFinal && $hasilBerubah)
                ? 'DECISION'
                : 'UPDATE';

            // Catat aktivitas admin.
            audit_log(
                $aksi,
                ($aksi === 'DECISION'
                    ? 'Admin menetapkan hasil seleksi tes '
                    : 'Admin memperbarui data peserta tes ') .
                    ($peserta['nama_lengkap'] ?? 'peserta') .
                    ($aksi === 'DECISION'
                        ? ' menjadi ' . strtoupper($hasil) . '.'
                        : '.'),
                'peserta_tes',
                $peserta_id,
                [
                    'hasil' => $peserta['hasil'] ?? null,
                    'catatan' => $peserta['catatan'] ?? null,
                    'status_akhir_pendaftaran' => $peserta['status_akhir'] ?? null,
                    'hasil_tes_pendaftaran' => $peserta['hasil_tes_pendaftaran'] ?? null
                ],
                [
                    'hasil' => $pesertaSesudah['hasil'] ?? $hasil,
                    'catatan' => $pesertaSesudah['catatan'] ?? $payload['catatan'],
                    'status_akhir_pendaftaran' => $pesertaSesudah['status_akhir'] ?? null,
                    'hasil_tes_pendaftaran' => $pesertaSesudah['hasil_tes_pendaftaran'] ?? null,
                    'pendaftaran_id' => $peserta['pendaftaran_id']
                ],
                $user_id
            );

            // Kirim antrean email setelah transaksi save_result berhasil commit.
            if ($keputusanFinal && $hasilBerubah) {
                $this->load->helper('psb_email');

                $email = psb_proses_antrean_email(10);

                if ($email['gagal'] > 0) {
                    $this->session->set_flashdata(
                        'email_warning',
                        $email['gagal'] . ' email mengalami kendala pengiriman. Silakan periksa antrean email.'
                    );
                }
            }
        }

        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok
                ? 'Hasil tes peserta berhasil disimpan.'
                : 'Data gagal disimpan. Periksa log aplikasi/database.'
        );

        redirect($back);
    }
    
    /**
     * Halaman daftar pengajuan reset akses tes.
     */
    public function pengajuan_reset()
    {
        $status = $this->remember_admin_filters('seleksi_tes_pengajuan_reset', [
            'status' => '',
        ])['filters']['status'];

        if (!in_array($status, ['', 'menunggu', 'disetujui', 'ditolak'], true)) {
            $status = '';
        }

        $data = [
            'settings' => $this->settings,
            'title' => 'Pengajuan Reset Akses Tes',
            'active_menu' => 'tes-seleksi',
            'status_filter' => $status,

            'stats' => $this->tes_model->get_stats_pengajuan_reset_tes(),

            'rows' => $this->tes_model->get_pengajuan_reset_tes($status),

            'flash_success' => $this->session->flashdata('success'),
            'flash_error' => $this->session->flashdata('error')
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/tes/pengajuan_reset', $data);
        $this->render('admin/layouts/footer', $data);
    }

    /**
     * Memproses persetujuan atau penolakan pengajuan reset.
     */
    public function proses_pengajuan_reset($pengajuanId = null)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $pengajuanId = (int) $pengajuanId;
        $userId = (int) $this->session->userdata('user_id');

        $keputusan = trim((string) $this->input->post('keputusan', true));
        $catatan = trim((string) $this->input->post('catatan_admin', true));

        if ($pengajuanId <= 0 || $userId <= 0) {
            show_404();
            return;
        }

        $result = $this->tes_model->proses_pengajuan_reset_tes(
            $pengajuanId,
            $userId,
            $keputusan,
            $catatan
        );

        if (!empty($result['status'])) {
            audit_log(
                'UPDATE',
                'Admin memproses pengajuan reset akses tes #' .
                    $pengajuanId . ' dengan keputusan ' .
                    strtoupper($keputusan) . '.',
                'pengajuan_reset_tes',
                $pengajuanId,
                ['status' => 'menunggu'],
                [
                    'status' => $keputusan,
                    'catatan_admin' => $catatan
                ],
                $userId
            );
        }

        $this->session->set_flashdata(
            !empty($result['status']) ? 'success' : 'error',
            $result['message'] ?? 'Pengajuan gagal diproses.'
        );

        redirect('admin/seleksi/tes/pengajuan-reset');
    }

}

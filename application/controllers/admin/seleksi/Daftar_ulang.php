<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Daftar_ulang extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in') || !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            redirect('admin/login');
            return;
        }
        $this->load->model('admin/Seleksi_daftar_ulang_model', 'du_model');
    }

    private function filters()
    {
        $f = [
            'periode_id' => trim((string) $this->input->get('periode_id', true)),
            'jenjang'    => trim((string) $this->input->get('jenjang', true)),
            'status'     => trim((string) $this->input->get('status', true)),
            'q'          => trim((string) $this->input->get('q', true)),
        ];

        if ($f['periode_id'] !== '' && !ctype_digit($f['periode_id'])) {
            $f['periode_id'] = '';
        }

        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) {
            $f['jenjang'] = '';
        }

        // Filter status daftar ulang.
        if (!in_array($f['status'], ['', 'belum_mulai', 'proses', 'lengkap'], true)) {
            $f['status'] = '';
        }

        return $f;
    }

    public function index()
    {
        $filterState = $this->remember_admin_filters('seleksi_daftar_ulang', [
            'periode_id' => '', 'jenjang' => '', 'status' => '', 'q' => '',
        ], '10');
        $f = $filterState['filters'];
        if ($f['periode_id'] !== '' && !ctype_digit($f['periode_id'])) $f['periode_id'] = '';
        if (!in_array($f['jenjang'], ['', 'MTs', 'SMA'], true)) $f['jenjang'] = '';
        if (!in_array($f['status'], ['', 'belum_mulai', 'proses', 'lengkap'], true)) $f['status'] = '';

        $periods = $this->du_model->get_periods();

        // Pilihan jumlah data per halaman.
        $allowedPerPage = ['10', '25', '50', '100', 'all'];

        $perPage = $filterState['per_page'];

        // Hitung total data sesuai filter.
        $total = $this->du_model->count_rows($f);

        // Halaman aktif.
        $currentPage = max(1, (int) $this->input->get('page'));

        // Bangun pagination bersama.
        $pagination = build_pagination(
            $total,
            $perPage,
            $currentPage,
            site_url('admin/seleksi/daftar-ulang'),
            $f
        );

        // Ambil data sesuai halaman.
        $rows = $this->du_model->get_rows(
            $f,
            $pagination['limit'],
            $pagination['offset']
        );

        $data = [
            'settings'      => $this->settings,
            'title'         => 'Daftar Ulang',
            'active_menu'   => 'daftar-ulang',

            'filters'       => $f,
            'periods'       => $periods,
            'rows'          => $rows,
            'stats'         => $this->du_model->get_stats($f),

            // Data pagination.
            'pagination'    => $pagination,
            'total'         => $pagination['total'],
            'per_page'      => $pagination['per_page'],
            'offset'        => $pagination['offset'],
            'dari'          => $pagination['from'],
            'sampai'        => $pagination['to'],
            'page'          => $pagination['page'],
            'total_pages'   => $pagination['total_pages'],

            'flash_success' => $this->session->flashdata('success'),
            'flash_error'   => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/daftar_ulang/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function sinkronkan()
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $periode_id = (int) $this->input->post('periode_id');
        $periode = $this->du_model->get_period($periode_id);

        if ($periode_id < 1 || !$periode) {
            $this->session->set_flashdata(
                'error',
                'Periode pendaftaran tidak valid.'
            );
            redirect('admin/seleksi/daftar-ulang');
            return;
        }

        $user_id = (int) $this->session->userdata('user_id');

        $result = $this->du_model->sync_accepted($periode_id, $user_id);

        if ($result['ok']) {
            audit_log(
                'SYNC',
                'Admin menyinkronkan pendaftar yang diterima ke daftar ulang periode "' .
                    $periode['nama_periode'] . '".',
                'daftar_ulang',
                $periode_id,
                null,
                [
                    'periode_id' => $periode_id,
                    'nama_periode' => $periode['nama_periode'],
                    'jumlah_dibuat' => $result['added'] ?? 0
                ],
                $user_id
            );
        }

        $this->session->set_flashdata(
            $result['ok'] ? 'success' : 'error',
            $result['message']
        );

        redirect('admin/seleksi/daftar-ulang?periode_id=' . $periode_id);
    }

    public function detail($id = 0)
    {
        $id = (int) $id;
        $item = $this->du_model->get_detail($id);

        if (!$item) {
            show_404();
            return;
        }

        
        if ($this->input->method(true) === 'POST') {
            $action  = $this->input->post('action', true);
            $user_id = (int) $this->session->userdata('user_id');

            $result = [
                'ok' => false,
                'message' => 'Aksi tidak dikenali.'
            ];

            if ($action === 'berkas') {
                // Snapshot checklist sebelum perubahan.
                $checklistSebelum = $this->du_model->get_checklist($id);

                $items = $this->input->post('berkas');

                $result = $this->du_model->save_checklist(
                    $id,
                    is_array($items) ? $items : [],
                    $user_id
                );

                if ($result['ok']) {
                    // Snapshot checklist setelah perubahan.
                    $checklistSesudah = $this->du_model->get_checklist($id);
                    $itemSesudah = $this->du_model->get_detail($id);

                    // Ringkasan checklist sebelum perubahan.
                    $ringkasanSebelum = [];

                    foreach ($checklistSebelum as $berkas) {
                        $ringkasanSebelum[] = [
                            'jenis_berkas_id' => (int) $berkas['jenis_berkas_id'],
                            'nama_berkas' => $berkas['nama_berkas'],
                            'diterima' => isset($berkas['diterima'])
                                ? (int) $berkas['diterima']
                                : 0,
                            'catatan' => $berkas['catatan'] ?? null
                        ];
                    }

                    // Ringkasan checklist setelah perubahan.
                    $ringkasanSesudah = [];

                    foreach ($checklistSesudah as $berkas) {
                        $ringkasanSesudah[] = [
                            'jenis_berkas_id' => (int) $berkas['jenis_berkas_id'],
                            'nama_berkas' => $berkas['nama_berkas'],
                            'diterima' => isset($berkas['diterima'])
                                ? (int) $berkas['diterima']
                                : 0,
                            'catatan' => $berkas['catatan'] ?? null
                        ];
                    }

                    audit_log(
                        'VERIFY',
                        'Admin memperbarui checklist berkas daftar ulang milik ' .
                            $item['nama_lengkap'] . '.',
                        'daftar_ulang',
                        $id,
                        [
                            'checklist' => $ringkasanSebelum,
                            'status_daftar_ulang' => $item['status_daftar_ulang']
                        ],
                        [
                            'checklist' => $ringkasanSesudah,
                            'status_daftar_ulang' => $itemSesudah['status_daftar_ulang'] ?? null
                        ],
                        $user_id
                    );
                }

            } elseif ($action === 'status') {
                $status  = $this->input->post('status', true);
                $catatan = trim((string) $this->input->post('catatan', true));
                $tanggal = trim((string) $this->input->post('tanggal_kedatangan', true));

                $result = $this->du_model->save_status(
                    $id,
                    $status,
                    $catatan,
                    $tanggal,
                    $user_id
                );

                if ($result['ok']) {
                    $itemSesudah = $this->du_model->get_detail($id);

                    audit_log(
                        'UPDATE',
                        'Admin memperbarui status daftar ulang milik ' .
                            $item['nama_lengkap'] . '.',
                        'daftar_ulang',
                        $id,
                        [
                            'status_daftar_ulang' => $item['status_daftar_ulang'],
                            'tanggal_kedatangan' => $item['tanggal_kedatangan'],
                            'tanggal_selesai' => $item['tanggal_selesai'],
                            'catatan_daftar_ulang' => $item['catatan_daftar_ulang'],
                            'status_pendaftaran' => $item['status_pendaftaran'] ?? null
                        ],
                        [
                            'status_daftar_ulang' => $itemSesudah['status_daftar_ulang'] ?? $status,
                            'tanggal_kedatangan' => $itemSesudah['tanggal_kedatangan'] ?? null,
                            'tanggal_selesai' => $itemSesudah['tanggal_selesai'] ?? null,
                            'catatan_daftar_ulang' => $itemSesudah['catatan_daftar_ulang'] ?? null,
                            'status_pendaftaran' => $itemSesudah['status_pendaftaran'] ?? null
                        ],
                        $user_id
                    );
                }

            } else {
                show_error('Aksi tidak dikenali.', 400);
                return;
            }

            // Proses antrean email hanya setelah model berhasil COMMIT.
            if ($result['ok']) {
                $this->load->helper('psb_email');

                $email = psb_proses_antrean_email(10);

                if ($email['gagal'] > 0) {
                    $this->session->set_flashdata(
                        'email_warning',
                        $email['gagal'] .
                        ' email mengalami kendala pengiriman. Silakan periksa antrean email.'
                    );
                }
            }

            $this->session->set_flashdata(
                $result['ok'] ? 'success' : 'error',
                $result['message']
            );

            redirect('admin/seleksi/daftar-ulang/detail/' . $id);
            return;
        }

        $data = [
            'settings'        => $this->settings,
            'title'           => 'Detail Daftar Ulang',
            'active_menu'     => 'daftar-ulang',
            'item'            => $item,
            'documents'       => $this->du_model->get_checklist($id),
            'payments'        => $this->du_model->get_payments($id),
            'payment_summary' => $this->du_model->get_payment_summary($id),
            'flash_success'   => $this->session->flashdata('success'),
            'flash_error'     => $this->session->flashdata('error'),
        ];

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/seleksi/daftar_ulang/detail', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function simpan_pembayaran($id = 0)
    {
        if ($this->input->method(true) !== 'POST') {
            show_404();
            return;
        }

        $id = (int) $id;
        $item = $this->du_model->get_detail($id);

        if (!$item) {
            show_404();
            return;
        }

        $user_id = (int) $this->session->userdata('user_id');

        $input = [
            'jenis_biaya'   => $this->input->post('jenis_biaya', true),
            'keterangan'    => trim((string) $this->input->post('keterangan', true)),
            'nominal'       => trim((string) $this->input->post('nominal', true)),
            'status'        => $this->input->post('status_bayar', true),
            'metode'        => $this->input->post('metode', true),
            'tanggal_bayar' => trim((string) $this->input->post('tanggal_bayar', true)),
            'catatan'       => trim((string) $this->input->post('catatan_pembayaran', true)),
        ];

        $result = $this->du_model->save_payment($id, $input, $user_id);

        if ($result['ok']) {
            audit_log(
                'CREATE',
                'Admin mencatat pembayaran daftar ulang milik ' .
                    $item['nama_lengkap'] . '.',
                'pembayaran',
                $result['payment_id'] ?? null,
                null,
                [
                    'daftar_ulang_id' => $id,
                    'pendaftaran_id' => (int) $item['pendaftaran_id'],
                    'jenis_biaya' => $input['jenis_biaya'],
                    'keterangan' => $input['keterangan'] !== ''
                        ? $input['keterangan']
                        : null,
                    'nominal' => (float) str_replace(',', '.', $input['nominal']),
                    'status' => $input['status'],
                    'metode' => $input['metode'],
                    'tanggal_bayar' => $result['tanggal_bayar'] ?? null,
                    'nomor_kwitansi' => $result['nomor_kwitansi'] ?? null
                ],
                $user_id
            );
        }

        $this->session->set_flashdata(
            $result['ok'] ? 'success' : 'error',
            $result['message']
        );

        redirect('admin/seleksi/daftar-ulang/detail/' . $id);
    }
}

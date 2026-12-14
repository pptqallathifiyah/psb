
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->library('session');
        $this->load->helper(['url', 'security']);
        $this->load->model('santri/Dashboard_model', 'dashboard_santri');
    }

    public function index()
    {
        $userId = (int) $this->session->userdata('user_id');
        $role   = $this->session->userdata('role');

        if (!$userId) {
            redirect('login');
            return;
        }

        if ($role !== 'calon_santri') {
            if (in_array($role, ['admin', 'superadmin'], true)) {
                redirect('admin/dashboard');
            } else {
                $this->session->sess_destroy();
                redirect('login');
            }

            return;
        }

        // Validasi akun melalui model.
        $user = $this->dashboard_santri->get_user_aktif($userId);

        if (!$user) {
            $this->session->sess_destroy();
            redirect('login');
            return;
        }

        // Data calon santri.
        $calon = $this->dashboard_santri->get_calon_santri($userId);

        if (!$calon) {
            show_error(
                'Data calon santri tidak ditemukan. Silakan hubungi panitia.',
                403
            );
            return;
        }

        // Periode pendaftaran aktif.
        $periodeAktif = $this->dashboard_santri->get_periode_aktif();

        // Pendaftaran terakhir.
        $pendaftaran = $this->dashboard_santri
            ->get_pendaftaran_terakhir($calon->id);

        // Pengumuman dan notifikasi.
        $pengumuman = $this->dashboard_santri->get_pengumuman();
        $notifikasi = $this->dashboard_santri->get_notifikasi($userId);

        $jumlahNotifikasi = $this->dashboard_santri
            ->get_jumlah_notifikasi_belum_dibaca($userId);

        // Jadwal dan hasil seleksi.
        $jadwalSeleksi = [];
        $hasilSeleksi  = [];

        if ($pendaftaran && $pendaftaran->hasil_administrasi === 'lolos') {
            if ($pendaftaran->status_akhir === 'proses') {
                $jadwalSeleksi = $this->dashboard_santri
                    ->get_jadwal_seleksi($pendaftaran->id);
            }

            $hasilSeleksi = $this->dashboard_santri
                ->get_hasil_seleksi($pendaftaran->id);
        }

        // Linimasa aktivitas pendaftaran.
        $linimasaPendaftaran = [];

        if ($pendaftaran) {
            $linimasaPendaftaran = $this->dashboard_santri
                ->get_linimasa_pendaftaran($pendaftaran->id);
        }

        // Aksi utama dashboard.
        $aksi = [
            'judul'     => 'Mulai pendaftaran',
            'deskripsi' => 'Lengkapi formulir untuk mengikuti penerimaan santri baru.',
            'url'       => site_url('santri/pendaftaran'),
            'tersedia'  => (bool) $periodeAktif,
        ];

        if ($pendaftaran) {
            switch ($pendaftaran->status_pendaftaran) {
                case 'draft':
                    $aksi = [
                        'judul'     => 'Lanjutkan pendaftaran',
                        'deskripsi' => 'Formulir belum dikirim. Lanjutkan pengisian data.',
                        'url'       => site_url('santri/pendaftaran'),
                        'tersedia'  => true,
                    ];
                    break;

                case 'terkirim':
                    $aksi = [
                        'judul'     => 'Pendaftaran terkirim',
                        'deskripsi' => 'Pendaftaran menunggu pemeriksaan panitia.',
                        'url'       => site_url('santri/pendaftaran'),
                        'tersedia'  => false,
                    ];
                    break;

                case 'diverifikasi':
                    $aksi = [
                        'judul'     => 'Pendaftaran diverifikasi',
                        'deskripsi' => 'Periksa status administrasi dan seleksi.',
                        'url'       => site_url('santri/pendaftaran'),
                        'tersedia'  => false,
                    ];
                    break;

                case 'selesai':
                    $aksi = [
                        'judul'     => 'Pendaftaran selesai',
                        'deskripsi' => 'Periksa hasil akhir penerimaan santri.',
                        'url'       => site_url('santri/pendaftaran'),
                        'tersedia'  => false,
                    ];
                    break;

                case 'dibatalkan':
                    if (
                        $periodeAktif &&
                        (int) $periodeAktif->id !== (int) $pendaftaran->periode_id
                    ) {
                        $aksi = [
                            'judul'     => 'Daftar pada periode aktif',
                            'deskripsi' => 'Periode baru tersedia untuk pendaftaran.',
                            'url'       => site_url('santri/pendaftaran'),
                            'tersedia'  => true,
                        ];
                    } else {
                        $aksi = [
                            'judul'     => 'Pendaftaran dibatalkan',
                            'deskripsi' => 'Hubungi panitia jika membutuhkan informasi.',
                            'url'       => site_url('santri/pendaftaran'),
                            'tersedia'  => false,
                        ];
                    }
                    break;
            }
        } elseif (!$periodeAktif) {
            $aksi = [
                'judul'     => 'Pendaftaran belum dibuka',
                'deskripsi' => 'Belum ada periode yang aktif saat ini.',
                'url'       => site_url('santri/pendaftaran'),
                'tersedia'  => false,
            ];
        }

        $data = [
            'judul_halaman'         => 'Dashboard',
            'user'                  => $user,
            'calon'                 => $calon,
            'periode'               => $periodeAktif,
            'pendaftaran'           => $pendaftaran,
            'aksi'                  => $aksi,
            'daftarPengumuman'      => $pengumuman,
            'notifikasi'            => $notifikasi,
            'jumlah_notifikasi'     => $jumlahNotifikasi,
            'jadwalSeleksi'         => $jadwalSeleksi,
            'hasilSeleksi'          => $hasilSeleksi,
            'linimasaPendaftaran'   => $linimasaPendaftaran,
        ];

        $this->render('santri/layouts/header', $data);
        $this->render('santri/layouts/sidebar', $data);
        $this->render('santri/dashboard/index', $data);
        $this->render('santri/layouts/bottom_nav', $data);
        $this->render('santri/layouts/footer', $data);
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot_psb_data_service
{
    protected $CI;
    protected $db;
    protected $minimumGroupCount = 5;
    protected $countableStatuses = array(
        'terkirim',
        'diverifikasi',
        'selesai'
    );

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->database();
        $this->db = $this->CI->db;
    }

    /**
     * Jembatan data publik untuk chatbot. Model AI tidak menerima akses SQL
     * langsung; setiap metode hanya memilih kolom yang diizinkan.
     */

    /**
     * Mengambil profil kontak/lokasi publik dari whitelist pengaturan.
     * Tidak membaca pengaturan sistem, kredensial, atau data internal.
     */
    public function getPublicProfile()
    {
        $allowedKeys = array(
            'nama_pesantren', 'alamat_jalan', 'alamat',
            'rt', 'rw', 'desa', 'kecamatan', 'kabupaten',
            'provinsi', 'kode_pos', 'no_hp', 'no_wa',
            'email', 'url_website', 'maps', 'slogan'
        );

        $query = $this->db
            ->select('kunci, nilai')
            ->from('pengaturan')
            ->where_in('kunci', $allowedKeys)
            ->where_in('grup', array('umum', 'kontak', 'identitas'))
            ->get();

        if ($query === false) {
            return $this->databaseError();
        }

        $settings = array();
        foreach ($query->result_array() as $row) {
            $settings[$row['kunci']] = $this->cleanText($row['nilai'] ?? '');
        }

        $pick = function ($key) use ($settings) {
            return isset($settings[$key]) ? trim($settings[$key]) : '';
        };

        $addressParts = array_filter(array(
            $pick('alamat_jalan'),
            $pick('alamat'),
            $pick('rt') !== '' ? 'RT ' . $pick('rt') : '',
            $pick('rw') !== '' ? 'RW ' . $pick('rw') : '',
            $pick('desa'),
            $pick('kecamatan'),
            $pick('kabupaten'),
            $pick('provinsi'),
            $pick('kode_pos')
        ));

        $maps = $pick('maps');
        if ($maps !== '' && !filter_var($maps, FILTER_VALIDATE_URL)) {
            $maps = '';
        }

        $data = array(
            'nama_pesantren' => $pick('nama_pesantren'),
            'alamat_lengkap' => implode(', ', $addressParts),
            'no_hp' => $pick('no_hp'),
            'no_wa' => $pick('no_wa'),
            'email' => $pick('email'),
            'url_website' => $pick('url_website'),
            'maps' => $maps,
            'slogan' => $pick('slogan')
        );

        return array(
            'success' => true,
            'code' => 'PUBLIC_PROFILE_FOUND',
            'message' => 'Informasi publik pesantren berhasil diperoleh.',
            'data' => $data
        );
    }

    public function getOpenPeriods()
    {
        $today = date('Y-m-d');

        $this->db->select(
            'id, nama_periode, tahun_ajaran, gelombang,
             tanggal_mulai, tanggal_selesai,
             tanggal_mulai_seleksi_administrasi,
             tanggal_selesai_seleksi_administrasi,
             tanggal_mulai_daftar_ulang,
             tanggal_selesai_daftar_ulang,
             biaya_pendaftaran, biaya_daftar_ulang,
             status, deskripsi'
        );
        $this->db->from('periode_pendaftaran');
        $this->db->where('tampilkan', 1);
        $this->db->where_in('status', array('dibuka', 'belum_dibuka'));
        $this->db->where('tanggal_selesai >=', $today);
        $this->db->order_by('tahun_ajaran', 'DESC');
        $this->db->order_by('gelombang', 'ASC');

        $query = $this->db->get();

        if ($query === false) {
            return $this->databaseError();
        }

        return $this->successResult(
            $query->result_array(),
            'PERIODS_FOUND',
            'Data periode pendaftaran berhasil diperoleh.'
        );
    }

    public function getPublicSchedules($periodeId = null)
    {
        if ($periodeId !== null) {
            $periodeId = filter_var(
                $periodeId,
                FILTER_VALIDATE_INT,
                array('options' => array('min_range' => 1))
            );

            if ($periodeId === false) {
                return $this->invalidResult(
                    'INVALID_PERIOD',
                    'Periode pendaftaran tidak valid.'
                );
            }
        }

        $today = date('Y-m-d');

        $this->db->select(
            'j.id, j.periode_id, j.nama_seleksi,
             j.tanggal_mulai, j.tanggal_selesai,
             j.status, j.petunjuk,
             p.nama_periode, p.tahun_ajaran, p.gelombang'
        );
        $this->db->from('jadwal_seleksi j');
        $this->db->join(
            'periode_pendaftaran p',
            'p.id = j.periode_id',
            'inner'
        );
        $this->db->where('j.ditampilkan', 1);
        $this->db->where_in('j.status', array('terjadwal', 'dibuka'));
        $this->db->where('p.tampilkan', 1);
        $this->db->where_in('p.status', array('dibuka', 'belum_dibuka'));
        $this->db->where('p.tanggal_selesai >=', $today);
        $this->db->where('j.tanggal_selesai >=', $today);

        if ($periodeId !== null) {
            $this->db->where('j.periode_id', $periodeId);
        }

        $this->db->order_by('j.tanggal_mulai', 'ASC');

        $query = $this->db->get();

        if ($query === false) {
            return $this->databaseError();
        }

        return $this->successResult(
            $query->result_array(),
            'SCHEDULES_FOUND',
            'Data jadwal seleksi berhasil diperoleh.'
        );
    }

    public function getRegistrationDocuments()
    {
        $this->db->select(
            'kode, nama_berkas, deskripsi, wajib,
             format_diizinkan, ukuran_maks_mb, urutan'
        );
        $this->db->from('jenis_berkas_pendaftaran');
        $this->db->where('aktif', 1);
        $this->db->order_by('urutan', 'ASC');

        $query = $this->db->get();

        if ($query === false) {
            return $this->databaseError();
        }

        return $this->successResult(
            $query->result_array(),
            'DOCUMENTS_FOUND',
            'Data persyaratan pendaftaran berhasil diperoleh.'
        );
    }

    public function getPublicAnnouncements($limit = 5)
    {
        $limit = filter_var(
            $limit,
            FILTER_VALIDATE_INT,
            array('options' => array(
                'default' => 5,
                'min_range' => 1,
                'max_range' => 10
            ))
        );

        $now = date('Y-m-d H:i:s');

        $this->db->select(
            'id, judul, slug, ringkasan, isi,
             tanggal_pengumuman, diterbitkan_pada,
             berakhir_pada, prioritas'
        );
        $this->db->from('pengumuman_psb');
        $this->db->where('status', 'terbit');
        $this->db->where('audiens', 'publik');
        $this->db->where('diterbitkan_pada <=', $now);
        $this->db->group_start();
        $this->db->where('berakhir_pada IS NULL', null, false);
        $this->db->or_where('berakhir_pada >=', $now);
        $this->db->group_end();
        $this->db->order_by('prioritas', 'DESC');
        $this->db->order_by('tanggal_pengumuman', 'DESC');
        $this->db->limit($limit);

        $query = $this->db->get();

        if ($query === false) {
            return $this->databaseError();
        }

        $rows = $query->result_array();

        foreach ($rows as &$row) {
            $row['judul'] = $this->cleanText($row['judul']);
            $row['ringkasan'] = $this->cleanText($row['ringkasan']);
            $row['isi'] = $this->cleanText($row['isi']);
        }
        unset($row);

        return $this->successResult(
            $rows,
            'ANNOUNCEMENTS_FOUND',
            'Data pengumuman berhasil diperoleh.'
        );
    }

    public function getRegistrationStatistics($periodeId)
    {
        $periodeId = filter_var(
            $periodeId,
            FILTER_VALIDATE_INT,
            array('options' => array('min_range' => 1))
        );

        if ($periodeId === false) {
            return $this->invalidResult(
                'INVALID_PERIOD',
                'Periode pendaftaran tidak valid.'
            );
        }

        $periodQuery = $this->db
            ->select(
                'id, nama_periode, tahun_ajaran, gelombang'
            )
            ->from('periode_pendaftaran')
            ->where('id', $periodeId)
            ->where('tampilkan', 1)
            ->get();

        if ($periodQuery === false) {
            return $this->databaseError();
        }

        $period = $periodQuery->row_array();

        if (!$period) {
            return array(
                'success' => true,
                'code' => 'NO_PUBLIC_PERIOD',
                'message' => 'Periode publik tidak ditemukan.',
                'data' => null
            );
        }

        $totalQuery = $this->db
            ->select('COUNT(DISTINCT p.id) AS total', false)
            ->from('pendaftaran p')
            ->where('p.periode_id', $periodeId)
            ->where_in(
                'p.status_pendaftaran',
                $this->countableStatuses
            )
            ->get();

        if ($totalQuery === false) {
            return $this->databaseError();
        }

        $totalRow = $totalQuery->row_array();
        $total = (int) ($totalRow['total'] ?? 0);

        if ($total < $this->minimumGroupCount) {
            return array(
                'success' => true,
                'code' => 'STATISTICS_SUPPRESSED',
                'message' => 'Statistik belum dapat ditampilkan.',
                'data' => null
            );
        }

        $groupQuery = $this->db
            ->select(
                'cs.jenjang, COUNT(DISTINCT p.id) AS total',
                false
            )
            ->from('pendaftaran p')
            ->join(
                'calon_santri cs',
                'cs.id = p.calon_santri_id',
                'inner'
            )
            ->where('p.periode_id', $periodeId)
            ->where_in(
                'p.status_pendaftaran',
                $this->countableStatuses
            )
            ->group_by('cs.jenjang')
            ->get();

        if ($groupQuery === false) {
            return $this->databaseError();
        }

        $breakdown = array();
        $canShowBreakdown = true;

        foreach ($groupQuery->result_array() as $row) {
            $count = (int) $row['total'];

            if ($count < $this->minimumGroupCount) {
                $canShowBreakdown = false;
                break;
            }

            $breakdown[] = array(
                'jenjang' => $this->cleanText($row['jenjang']),
                'total' => $count
            );
        }

        if (empty($breakdown)) {
            $canShowBreakdown = false;
        }

        return array(
            'success' => true,
            'code' => 'STATISTICS_FOUND',
            'message' => 'Statistik pendaftaran berhasil diperoleh.',
            'data' => array(
                'periode' => $period,
                'total_pendaftar' => $total,
                'per_jenjang' => $canShowBreakdown
                    ? $breakdown
                    : null,
                'breakdown_available' => $canShowBreakdown,
                'minimum_group_count' => $this->minimumGroupCount
            )
        );
    }

    protected function cleanText($value)
    {
        if (!is_string($value)) {
            return '';
        }

        $value = strip_tags($value);
        $value = html_entity_decode(
            $value,
            ENT_QUOTES | ENT_HTML5,
            'UTF-8'
        );
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);
        $value = preg_replace('/[ \t]+/u', ' ', $value);
        $value = preg_replace('/\n{3,}/u', "\n\n", $value);

        return trim($value);
    }

    protected function successResult($rows, $code, $message)
    {
        $count = count($rows);

        return array(
            'success' => true,
            'code' => $count > 0 ? $code : 'NO_DATA',
            'message' => $message,
            'count' => $count,
            'data' => $rows
        );
    }

    protected function invalidResult($code, $message)
    {
        return array(
            'success' => false,
            'code' => $code,
            'message' => $message,
            'data' => null
        );
    }

    protected function databaseError()
    {
        log_message(
            'error',
            'Chatbot PSB Data Service: database query failed.'
        );

        return array(
            'success' => false,
            'code' => 'DATABASE_ERROR',
            'message' => 'Layanan data PSB sedang mengalami gangguan.',
            'data' => null
        );
    }
}

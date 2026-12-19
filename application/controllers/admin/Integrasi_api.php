<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Integrasi_api extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_admin();
    }

    public function index()
    {
        $data = [
            'title' => 'Integrasi API', 'page_title' => 'Integrasi API',
            'admin_name' => $this->session->userdata('nama_lengkap') ?: $this->session->userdata('username') ?: 'Administrator',
            'admin_role' => $this->session->userdata('role') ?: 'admin',
            'active_menu' => 'integrasi-api', 'active_group' => 'setelan',
            'endpoint_url' => site_url('api/internal/accepted-students'),
            'token_prefix' => $this->setting('api_export_pidi_token_prefix'),
            'is_enabled' => $this->setting('api_export_pidi_enabled') === '1',
            'token_once' => $this->session->flashdata('psb_api_token_once'),
            'reference_gateway_url' => $this->setting('pidi_reference_gateway_url'),
            'reference_gateway_configured' => $this->setting('pidi_reference_gateway_token_ciphertext') !== '',
        ];
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/integrasi_api/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function guide()
    {
        $data = [
            'title' => 'Panduan integrasi API', 'page_title' => 'Panduan integrasi API',
            'admin_name' => $this->session->userdata('nama_lengkap') ?: $this->session->userdata('username') ?: 'Administrator',
            'admin_role' => $this->session->userdata('role') ?: 'admin',
            'active_menu' => 'integrasi-api', 'active_group' => 'setelan',
            'endpoint_url' => site_url('api/internal/accepted-students'),
            'settings_url' => site_url('admin/integrasi-api'),
        ];
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/integrasi_api/guide', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function generate()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $token = 'psb_' . bin2hex(random_bytes(32));
        $userId = (int) ($this->session->userdata('user_id') ?: 0);
        $saved = $this->save_settings([
            'api_export_pidi_token_hash' => hash('sha256', $token),
            'api_export_pidi_token_prefix' => substr($token, 0, 12),
            'api_export_pidi_enabled' => '1',
        ], $userId > 0 ? $userId : NULL);
        if (!$saved) {
            $this->session->set_flashdata('error', 'Credential gagal dibuat. Coba lagi.');
            redirect('admin/integrasi-api');
            return;
        }
        $this->session->set_flashdata('success', 'Credential baru aktif. Salin sekarang dan masukkan pada Integrasi aplikasi di API Gateway.');
        $this->session->set_flashdata('psb_api_token_once', $token);
        redirect('admin/integrasi-api');
    }

    public function revoke()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $userId = (int) ($this->session->userdata('user_id') ?: 0);
        $saved = $this->save_settings([
            'api_export_pidi_token_hash' => '',
            'api_export_pidi_token_prefix' => '',
            'api_export_pidi_enabled' => '0',
        ], $userId > 0 ? $userId : NULL);
        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? 'Credential ekspor PSB telah dicabut.' : 'Credential gagal dicabut. Coba lagi.');
        redirect('admin/integrasi-api');
    }

    public function save_reference_connection()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $url = rtrim(trim((string) $this->input->post('reference_gateway_url', TRUE)), '/');
        $token = trim((string) $this->input->post('reference_gateway_token'));
        if (!$this->valid_gateway_operation_url($url)) {
            $this->session->set_flashdata('error', 'URL operasi katalog referensi API Gateway tidak valid. Gunakan HTTPS, kecuali localhost.');
            redirect('admin/integrasi-api');
            return;
        }
        $values = ['pidi_reference_gateway_url' => $url];
        if ($token !== '') {
            if (!preg_match('/^gw_[a-f0-9]{64}$/i', $token)) {
                $this->session->set_flashdata('error', 'Credential operasi API Gateway tidak valid.');
                redirect('admin/integrasi-api');
                return;
            }
            $this->load->library('encryption');
            $encrypted = $this->encryption->encrypt($token);
            if (!is_string($encrypted) || $encrypted === '') {
                $this->session->set_flashdata('error', 'Credential referensi gagal dienkripsi. Periksa encryption key PSB.');
                redirect('admin/integrasi-api');
                return;
            }
            $values['pidi_reference_gateway_token_ciphertext'] = base64_encode($encrypted);
        }
        if ($this->setting('pidi_reference_gateway_token_ciphertext') === '' && $token === '') {
            $this->session->set_flashdata('error', 'Credential API Gateway wajib diisi saat konfigurasi pertama.');
            redirect('admin/integrasi-api');
            return;
        }
        $userId = (int) ($this->session->userdata('user_id') ?: 0);
        if (!$this->save_settings($values, $userId > 0 ? $userId : NULL)) {
            $this->session->set_flashdata('error', 'Koneksi referensi PIDI gagal disimpan.');
        } else {
            $this->session->set_flashdata('success', 'Koneksi katalog referensi PIDI berhasil disimpan.');
        }
        redirect('admin/integrasi-api');
    }

    /** Pull one bounded page from the generic API Gateway operation and upsert the local cache. */
    public function sync_references()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $type = strtolower(trim((string) $this->input->post('type', TRUE)));
        $after = trim((string) $this->input->post('after', TRUE));
        $tables = [
            'wilayah' => 'ref_wilayah', 'agama' => 'ref_agama', 'pendidikan' => 'ref_pendidikan',
            'pekerjaan' => 'ref_pekerjaan', 'status_kepegawaian' => 'ref_status_kepegawaian',
            'jenis_gtk' => 'ref_jenis_gtk', 'rentang_penghasilan' => 'ref_rentang_penghasilan',
        ];
        if (!isset($tables[$type])) return $this->json_reference_sync(['error' => 'Jenis referensi tidak dikenal.'], 400);
        if (!$this->db->table_exists($tables[$type])) return $this->json_reference_sync(['error' => 'Tabel cache ' . $tables[$type] . ' belum tersedia. Jalankan SQL pembaruan PSB terlebih dahulu.'], 503);

        $url = rtrim($this->setting('pidi_reference_gateway_url'), '/');
        $token = $this->decrypt_reference_token($this->setting('pidi_reference_gateway_token_ciphertext'));
        if (!$this->valid_gateway_operation_url($url) || $token === '') return $this->json_reference_sync(['error' => 'Koneksi katalog referensi PIDI belum dikonfigurasi.'], 503);
        if (!function_exists('curl_init')) return $this->json_reference_sync(['error' => 'Ekstensi PHP cURL belum aktif.'], 503);

        $requestUrl = $url . '?' . http_build_query(['type' => $type, 'after' => $after, 'limit' => 1000]);
        $curl = curl_init($requestUrl);
        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => TRUE, CURLOPT_FOLLOWLOCATION => FALSE,
            CURLOPT_CONNECTTIMEOUT => 8, CURLOPT_TIMEOUT => 30,
            CURLOPT_SSL_VERIFYPEER => TRUE, CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_HTTPHEADER => ['Accept: application/json', 'Authorization: Bearer ' . $token],
        ]);
        $body = curl_exec($curl);
        $httpStatus = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $curlError = curl_error($curl);
        curl_close($curl);
        if (!is_string($body) || $httpStatus < 200 || $httpStatus >= 300) {
            log_message('error', 'PSB reference sync gateway request failed: HTTP ' . $httpStatus . ' ' . $curlError);
            $gatewayError = is_string($body) ? json_decode($body, TRUE) : NULL;
            if ($httpStatus === 404) {
                $message = 'Operasi pada URL yang disimpan tidak ditemukan atau tidak aktif di API Gateway. Periksa kode operasi, pasangan aplikasi, dan status aktifnya.';
            } elseif ($httpStatus === 401) {
                $message = 'Credential operasi API Gateway ditolak. Salin ulang credential gw_ dari operasi yang aktif.';
            } elseif (is_array($gatewayError) && !empty($gatewayError['message'])) {
                $message = 'API Gateway: ' . mb_substr((string) $gatewayError['message'], 0, 240, 'UTF-8');
            } else {
                $message = 'API Gateway gagal memuat katalog referensi (HTTP ' . $httpStatus . '). Periksa endpoint dan konfigurasi operasi.';
            }
            return $this->json_reference_sync(['error' => $message], 502);
        }
        $payload = json_decode($body, TRUE);
        if (!is_array($payload) || ($payload['type'] ?? '') !== $type || !isset($payload['data']) || !is_array($payload['data'])) {
            return $this->json_reference_sync(['error' => 'Respons katalog referensi dari PIDI tidak valid.'], 502);
        }

        $this->db->trans_begin();
        try {
            $this->upsert_reference_page($type, $tables[$type], $payload['data']);
            if ($this->db->trans_status() === FALSE) throw new RuntimeException('Database menolak pembaruan cache referensi.');
            $this->db->trans_commit();
        } catch (Throwable $exception) {
            $this->db->trans_rollback();
            log_message('error', 'PSB reference catalog upsert failed: ' . $exception->getMessage());
            return $this->json_reference_sync(['error' => 'Cache referensi gagal diperbarui. ' . $exception->getMessage()], 500);
        }
        return $this->json_reference_sync([
            'type' => $type, 'count' => count($payload['data']),
            'next_cursor' => $payload['next_cursor'] ?? NULL,
            'has_more' => (bool) ($payload['has_more'] ?? FALSE),
            'csrf_name' => $this->security->get_csrf_token_name(), 'csrf_hash' => $this->security->get_csrf_hash(),
        ], 200);
    }

    private function valid_gateway_operation_url($url)
    {
        if (!filter_var($url, FILTER_VALIDATE_URL)) return FALSE;
        $parts = parse_url($url);
        if (!is_array($parts) || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])) return FALSE;
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));
        return $scheme === 'https' || ($scheme === 'http' && in_array($host, ['localhost', '127.0.0.1', '::1'], TRUE));
    }

    private function upsert_reference_page($type, $table, array $rows)
    {
        if (!$rows) return;
        $now = date('Y-m-d H:i:s');
        $records = [];
        if ($type === 'wilayah') {
            $keys = [];
            foreach ($rows as $row) {
                if (!is_array($row) || empty($row['code']) || !isset($row['name'], $row['level'])) throw new RuntimeException('Baris wilayah tidak lengkap.');
                $keys[] = (string) $row['code'];
                if (!empty($row['parent_code'])) $keys[] = (string) $row['parent_code'];
            }
            $existingRows = $this->db->select('id, code')->from('ref_wilayah')->where_in('code', array_values(array_unique($keys)))->get()->result_array();
            $idByCode = [];
            foreach ($existingRows as $existing) $idByCode[(string) $existing['code']] = (string) $existing['id'];
            foreach ($rows as $row) {
                $code = (string) $row['code'];
                $parentCode = (string) ($row['parent_code'] ?? '');
                $parentId = $parentCode === '' ? NULL : ($idByCode[$parentCode] ?? $parentCode);
                if ($parentCode !== '' && !isset($idByCode[$parentCode])) {
                    $parentExists = $this->db->select('id')->from('ref_wilayah')->where('code', $parentCode)->limit(1)->get()->row_array();
                    if (!$parentExists) throw new RuntimeException('Wilayah induk belum tersedia untuk kode ' . $code);
                    $parentId = (string) $parentExists['id'];
                    $idByCode[$parentCode] = $parentId;
                }
                $id = $idByCode[$code] ?? ('psb' . substr(hash('sha256', $code), 0, 17));
                $idByCode[$code] = $id;
                $records[] = ['id' => $id, 'code' => $code, 'parent_id' => $parentId, 'name' => (string) $row['name'], 'level' => (int) $row['level'], 'is_active' => (int) ($row['is_active'] ?? 1), 'created_at' => $now, 'updated_at' => $now];
            }
        } else {
            $labelFields = [
                'agama' => ['biodata_santri' => ['agama']],
                'pendidikan' => ['data_orang_tua' => ['pendidikan_ayah', 'pendidikan_ibu', 'pendidikan_wali']],
                'pekerjaan' => ['data_orang_tua' => ['pekerjaan_ayah', 'pekerjaan_ibu', 'pekerjaan_wali']],
            ];
            if (isset($labelFields[$type])) {
                $codes = array_values(array_filter(array_map(function ($row) { return (string) ($row['code'] ?? ''); }, $rows)));
                $oldRows = $this->db->select('code, name')->from($table)->where_in('code', $codes)->get()->result_array();
                $oldNames = [];
                foreach ($oldRows as $oldRow) $oldNames[(string) $oldRow['code']] = (string) $oldRow['name'];
                foreach ($rows as $row) {
                    $code = (string) $row['code'];
                    $oldName = $oldNames[$code] ?? '';
                    $newName = (string) $row['name'];
                    if ($oldName === '' || $oldName === $newName) continue;
                    foreach ($labelFields[$type] as $dataTable => $fields) {
                        foreach ($fields as $field) $this->db->where($field, $oldName)->update($dataTable, [$field => $newName]);
                    }
                }
            }
            if ($type === 'rentang_penghasilan') {
                $codes = array_values(array_filter(array_map(function ($row) { return (string) ($row['code'] ?? ''); }, $rows)));
                $oldRows = $this->db->select('code, numeric_value')->from($table)->where_in('code', $codes)->get()->result_array();
                $oldValues = [];
                foreach ($oldRows as $oldRow) $oldValues[(string) $oldRow['code']] = $oldRow['numeric_value'];
                foreach ($rows as $row) {
                    $code = (string) $row['code'];
                    $oldValue = $oldValues[$code] ?? NULL;
                    $newValue = $row['numeric_value'] ?? NULL;
                    if ($oldValue === NULL || $newValue === NULL || (float) $oldValue === (float) $newValue) continue;
                    foreach (['penghasilan_ayah', 'penghasilan_ibu', 'penghasilan_wali'] as $field) {
                        $this->db->where($field, $oldValue)->update('data_orang_tua', [$field => $newValue]);
                    }
                }
            }
            foreach ($rows as $row) {
                if (!is_array($row) || empty($row['code']) || !isset($row['name'])) throw new RuntimeException('Baris katalog tidak lengkap.');
                $record = ['code' => (string) $row['code'], 'name' => (string) $row['name'], 'sort_order' => (int) ($row['sort_order'] ?? 0), 'is_active' => (int) ($row['is_active'] ?? 1), 'created_at' => $now, 'updated_at' => $now];
                if ($type === 'rentang_penghasilan') $record['numeric_value'] = $row['numeric_value'] ?? NULL;
                $records[] = $record;
            }
        }

        $fields = array_keys($records[0]);
        $valuesSql = [];
        foreach ($records as $record) {
            $valuesSql[] = '(' . implode(',', array_map(function ($field) use ($record) {
                return $record[$field] === NULL ? 'NULL' : $this->db->escape($record[$field]);
            }, $fields)) . ')';
        }
        $updates = array_values(array_filter($fields, function ($field) { return !in_array($field, ['id', 'code', 'created_at'], TRUE); }));
        $updateSql = implode(', ', array_map(function ($field) { return '`' . $field . '` = VALUES(`' . $field . '`)'; }, $updates));
        $sql = 'INSERT INTO `' . $table . '` (`' . implode('`,`', $fields) . '`) VALUES ' . implode(',', $valuesSql) . ' ON DUPLICATE KEY UPDATE ' . $updateSql;
        if (!$this->db->query($sql)) throw new RuntimeException('Database menolak satu batch referensi.');
    }

    private function decrypt_reference_token($encoded)
    {
        if (!is_string($encoded) || $encoded === '') return '';
        $ciphertext = base64_decode($encoded, TRUE);
        if (!is_string($ciphertext) || $ciphertext === '') return '';
        $this->load->library('encryption');
        $plain = $this->encryption->decrypt($ciphertext);
        return is_string($plain) ? $plain : '';
    }

    private function json_reference_sync(array $payload, $status)
    {
        $payload['csrf_name'] = $this->security->get_csrf_token_name();
        $payload['csrf_hash'] = $this->security->get_csrf_hash();
        return $this->output->set_status_header((int) $status)->set_content_type('application/json', 'utf-8')
            ->set_header('Cache-Control: no-store, private')
            ->set_output(json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    private function setting($key)
    {
        $row = $this->db->select('nilai')->from('pengaturan')->where('kunci', $key)->limit(1)->get()->row_array();
        return is_array($row) ? (string) ($row['nilai'] ?? '') : '';
    }

    private function save_settings(array $values, $userId)
    {
        $this->db->trans_begin();
        foreach ($values as $key => $value) {
            $existing = $this->db->select('id')->from('pengaturan')->where('kunci', $key)->limit(1)->get()->row_array();
            $record = [
                'kunci' => $key, 'nilai' => $value, 'tipe' => 'text', 'grup' => 'integrasi_api',
                'label' => $key, 'keterangan' => 'Credential integrasi server-ke-server.',
                'updated_by' => $userId, 'updated_at' => date('Y-m-d H:i:s'),
            ];
            if ($existing) $this->db->where('id', (int) $existing['id'])->update('pengaturan', $record);
            else $this->db->insert('pengaturan', $record);
            if ($this->db->trans_status() === FALSE) { $this->db->trans_rollback(); return FALSE; }
        }
        if ($this->db->trans_status() === FALSE) { $this->db->trans_rollback(); return FALSE; }
        return $this->db->trans_commit();
    }

    private function require_admin()
    {
        if (!$this->session->userdata('is_logged_in') || !in_array((string) $this->session->userdata('role'), ['admin', 'superadmin'], TRUE)) {
            $this->session->set_flashdata('auth_error', 'Silakan masuk menggunakan akun administrator.');
            redirect('login');
            exit;
        }
    }
}

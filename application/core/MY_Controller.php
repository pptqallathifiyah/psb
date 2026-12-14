
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
    public $settings = [];

    /**
     * Simpan filter halaman daftar secara terpisah per menu.
     * Parameter halaman (page) sengaja tidak disimpan agar saat kembali
     * pengguna selalu mulai dari halaman pertama dengan filter yang sama.
     */
    protected function remember_admin_filters($key, array $defaults, $perPage = null)
    {
        $sessionKey = 'admin_filters_' . preg_replace('/[^a-z0-9_]/i', '_', $key);
        $saved = $this->session->userdata($sessionKey);
        $saved = is_array($saved) ? $saved : [];
        $query = $this->input->get(null, true);
        $query = is_array($query) ? $query : [];

        if (($query['_reset_filter'] ?? '') === '1') {
            $this->session->unset_userdata($sessionKey);
            return ['filters' => $defaults, 'per_page' => $perPage ?: '10'];
        }

        $filterSubmitted = false;
        foreach (array_keys($defaults) as $name) {
            if (array_key_exists($name, $query)) {
                $filterSubmitted = true;
                break;
            }
        }

        if ($filterSubmitted) {
            // Form filter GET mengirim seluruh kontrol bernama; field kosong
            // tetap berarti pengguna sengaja mengosongkan filter tersebut.
            $filters = $defaults;
            foreach ($defaults as $name => $default) {
                if (array_key_exists($name, $query)) {
                    $filters[$name] = $query[$name];
                }
            }
        } else {
            $filters = array_merge($defaults, is_array($saved['filters'] ?? null) ? $saved['filters'] : []);
        }

        foreach ($filters as $name => $value) {
            if (is_scalar($value) || $value === null) {
                $filters[$name] = trim((string) $value);
            } else {
                $filters[$name] = $defaults[$name];
            }
        }

        $allowedPerPage = ['10', '25', '50', '100', 'all'];
        if ($perPage !== null) {
            $requested = (string) ($query['per_page'] ?? '');
            $stored = (string) ($saved['per_page'] ?? '10');
            $selectedPerPage = $requested !== '' ? $requested : $stored;
            if (!in_array($selectedPerPage, $allowedPerPage, true)) {
                $selectedPerPage = '10';
            }
        } else {
            $selectedPerPage = null;
        }

        $state = ['filters' => $filters];
        if ($selectedPerPage !== null) {
            $state['per_page'] = $selectedPerPage;
        }
        $this->session->set_userdata($sessionKey, $state);

        return ['filters' => $filters, 'per_page' => $selectedPerPage];
    }

    public function __construct() {
        parent::__construct();
        $this->load->model('admin/Setelan_website_model');
        $this->settings = $this->Setelan_website_model->get_all_settings();

    }

    protected function render($view, $data = []) {
        $data['settings'] = $this->settings;

        $this->load->view($view, $data);
    }
}

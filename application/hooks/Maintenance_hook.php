<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maintenance_hook
{
    /**
     * Dijalankan di post_controller_constructor (session & database sudah bisa dipakai).
     *
     * Lolos jika:
     *  - maintenance tidak aktif
     *  - user sudah login sebagai admin/superadmin
     *  - sedang membuka Auth::login / login_process / logout (agar admin tetap bisa masuk)
     * Selain itu -> tampilkan halaman 503.
     */
    public function check()
    {
        $CI =& get_instance();
        $CI->load->library('maintenance');

        $info = $CI->maintenance->info();
        if (!$info['active']) {
            return;
        }

        $CI->load->library('session');
        $role = (string) $CI->session->userdata('role');
        if ($CI->session->userdata('is_logged_in') && Maintenance::is_admin_role($role)) {
            return;
        }

        $class  = strtolower((string) $CI->router->class);
        $method = strtolower((string) $CI->router->method);
        if ($class === 'auth' && in_array($method, ['login', 'login_process', 'logout'], TRUE)) {
            return;
        }

        $CI->load->helper('url');
        $retry = $info['sampai_ts'] ? max(60, $info['sampai_ts'] - time()) : 3600;

        $CI->output->set_status_header(503);
        $CI->output->set_header('Retry-After: ' . (int) $retry);
        $CI->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');

        $CI->load->view('maintenance_page', [
            'info'      => $info,
            'logged_in' => (bool) $CI->session->userdata('is_logged_in'),
        ]);
        $CI->output->_display();
        exit;
    }
}
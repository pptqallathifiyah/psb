<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Serves announcement attachments only after checking their audience. */
class Pengumuman_file extends CI_Controller
{
    public function publik($id = 0)
    {
        $this->serve((int) $id, 'publik');
    }

    public function pendaftar($id = 0)
    {
        if (
            !$this->session->userdata('user_id') ||
            $this->session->userdata('role') !== 'calon_santri'
        ) {
            show_404();
            return;
        }

        $this->load->model('santri/Dashboard_model', 'dashboard_santri');
        if (!$this->dashboard_santri->get_user_aktif((int) $this->session->userdata('user_id'))) {
            show_404();
            return;
        }

        $this->serve((int) $id, ['publik', 'pendaftar']);
    }

    public function admin($id = 0)
    {
        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)
        ) {
            show_404();
            return;
        }

        $this->serve((int) $id, ['publik', 'pendaftar'], false);
    }

    private function serve($id, $audience, $publishedOnly = true)
    {
        if ($id <= 0) {
            show_404();
            return;
        }

        $this->load->database();
        $row = $this->db->select('audiens, status, diterbitkan_pada, berakhir_pada, file_path, file_name')
            ->where('id', $id)
            ->get('pengumuman_psb')
            ->row();

        if (!$row || !in_array($row->audiens, (array) $audience, true) || empty($row->file_path)) {
            show_404();
            return;
        }

        $now = date('Y-m-d H:i:s');
        if ($publishedOnly && (
            $row->status !== 'terbit' ||
            ($row->diterbitkan_pada && $row->diterbitkan_pada > $now) ||
            ($row->berakhir_pada && $row->berakhir_pada < $now)
        )) {
            show_404();
            return;
        }

        $directory = realpath(FCPATH . 'uploads/pengumuman');
        $filename = basename(str_replace('\\', '/', $row->file_path));
        $path = $directory ? realpath($directory . DIRECTORY_SEPARATOR . $filename) : false;
        if (!$directory || !$path || strpos($path, $directory . DIRECTORY_SEPARATOR) !== 0 || !is_file($path)) {
            show_404();
            return;
        }

        $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
        $mime = $finfo ? finfo_file($finfo, $path) : 'application/octet-stream';
        if ($finfo) finfo_close($finfo);
        $downloadName = preg_replace('/[\r\n"\\\\]/', '', basename((string) $row->file_name));
        if ($downloadName === '') $downloadName = $filename;

        $this->output->set_content_type($mime ?: 'application/octet-stream');
        $this->output->set_header('Content-Disposition: inline; filename="' . $downloadName . '"');
        $this->output->set_header('X-Content-Type-Options: nosniff');
        $this->output->set_header('Cache-Control: private, no-store, max-age=0');
        readfile($path);
        exit;
    }
}

<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Pengumuman extends MY_Controller
{
    private $statuses = ['draft', 'terbit', 'arsip'];
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Pengumuman_model', 'pengumuman');
        if (!$this->session->userdata('is_logged_in') || !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)) {
            redirect('login'); exit;
        }
    }

    public function index()
    {
        $filters = $this->remember_admin_filters('pengumuman', [
            'q' => '', 'status' => '', 'audiens' => '',
        ])['filters'];
        if (!in_array($filters['status'], ['', 'draft', 'terbit', 'arsip'], true)) $filters['status'] = '';
        if (!in_array($filters['audiens'], ['', 'publik', 'pendaftar'], true)) $filters['audiens'] = '';
        $data = ['title'=>'Pengumuman', 'rows'=>$this->pengumuman->get_all($filters), 'filters'=>$filters,
            'success'=>$this->session->flashdata('success'), 'error'=>$this->session->flashdata('error'),
            'active_menu'=>'pengumuman', 'active_group'=>''];
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/pengumuman/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function tambah() { $this->form_page(null); }
    public function edit($id = 0) { $row = $this->pengumuman->get_by_id((int)$id); if (!$row) { show_404(); return; } $this->form_page($row); }

    private function form_page($row)
    {
        $data = ['title'=>$row ? 'Edit Pengumuman' : 'Tambah Pengumuman', 'row'=>$row,
            'success'=>$this->session->flashdata('success'), 'error'=>$this->session->flashdata('error'),
            'active_menu'=>'pengumuman', 'active_group'=>''];
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/pengumuman/form', $data);
        $this->render('admin/layouts/footer', $data);
    }


    /**
     * Sanitasi HTML isi pengumuman.
     */
    private function sanitize_pengumuman_html($html)
    {
        $config = HTMLPurifier_Config::createDefault();

        $config->set('Core.Encoding', 'UTF-8');

        $config->set(
            'HTML.Allowed',
            'p,br,strong,b,em,i,u,s,ul,ol,li,' .
            'h1,h2,h3,h4,blockquote,hr,' .
            'a[href|title|target|rel],' .
            'table,thead,tbody,tfoot,tr,th[colspan|rowspan],td[colspan|rowspan],' .
            'span[style],p[style],h1[style],h2[style],h3[style],h4[style]'
        );

        $config->set(
            'CSS.AllowedProperties',
            [
                'text-align',
                'color',
                'background-color',
                'font-size',
                'font-weight',
                'font-style',
                'text-decoration',
            ]
        );

        $config->set('HTML.SafeIframe', false);
        $config->set('URI.DisableExternalResources', true);

        $purifier = new HTMLPurifier($config);

        return $purifier->purify((string) $html);
    }

    public function simpan()
    {
        if ($this->input->method(TRUE) !== 'POST') { show_404(); return; }
        $id = (int)$this->input->post('id');
        $existing = $id ? $this->pengumuman->get_by_id($id) : null;
        $dataSebelum = null;

        if ($existing) {
            $dataSebelum = [
                'nomor_pengumuman' => $existing->nomor_pengumuman,
                'judul' => $existing->judul,
                'slug' => $existing->slug,
                'ringkasan' => $existing->ringkasan,
                'panjang_isi' => strlen((string)$existing->isi),
                'tanggal_pengumuman' => $existing->tanggal_pengumuman,
                'status' => $existing->status,
                'audiens' => $existing->audiens,
                'prioritas' => $existing->prioritas,
                'diterbitkan_pada' => $existing->diterbitkan_pada,
                'berakhir_pada' => $existing->berakhir_pada,
                'file_path' => $existing->file_path,
                'file_name' => $existing->file_name,
                'file_mime' => $existing->file_mime,
                'file_size' => $existing->file_size,
            ];
        }
        if ($id && !$existing) { show_404(); return; }
        $this->form_validation->set_rules('judul', 'Judul', 'required|trim|max_length[220]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[draft,terbit,arsip]');
        $this->form_validation->set_rules('audiens', 'Audiens pengumuman', 'required|in_list[publik,pendaftar]');
        $this->form_validation->set_rules('nomor_pengumuman', 'Nomor pengumuman', 'trim|max_length[80]');
        $this->form_validation->set_rules('ringkasan', 'Ringkasan', 'trim|max_length[1000]');
        if (!$this->form_validation->run()) { $this->session->set_flashdata('error', strip_tags(validation_errors(' ', ' '))); redirect($id ? 'admin/pengumuman/edit/'.$id : 'admin/pengumuman/tambah'); return; }

        $judul = trim((string)$this->input->post('judul', true));
        $slugInput = trim((string)$this->input->post('slug', true));
        $slug = $this->pengumuman->unique_slug($this->slugify($slugInput !== '' ? $slugInput : $judul), $id);
        $filePath = $existing ? $existing->file_path : null;
        $fileName = $existing ? $existing->file_name : null;
        $fileMime = $existing ? $existing->file_mime : null;
        $fileSize = $existing ? $existing->file_size : null;
        $fileUploaded = false;
        $uploadedFileData = null;
        if (!empty($_FILES['lampiran']['name'])) {
            $dir = FCPATH.'uploads/pengumuman/';
            if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) { $this->session->set_flashdata('error', 'Folder lampiran tidak dapat dibuat.'); redirect($id ? 'admin/pengumuman/edit/'.$id : 'admin/pengumuman/tambah'); return; }
            $cfg = ['upload_path'=>$dir, 'allowed_types'=>'pdf|jpg|jpeg|png|webp', 'max_size'=>10240, 'encrypt_name'=>true, 'remove_spaces'=>true, 'detect_mime'=>true, 'mod_mime_fix'=>true];
            $this->upload->initialize($cfg, true);
            if (!$this->upload->do_upload('lampiran')) { $this->session->set_flashdata('error', strip_tags($this->upload->display_errors('', ' '))); redirect($id ? 'admin/pengumuman/edit/'.$id : 'admin/pengumuman/tambah'); return; }
            $f = $this->upload->data();
            $fileUploaded = true;
            $uploadedFileData = [
                'file_path' => 'uploads/pengumuman/'.$f['file_name'],
                'file_name' => $f['client_name'],
                'file_mime' => $f['file_type'],
                'file_size' => (int)$f['file_size'] * 1024,
            ];
            if (!in_array(strtolower($f['file_ext']), ['.pdf','.jpg','.jpeg','.png','.webp'], true)) { @unlink($f['full_path']); $this->session->set_flashdata('error','Format lampiran tidak diizinkan.'); redirect($id ? 'admin/pengumuman/edit/'.$id : 'admin/pengumuman/tambah'); return; }
            $filePath = 'uploads/pengumuman/'.$f['file_name']; $fileName = $f['client_name']; $fileMime = $f['file_type']; $fileSize = (int)$f['file_size'] * 1024;
        }
        $publish = trim((string)$this->input->post('diterbitkan_pada', true));
        $end = trim((string)$this->input->post('berakhir_pada', true));
        $publish = $publish !== '' ? str_replace('T', ' ', $publish) . (strlen($publish) === 16 ? ':00' : '') : null;
        $end = $end !== '' ? str_replace('T', ' ', $end) . (strlen($end) === 16 ? ':00' : '') : null;
        if ($this->input->post('status', true) === 'terbit' && !$publish) $publish = date('Y-m-d H:i:s');
        $audiens = $this->input->post('audiens', true);
        $payload = [
            'nomor_pengumuman'=>trim((string)$this->input->post('nomor_pengumuman', true)) ?: null,
            'judul'=>$judul, 'slug'=>$slug,
            'ringkasan'=>trim((string)$this->input->post('ringkasan', true)) ?: null,
            'isi' => $this->sanitize_pengumuman_html(
                $this->input->post('isi', false)
            ),
            'tanggal_pengumuman'=>trim((string)$this->input->post('tanggal_pengumuman', true)) ?: date('Y-m-d'),
            'status'=>$this->input->post('status', true),
            'audiens'=>$audiens,
            'prioritas'=>(int)$this->input->post('prioritas'),
            'diterbitkan_pada'=>$publish, 'berakhir_pada'=>$end,
            'file_path'=>$filePath, 'file_name'=>$fileName, 'file_mime'=>$fileMime, 'file_size'=>$fileSize,
            'dibuat_oleh'=>(int)$this->session->userdata('user_id') ?: null,
        ];
        $saved = $this->pengumuman->save($payload, $id);

        if ($saved) {
            $pengumumanSesudah = $this->pengumuman->get_by_id($saved);

            $dataSesudah = null;

            if ($pengumumanSesudah) {
                $dataSesudah = [
                    'nomor_pengumuman' => $pengumumanSesudah->nomor_pengumuman,
                    'judul' => $pengumumanSesudah->judul,
                    'slug' => $pengumumanSesudah->slug,
                    'ringkasan' => $pengumumanSesudah->ringkasan,
                    'panjang_isi' => strlen((string)$pengumumanSesudah->isi),
                    'tanggal_pengumuman' => $pengumumanSesudah->tanggal_pengumuman,
                    'status' => $pengumumanSesudah->status,
                    'audiens' => $pengumumanSesudah->audiens,
                    'prioritas' => $pengumumanSesudah->prioritas,
                    'diterbitkan_pada' => $pengumumanSesudah->diterbitkan_pada,
                    'berakhir_pada' => $pengumumanSesudah->berakhir_pada,
                    'file_path' => $pengumumanSesudah->file_path,
                    'file_name' => $pengumumanSesudah->file_name,
                    'file_mime' => $pengumumanSesudah->file_mime,
                    'file_size' => $pengumumanSesudah->file_size,
                ];
            }

            $userId = (int)$this->session->userdata('user_id');

            // Audit pembuatan atau perubahan pengumuman
            audit_log(
                $id ? 'UPDATE' : 'CREATE',
                $id
                    ? 'Admin memperbarui pengumuman: '.$judul
                    : 'Admin menambahkan pengumuman: '.$judul,
                'pengumuman_psb',
                (int)$saved,
                $dataSebelum,
                $dataSesudah,
                $userId
            );

            // Audit upload lampiran
            if ($fileUploaded && $uploadedFileData) {
                audit_log(
                    'UPLOAD',
                    'Admin mengunggah lampiran pengumuman: '.$judul,
                    'pengumuman_psb',
                    (int)$saved,
                    $existing ? [
                        'file_path' => $existing->file_path,
                        'file_name' => $existing->file_name,
                    ] : null,
                    $uploadedFileData,
                    $userId
                );
            }

            $this->session->set_flashdata(
                'success',
                $id ? 'Pengumuman berhasil diperbarui.' : 'Pengumuman berhasil ditambahkan.'
            );

            redirect('admin/pengumuman/edit/'.$saved);
        } else {
            $this->session->set_flashdata(
                'error',
                'Pengumuman gagal disimpan. Pastikan migrasi database sudah dijalankan.'
            );

            redirect($id ? 'admin/pengumuman/edit/'.$id : 'admin/pengumuman/tambah');
        }
    }

    public function status($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $id = (int)$id;
        $status = trim((string)$this->input->post('status', true));

        $row = $this->pengumuman->get_by_id($id);

        if (!in_array($status, $this->statuses, true) || !$row) {
            $this->session->set_flashdata(
                'error',
                'Status atau data pengumuman tidak valid.'
            );
        } else {
            $statusSebelum = $row->status;

            if ($this->pengumuman->set_status($id, $status)) {
                $pengumumanSesudah = $this->pengumuman->get_by_id($id);

                // Audit hanya jika status benar-benar berubah
                if ($statusSebelum !== $status) {
                    audit_log(
                        'UPDATE',
                        'Admin mengubah status pengumuman "'.$row->judul.'" dari '.$statusSebelum.' menjadi '.$status.'.',
                        'pengumuman_psb',
                        $id,
                        [
                            'status' => $statusSebelum,
                        ],
                        [
                            'status' => $pengumumanSesudah
                                ? $pengumumanSesudah->status
                                : $status,
                        ],
                        (int)$this->session->userdata('user_id')
                    );
                }

                $this->session->set_flashdata(
                    'success',
                    'Status pengumuman berhasil diubah.'
                );
            } else {
                $this->session->set_flashdata(
                    'error',
                    'Status pengumuman gagal diubah.'
                );
            }
        }

        redirect('admin/pengumuman');
    }

    public function hapus($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
            return;
        }

        $id = (int)$id;
        $row = $this->pengumuman->get_by_id($id);

        if (!$row) {
            $this->session->set_flashdata(
                'error',
                'Pengumuman tidak ditemukan.'
            );

            redirect('admin/pengumuman');
            return;
        }

        if ($this->pengumuman->delete($id)) {

            // Snapshot sebelum penghapusan
            $dataSebelum = [
                'nomor_pengumuman' => $row->nomor_pengumuman,
                'judul' => $row->judul,
                'slug' => $row->slug,
                'ringkasan' => $row->ringkasan,
                'panjang_isi' => strlen((string)$row->isi),
                'tanggal_pengumuman' => $row->tanggal_pengumuman,
                'status' => $row->status,
                'prioritas' => $row->prioritas,
                'diterbitkan_pada' => $row->diterbitkan_pada,
                'berakhir_pada' => $row->berakhir_pada,
                'file_path' => $row->file_path,
                'file_name' => $row->file_name,
                'file_mime' => $row->file_mime,
                'file_size' => $row->file_size,
            ];

            audit_log(
                'DELETE',
                'Admin menghapus pengumuman: '.$row->judul,
                'pengumuman_psb',
                $id,
                $dataSebelum,
                null,
                (int)$this->session->userdata('user_id')
            );

            // Hapus file fisik jika lokasinya valid
            if (!empty($row->file_path)) {
                $path = realpath(FCPATH.$row->file_path);
                $root = realpath(FCPATH.'uploads/pengumuman');

                if (
                    $path &&
                    $root &&
                    strpos($path, $root.DIRECTORY_SEPARATOR) === 0 &&
                    is_file($path)
                ) {
                    @unlink($path);
                }
            }

            $this->session->set_flashdata(
                'success',
                'Pengumuman berhasil dihapus.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Pengumuman gagal dihapus.'
            );
        }

        redirect('admin/pengumuman');
    }

    private function slugify($text) { $text = strtolower(trim((string)$text)); $text = preg_replace('/[^a-z0-9]+/i', '-', $text); return trim($text, '-'); }
}

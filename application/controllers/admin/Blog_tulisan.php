
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_tulisan extends MY_Controller
{
    private $statuses = array('draft', 'terjadwal', 'terbit', 'arsip');

    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array($this->session->userdata('role'), array('admin', 'superadmin'), true)
        ) {
            redirect('admin/login');
            return;
        }

        $this->load->model('admin/Blog_tulisan_model', 'blog');
    }

    public function index()
    {
        $filters = $this->remember_admin_filters('blog_tulisan', [
            'q' => '', 'status' => '', 'kategori_id' => '0',
        ])['filters'];
        $filters['kategori_id'] = max(0, (int) $filters['kategori_id']);
        if (!in_array($filters['status'], ['', 'draft', 'terjadwal', 'terbit', 'arsip'], true)) $filters['status'] = '';

        $data['title'] = 'Tulisan Blog';
        $data['filters'] = $filters;
        $data['rows'] = $this->blog->get_all($filters);
        $data['stats'] = $this->blog->get_stats();
        $data['statuses'] = $this->statuses;
        $data['categories'] = $this->blog->get_categories();
        $data['active_menu'] = 'blog-tulisan';
        $data['active_group'] = 'blog';

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/blog/tulisan/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function tambah()
    {
        $this->form_page();
    }

    public function edit($id = 0)
    {
        $row = $this->blog->get_by_id((int) $id);

        if (!$row) {
            show_404();
            return;
        }

        $this->form_page($row);
    }

    private function form_page($row = null)
    {
        $data['title'] = $row ? 'Edit Tulisan' : 'Tambah Tulisan';
        $data['row'] = $row;
        $data['categories'] = $this->blog->get_categories();
        $data['tags'] = $this->blog->get_tags();
        $data['selected_tags'] = $row
            ? $this->blog->get_tag_ids($row->id)
            : array();

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/blog/tulisan/form', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function simpan()
    {
        if (strtolower($this->input->method()) !== 'post') {
            show_404();
            return;
        }

        $id = (int) $this->input->post('id');
        $existing = $id ? $this->blog->get_by_id($id) : null;

        if ($id && !$existing) {
            show_404();
            return;
        }

        // Ambil data lama beserta relasi tag sebelum perubahan.
        $dataSebelum = null;

        if ($existing) {
            $dataSebelum = (array) $existing;
            $dataSebelum['tag_ids'] = $this->blog->get_tag_ids($id);
        }

        $this->form_validation->set_rules(
            'judul',
            'Judul',
            'required|trim|max_length[220]'
        );

        $this->form_validation->set_rules(
            'isi',
            'Isi tulisan',
            'required'
        );

        $this->form_validation->set_rules(
            'status',
            'Status',
            'required|in_list[draft,terjadwal,terbit,arsip]'
        );

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata(
                'error',
                strip_tags(validation_errors(' ', ' ')) ?: 'Periksa kembali data tulisan.'
            );

            redirect(
                $id
                    ? 'admin/blog/tulisan/edit/' . $id
                    : 'admin/blog/tulisan/tambah'
            );

            return;
        }

        $judul = trim((string) $this->input->post('judul', false));
        $slug_input = trim((string) $this->input->post('slug', true));
        $slug = $this->make_slug($slug_input !== '' ? $slug_input : $judul);
        $slug = $this->blog->unique_slug($slug, $id);

        $status = $this->input->post('status', true);
        $published = trim((string) $this->input->post('diterbitkan_pada', true));

        $published = $published !== ''
            ? str_replace('T', ' ', $published)
            : null;

        if ($status === 'terbit' && !$published) {
            $published = date('Y-m-d H:i:s');
        }

        if ($status !== 'terbit' && $status !== 'terjadwal' && !$published) {
            $published = null;
        }

        $cover = $existing ? $existing->gambar_sampul : null;

        if (!empty($_FILES['gambar_sampul']['name'])) {
            $upload = $this->upload_image(
                'gambar_sampul',
                'uploads/blog/sampul'
            );

            if (!$upload['ok']) {
                $this->session->set_flashdata('error', $upload['error']);

                redirect(
                    $id
                        ? 'admin/blog/tulisan/edit/' . $id
                        : 'admin/blog/tulisan/tambah'
                );

                return;
            }

            $cover = $upload['path'];
        }

        $user_id = (int) $this->session->userdata('user_id');

        $payload = array(
            'kategori_id' => $this->input->post('kategori_id')
                ? (int) $this->input->post('kategori_id')
                : null,
            'penulis_id' => $user_id ?: null,
            'judul' => $judul,
            'slug' => $slug,
            'ringkasan' => trim((string) $this->input->post('ringkasan', false)) ?: null,
            'isi' => (string) $this->input->post('isi', false),
            'gambar_sampul' => $cover,
            'status' => $status,
            'unggulan' => $this->input->post('unggulan') ? 1 : 0,
            'diterbitkan_pada' => $published,
        );

        $tag_ids = array_map(
            'intval',
            (array) $this->input->post('tag_ids')
        );

        // Simpan tulisan beserta relasi tag.
        $saved_id = $this->blog->save($payload, $tag_ids, $id);

        if ($saved_id) {
            // Data sesudah perubahan.
            $dataSesudah = $payload;
            $dataSesudah['tag_ids'] = $this->blog->get_tag_ids($saved_id);

            // Audit log CREATE / UPDATE.
            audit_log(
                $id ? 'UPDATE' : 'CREATE',
                ($id ? 'Memperbarui' : 'Menambahkan') .
                ' tulisan blog: ' . $judul . '.',
                'blog_tulisan',
                (int) $saved_id,
                $dataSebelum,
                $dataSesudah
            );

            $this->session->set_flashdata(
                'success',
                $id
                    ? 'Tulisan berhasil diperbarui.'
                    : 'Tulisan berhasil ditambahkan.'
            );

            redirect('admin/blog/tulisan/edit/' . $saved_id);
        } else {
            $this->session->set_flashdata(
                'error',
                'Tulisan gagal disimpan. Periksa slug, koneksi database, dan struktur tabel.'
            );

            redirect(
                $id
                    ? 'admin/blog/tulisan/edit/' . $id
                    : 'admin/blog/tulisan/tambah'
            );
        }
    }

    public function hapus($id = 0)
    {
        if (strtolower($this->input->method()) !== 'post') {
            show_404();
            return;
        }

        $id = (int) $id;

        // Ambil data tulisan sebelum dihapus.
        $row = $this->blog->get_by_id($id);

        if (!$row) {
            $this->session->set_flashdata(
                'error',
                'Tulisan tidak ditemukan atau gagal dihapus.'
            );

            redirect('admin/blog/tulisan');
            return;
        }

        $dataSebelum = (array) $row;

        // Simpan juga relasi tag sebelum model menghapusnya.
        $dataSebelum['tag_ids'] = $this->blog->get_tag_ids($id);

        $judul = $row->judul;

        // Hapus tulisan beserta relasi tag melalui transaksi model.
        $ok = $this->blog->delete($id);

        if ($ok) {
            // Audit log DELETE.
            audit_log(
                'DELETE',
                'Menghapus tulisan blog: ' . $judul . '.',
                'blog_tulisan',
                $id,
                $dataSebelum,
                null
            );

            $this->session->set_flashdata(
                'success',
                'Tulisan berhasil dihapus.'
            );
        } else {
            $this->session->set_flashdata(
                'error',
                'Tulisan tidak ditemukan atau gagal dihapus.'
            );
        }

        redirect('admin/blog/tulisan');
    }

    public function upload_gambar()
    {
        if (strtolower($this->input->method()) !== 'post') {
            show_404();
            return;
        }

        $result = $this->upload_image('file', 'uploads/blog/isi');

        if (!$result['ok']) {
            return $this->output
                ->set_status_header(400)
                ->set_content_type('application/json')
                ->set_output(json_encode(array(
                    'error' => array(
                        'message' => $result['error']
                    )
                )));
        }

        // Audit log upload gambar editor.
        audit_log(
            'UPLOAD',
            'Mengunggah gambar untuk konten editor blog.',
            'blog_tulisan',
            null,
            null,
            array(
                'file_path' => $result['path']
            )
        );

        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(array(
                'location' => base_url($result['path'])
            )));
    }

    private function upload_image($field, $folder)
    {
        $absolute = FCPATH . $folder;

        if (
            !is_dir($absolute) &&
            !@mkdir($absolute, 0755, true)
        ) {
            return array(
                'ok' => false,
                'error' => 'Folder upload tidak dapat dibuat.'
            );
        }

        $config = array(
            'upload_path' => $absolute,
            'allowed_types' => 'jpg|jpeg|png|gif|webp',
            'max_size' => 5120,
            'encrypt_name' => true,
            'remove_spaces' => true,
            'detect_mime' => true
        );

        $this->upload->initialize($config, true);

        if (!$this->upload->do_upload($field)) {
            return array(
                'ok' => false,
                'error' => strip_tags(
                    $this->upload->display_errors('', ' ')
                )
            );
        }

        $f = $this->upload->data();

        if (empty($f['is_image'])) {
            @unlink($f['full_path']);

            return array(
                'ok' => false,
                'error' => 'File yang diunggah harus berupa gambar.'
            );
        }

        return array(
            'ok' => true,
            'path' => $folder . '/' . $f['file_name']
        );
    }

    private function make_slug($value)
    {
        $value = strtolower(trim($value));
        $value = preg_replace('/[^a-z0-9]+/i', '-', $value);

        return trim(substr($value, 0, 220), '-') ?: 'tulisan';
    }
}

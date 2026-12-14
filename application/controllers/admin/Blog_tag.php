
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_tag extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();

        if (
            !$this->session->userdata('is_logged_in') ||
            !in_array($this->session->userdata('role'), ['admin', 'superadmin'], true)
        ) {
            redirect('admin/login');
            return;
        }

        $this->load->model('admin/Blog_tag_model', 'tag');
    }

    public function index()
    {
        $data['title'] = 'Tag Blog';
        $data['q'] = $this->remember_admin_filters('blog_tag', ['q' => ''])['filters']['q'];
        $data['tag'] = $this->tag->semua($data['q']);
        $data['edit'] = null;

        $edit_id = (int) $this->input->get('edit');

        $data['active_menu'] = 'blog-tag';
        $data['active_group'] = 'blog';

        if ($edit_id) {
            $data['edit'] = $this->tag->ambil($edit_id);
        }

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/blog/tag/index', $data);
        $this->render('admin/layouts/footer', $data);
    }

    public function simpan()
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $id = (int) $this->input->post('id');
        $nama = trim((string) $this->input->post('nama', true));
        $slug_input = trim((string) $this->input->post('slug', true));

        if ($nama === '' || mb_strlen($nama) > 100) {
            $this->session->set_flashdata(
                'error',
                'Nama tag wajib diisi (maksimal 100 karakter).'
            );

            redirect('admin/blog/tag' . ($id ? '?edit=' . $id : ''));
            return;
        }

        if ($this->tag->nama_dipakai($nama, $id)) {
            $this->session->set_flashdata('error', 'Nama tag sudah digunakan.');

            redirect('admin/blog/tag' . ($id ? '?edit=' . $id : ''));
            return;
        }

        $slug = $this->buat_slug($slug_input !== '' ? $slug_input : $nama);

        if ($slug === '' || mb_strlen($slug) > 120) {
            $this->session->set_flashdata(
                'error',
                'Slug tidak valid atau melebihi 120 karakter.'
            );

            redirect('admin/blog/tag' . ($id ? '?edit=' . $id : ''));
            return;
        }

        if ($this->tag->slug_dipakai($slug, $id)) {
            $this->session->set_flashdata(
                'error',
                'Slug sudah digunakan tag lain.'
            );

            redirect('admin/blog/tag' . ($id ? '?edit=' . $id : ''));
            return;
        }

        // Ambil data lama sebelum perubahan.
        $dataSebelum = null;

        if ($id) {
            $tagLama = $this->tag->ambil($id);

            if (!$tagLama) {
                $this->session->set_flashdata('error', 'Tag tidak ditemukan.');
                redirect('admin/blog/tag');
                return;
            }

            $dataSebelum = (array) $tagLama;
        }

        $payload = [
            'nama' => $nama,
            'slug' => $slug
        ];

        // Simpan data.
        $ok = $this->tag->simpan($payload, $id);

        if ($ok) {
            $tagId = $id ?: (int) $this->db->insert_id();

            // Audit log CREATE / UPDATE.
            audit_log(
                $id ? 'UPDATE' : 'CREATE',
                ($id ? 'Memperbarui' : 'Menambahkan') . ' tag blog: ' . $nama . '.',
                'blog_tag',
                $tagId ?: null,
                $dataSebelum,
                $payload
            );
        }

        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok ? 'Tag berhasil disimpan.' : 'Tag gagal disimpan.'
        );

        redirect('admin/blog/tag');
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $id = (int) $id;

        // Ambil data sebelum dihapus.
        $tag = $this->tag->ambil($id);

        if (!$tag) {
            $this->session->set_flashdata('error', 'Tag tidak ditemukan.');
            redirect('admin/blog/tag');
            return;
        }

        $dataSebelum = (array) $tag;
        $namaTag = $tag->nama;

        // Hapus data.
        $ok = $this->tag->hapus($id);

        if ($ok) {
            // Audit log DELETE.
            audit_log(
                'DELETE',
                'Menghapus tag blog: ' . $namaTag . '.',
                'blog_tag',
                $id,
                $dataSebelum,
                null
            );
        }

        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok ? 'Tag dihapus dari daftar.' : 'Tag gagal dihapus.'
        );

        redirect('admin/blog/tag');
    }

    private function buat_slug($text)
    {
        $text = trim(mb_strtolower($text, 'UTF-8'));

        return trim(
            preg_replace('/[^\pL\pN]+/u', '-', $text),
            '-'
        );
    }
}

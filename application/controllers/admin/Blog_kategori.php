
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Blog_kategori extends MY_Controller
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

        $this->load->model('admin/Blog_kategori_model', 'kategori');
    }

    public function index()
    {
        $data['title'] = 'Kategori Blog';
        $data['q'] = $this->remember_admin_filters('blog_kategori', ['q' => ''])['filters']['q'];
        $data['kategori'] = $this->kategori->semua($data['q']);
        $data['edit'] = null;

        $edit_id = (int) $this->input->get('edit');

        $data['active_menu'] = 'blog-kategori';
        $data['active_group'] = 'blog';

        if ($edit_id) {
            $data['edit'] = $this->kategori->ambil($edit_id);
        }

        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render('admin/blog/kategori/index', $data);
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
        $deskripsi = trim((string) $this->input->post('deskripsi', true));

        if ($nama === '' || mb_strlen($nama) > 120) {
            $this->session->set_flashdata(
                'error',
                'Nama kategori wajib diisi (maksimal 120 karakter).'
            );

            redirect('admin/blog/kategori' . ($id ? '?edit=' . $id : ''));
            return;
        }

        if ($this->kategori->nama_dipakai($nama, $id)) {
            $this->session->set_flashdata('error', 'Nama kategori sudah digunakan.');

            redirect('admin/blog/kategori' . ($id ? '?edit=' . $id : ''));
            return;
        }

        $slug = $this->buat_slug($slug_input !== '' ? $slug_input : $nama);

        if ($slug === '' || mb_strlen($slug) > 150) {
            $this->session->set_flashdata(
                'error',
                'Slug tidak valid atau melebihi 150 karakter.'
            );

            redirect('admin/blog/kategori' . ($id ? '?edit=' . $id : ''));
            return;
        }

        if ($this->kategori->slug_dipakai($slug, $id)) {
            $this->session->set_flashdata(
                'error',
                'Slug sudah digunakan kategori lain.'
            );

            redirect('admin/blog/kategori' . ($id ? '?edit=' . $id : ''));
            return;
        }

        // Ambil data lama sebelum diperbarui.
        $dataSebelum = null;

        if ($id) {
            $kategoriLama = $this->kategori->ambil($id);

            if ($kategoriLama) {
                $dataSebelum = (array) $kategoriLama;
            }
        }

        // Data yang akan disimpan.
        $payload = [
            'nama' => $nama,
            'slug' => $slug,
            'deskripsi' => $deskripsi !== '' ? $deskripsi : null
        ];

        $ok = $this->kategori->simpan($payload, $id);

        if ($ok) {
            if ($id) {
                // Audit perubahan kategori.
                audit_log(
                    'UPDATE',
                    'Memperbarui kategori blog: ' . $nama . '.',
                    'blog_kategori',
                    $id,
                    $dataSebelum,
                    $payload
                );
            } else {
                // Ambil ID kategori yang baru dibuat.
                $kategoriId = (int) $this->db->insert_id();

                // Audit penambahan kategori.
                audit_log(
                    'CREATE',
                    'Menambahkan kategori blog: ' . $nama . '.',
                    'blog_kategori',
                    $kategoriId ?: null,
                    null,
                    $payload
                );
            }
        }

        $this->session->set_flashdata(
            $ok ? 'success' : 'error',
            $ok ? 'Kategori berhasil disimpan.' : 'Kategori gagal disimpan.'
        );

        redirect('admin/blog/kategori');
    }

    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
            return;
        }

        $id = (int) $id;

        // Ambil data kategori sebelum dihapus.
        $kategori = $this->kategori->ambil($id);

        if (!$kategori) {
            $this->session->set_flashdata('error', 'Kategori tidak ditemukan.');
            redirect('admin/blog/kategori');
            return;
        }

        $dataSebelum = (array) $kategori;

        $this->kategori->hapus($id);

        // Audit penghapusan kategori.
        audit_log(
            'DELETE',
            'Menghapus kategori blog: ' . ($kategori->nama ?? 'Kategori') .
            '. Tulisan terkait tetap ada tanpa kategori.',
            'blog_kategori',
            $id,
            $dataSebelum,
            null
        );

        $this->session->set_flashdata(
            'success',
            'Kategori dihapus. Tulisan yang terkait akan tetap ada tanpa kategori.'
        );

        redirect('admin/blog/kategori');
    }

    private function buat_slug($text)
    {
        $text = trim(mb_strtolower($text, 'UTF-8'));
        $text = preg_replace('/[^\pL\pN]+/u', '-', $text);

        return trim($text, '-');
    }
}

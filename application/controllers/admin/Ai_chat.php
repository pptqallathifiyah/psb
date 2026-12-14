<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ai_chat extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(array('form', 'url', 'pagination'));
        $this->load->library('form_validation');
        $this->load->model('admin/Ai_chat_admin_model', 'chat_admin');

        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
            exit;
        }
        if (!in_array((string) $this->session->userdata('role'), array('admin', 'superadmin'), true)) {
            show_error('Anda tidak memiliki akses ke halaman ini.', 403);
            exit;
        }
    }

    private function page_data($title, $menu = 'ai-chat-dashboard')
    {
        return array(
            'title' => $title,
            'page_title' => $title,
            'admin_name' => $this->session->userdata('nama_lengkap') ?: $this->session->userdata('username') ?: 'Administrator',
            'admin_role' => $this->session->userdata('role') ?: 'admin',
            'active_menu' => $menu,
            'active_group' => 'ai-chat'
        );
    }

    private function render_page($view, $data)
    {
        $this->render('admin/layouts/header', $data);
        $this->render('admin/layouts/sidebar', $data);
        $this->render($view, $data);
        $this->render('admin/layouts/footer', $data);
    }

    private function list_state($key, $defaults)
    {
        $state = $this->remember_admin_filters($key, $defaults, '10');
        $filters = $state['filters'];
        $perPage = $state['per_page'];
        $argument = in_array($key, array('sessions', 'feedback', 'usage'), true)
            ? (string) ($filters['q'] ?? '')
            : $filters;
        $total = $this->chat_admin->{'count_' . $key}($argument);
        $page = max(1, (int) $this->input->get('page'));
        $pagination = build_pagination($total, $perPage, $page, current_url(), $filters);
        return array($filters, $pagination, $total);
    }

    public function index()
    {
        $data = array_merge($this->page_data('Chatbot AI', 'ai-chat-dashboard'), array(
            'overview' => $this->chat_admin->overview(),
            'categories' => $this->chat_admin->categories(),
            'flash_success' => $this->session->flashdata('success'),
            'flash_error' => $this->session->flashdata('error')
        ));
        $this->render_page('admin/ai_chat/dashboard', $data);
    }

    public function knowledge()
    {
        $state = $this->remember_admin_filters('ai_chat_knowledge', array('q' => '', 'status' => '', 'category_id' => ''), '10');
        $filters = $state['filters'];
        if (!in_array($filters['status'], array('', 'published', 'draft'), true)) $filters['status'] = '';
        if (!ctype_digit((string) $filters['category_id'])) $filters['category_id'] = '';
        $total = $this->chat_admin->count_knowledge($filters);
        $pagination = build_pagination($total, $state['per_page'], max(1, (int) $this->input->get('page')), site_url('admin/ai-chat/knowledge'), $filters);
        $data = array_merge($this->page_data('Basis Pengetahuan Chatbot', 'ai-chat-knowledge'), array(
            'rows' => $this->chat_admin->list_knowledge($filters, $pagination['limit'], $pagination['offset']),
            'filters' => $filters,
            'pagination' => $pagination,
            'per_page' => $pagination['per_page'],
            'categories' => $this->chat_admin->categories(),
            'flash_success' => $this->session->flashdata('success'),
            'flash_error' => $this->session->flashdata('error')
        ));
        $this->render_page('admin/ai_chat/knowledge_index', $data);
    }

    public function knowledge_form($id = 0)
    {
        $item = (int) $id > 0 ? $this->chat_admin->get_knowledge($id) : null;
        if ((int) $id > 0 && !$item) show_404();
        if (!$item) $item = (object) array('id' => 0, 'category_id' => '', 'title' => '', 'slug' => '', 'keywords' => '', 'content' => '', 'priority' => 0, 'status' => 'draft', 'published_at' => '');
        $data = array_merge($this->page_data((int) $id > 0 ? 'Ubah Basis Pengetahuan' : 'Tambah Basis Pengetahuan', 'ai-chat-knowledge'), array(
            'item' => $item,
            'categories' => $this->chat_admin->categories(),
            'errors' => (array) $this->session->flashdata('form_errors'),
            'form_values' => (array) $this->session->flashdata('form_values'),
            'flash_error' => $this->session->flashdata('error'),
            'flash_success' => $this->session->flashdata('success')
        ));
        $this->render_page('admin/ai_chat/knowledge_form', $data);
    }

    public function knowledge_save()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $id = (int) $this->input->post('id');
        $existing = $id > 0 ? $this->chat_admin->get_knowledge($id) : null;
        if ($id > 0 && !$existing) show_404();
        $this->form_validation->set_rules('category_id', 'Kategori', 'required|integer');
        $this->form_validation->set_rules('title', 'Judul', 'required|trim|max_length[190]');
        $this->form_validation->set_rules('slug', 'Slug', 'trim|max_length[190]');
        $this->form_validation->set_rules('keywords', 'Kata kunci', 'trim|max_length[1000]');
        $this->form_validation->set_rules('content', 'Isi pengetahuan', 'required|trim');
        $this->form_validation->set_rules('priority', 'Prioritas', 'integer');
        $status = $this->input->post('status', TRUE);
        if (!in_array($status, array('draft', 'published'), true)) $status = 'draft';
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('form_errors', array_values($this->form_validation->error_array()));
            $this->session->set_flashdata('form_values', $this->input->post(NULL, FALSE));
            redirect($id > 0 ? 'admin/ai-chat/knowledge/edit/' . $id : 'admin/ai-chat/knowledge/tambah');
            return;
        }

        $title = trim((string) $this->input->post('title', TRUE));
        $slug = trim((string) $this->input->post('slug', TRUE));
        if ($slug === '') $slug = url_title(convert_accented_characters($title), 'dash', TRUE);
        if ($slug === '' || $this->chat_admin->knowledge_slug_exists($slug, $id)) {
            $this->session->set_flashdata('error', $slug === '' ? 'Slug tidak dapat dibuat dari judul.' : 'Slug sudah digunakan artikel lain.');
            $this->session->set_flashdata('form_values', $this->input->post(NULL, FALSE));
            redirect($id > 0 ? 'admin/ai-chat/knowledge/edit/' . $id : 'admin/ai-chat/knowledge/tambah');
            return;
        }
        $payload = array(
            'category_id' => (int) $this->input->post('category_id'),
            'title' => $title,
            'slug' => $slug,
            'keywords' => trim((string) $this->input->post('keywords', TRUE)),
            'content' => trim((string) $this->input->post('content', FALSE)),
            'priority' => (int) $this->input->post('priority'),
            'status' => $status,
            'published_at' => $status === 'published'
                ? (($existing && $existing->status === 'published' && !empty($existing->published_at)) ? $existing->published_at : date('Y-m-d H:i:s'))
                : null,
            'updated_by' => (int) ($this->session->userdata('user_id') ?: $this->session->userdata('id'))
        );
        if (!$existing) {
            $payload['created_by'] = $payload['updated_by'];
            $payload['created_at'] = date('Y-m-d H:i:s');
        }
        $saved = $this->chat_admin->save_knowledge($id, $payload);
        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? 'Basis pengetahuan berhasil disimpan.' : 'Basis pengetahuan gagal disimpan. Periksa apakah slug sudah digunakan.');
        redirect('admin/ai-chat/knowledge');
    }

    public function knowledge_delete($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $ok = $this->chat_admin->delete_knowledge((int) $id);
        $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Basis pengetahuan berhasil dihapus.' : 'Basis pengetahuan gagal dihapus.');
        redirect('admin/ai-chat/knowledge');
    }

    public function categories()
    {
        $data = array_merge($this->page_data('Kategori Basis Pengetahuan', 'ai-chat-categories'), array(
            'rows' => $this->chat_admin->categories(),
            'edit_item' => ($id = (int) $this->input->get('edit')) > 0 ? $this->chat_admin->get_category($id) : null,
            'flash_success' => $this->session->flashdata('success'),
            'flash_error' => $this->session->flashdata('error'),
            'errors' => (array) $this->session->flashdata('form_errors')
        ));
        $this->render_page('admin/ai_chat/categories', $data);
    }

    public function category_save()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $id = (int) $this->input->post('id');
        $this->form_validation->set_rules('name', 'Nama kategori', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('description', 'Deskripsi', 'trim|max_length[255]');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('form_errors', array_values($this->form_validation->error_array()));
            redirect('admin/ai-chat/categories'); return;
        }
        $name = trim((string) $this->input->post('name', TRUE));
        $slug = url_title(convert_accented_characters(trim((string) $this->input->post('slug', TRUE)) ?: $name), 'dash', TRUE);
        if ($slug === '' || $this->chat_admin->category_slug_exists($slug, $id) || $this->chat_admin->category_name_exists($name, $id)) {
            $message = $slug === '' ? 'Slug tidak valid.' : ($this->chat_admin->category_slug_exists($slug, $id) ? 'Slug kategori sudah digunakan.' : 'Nama kategori sudah digunakan.');
            $this->session->set_flashdata('error', $message);
            redirect('admin/ai-chat/categories' . ($id > 0 ? '?edit=' . $id : ''));
            return;
        }
        $payload = array('name' => $name, 'slug' => $slug, 'description' => trim((string) $this->input->post('description', TRUE)), 'is_active' => $this->input->post('is_active') === '1' ? 1 : 0, 'sort_order' => (int) $this->input->post('sort_order'), 'updated_at' => date('Y-m-d H:i:s'));
        $saved = $this->chat_admin->save_category($id, $payload);
        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? 'Kategori berhasil disimpan.' : 'Kategori gagal disimpan. Pastikan nama dan slug unik.');
        redirect('admin/ai-chat/categories');
    }

    public function category_delete($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $ok = $this->chat_admin->delete_category((int) $id);
        $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Kategori berhasil dihapus.' : 'Kategori masih dipakai basis pengetahuan atau gagal dihapus.');
        redirect('admin/ai-chat/categories');
    }

    public function conversations()
    {
        list($filters, $pagination) = $this->list_state('sessions', array('q' => ''));
        $data = array_merge($this->page_data('Percakapan Pengunjung', 'ai-chat-conversations'), array(
            'rows' => $this->chat_admin->list_sessions($filters['q'], $pagination['limit'], $pagination['offset']),
            'filters' => $filters, 'pagination' => $pagination, 'per_page' => $pagination['per_page'],
            'flash_success' => $this->session->flashdata('success'), 'flash_error' => $this->session->flashdata('error')
        ));
        $this->render_page('admin/ai_chat/conversations', $data);
    }

    public function conversation($id = 0)
    {
        $session = $this->chat_admin->get_session($id);
        if (!$session) show_404();
        $data = array_merge($this->page_data('Detail Percakapan', 'ai-chat-conversations'), array(
            'session' => $session, 'messages' => $this->chat_admin->get_session_messages($id)
        ));
        $this->render_page('admin/ai_chat/conversation_detail', $data);
    }

    public function conversation_delete($id = 0)
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $ok = $this->chat_admin->delete_session((int) $id);
        $this->session->set_flashdata($ok ? 'success' : 'error', $ok ? 'Percakapan berhasil dihapus.' : 'Percakapan gagal dihapus.');
        redirect('admin/ai-chat/conversations');
    }

    public function feedback()
    {
        list($filters, $pagination) = $this->list_state('feedback', array('q' => ''));
        $data = array_merge($this->page_data('Masukan Pengunjung', 'ai-chat-feedback'), array(
            'rows' => $this->chat_admin->list_feedback($filters['q'], $pagination['limit'], $pagination['offset']),
            'filters' => $filters, 'pagination' => $pagination, 'per_page' => $pagination['per_page']
        ));
        $this->render_page('admin/ai_chat/feedback', $data);
    }

    public function usage()
    {
        list($filters, $pagination) = $this->list_state('usage', array('q' => ''));
        $data = array_merge($this->page_data('Pemakaian AI', 'ai-chat-usage'), array(
            'rows' => $this->chat_admin->list_usage($filters['q'], $pagination['limit'], $pagination['offset']),
            'filters' => $filters, 'pagination' => $pagination, 'per_page' => $pagination['per_page']
        ));
        $this->render_page('admin/ai_chat/usage', $data);
    }

    public function settings()
    {
        $data = array_merge($this->page_data('Setelan Chatbot', 'ai-chat-settings'), array(
            'chatbot_settings' => $this->chat_admin->get_chat_settings(),
            'provider' => $this->chat_admin->get_gemini_provider(),
            'flash_success' => $this->session->flashdata('success'), 'flash_error' => $this->session->flashdata('error'),
            'errors' => (array) $this->session->flashdata('form_errors')
        ));
        $this->render_page('admin/ai_chat/settings', $data);
    }

    public function settings_save()
    {
        if ($this->input->method(TRUE) !== 'POST') show_404();
        $instruction = trim((string) $this->input->post('system_instruction', FALSE));
        if (mb_strlen($instruction, 'UTF-8') > 20000) {
            $this->session->set_flashdata('error', 'Instruksi tambahan maksimal 20.000 karakter.');
            redirect('admin/ai-chat/settings'); return;
        }
        $modelName = trim((string) $this->input->post('model_name', TRUE));
        if (!preg_match('/^gemini-[a-zA-Z0-9.-]{1,90}$/', $modelName)) {
            $this->session->set_flashdata('error', 'ID model Gemini tidak valid. Gunakan format seperti gemini-3.5-flash-lite.');
            redirect('admin/ai-chat/settings'); return;
        }
        $payload = array(
            'is_enabled' => $this->input->post('is_enabled') === '1' ? 1 : 0,
            'system_instruction' => $instruction !== '' ? $instruction : null,
            'updated_by' => (int) ($this->session->userdata('user_id') ?: $this->session->userdata('id'))
        );
        $this->db->trans_begin();
        $providerSaved = $this->chat_admin->save_gemini_model($modelName);
        $settingsSaved = $this->chat_admin->save_chat_settings($payload);
        $saved = $providerSaved && $settingsSaved && $this->db->trans_status();
        $saved ? $this->db->trans_commit() : $this->db->trans_rollback();
        $this->session->set_flashdata($saved ? 'success' : 'error', $saved ? 'Setelan chatbot berhasil disimpan.' : 'Setelan chatbot gagal disimpan.');
        redirect('admin/ai-chat/settings');
    }
}

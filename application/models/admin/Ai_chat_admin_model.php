<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ai_chat_admin_model extends CI_Model
{
    public function overview()
    {
        return array(
            'knowledge_total' => (int) $this->db->count_all('ai_knowledge'),
            'knowledge_published' => (int) $this->db
                ->where('status', 'published')
                ->count_all_results('ai_knowledge'),
            'category_total' => (int) $this->db->count_all('ai_knowledge_categories'),
            'session_total' => (int) $this->db->count_all('ai_chat_sessions'),
            'session_active' => (int) $this->db
                ->where('status', 'active')
                ->count_all_results('ai_chat_sessions'),
            'message_total' => (int) $this->db->count_all('ai_chat_messages'),
            'feedback_total' => (int) $this->db->count_all('ai_feedback'),
            'usage_errors' => (int) $this->db
                ->where('status !=', 'success')
                ->count_all_results('ai_usage_logs')
        );
    }

    public function categories()
    {
        return $this->db->order_by('sort_order', 'ASC')
            ->order_by('name', 'ASC')
            ->get('ai_knowledge_categories')
            ->result();
    }

    public function get_category($id)
    {
        return $this->db->where('id', (int) $id)
            ->get('ai_knowledge_categories')->row();
    }

    public function save_category($id, $payload)
    {
        if ((int) $id > 0) {
            return $this->db->where('id', (int) $id)
                ->update('ai_knowledge_categories', $payload);
        }
        return $this->db->insert('ai_knowledge_categories', $payload);
    }

    public function delete_category($id)
    {
        $used = $this->db->where('category_id', (int) $id)
            ->count_all_results('ai_knowledge');
        if ($used > 0) {
            return false;
        }
        return $this->db->where('id', (int) $id)
            ->delete('ai_knowledge_categories');
    }

    public function get_chat_settings()
    {
        return $this->db->where('id', 1)->get('ai_chat_settings')->row();
    }

    public function save_chat_settings($payload)
    {
        $payload['updated_at'] = date('Y-m-d H:i:s');
        return $this->db->where('id', 1)->update('ai_chat_settings', $payload);
    }

    public function get_gemini_provider()
    {
        return $this->db->select('id, provider_name, model_name, is_active')
            ->where('provider_code', 'gemini')
            ->order_by('id', 'ASC')
            ->get('ai_providers')->row();
    }

    public function save_gemini_model($modelName)
    {
        $provider = $this->get_gemini_provider();
        if (!$provider) return false;
        return $this->db->where('id', (int) $provider->id)
            ->update('ai_providers', array('model_name' => $modelName, 'updated_at' => date('Y-m-d H:i:s')));
    }

    public function get_knowledge($id)
    {
        return $this->db->where('id', (int) $id)
            ->get('ai_knowledge')->row();
    }

    public function count_knowledge($filters)
    {
        $this->db->from('ai_knowledge k');
        $this->apply_knowledge_filters($filters);
        return (int) $this->db->count_all_results();
    }

    public function list_knowledge($filters, $limit, $offset)
    {
        $this->db->select('k.id, k.category_id, k.title, k.slug, k.keywords, k.priority, k.status, k.published_at, k.updated_at, c.name AS category_name')
            ->from('ai_knowledge k')
            ->join('ai_knowledge_categories c', 'c.id = k.category_id', 'left');
        $this->apply_knowledge_filters($filters);
        $this->db->order_by('k.updated_at', 'DESC')->order_by('k.id', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    protected function apply_knowledge_filters($filters)
    {
        if (!empty($filters['q'])) {
            $this->db->group_start()
                ->like('k.title', $filters['q'])
                ->or_like('k.slug', $filters['q'])
                ->or_like('k.keywords', $filters['q'])
                ->or_like('k.content', $filters['q'])
                ->group_end();
        }
        if (in_array($filters['status'] ?? '', array('published', 'draft'), true)) {
            $this->db->where('k.status', $filters['status']);
        }
        if ((int) ($filters['category_id'] ?? 0) > 0) {
            $this->db->where('k.category_id', (int) $filters['category_id']);
        }
    }

    public function save_knowledge($id, $payload)
    {
        if ((int) $id > 0) {
            $payload['updated_at'] = date('Y-m-d H:i:s');
            return $this->db->where('id', (int) $id)
                ->update('ai_knowledge', $payload);
        }
        return $this->db->insert('ai_knowledge', $payload);
    }

    public function knowledge_slug_exists($slug, $exceptId = 0)
    {
        $this->db->where('slug', $slug);
        if ((int) $exceptId > 0) $this->db->where('id !=', (int) $exceptId);
        return $this->db->count_all_results('ai_knowledge') > 0;
    }

    public function category_slug_exists($slug, $exceptId = 0)
    {
        $this->db->where('slug', $slug);
        if ((int) $exceptId > 0) $this->db->where('id !=', (int) $exceptId);
        return $this->db->count_all_results('ai_knowledge_categories') > 0;
    }

    public function category_name_exists($name, $exceptId = 0)
    {
        $this->db->where('name', $name);
        if ((int) $exceptId > 0) $this->db->where('id !=', (int) $exceptId);
        return $this->db->count_all_results('ai_knowledge_categories') > 0;
    }

    public function delete_knowledge($id)
    {
        $this->db->trans_begin();
        $this->db->where('source_type', 'knowledge')
            ->where('source_id', (int) $id)
            ->delete('ai_chat_sources');
        $this->db->where('id', (int) $id)->delete('ai_knowledge');
        $ok = $this->db->trans_status();
        $ok ? $this->db->trans_commit() : $this->db->trans_rollback();
        return $ok;
    }

    public function count_sessions($q = '')
    {
        if ($q === '') {
            return (int) $this->db->count_all('ai_chat_sessions');
        }
        $id = ctype_digit((string) $q) ? (int) $q : -1;
        $like = '%' . $this->db->escape_like_str($q) . '%';
        $row = $this->db->query(
            "SELECT COUNT(*) AS total FROM ai_chat_sessions s WHERE s.id = ? OR EXISTS (SELECT 1 FROM ai_chat_messages mx WHERE mx.session_id = s.id AND mx.message LIKE ? ESCAPE '!')",
            array($id, $like)
        )->row();
        return (int) ($row->total ?? 0);
    }

    public function list_sessions($q, $limit, $offset)
    {
        $sql = 'SELECT s.id, s.started_at, s.last_activity_at, s.expires_at, s.status, '
            . '(SELECT COUNT(*) FROM ai_chat_messages m WHERE m.session_id = s.id) AS message_count, '
            . '(SELECT m.message FROM ai_chat_messages m WHERE m.session_id = s.id ORDER BY m.id DESC LIMIT 1) AS last_message '
            . 'FROM ai_chat_sessions s';
        $params = array();
        if ($q !== '') {
            $sql .= " WHERE s.id = ? OR EXISTS (SELECT 1 FROM ai_chat_messages mx WHERE mx.session_id = s.id AND mx.message LIKE ? ESCAPE '!')";
            $params[] = ctype_digit((string) $q) ? (int) $q : -1;
            $params[] = '%' . $this->db->escape_like_str($q) . '%';
        }
        $sql .= ' ORDER BY s.last_activity_at DESC, s.id DESC';
        if ($limit !== null) {
            $sql .= ' LIMIT ' . (int) $limit . ' OFFSET ' . (int) $offset;
        }
        return $this->db->query($sql, $params)->result();
    }

    public function get_session($id)
    {
        return $this->db->select('id, started_at, last_activity_at, expires_at, status, created_at')
            ->where('id', (int) $id)->get('ai_chat_sessions')->row();
    }

    public function get_session_messages($id)
    {
        return $this->db->select('id, role, message, status, input_tokens, output_tokens, response_time_ms, created_at')
            ->where('session_id', (int) $id)
            ->order_by('id', 'ASC')
            ->get('ai_chat_messages')->result();
    }

    public function delete_session($id)
    {
        $id = (int) $id;
        $this->db->trans_begin();
        $messageIds = $this->db->select('id')->where('session_id', $id)
            ->get('ai_chat_messages')->result_array();
        $ids = array_map('intval', array_column($messageIds, 'id'));
        if (!empty($ids)) {
            $this->db->where_in('message_id', $ids)->delete('ai_chat_sources');
            $this->db->where_in('message_id', $ids)->delete('ai_feedback');
            $this->db->where_in('message_id', $ids)->delete('ai_usage_logs');
        }
        $this->db->where('session_id', $id)->delete('ai_chat_messages');
        $this->db->where('id', $id)->delete('ai_chat_sessions');
        $ok = $this->db->trans_status();
        $ok ? $this->db->trans_commit() : $this->db->trans_rollback();
        return $ok;
    }

    public function count_usage($q = '')
    {
        if ($q !== '') {
            $this->db->group_start()->like('model_name', $q)->or_like('status', $q)->or_like('error_message', $q)->group_end();
        }
        return (int) $this->db->count_all_results('ai_usage_logs');
    }

    public function list_usage($q, $limit, $offset)
    {
        $this->db->select('id, session_id, message_id, model_name, input_tokens, output_tokens, estimated_cost, status, error_message, created_at')
            ->from('ai_usage_logs');
        if ($q !== '') {
            $this->db->group_start()->like('model_name', $q)->or_like('status', $q)->or_like('error_message', $q)->group_end();
        }
        $this->db->order_by('created_at', 'DESC')->order_by('id', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }

    public function count_feedback($q = '')
    {
        if ($q !== '') {
            $this->db->group_start()->like('f.comment', $q)->or_like('m.message', $q)->group_end();
        }
        $this->db->from('ai_feedback f')->join('ai_chat_messages m', 'm.id = f.message_id', 'left');
        return (int) $this->db->count_all_results();
    }

    public function list_feedback($q, $limit, $offset)
    {
        $this->db->select('f.id, f.message_id, f.rating, f.comment, f.created_at, m.message AS assistant_message, m.session_id')
            ->from('ai_feedback f')
            ->join('ai_chat_messages m', 'm.id = f.message_id', 'left');
        if ($q !== '') {
            $this->db->group_start()->like('f.comment', $q)->or_like('m.message', $q)->group_end();
        }
        $this->db->order_by('f.created_at', 'DESC')->order_by('f.id', 'DESC');
        if ($limit !== null) {
            $this->db->limit((int) $limit, (int) $offset);
        }
        return $this->db->get()->result();
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Public discovery endpoints for search engines and AI clients. */
class Agent_discovery extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'text']);
        $this->load->library('public_layout');
        $this->load->model('landing_model');
    }

    public function robots()
    {
        $this->clear_buffered_output();
        $body = "User-agent: *\n"
            . "Allow: /\n"
            . "Disallow: /admin/\n"
            . "Disallow: /santri/\n"
            . "Disallow: /login\n"
            . "Disallow: /register\n"
            . "Disallow: /administrator\n"
            . "Disallow: /cek-status\n"
            . "Disallow: /api/\n"
            . "Disallow: /ai-chat/\n"
            . "Content-Signal: search=yes, ai-train=no\n"
            . "Sitemap: " . base_url('sitemap.xml') . "\n";

        $this->output->set_content_type('text/plain', 'UTF-8')
            ->set_header('Cache-Control: public, max-age=3600')
            ->set_output($body);
    }

    public function sitemap()
    {
        // Any accidental whitespace emitted before CI renders this response breaks the XML declaration.
        $this->clear_buffered_output();
        $static = [
            '', 'tentang', 'alur', 'persyaratan', 'jadwal', 'pengumuman', 'blog', 'kontak',
            'kebijakan-privasi', 'syarat-ketentuan',
        ];
        $urls = [];
        foreach ($static as $path) {
            $urls[] = ['loc' => $path === '' ? base_url() : site_url($path), 'lastmod' => null];
        }

        foreach ($this->landing_model->get_kategori_blog_publik_untuk_indeks() as $row) {
            $urls[] = ['loc' => site_url('blog/kategori/' . rawurlencode($row->slug)), 'lastmod' => $row->tanggal_publikasi];
        }
        foreach ($this->landing_model->get_blog_publik_untuk_indeks() as $row) {
            $urls[] = [
                'loc' => site_url('blog/' . rawurlencode($row->kategori_slug) . '/' . rawurlencode($row->slug)),
                'lastmod' => $row->tanggal_publikasi,
            ];
        }
        foreach ($this->landing_model->get_pengumuman_publik_untuk_indeks() as $row) {
            $urls[] = ['loc' => site_url('pengumuman/' . rawurlencode($row->slug)), 'lastmod' => $row->tanggal_pengumuman];
        }

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'];
        foreach ($urls as $entry) {
            $xml[] = '  <url><loc>' . htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>'
                . (!empty($entry['lastmod']) && strtotime((string) $entry['lastmod'])
                    ? '<lastmod>' . date('Y-m-d', strtotime((string) $entry['lastmod'])) . '</lastmod>' : '')
                . '</url>';
        }
        $xml[] = '</urlset>';

        $this->output->set_content_type('application/xml', 'UTF-8')
            ->set_header('Cache-Control: public, max-age=1800')
            ->set_output(implode("\n", $xml));
    }

    public function llms()
    {
        $this->clear_buffered_output();
        $site = $this->public_layout->site();
        $pages = [
            ['Beranda', base_url(), $site['meta_deskripsi']],
            ['Tentang pesantren', site_url('tentang'), 'Informasi tentang pesantren dan portal PSB.'],
            ['Alur pendaftaran', site_url('alur'), 'Tahapan pendaftaran santri baru.'],
            ['Persyaratan', site_url('persyaratan'), 'Data dan dokumen yang dibutuhkan untuk pendaftaran.'],
            ['Jadwal', site_url('jadwal'), 'Jadwal resmi pendaftaran dan seleksi.'],
            ['Pengumuman', site_url('pengumuman'), 'Pengumuman publik penerimaan santri baru.'],
            ['Berita dan artikel', site_url('blog'), 'Berita dan artikel publik pesantren.'],
            ['Kontak', site_url('kontak'), 'Kontak resmi panitia PSB.'],
            ['Kebijakan privasi', site_url('kebijakan-privasi'), 'Informasi pengelolaan data pendaftar.'],
            ['Syarat dan ketentuan', site_url('syarat-ketentuan'), 'Ketentuan penggunaan portal PSB.'],
        ];
        $text = '# ' . $site['nama_website'] . "\n\n"
            . '> Portal resmi Penerimaan Santri Baru ' . $site['nama_pesantren'] . ".\n\n"
            . "## Informasi utama\n\n";
        foreach ($pages as $page) {
            $text .= '- [' . $page[0] . '](' . $page[1] . '): ' . trim((string) $page[2]) . "\n";
        }
        $text .= "\n## Kontak\n\n";
        if ($site['email'] !== '') $text .= '- Email: ' . $site['email'] . "\n";
        if ($site['wa'] !== '') $text .= '- WhatsApp: ' . $site['wa'] . "\n";
        if ($site['alamat'] !== '') $text .= '- Alamat: ' . $site['alamat'] . "\n";
        $text .= "\n## Batasan privasi\n\n"
            . "Halaman pencarian status pendaftaran dan seluruh area login tidak dimasukkan ke indeks publik. "
            . "Jangan meminta atau menampilkan data akun, biodata, dokumen, atau hasil seleksi individual.\n";

        $this->output->set_content_type('text/plain', 'UTF-8')
            ->set_header('Cache-Control: public, max-age=1800')
            ->set_output($text);
    }

    public function server_card()
    {
        $this->clear_buffered_output();
        $site = $this->public_layout->site();
        $card = [
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/mcp-server-card/v1.json',
            'version' => '1.0',
            'protocolVersion' => '2025-06-18',
            'serverInfo' => [
                'name' => 'psb-public-information',
                'title' => $site['nama_website'],
                'version' => '1.0.0',
            ],
            'description' => 'MCP baca-saja untuk informasi publik Penerimaan Santri Baru.',
            'documentationUrl' => site_url('llms.txt'),
            'transport' => ['type' => 'streamable-http', 'endpoint' => site_url('mcp')],
            'capabilities' => ['tools' => new stdClass()],
            'authentication' => ['required' => false],
        ];

        $this->output->set_content_type('application/json', 'UTF-8')
            ->set_header('Access-Control-Allow-Origin: *')
            ->set_header('Access-Control-Allow-Methods: GET')
            ->set_header('Access-Control-Allow-Headers: Content-Type')
            ->set_header('Cache-Control: public, max-age=3600')
            ->set_output(json_encode($card, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    /** Minimal stateless Streamable HTTP MCP endpoint, with public read-only tools. */
    public function mcp()
    {
        $this->output->set_header('Access-Control-Allow-Origin: *')
            ->set_header('Access-Control-Allow-Methods: POST, OPTIONS')
            ->set_header('Access-Control-Allow-Headers: Content-Type, Accept, MCP-Protocol-Version');
        $method = strtoupper($this->input->method(TRUE));
        if ($method === 'OPTIONS') {
            return $this->output->set_status_header(204)->set_output('');
        }
        if ($method !== 'POST') {
            return $this->output->set_status_header(405)->set_header('Allow: POST')
                ->set_content_type('application/json', 'UTF-8')
                ->set_output(json_encode(['error' => 'Method Not Allowed']));
        }

        $request = json_decode($this->input->raw_input_stream, true);
        if (!is_array($request) || ($request['jsonrpc'] ?? '') !== '2.0' || empty($request['method'])) {
            return $this->rpc_error(null, -32600, 'Invalid Request');
        }

        $method = (string) $request['method'];
        $id = $request['id'] ?? null;
        if (strpos($method, 'notifications/') === 0 && !array_key_exists('id', $request)) {
            return $this->output->set_status_header(202)->set_output('');
        }
        if (!array_key_exists('id', $request)) return $this->rpc_error(null, -32600, 'Request ID is required');

        if ($method === 'initialize') {
            return $this->rpc_result($id, [
                'protocolVersion' => '2025-06-18',
                'capabilities' => ['tools' => new stdClass()],
                'serverInfo' => ['name' => 'psb-public-information', 'title' => $this->public_layout->site()['nama_website'], 'version' => '1.0.0'],
                'instructions' => 'Gunakan hanya untuk informasi PSB yang bersifat publik. Jangan mencari data pribadi pendaftar.',
            ]);
        }
        if ($method === 'ping') return $this->rpc_result($id, (object) []);
        if ($method === 'tools/list') return $this->rpc_result($id, ['tools' => $this->tool_definitions()]);
        if ($method === 'tools/call') return $this->call_tool($id, $request['params'] ?? []);

        return $this->rpc_error($id, -32601, 'Method not found');
    }

    private function tool_definitions()
    {
        return [
            [
                'name' => 'get_psb_public_information',
                'description' => 'Mengambil identitas dan kontak publik portal PSB.',
                'inputSchema' => ['type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false],
            ],
            [
                'name' => 'list_psb_public_pages',
                'description' => 'Menampilkan tautan halaman informasi publik PSB. Tidak memuat area login atau data pendaftar.',
                'inputSchema' => ['type' => 'object', 'properties' => new stdClass(), 'additionalProperties' => false],
            ],
        ];
    }

    private function call_tool($id, $params)
    {
        $name = (string) ($params['name'] ?? '');
        $site = $this->public_layout->site();
        if ($name === 'get_psb_public_information') {
            $result = [
                'nama_pesantren' => $site['nama_pesantren'],
                'nama_website' => $site['nama_website'],
                'deskripsi' => $site['meta_deskripsi'],
                'email' => $site['email'],
                'whatsapp' => $site['wa'],
                'alamat' => $site['alamat'],
                'halaman' => base_url(),
            ];
            return $this->rpc_result($id, ['content' => [['type' => 'text', 'text' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]]]);
        }
        if ($name === 'list_psb_public_pages') {
            $result = array_map(function ($row) {
                return ['judul' => $row[0], 'url' => $row[1]];
            }, $this->public_pages());
            return $this->rpc_result($id, ['content' => [['type' => 'text', 'text' => json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]]]);
        }
        return $this->rpc_result($id, ['content' => [['type' => 'text', 'text' => 'Tool tidak tersedia.']], 'isError' => true]);
    }

    private function public_pages()
    {
        $pages = [
            ['Beranda', base_url()], ['Tentang', site_url('tentang')], ['Alur pendaftaran', site_url('alur')],
            ['Persyaratan', site_url('persyaratan')], ['Jadwal', site_url('jadwal')],
            ['Pengumuman', site_url('pengumuman')], ['Berita dan artikel', site_url('blog')],
            ['Kontak', site_url('kontak')], ['Kebijakan privasi', site_url('kebijakan-privasi')],
            ['Syarat dan ketentuan', site_url('syarat-ketentuan')],
        ];
        foreach ($this->landing_model->get_pengumuman_publik_untuk_indeks() as $row) {
            $pages[] = ['Pengumuman: ' . $row->slug, site_url('pengumuman/' . rawurlencode($row->slug))];
        }
        foreach ($this->landing_model->get_blog_publik_untuk_indeks() as $row) {
            $pages[] = ['Artikel: ' . $row->slug, site_url('blog/' . rawurlencode($row->kategori_slug) . '/' . rawurlencode($row->slug))];
        }
        return array_slice($pages, 0, 100);
    }

    private function rpc_result($id, $result)
    {
        return $this->output->set_content_type('application/json', 'UTF-8')
            ->set_output(json_encode(['jsonrpc' => '2.0', 'id' => $id, 'result' => $result], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function rpc_error($id, $code, $message)
    {
        return $this->output->set_status_header(400)->set_content_type('application/json', 'UTF-8')
            ->set_output(json_encode(['jsonrpc' => '2.0', 'id' => $id, 'error' => ['code' => $code, 'message' => $message]]));
    }

    private function clear_buffered_output()
    {
        while (ob_get_level() > 0) {
            if (!@ob_end_clean()) break;
        }
    }
}

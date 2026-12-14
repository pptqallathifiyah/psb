<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gemini_provider
{
    protected $CI;
    protected $apiKey;
    protected $baseUrl;
    protected $model;
    protected $connectTimeout;
    protected $timeout;
    protected $temperature;
    protected $maxOutputTokens;

    public function __construct()
    {
        $this->CI =& get_instance();

        $this->CI->config->load('gemini', TRUE);
        $this->CI->load->database();

        $this->apiKey = trim((string) (
            $this->CI->config->item('api_key', 'gemini') ?: ''
        ));

        $this->baseUrl = rtrim(
            (string) $this->CI->config->item('api_base_url', 'gemini'),
            '/'
        );

        $this->model = (string) $this->CI->config->item(
            'model',
            'gemini'
        );

        // Model boleh dikelola dari panel admin; API key tetap hanya di config server.
        if ($this->CI->db->table_exists('ai_providers')) {
            $provider = $this->CI->db
                ->select('model_name')
                ->where('provider_code', 'gemini')
                ->where('is_active', 1)
                ->order_by('id', 'ASC')
                ->get('ai_providers')
                ->row();

            if (
                $provider &&
                preg_match('/^gemini-[a-zA-Z0-9.-]{1,90}$/', (string) $provider->model_name)
            ) {
                $this->model = (string) $provider->model_name;
            }
        }

        $this->connectTimeout = max(5, (int) $this->CI->config->item(
            'connect_timeout',
            'gemini'
        ));

        $this->timeout = max(15, (int) $this->CI->config->item(
            'timeout',
            'gemini'
        ));

        $this->temperature = (float) $this->CI->config->item(
            'temperature',
            'gemini'
        );

        $this->maxOutputTokens = max(256, (int) $this->CI->config->item(
            'max_output_tokens',
            'gemini'
        ));
    }

    public function generate(
        $prompt,
        $systemInstruction = null,
        $options = []
    ) {
        if ($this->apiKey === '') {
            return $this->error(
                'API_KEY_MISSING',
                'Konfigurasi API Key Gemini belum tersedia.'
            );
        }

        if (!function_exists('curl_init')) {
            return $this->error(
                'CURL_UNAVAILABLE',
                'Ekstensi cURL PHP tidak tersedia.'
            );
        }

        $prompt = trim((string) $prompt);

        if ($prompt === '') {
            return $this->error(
                'EMPTY_PROMPT',
                'Pesan tidak boleh kosong.'
            );
        }

        if (!is_array($options)) {
            $options = [];
        }

        $url = $this->baseUrl
            . '/models/'
            . rawurlencode($this->model)
            . ':generateContent';

        $payload = [
            'contents' => [
                [
                    'role' => 'user',
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => isset($options['temperature'])
                    ? (float) $options['temperature']
                    : $this->temperature,

                'maxOutputTokens' => isset($options['max_output_tokens'])
                    ? max(256, (int) $options['max_output_tokens'])
                    : $this->maxOutputTokens
            ]
        ];

        if (
            is_string($systemInstruction) &&
            trim($systemInstruction) !== ''
        ) {
            $payload['systemInstruction'] = [
                'parts' => [
                    ['text' => trim($systemInstruction)]
                ]
            ];
        }

        $jsonPayload = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        if ($jsonPayload === false) {
            return $this->error(
                'JSON_ENCODING_ERROR',
                'Gagal memproses data permintaan.'
            );
        }

        $ch = curl_init($url);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . $this->apiKey
            ],
            CURLOPT_POSTFIELDS => $jsonPayload,
            CURLOPT_CONNECTTIMEOUT => $this->connectTimeout,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);

        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        if ($response === false) {
            log_message(
                'error',
                'Gemini cURL error: ' . $curlError
            );

            return $this->error(
                'CONNECTION_ERROR',
                'Tidak dapat terhubung ke layanan AI.'
            );
        }

        $result = json_decode($response, true);

        if (!is_array($result)) {
            log_message(
                'error',
                'Gemini returned invalid JSON. HTTP: ' . $httpCode
            );

            return $this->error(
                'INVALID_RESPONSE',
                'Layanan AI memberikan respons yang tidak valid.',
                $httpCode
            );
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            $googleMessage = $result['error']['message']
                ?? 'Unknown API error';

            log_message(
                'error',
                'Gemini API error. HTTP: '
                . $httpCode
                . ' - '
                . $googleMessage
            );

            return $this->error(
                $this->mapErrorCode($httpCode),
                $this->mapErrorMessage($httpCode),
                $httpCode
            );
        }

        $candidate = $result['candidates'][0] ?? null;

        if (!is_array($candidate)) {
            log_message(
                'error',
                'Gemini returned no candidate. HTTP: ' . $httpCode
            );

            return $this->error(
                'EMPTY_RESPONSE',
                'AI belum dapat memberikan jawaban.',
                $httpCode
            );
        }

        $finishReason = $candidate['finishReason'] ?? 'UNKNOWN';

        if ($finishReason === 'MAX_TOKENS') {
            log_message(
                'error',
                'Gemini output truncated by MAX_TOKENS. Model: '
                . $this->model
            );

            return $this->error(
                'OUTPUT_TRUNCATED',
                'Jawaban AI mencapai batas panjang respons.',
                $httpCode,
                $finishReason
            );
        }

        if (
            !in_array(
                $finishReason,
                ['STOP', 'UNKNOWN'],
                true
            )
        ) {
            log_message(
                'error',
                'Gemini response not completed. Finish reason: '
                . $finishReason
            );

            return $this->error(
                'INCOMPLETE_RESPONSE',
                'AI belum dapat menyelesaikan jawaban.',
                $httpCode,
                $finishReason
            );
        }

        $parts = $candidate['content']['parts'] ?? [];

        if (!is_array($parts)) {
            return $this->error(
                'INVALID_RESPONSE',
                'Format jawaban AI tidak valid.',
                $httpCode,
                $finishReason
            );
        }

        $textParts = [];

        foreach ($parts as $part) {
            if (
                !empty($part['thought']) ||
                !isset($part['text']) ||
                !is_string($part['text']) ||
                trim($part['text']) === ''
            ) {
                continue;
            }

            $textParts[] = trim($part['text']);
        }

        $answer = trim(implode("\n", $textParts));

        if ($answer === '') {
            return $this->error(
                'EMPTY_RESPONSE',
                'AI belum dapat memberikan jawaban.',
                $httpCode,
                $finishReason
            );
        }

        return [
            'success' => true,
            'code' => 'GENERATED',
            'message' => 'Berhasil mendapatkan respons Gemini.',
            'answer' => $answer,
            'model' => $this->model,
            'http_code' => $httpCode,
            'finish_reason' => $finishReason,
            'usage' => $result['usageMetadata'] ?? null
        ];
    }

    protected function mapErrorCode($httpCode)
    {
        switch ($httpCode) {
            case 400:
                return 'BAD_REQUEST';

            case 401:
            case 403:
                return 'AUTHENTICATION_ERROR';

            case 404:
                return 'MODEL_NOT_FOUND';

            case 429:
                return 'RATE_LIMIT';

            case 500:
            case 502:
            case 503:
                return 'AI_SERVICE_UNAVAILABLE';

            default:
                return 'API_ERROR';
        }
    }

    protected function mapErrorMessage($httpCode)
    {
        switch ($httpCode) {
            case 400:
                return 'Permintaan AI tidak valid.';

            case 401:
            case 403:
                return 'Akses layanan AI bermasalah.';

            case 404:
                return 'Model AI tidak ditemukan.';

            case 429:
                return 'Layanan AI sedang mencapai batas penggunaan. Silakan coba beberapa saat lagi.';

            case 500:
            case 502:
            case 503:
                return 'Layanan AI sedang mengalami gangguan.';

            default:
                return 'Terjadi kesalahan saat menghubungi layanan AI.';
        }
    }

    protected function error(
        $code,
        $message,
        $httpCode = 0,
        $finishReason = null
    ) {
        return [
            'success' => false,
            'code' => $code,
            'message' => $message,
            'answer' => null,
            'http_code' => $httpCode,
            'finish_reason' => $finishReason
        ];
    }
}

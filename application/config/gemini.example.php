<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['api_key'] = '';
$config['api_base_url'] = 'https://generativelanguage.googleapis.com/v1beta';
$config['model'] = 'gemini-3.5-flash-lite';
$config['connect_timeout'] = 10;
$config['timeout'] = 30;
$config['temperature'] = 0.3;
$config['max_output_tokens'] = 1024;

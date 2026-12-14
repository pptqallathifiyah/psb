<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp';
$config['smtp_host'] = 'smtp.example.invalid';
$config['smtp_port'] = 465;
$config['smtp_user'] = 'REPLACE_WITH_SMTP_USERNAME';
$config['smtp_pass'] = 'REPLACE_WITH_SMTP_PASSWORD';
$config['smtp_crypto'] = 'ssl';
$config['mailtype'] = 'html';
$config['charset'] = 'utf-8';
$config['newline'] = "\r\n";
$config['crlf'] = "\r\n";
$config['wordwrap'] = TRUE;

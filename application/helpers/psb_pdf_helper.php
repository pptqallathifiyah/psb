<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('psb_stream_pdf')) {
    /** Send only validated PDF bytes, discarding accidental PHP/framework output. */
    function psb_stream_pdf($pdf, $filename)
    {
        try {
            $bytes = $pdf->output();
        } catch (Throwable $exception) {
            log_message('error', 'PDF generation failed: ' . $exception->getMessage());
            show_error('Formulir PDF gagal dibuat. Periksa log aplikasi.', 500);
            return;
        }

        if (!is_string($bytes) || substr($bytes, 0, 5) !== '%PDF-') {
            log_message('error', 'Dompdf returned an invalid PDF response.');
            show_error('Server tidak menghasilkan dokumen PDF yang valid.', 500);
            return;
        }

        while (ob_get_level() > 0) {
            @ob_end_clean();
        }

        if (headers_sent($sourceFile, $sourceLine)) {
            log_message('error', 'PDF headers already sent at ' . $sourceFile . ':' . $sourceLine);
            show_error('Respons PDF tidak dapat dikirim karena output sudah dimulai.', 500);
            return;
        }

        $safeFilename = basename((string) $filename);
        $safeFilename = str_replace(["\r", "\n", '"'], '', $safeFilename);
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . $safeFilename . '"');
        header('Content-Length: ' . strlen($bytes));
        header('Cache-Control: private, no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');
        echo $bytes;
        exit;
    }
}

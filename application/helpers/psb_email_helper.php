
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Jalankan pengiriman antrean email PSB.
 * Panggil hanya setelah transaksi utama berhasil commit.
 */
if (!function_exists('psb_proses_antrean_email')) {
    function psb_proses_antrean_email($limit = 10)
    {
        $CI =& get_instance();

        try {
            $CI->load->library('email_psb');

            $hasil = $CI->email_psb->proses_antrean($limit);

            if ($hasil['gagal'] > 0) {
                log_message(
                    'error',
                    'Worker Email PSB: ' .
                    $hasil['gagal'] .
                    ' email gagal dikirim.'
                );
            }

            return $hasil;

        } catch (Throwable $e) {
            log_message(
                'error',
                'Worker Email PSB error: ' . $e->getMessage()
            );

            return [
                'diproses' => 0,
                'terkirim' => 0,
                'gagal'    => 0,
            ];
        }
    }
}

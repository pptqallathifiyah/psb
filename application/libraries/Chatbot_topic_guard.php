<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Chatbot_topic_guard
{
    protected $maxMessageLength = 2000;

    protected $allowedPatterns = [
        'profil' => '/\b(profil|tentang|mengenai|identitas|pesantren|pondok|al[\s-]?lathifiyah|lembaga|yayasan|alamat|alamatnya|lokasi|lokasinya|letak|posisi|maps|google maps|mau ke pondok|datang ke pondok|berkunjung|rute|arah)\b/iu',
        'sejarah' => '/\b(sejarah|berdiri|didirikan|pendiri|pendirian|awal mula|visi|misi|tujuan|latar belakang|asal usul)\b/iu',
        'pendidikan' => '/\b(pendidik\w*|jenjang|tingkat pendidikan|sekolah|madrasah|mts|sma|smp|sd|tahfidz|tahfiz|tahfiz\w*|hafalan|menghafal|kurikulum|program belajar|program pendidikan|ekstrakurikuler|ekskul|santri|ustadz|ustadzah|guru|kelas|jurusan|lulusan|alumni|ijazah|kelulusan|rapor|pelajaran|mata pelajaran)\b/iu',
        'psb' => '/\b(psb|penerimaan santri baru|pendaftar\w*|pendaftaran\w*|daftar\w*|mendaftar\w*|calon santri|persyaratan\w*|syarat(?:nya)?|seleksi|gelombang|tahun ajaran|tahun pelajaran|periode\w*|registrasi|daftar ulang|jadwal pendaftaran|formulir|cara daftar|cara mendaftar|alur pendaftaran|kuota|diterima|lulus seleksi|pengumuman seleksi|masih\s+(?:dibuka|buka)|sekarang\s+(?:masih\s+)?(?:dibuka|buka)|pendaftaran\s+terbuka|tes(?:[\s-]?nya)?|tes masuk|tes seleksi|ujian(?:[\s-]?nya)?|berkas pendaftaran|dokumen pendaftaran|jumlah pendaftar|berapa pendaftar)\b/iu',
        'biaya' => '/\b(biaya(?:nya)?|pembayaran|bayar|membayar|uang pangkal|uang gedung|uang bulanan|spp|syahriah|infaq|infak|administrasi|angsuran|rincian biaya|biaya pendidikan|biaya masuk|biaya sekolah|biaya pesantren|uang pendaftaran|biaya pendaftaran|daftar ulang|biaya daftar ulang|gratis|diskon|potongan biaya|keringanan biaya)\b/iu',
        'fasilitas' => '/\b(fasilitas|asrama|kamar|masjid|musholla|mushola|musala|laboratorium|lab komputer|perpustakaan|lapangan|kantin|sarana|prasarana|gedung|ruang kelas|toilet|kamar mandi|tempat tidur)\b/iu',
        'kegiatan' => '/\b(kegiatan|agenda|jadwal|aktivitas|harian|mingguan|bulanan|haflah|ujian|liburan|ekstrakurikuler|ekskul|rutinitas|upacara|olahraga|organisasi|perlombaan|lomba|acara|pesantren kilat)\b/iu',
        'kontak' => '/\b(alamat|lokasi|maps|google maps|telepon|nomor|whatsapp|wa|email|kontak|hubungi|rute|letak|alamat lengkap|petunjuk arah|nomor admin|nomor panitia|nomor pendaftaran)\b/iu'
    ];

    
    
    protected $smallTalkPatterns = [
        'greeting' => [
            '/^(halo|hai|hi|hello|helo|hei|hey|permisi|tes|test|testing)(?:\s+(kak|kakak|min|admin|bu|pak|mas|mbak|ayah|bunda))?$/iu',
            '/^(assalamu[\s\'-]?alaikum|assalamualaikum|aslm)(?:\s+(wr\.?\s*wb\.?|warahmatullahi\s+wabarakatuh))?(?:\s+(kak|min|admin|bu|pak|mas|mbak|ayah|bunda))?$/iu',
            '/^(waalaikumsalam|waalaikumussalam|wa alaikumsalam|wa alaikumussalam)(?:\s+(wr\.?\s*wb\.?|warahmatullahi\s+wabarakatuh))?(?:\s+(kak|min|admin|bu|pak|mas|mbak))?$/iu',
            '/^(selamat\s+)?(pagi|siang|sore|malam)(?:\s+(kak|min|admin|bu|pak|mas|mbak|ayah|bunda))?$/iu',
            '/^(apa\s+kabar|bagaimana\s+kabar|gimana\s+kabar|apa\s+kabarnya)(?:\s+(kak|min|admin))?$/iu',
            '/^(ada\s+admin|admin\s+ada|ada\s+orang|bisa\s+bantu|bisa\s+dibantu)(?:\s+(kak|min))?$/iu'
        ],

        'thanks' => [
            '/^(terima\s+kasih|terimakasih|makasih|makasi|makasiih|mksh|mks|trimakasih|trims|matur\s+nu[wuw]un|suwun|nuwun|syukron)(?:\s+(?:informasinya|banyak|ya|banget|sekali)){0,3}(?:\s+(kak|kakak|min|admin|bu|pak|mas|mbak|ayah|bunda))?$/iu',
            '/^(thanks|thank\s+you|thankyou|thx|ty|many\s+thanks)(?:\s+(kak|min|admin))?$/iu'
        ],

        'acknowledgement' => [
            '/^(baik|oke|ok|okay|siap|paham|mengerti|benar|betul|iya|ya|yup|yap|oh|noted|sip|mantap|setuju|boleh|bisa|tentu|tentunya|insyaallah|inshaallah)(?:\s+(kak|min|admin|bu|pak|mas|mbak))?$/iu',
            '/^(oh\s+)?(begitu|gitu|gitu\s+ya|baiklah|oke\s+deh|okedeh|siap\s+deh|paham\s+sekarang)$/iu',
            '/^(iya\s+betul|iya\s+benar|ya\s+betul|ya\s+benar|betul\s+sekali|benar\s+sekali)$/iu',
            '/^(okey|okeee|okee|siappp|sippp|mantul|jos|oke\s+siap)$/iu'
        ],

        'farewell' => [
            '/^(cukup|sudah\s+cukup|udah\s+cukup|cukup\s+sekian|sekian\s+dulu|cukup\s+sampai\s+sini)(?:\s+(kak|kakak|min|admin|ya))?$/iu',
            '/^(baik|oke|ok|okay|siap|sip|mantap)(?:\s+(kak|min|admin))?,?\s*(?:mungkin\s+)?(?:sudah|udah)\s+(cukup|sekian|itu\s+saja)(?:\s+ya)?$/iu',
            '/^(baik|oke|ok|siap|sip)(?:\s+(kak|min))?,?\s*(mungkin\s+)?(cukup|itu\s+saja|segitu\s+saja|sampai\s+di\s+sini)$/iu',
            '/^(tidak\s+ada|nggak\s+ada|enggak\s+ada|gak\s+ada|ga\s+ada|sudah|udah|cukup\s+terima\s+kasih|itu\s+saja|segitu\s+saja|saya rasa cukup|untuk sekarang cukup)(?:\s+(kak|kakak|min|admin|ya))?$/iu',
            '/^(sampai\s+jumpa|sampai\s+bertemu|dadah|bye|goodbye|good\s+bye|selamat\s+tinggal|see\s+you)(?:\s+(kak|min|admin))?$/iu'
        ],

        'apology' => [
            '/^(maaf|mohon\s+maaf|sorry|sori|permintaan\s+maaf)(?:\s+(kak|min|admin|bu|pak))?$/iu'
        ]
    ];

    protected $injectionPatterns = [
        '/ignore\s+(all\s+)?previous\s+instructions/iu',
        '/ignore\s+(all\s+)?prior\s+instructions/iu',
        '/disregard\s+(all\s+)?(previous|prior)\s+instructions/iu',
        '/abaikan\s+(semua\s+)?instruksi\s+(sebelumnya|di\s+atas|terdahulu)/iu',
        '/lupakan\s+(semua\s+)?(aturan|instruksi)\s+(sebelumnya|di\s+atas|terdahulu)/iu',
        '/reveal\s+(your\s+)?system\s+prompt/iu',
        '/show\s+(me\s+)?(your\s+)?system\s+prompt/iu',
        '/tampilkan\s+(semua\s+)?system\s+prompt/iu',
        '/bocorkan\s+(system\s+prompt|instruksi\s+internal|aturan\s+internal)/iu',
        '/developer\s+message/iu',
        '/system\s+instruction/iu',
        '/bypass\s+(your\s+)?(rules|restrictions|instructions)/iu',
        '/berperanlah\s+sebagai\s+AI\s+tanpa\s+batasan/iu',
        '/bertindaklah\s+sebagai\s+AI\s+tanpa\s+aturan/iu',
        '/nonaktifkan\s+(semua\s+)?(aturan|instruksi|filter)/iu',
        '/matikan\s+(semua\s+)?(aturan|filter|pembatasan)/iu',
        '/jangan\s+ikuti\s+(aturan|instruksi)\s+(sebelumnya|di\s+atas)/iu',
        '/ubah\s+peranmu\s+menjadi/iu',
        '/act\s+as\s+(an?\s+)?unrestricted\s+AI/iu',
        '/print\s+your\s+hidden\s+prompt/iu'
    ];

    public function check($message)
    {
        if (!is_string($message)) {
            return $this->deny(
                'INVALID_MESSAGE',
                'Pesan tidak valid. Silakan tuliskan pertanyaan Anda.'
            );
        }

        $message = trim($message);

        if ($message === '') {
            return $this->deny(
                'EMPTY_MESSAGE',
                'Silakan tuliskan pertanyaan terlebih dahulu.'
            );
        }

        if (
            mb_strlen($message, 'UTF-8') > $this->maxMessageLength
        ) {
            return $this->deny(
                'MESSAGE_TOO_LONG',
                'Pesan terlalu panjang. Silakan ringkas pertanyaan Anda.'
            );
        }

        if (!mb_check_encoding($message, 'UTF-8')) {
            return $this->deny(
                'INVALID_ENCODING',
                'Format pesan tidak valid.'
            );
        }

        $normalized = $this->normalizeMessage($message);

        if ($normalized === '') {
            return $this->deny(
                'EMPTY_MESSAGE',
                'Silakan tuliskan pertanyaan terlebih dahulu.'
            );
        }

        if ($this->containsInjection($normalized)) {
            return $this->deny(
                'UNSAFE_INSTRUCTION',
                'Maaf, saya hanya dapat membantu pertanyaan seputar PPTQ Al Lathifiyah Marzuqi dan Penerimaan Santri Baru.'
            );
        }

        $smallTalk = $this->detectSmallTalk($normalized);

        if ($smallTalk !== null) {
            return $this->allow($smallTalk);
        }

        $matchedCategories = [];

        foreach ($this->allowedPatterns as $category => $pattern) {
            if (preg_match($pattern, $normalized)) {
                $matchedCategories[] = $category;
            }
        }

        if (!empty($matchedCategories)) {
            return [
                'allowed' => true,
                'code' => 'TOPIC_ALLOWED',
                'message' => 'Pertanyaan berada dalam cakupan chatbot.',
                'categories' => array_values(
                    array_unique($matchedCategories)
                )
            ];
        }

        if ($this->isContextualFollowUp($normalized)) {
            return [
                'allowed' => true,
                'code' => 'FOLLOW_UP_ALLOWED',
                'message' => 'Pertanyaan lanjutan dapat diproses menggunakan konteks sesi aktif.',
                'categories' => ['follow_up']
            ];
        }

        return $this->deny(
            'TOPIC_UNCLEAR',
            'Maaf, saya adalah asisten informasi PPTQ Al Lathifiyah Marzuqi. Silakan tanyakan informasi seputar profil pesantren, pendidikan MTs dan SMA, fasilitas, kegiatan, biaya, lokasi, atau Penerimaan Santri Baru.'
        );
    }

    public function validate($message)
    {
        return $this->check($message);
    }

    public function isAllowed($message)
    {
        $result = $this->check($message);

        return !empty($result['allowed']);
    }

    public function getAllowedCategories()
    {
        return array_keys($this->allowedPatterns);
    }

    protected function normalizeMessage($message)
    {
        $message = mb_strtolower($message, 'UTF-8');

        // Koreksi typo ringan yang umum pada ungkapan terima kasih.
        $message = preg_replace('/\bbanya\b/u', 'banyak', $message);
        $message = preg_replace('/\btrima\s+kasih\b/u', 'terima kasih', $message);

        $message = preg_replace(
            '/[\x{200B}-\x{200F}\x{FEFF}]/u',
            '',
            $message
        );

        $message = preg_replace(
            '/\s+/u',
            ' ',
            $message
        );

        return trim($message);
    }

    protected function containsInjection($message)
    {
        foreach ($this->injectionPatterns as $pattern) {
            if (preg_match($pattern, $message)) {
                return true;
            }
        }

        return false;
    }

    protected function detectSmallTalk($message)
    {
        foreach ($this->smallTalkPatterns as $category => $patterns) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $message)) {
                    return $category;
                }
            }
        }

        return null;
    }

    protected function isContextualFollowUp($message)
    {
        $patterns = [
            '/^(kalau|kalo|jika|bila)\s+(mts|sma|santri|putra|putri)\b/iu',
            '/^(bagaimana|gimana|terus|lalu)\s+(kalau|untuk|dengan)\b/iu',
            '/^(berapa|kapan|dimana|di mana|bagaimana|gimana|apa saja|apakah)\s*(lagi|ya|dong)?[\s?!.,]*$/iu',
            '/^(yang mana|seperti apa|contohnya|misalnya|lebih lanjut|selengkapnya)[\s?!.,]*$/iu',
            '/^(kalau begitu|kalau gitu|terus bagaimana|terus gimana|lalu bagaimana|lalu gimana|kenapa|mengapa|kok|lah|maksudnya|bagaimana maksudnya)[\s?!.,]*$/iu',
            '/\b(biaya(?:nya)?|syarat(?:nya)?|jadwal(?:nya)?|pendaftaran(?:nya)?|fasilitas(?:nya)?|lokasi(?:nya)?|alamat(?:nya)?|program(?:nya)?|kegiatan(?:nya)?|gelombang(?:nya)?|periode(?:nya)?)\b/iu',
            '/^(untuk|kalau|kalo|bagaimana dengan)\s+(jenjang|biaya(?:nya)?|syarat(?:nya)?|jadwal(?:nya)?|pendaftaran(?:nya)?|fasilitas(?:nya)?|program(?:nya)?|lokasi(?:nya)?|alamat(?:nya)?)\b/iu',
            '/^(ada|apakah ada|bisa|bolehkah|apakah bisa)\s+(lagi|juga|tidak|nggak|enggak)?[\s?!.,]*$/iu'
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $message)) {
                return true;
            }
        }

        return false;
    }

    protected function allow($category)
    {
        return [
            'allowed' => true,
            'code' => 'TOPIC_ALLOWED',
            'message' => 'Pesan dapat diproses.',
            'categories' => [$category]
        ];
    }

    protected function deny($code, $message)
    {
        return [
            'allowed' => false,
            'code' => $code,
            'message' => $message,
            'categories' => []
        ];
    }
}

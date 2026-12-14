<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$chatbotEnabled = true;
if (isset($this->db) && $this->db->table_exists('ai_chat_settings')) {
    $chatbotSettings = $this->db->select('is_enabled')->where('id', 1)->get('ai_chat_settings')->row_array();
    if (is_array($chatbotSettings)) {
        $chatbotEnabled = (int) ($chatbotSettings['is_enabled'] ?? 1) === 1;
    }
}
?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<!-- Aturan kritis sebelum markup agar panel tidak sempat tampil tanpa gaya. -->
<style>
.alc{position:fixed;right:20px;bottom:max(20px,env(safe-area-inset-bottom));z-index:9999}
#ai-chat-widget:not(.alc-ready) .alc-panel,#ai-chat-widget:not(.alc-ready) .alc-teaser{visibility:hidden!important;opacity:0!important;pointer-events:none!important}
</style>

<div id="ai-chat-widget" class="alc">

    <!-- Teaser: muncul sekali untuk mengundang pengunjung -->
    <div id="ai-chat-teaser" class="alc-teaser" role="button" tabindex="0" aria-label="Buka asisten AI">
        <span class="alc-teaser__text">Ada pertanyaan seputar pendaftaran santri baru?</span>
        <button id="ai-chat-teaser-close" type="button" class="alc-teaser__close" aria-label="Tutup sapaan">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <!-- Tombol peluncur -->
    <button id="ai-chat-toggle" type="button" class="alc-launcher" aria-label="Buka asisten AI" aria-expanded="false" aria-controls="ai-chat-panel">
        <svg id="ai-chat-icon-open" class="alc-launcher__icon alc-launcher__icon--open" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 11.5a8.4 8.4 0 0 1-12.2 7.5L3 20.5l1.6-5.2A8.5 8.5 0 1 1 21 11.5Z"/>
            <path d="M8.5 10.5h7M8.5 14h4.5"/>
        </svg>
        <svg id="ai-chat-icon-close" class="alc-launcher__icon alc-launcher__icon--close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
            <path d="m6 6 12 12M18 6 6 18"/>
        </svg>
    </button>

    <!-- Panel percakapan -->
    <section id="ai-chat-panel" class="alc-panel" aria-label="Asisten informasi PPTQ Al Lathifiyah Marzuqi" aria-hidden="true">

        <header class="alc-header">
            <div class="alc-header__brand">
                <div class="alc-header__avatar">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true">
                        <rect x="6" y="6" width="12" height="12" rx="1"/>
                        <rect x="6" y="6" width="12" height="12" rx="1" transform="rotate(45 12 12)"/>
                        <circle cx="12" cy="12" r="1.6" fill="currentColor" stroke="none"/>
                    </svg>
                    <span class="alc-header__dot <?= $chatbotEnabled ? '' : 'is-offline'; ?>" aria-hidden="true"></span>
                </div>
                <div class="alc-header__info">
                    <h3 class="alc-header__title">Asisten Al Lathifiyah Marzuqi</h3>
                    <p class="alc-header__sub"><?= $chatbotEnabled ? 'Aktif' : 'Offline'; ?> &middot; Asisten informasi pesantren</p>
                </div>
            </div>
            <div class="alc-header__actions">
                <button id="ai-chat-restart" type="button" class="alc-iconbtn" aria-label="Mulai percakapan baru" title="Percakapan baru">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/></svg>
                </button>
                <button id="ai-chat-close" type="button" class="alc-iconbtn" aria-label="Tutup percakapan" title="Tutup">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg>
                </button>
            </div>
        </header>

        <div class="alc-body">
            <div id="ai-chat-messages" class="alc-messages" role="log" aria-live="polite" aria-relevant="additions"></div>
            <button id="ai-chat-scroll" type="button" class="alc-scrollbtn" aria-label="Ke pesan terbaru">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
        </div>

        <div id="ai-chat-status" class="alc-status" role="status"></div>

        <form id="ai-chat-form" class="alc-composer" autocomplete="off">
            <div class="alc-composer__box">
                <textarea id="ai-chat-input" rows="1" maxlength="2000" placeholder="Menyambungkan..." aria-label="Tulis pertanyaan" disabled></textarea>
                <button id="ai-chat-send" type="submit" class="alc-send" disabled aria-label="Kirim pesan">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 19V5"/><path d="m5 12 7-7 7 7"/></svg>
                </button>
            </div>
            <div class="alc-composer__foot">
                <p>Informasi AI dapat memiliki keterbatasan. Silakan konfirmasi informasi penting kepada admin pesantren.</p>
                <span id="ai-chat-count" class="alc-count" aria-live="off"></span>
            </div>
        </form>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/marked@15.0.7/marked.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.2.6/dist/purify.min.js"></script>

<style>
/* =========================================================
   AI Chat Widget — PPTQ Al Lathifiyah Marzuqi
   Palet diselaraskan dengan header/footer situs:
   emerald (utama) + amber (aksen) + stone (netral).
   Semua gaya memakai prefix .alc agar tidak bentrok dengan Tailwind/tema lain.
   Ubah warna merek cukup lewat variabel di bawah.
   ========================================================= */
.alc{
    /* Emerald — sama dengan emerald-950/900/800/700/500/100/50 di Tailwind */
    --alc-900:#022c22; --alc-800:#064e3b; --alc-700:#065f46; --alc-600:#047857; --alc-500:#10b981; --alc-100:#d1fae5; --alc-50:#ecfdf5;
    /* Amber — aksen (tombol Daftar, garis menu aktif, ikon footer) */
    --alc-gold:#f59e0b; --alc-gold-300:#fcd34d; --alc-gold-400:#fbbf24; --alc-gold-600:#d97706; --alc-gold-50:#fffbeb;
    /* Stone — netral */
    --alc-ink:#1c1917; --alc-text:#44403c; --alc-mute:#78716c; --alc-faint:#a8a29e; --alc-line:#e7e5e4; --alc-bg:#f5f5f4;
    --alc-ok:#4ade80; --alc-err:#e11d48;
    --alc-ease:cubic-bezier(.16,1,.3,1);
    position:fixed; right:20px; bottom:max(20px, env(safe-area-inset-bottom)); z-index:9999;
    font-family:'Plus Jakarta Sans',ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,sans-serif;
    -webkit-font-smoothing:antialiased; line-height:1.5;
}
.alc *,.alc *::before,.alc *::after{box-sizing:border-box}
.alc button,.alc textarea{font-family:inherit}
.alc :focus-visible{outline:2px solid var(--alc-gold); outline-offset:2px}
.alc-sr{position:absolute!important; width:1px; height:1px; overflow:hidden; clip:rect(0 0 0 0); white-space:nowrap}

/* ---------- Launcher ---------- */
.alc-launcher{
    position:relative; display:flex; align-items:center; justify-content:center;
    width:60px; height:60px; border:0; border-radius:50%; cursor:pointer; color:#fff;
    background:linear-gradient(145deg,var(--alc-700),var(--alc-900));
    box-shadow:0 14px 30px -10px rgba(2,44,34,.7),0 3px 8px rgba(28,25,23,.2),inset 0 1px 0 rgba(255,255,255,.22),0 0 0 2px rgba(251,191,36,.55);
    transition:transform .25s var(--alc-ease), box-shadow .25s var(--alc-ease);
}
.alc-launcher:hover{transform:translateY(-2px) scale(1.04); box-shadow:0 18px 36px -10px rgba(2,44,34,.75),0 4px 10px rgba(28,25,23,.22),inset 0 1px 0 rgba(255,255,255,.22),0 0 0 2px var(--alc-gold-400)}
.alc-launcher:active{transform:scale(.95)}
.alc-launcher::before{
    content:""; position:absolute; inset:0; border-radius:50%; background:var(--alc-gold); opacity:0; z-index:-1;
    animation:alc-ring 2.6s ease-out 1.8s 3;
}
.alc.is-open .alc-launcher::before{animation:none}
.alc-launcher__icon{position:absolute; width:27px; height:27px; transition:transform .35s var(--alc-ease), opacity .2s ease}
.alc-launcher__icon--close{opacity:0; transform:rotate(-90deg) scale(.5)}
.alc.is-open .alc-launcher__icon--open{opacity:0; transform:rotate(90deg) scale(.5)}
.alc.is-open .alc-launcher__icon--close{opacity:1; transform:none}
@keyframes alc-ring{0%{transform:scale(1); opacity:.4}100%{transform:scale(1.75); opacity:0}}

/* ---------- Teaser ---------- */
.alc-teaser{
    position:absolute; right:72px; bottom:8px; display:flex; align-items:center; gap:6px;
    max-width:250px; padding:10px 8px 10px 14px; border-radius:14px; cursor:pointer;
    background:#fff; color:var(--alc-ink); font-size:13px; font-weight:500; line-height:1.4;
    border:1px solid var(--alc-line); border-left:3px solid var(--alc-gold); box-shadow:0 14px 30px -12px rgba(28,25,23,.3);
    opacity:0; visibility:hidden; transform:translateX(14px) scale(.96); transform-origin:right bottom;
    transition:opacity .3s ease, transform .4s var(--alc-ease), visibility .4s;
}
.alc-teaser::after{
    content:""; position:absolute; right:-6px; bottom:16px; width:10px; height:10px; background:#fff;
    border-right:1px solid var(--alc-line); border-top:1px solid var(--alc-line); transform:rotate(45deg);
}
.alc-teaser.is-visible{opacity:1; visibility:visible; transform:none}
.alc-teaser__close{display:flex; flex:none; align-items:center; justify-content:center; width:22px; height:22px; border:0; border-radius:50%; background:transparent; color:var(--alc-faint); cursor:pointer; transition:background .2s, color .2s}
.alc-teaser__close:hover{background:var(--alc-bg); color:var(--alc-ink)}
.alc-teaser__close svg{width:12px; height:12px}

/* ---------- Panel ---------- */
.alc-panel{
    position:absolute; right:0; bottom:76px; display:flex; flex-direction:column; overflow:hidden;
    width:392px; height:min(640px, calc(100vh - 7.5rem)); height:min(640px, calc(100dvh - 7.5rem));
    background:#fff; border-radius:22px; border:1px solid rgba(28,25,23,.08);
    box-shadow:0 40px 80px -24px rgba(2,44,34,.5),0 12px 28px -12px rgba(28,25,23,.25);
    transform-origin:bottom right; opacity:0; visibility:hidden; pointer-events:none; transform:translateY(16px) scale(.94);
    transition:opacity .25s ease, transform .4s var(--alc-ease), visibility .4s;
}
.alc.is-open .alc-panel{opacity:1; visibility:visible; pointer-events:auto; transform:none}

/* ---------- Header ---------- */
/* Pola berlian + lingkaran emas: sama dengan kelas .pola di header/footer situs */
.alc-header{
    position:relative; display:flex; align-items:center; justify-content:space-between; gap:8px; flex:none;
    padding:16px 14px 16px 16px; color:#fff; overflow:hidden;
    background:
        url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='56' height='56' viewBox='0 0 56 56'%3E%3Cpath d='M28 4l24 24-24 24L4 28z' fill='none' stroke='%23ffffff' stroke-opacity='.08'/%3E%3Ccircle cx='28' cy='28' r='4' fill='none' stroke='%23fbbf24' stroke-opacity='.18'/%3E%3C/svg%3E"),
        radial-gradient(120% 140% at 100% 0%, rgba(251,191,36,.26), transparent 55%),
        linear-gradient(135deg,var(--alc-900),var(--alc-700));
}
.alc-header::after{content:""; position:absolute; inset:auto 0 0 0; height:1px; background:linear-gradient(90deg,transparent,rgba(251,191,36,.6),transparent)}
.alc-header__brand{display:flex; align-items:center; gap:12px; min-width:0}
.alc-header__avatar{position:relative; display:flex; flex:none; align-items:center; justify-content:center; width:44px; height:44px; border-radius:14px; color:var(--alc-gold-300); background:rgba(255,255,255,.1); border:1px solid rgba(251,191,36,.4); backdrop-filter:blur(6px)}
.alc-header__avatar svg{width:25px; height:25px}
.alc-header__dot{position:absolute; right:-3px; bottom:-3px; width:12px; height:12px; border-radius:50%; background:var(--alc-ok); border:2.5px solid var(--alc-800)}
.alc-header__dot::after{content:""; position:absolute; inset:-2.5px; border-radius:50%; border:2px solid var(--alc-ok); opacity:0; animation:alc-ping 2.4s ease-out infinite}
.alc-header__dot.is-offline{background:#fda4af}
.alc-header__dot.is-offline::after{display:none}
@keyframes alc-ping{0%{transform:scale(.8); opacity:.7}100%{transform:scale(1.9); opacity:0}}
.alc-header__info{min-width:0}
.alc-header__title{margin:0; font-size:14.5px; font-weight:700; letter-spacing:-.01em; white-space:nowrap; overflow:hidden; text-overflow:ellipsis}
.alc-header__sub{margin:1px 0 0; font-size:11.5px; color:rgba(209,250,229,.9); white-space:nowrap; overflow:hidden; text-overflow:ellipsis}
.alc-header__actions{position:relative; display:flex; flex:none; gap:2px}
.alc-iconbtn{display:flex; align-items:center; justify-content:center; width:34px; height:34px; border:0; border-radius:10px; background:transparent; color:#fff; cursor:pointer; transition:background .2s, transform .2s}
.alc-iconbtn:hover{background:rgba(255,255,255,.16)}
.alc-iconbtn:active{transform:scale(.92)}
.alc-iconbtn svg{width:18px; height:18px}
#ai-chat-restart:hover svg{animation:alc-spin .6s var(--alc-ease)}
@keyframes alc-spin{to{transform:rotate(360deg)}}

/* ---------- Body / messages ---------- */
.alc-body{position:relative; display:flex; flex:1; min-height:0; background:var(--alc-bg)}
.alc-messages{flex:1; display:flex; flex-direction:column; gap:14px; overflow-y:auto; overscroll-behavior:contain; padding:18px 14px 14px; scroll-behavior:auto; scrollbar-width:thin; scrollbar-color:#d6d3d1 transparent}
.alc-messages::-webkit-scrollbar{width:6px}
.alc-messages::-webkit-scrollbar-thumb{background:#d6d3d1; border-radius:6px}

.alc-scrollbtn{
    position:absolute; right:14px; bottom:12px; display:flex; align-items:center; justify-content:center;
    width:34px; height:34px; border-radius:50%; border:1px solid var(--alc-line); background:#fff; color:var(--alc-700); cursor:pointer;
    box-shadow:0 8px 18px -8px rgba(28,25,23,.35); opacity:0; visibility:hidden; transform:translateY(8px);
    transition:opacity .2s, transform .3s var(--alc-ease), visibility .3s, border-color .2s;
}
.alc-scrollbtn:hover{border-color:var(--alc-gold)}
.alc-scrollbtn.is-visible{opacity:1; visibility:visible; transform:none}
.alc-scrollbtn svg{width:16px; height:16px}

/* Intro */
.alc-intro{display:flex; flex-direction:column; align-items:center; text-align:center; padding:6px 6px 2px; animation:alc-in .5s var(--alc-ease) both}
.alc-intro__mark{display:flex; align-items:center; justify-content:center; width:56px; height:56px; margin-bottom:12px; border-radius:18px; color:var(--alc-gold-300); background:linear-gradient(145deg,var(--alc-700),var(--alc-900)); box-shadow:0 12px 24px -10px rgba(2,44,34,.65),0 0 0 1px rgba(251,191,36,.35)}
.alc-intro__mark svg{width:30px; height:30px}
.alc-intro h4{margin:0 0 6px; font-size:17px; font-weight:700; letter-spacing:-.01em; color:var(--alc-ink)}
.alc-intro p{margin:0; max-width:300px; font-size:13px; line-height:1.65; color:var(--alc-mute)}

.alc-chips{display:flex; flex-direction:column; gap:8px; margin-top:6px; transition:opacity .25s ease, transform .3s var(--alc-ease), max-height .35s ease, margin .35s ease}
.alc-chips.is-hidden{opacity:0; transform:translateY(-6px); max-height:0!important; margin:0; overflow:hidden; pointer-events:none}
.alc-chip{
    display:flex; align-items:center; justify-content:space-between; gap:10px; width:100%; padding:11px 14px;
    border:1px solid var(--alc-line); border-radius:14px; background:#fff; color:var(--alc-text);
    font-size:13px; font-weight:500; text-align:left; cursor:pointer;
    animation:alc-in .45s var(--alc-ease) both;
    transition:border-color .2s, background .2s, transform .2s var(--alc-ease), box-shadow .2s, color .2s;
}
.alc-chip svg{flex:none; width:15px; height:15px; color:var(--alc-faint); transition:transform .25s var(--alc-ease), color .2s}
.alc-chip:hover:not(:disabled){border-color:var(--alc-600); background:var(--alc-50); color:var(--alc-800); transform:translateY(-1px); box-shadow:0 8px 18px -12px rgba(6,95,70,.55)}
.alc-chip:hover:not(:disabled) svg{transform:translateX(3px); color:var(--alc-gold-600)}
.alc-chip:disabled{opacity:.55; cursor:not-allowed}

/* Rows & bubbles */
.alc-row{display:flex; gap:8px; align-items:flex-end; animation:alc-in .4s var(--alc-ease) both}
.alc-row--user{justify-content:flex-end; animation-name:alc-in-right}
@keyframes alc-in{from{opacity:0; transform:translateY(10px)}to{opacity:1; transform:none}}
@keyframes alc-in-right{from{opacity:0; transform:translate(10px,6px) scale(.97)}to{opacity:1; transform:none}}

.alc-avatar{display:flex; flex:none; align-items:center; justify-content:center; width:28px; height:28px; border-radius:9px; color:var(--alc-gold-300); background:linear-gradient(145deg,var(--alc-700),var(--alc-900)); box-shadow:0 4px 10px -4px rgba(2,44,34,.65)}
.alc-avatar svg{width:16px; height:16px}
.alc-stack{display:flex; flex-direction:column; align-items:flex-start; gap:4px; min-width:0; max-width:calc(100% - 38px)}
.alc-row--user .alc-stack{align-items:flex-end; max-width:86%}

.alc-bubble{max-width:100%; padding:11px 14px; font-size:13.5px; line-height:1.6; overflow-wrap:anywhere}
.alc-bubble--bot{color:var(--alc-text); background:#fff; border:1px solid var(--alc-line); border-radius:16px 16px 16px 5px; box-shadow:0 2px 6px -2px rgba(28,25,23,.08)}
.alc-bubble--user{color:#fff; white-space:pre-wrap; background:linear-gradient(145deg,var(--alc-600),var(--alc-800)); border-radius:16px 16px 5px 16px; box-shadow:0 10px 20px -12px rgba(2,44,34,.75)}
.alc-bubble--error{display:flex; flex-direction:column; align-items:flex-start; gap:6px; color:#9f1239; background:#fff1f2; border-color:#fecdd3}
.alc-error__head{display:flex; gap:8px; align-items:flex-start; font-weight:500}
.alc-error__head svg{flex:none; width:16px; height:16px; margin-top:2px}
.alc-error__detail{margin:0; font-size:11.5px; color:#be123c; opacity:.85}
.alc-retry{align-self:flex-start; margin-top:2px; padding:6px 12px; border:1px solid #d6d3d1; border-radius:999px; background:#fff; color:var(--alc-700); font-size:12px; font-weight:600; cursor:pointer; transition:background .2s, transform .2s}
.alc-retry:hover{background:var(--alc-50); border-color:var(--alc-600)}
.alc-retry:active{transform:scale(.96)}

.alc-meta{display:flex; align-items:center; gap:6px; padding:0 4px; font-size:10.5px; color:var(--alc-faint); transition:opacity .3s ease}
.alc-meta.is-pending{opacity:0; pointer-events:none}
.alc-copy{display:inline-flex; align-items:center; gap:4px; padding:2px 6px; border:0; border-radius:6px; background:transparent; color:var(--alc-faint); font-size:10.5px; cursor:pointer; opacity:0; transition:opacity .2s, background .2s, color .2s}
.alc-row:hover .alc-copy,.alc-copy:focus-visible,.alc-copy.is-done{opacity:1}
.alc-copy:hover{background:var(--alc-line); color:var(--alc-ink)}
.alc-copy.is-done{color:var(--alc-600)}
.alc-copy svg{width:12px; height:12px}
@media (hover:none){.alc-copy{opacity:1}}

/* Indikator mengetik */
.alc-typing{display:inline-flex; align-items:center; gap:5px; padding:14px 16px}
.alc-typing i{display:block; width:7px; height:7px; border-radius:50%; background:var(--alc-600); animation:alc-dot 1.25s ease-in-out infinite}
.alc-typing i:nth-child(2){animation-delay:.16s; background:var(--alc-gold)}
.alc-typing i:nth-child(3){animation-delay:.32s}
@keyframes alc-dot{0%,60%,100%{transform:translateY(0); opacity:.35}30%{transform:translateY(-5px); opacity:1}}
.alc-row.is-leaving{animation:alc-out .18s ease forwards}
@keyframes alc-out{to{opacity:0; transform:translateY(-4px) scale(.97)}}

/* Caret saat teks diketik */
.alc-caret{display:inline-block; width:2px; height:1.05em; margin-left:2px; vertical-align:text-bottom; background:var(--alc-gold-600); border-radius:1px; animation:alc-blink .8s steps(1) infinite}
@keyframes alc-blink{50%{opacity:0}}

/* Sumber informasi */
.alc-sources{display:flex; flex-wrap:wrap; align-items:center; gap:6px; margin:-4px 0 0 36px; animation:alc-in .4s var(--alc-ease) both}
.alc-sources__label{font-size:10.5px; font-weight:600; color:var(--alc-faint)}
.alc-source-separator{font-size:12px; color:var(--alc-faint)}
.alc-source{display:inline-flex; align-items:center; gap:5px; max-width:100%; padding:4px 9px; border:1px solid var(--alc-line); border-radius:999px; background:#fff; color:var(--alc-mute); font-size:11px; animation:alc-in .4s var(--alc-ease) both}
.alc-source svg{flex:none; width:11px; height:11px; color:var(--alc-gold-600)}
.alc-source span{overflow:hidden; text-overflow:ellipsis; white-space:nowrap; max-width:220px}

/* ---------- Status ---------- */
.alc-status{position:relative; display:none; flex:none; padding:7px 16px; border-top:1px solid var(--alc-line); background:#fff; font-size:11.5px; color:var(--alc-mute)}
.alc-status.is-visible{display:block}
.alc-status.is-busy::before{content:""; position:absolute; left:0; top:-1px; width:100%; height:2px; background:linear-gradient(90deg,transparent,var(--alc-gold),transparent); background-size:40% 100%; background-repeat:no-repeat; animation:alc-load 1.2s linear infinite}
@keyframes alc-load{from{background-position:-40% 0}to{background-position:140% 0}}

/* ---------- Composer ---------- */
.alc-composer{flex:none; padding:10px 12px 10px; background:#fff; border-top:1px solid var(--alc-line)}
.alc-composer__box{display:flex; align-items:flex-end; gap:8px; padding:5px 5px 5px 14px; border:1px solid #d6d3d1; border-radius:16px; background:#fff; transition:border-color .2s, box-shadow .2s, background .2s}
.alc-composer__box:focus-within{border-color:var(--alc-600); box-shadow:0 0 0 4px rgba(16,185,129,.16)}
.alc-composer textarea{flex:1; min-height:34px; max-height:112px; padding:7px 0; border:0; outline:0; resize:none; background:transparent; font-size:13.5px; line-height:1.5; color:var(--alc-ink)}
.alc-composer textarea::placeholder{color:var(--alc-faint)}
.alc-composer textarea:disabled{cursor:not-allowed}
.alc-composer textarea:focus-visible{outline:0}
/* Tombol kirim: gaya sama dengan tombol "Buat Akun" (amber + teks emerald gelap) */
.alc-send{display:flex; flex:none; align-items:center; justify-content:center; width:38px; height:38px; border:0; border-radius:12px; color:var(--alc-900); cursor:pointer; background:linear-gradient(145deg,var(--alc-gold-400),var(--alc-gold)); box-shadow:0 8px 16px -8px rgba(217,119,6,.75); transition:transform .25s var(--alc-ease), opacity .2s, box-shadow .2s, filter .2s}
.alc-send svg{width:18px; height:18px; transition:transform .25s var(--alc-ease)}
.alc-send:hover:not(:disabled){transform:translateY(-1px); filter:brightness(1.06)}
.alc-send:hover:not(:disabled) svg{transform:translateY(-2px)}
.alc-send:active:not(:disabled){transform:scale(.92)}
.alc-send:disabled{cursor:not-allowed; opacity:.35; box-shadow:none; filter:grayscale(.5)}
.alc-composer__foot{display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-top:8px; padding:0 2px}
.alc-composer__foot p{margin:0; font-size:10px; line-height:1.45; color:var(--alc-faint)}
.alc-count{flex:none; font-size:10px; font-weight:600; font-variant-numeric:tabular-nums; color:var(--alc-faint); opacity:0; transition:opacity .2s}
.alc-count.is-visible{opacity:1}
.alc-count.is-warn{color:var(--alc-err)}

/* ---------- Markdown ---------- */
.ai-chat-markdown{overflow-wrap:anywhere}
.ai-chat-markdown>:first-child{margin-top:0}
.ai-chat-markdown>:last-child{margin-bottom:0}
.ai-chat-markdown p{margin:.5rem 0; line-height:1.7}
.ai-chat-markdown strong,.ai-chat-markdown b{font-weight:700; color:var(--alc-ink)}
.ai-chat-markdown em,.ai-chat-markdown i{font-style:italic}
.ai-chat-markdown u{text-decoration:underline; text-underline-offset:3px}
.ai-chat-markdown h1,.ai-chat-markdown h2,.ai-chat-markdown h3,.ai-chat-markdown h4{margin:.9rem 0 .4rem; font-size:.95rem; font-weight:700; line-height:1.4; color:var(--alc-900)}
.ai-chat-markdown h1{font-size:1.1rem}
.ai-chat-markdown h2{font-size:1.02rem}
.ai-chat-markdown ul,.ai-chat-markdown ol{margin:.5rem 0; padding-left:1.4rem}
.ai-chat-markdown ul{list-style:disc}
.ai-chat-markdown ol{list-style:decimal}
.ai-chat-markdown li{margin:.2rem 0; padding-left:.15rem; line-height:1.65}
.ai-chat-markdown li::marker{color:var(--alc-gold-600)}
.ai-chat-markdown li>ul,.ai-chat-markdown li>ol{margin:.25rem 0}
.ai-chat-markdown a{color:var(--alc-600); text-decoration:underline; text-underline-offset:2px; overflow-wrap:anywhere}
.ai-chat-markdown a:hover{color:var(--alc-800)}
.ai-chat-markdown blockquote{margin:.7rem 0; padding:.45rem .75rem; border-left:4px solid var(--alc-gold-600); border-radius:0 .6rem .6rem 0; background:var(--alc-gold-50); color:#57534e}
.ai-chat-markdown blockquote>:first-child{margin-top:0}
.ai-chat-markdown blockquote>:last-child{margin-bottom:0}
.ai-chat-markdown code{padding:.12rem .32rem; border-radius:.3rem; background:var(--alc-bg); color:var(--alc-700); font-family:ui-monospace,SFMono-Regular,Menlo,monospace; font-size:.85em; overflow-wrap:anywhere}
.ai-chat-markdown pre{margin:.65rem 0; padding:.75rem; overflow-x:auto; border-radius:.7rem; background:var(--alc-900); color:#d1fae5}
.ai-chat-markdown pre code{padding:0; background:transparent; color:inherit; font-size:.8rem; white-space:pre}
.ai-chat-markdown hr{margin:.8rem 0; border:0; border-top:1px solid var(--alc-line)}
.ai-chat-markdown table{display:block; width:100%; margin:.75rem 0; overflow-x:auto; border-collapse:collapse; font-size:.8rem}
.ai-chat-markdown th,.ai-chat-markdown td{padding:.45rem .6rem; border:1px solid var(--alc-line); text-align:left; vertical-align:top}
.ai-chat-markdown th{background:var(--alc-50); color:var(--alc-800); font-weight:700}
.ai-chat-markdown del{color:var(--alc-faint); text-decoration:line-through}

/* Blok (list, paragraf, baris tabel) disembunyikan sampai giliran diketik */
.ai-chat-markdown .alc-pending{display:none!important}
.ai-chat-markdown .alc-reveal{animation:alc-block-in .28s var(--alc-ease) both}
@keyframes alc-block-in{from{opacity:0; transform:translateY(5px)}to{opacity:1; transform:none}}

/* ---------- Mobile ---------- */
@media (max-width:480px){
    .alc{right:12px; bottom:max(12px, env(safe-area-inset-bottom))}
    .alc-panel{width:calc(100vw - 24px); height:calc(100vh - 6.5rem); height:calc(100dvh - 6.5rem); bottom:72px; border-radius:20px}
    .alc-teaser{max-width:200px}
    .alc-composer textarea{font-size:16px} /* cegah zoom otomatis di iOS */
}

/* ---------- Hormati preferensi kurangi gerakan ---------- */
@media (prefers-reduced-motion:reduce){
    .alc *,.alc *::before,.alc *::after{animation-duration:.001ms!important; animation-iteration-count:1!important; animation-delay:0s!important; transition-duration:.001ms!important}
}
</style>

<script>
(function () {
    'use strict';

    const API = {
        start: <?= json_encode(base_url('ai-chat/start')); ?>,
        send: <?= json_encode(base_url('ai-chat/send')); ?>
    };
    const CHATBOT_ENABLED = <?= json_encode($chatbotEnabled); ?>;
    const SERVICE_UNAVAILABLE_REPLY = 'Saat ini layanan chatbot belum tersedia. Silakan coba kembali beberapa saat lagi.';
    const CSRF_TOKEN_NAME = <?= json_encode($this->security->get_csrf_token_name()); ?>;

    const SUGGESTIONS = [
        'Program pendidikan apa saja yang tersedia?',
        'Bagaimana cara mendaftar sebagai santri baru?',
        'Apa saja syarat pendaftaran PSB?',
        'Berapa informasi biaya pendidikan?'
    ];

    const ICONS = {
        star: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" aria-hidden="true"><rect x="6" y="6" width="12" height="12" rx="1"/><rect x="6" y="6" width="12" height="12" rx="1" transform="rotate(45 12 12)"/><circle cx="12" cy="12" r="1.5" fill="currentColor" stroke="none"/></svg>',
        chevron: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>',
        copy: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 0 1 2-2h9"/></svg>',
        check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>',
        doc: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h4"/></svg>',
        alert: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.5v.01"/></svg>'
    };

    const $ = (id) => document.getElementById(id);
    const widget = $('ai-chat-widget');
    const toggleButton = $('ai-chat-toggle');
    const closeButton = $('ai-chat-close');
    const restartButton = $('ai-chat-restart');
    const teaser = $('ai-chat-teaser');
    const teaserClose = $('ai-chat-teaser-close');
    const panel = $('ai-chat-panel');
    const messages = $('ai-chat-messages');
    const scrollBtn = $('ai-chat-scroll');
    const form = $('ai-chat-form');
    const input = $('ai-chat-input');
    const sendButton = $('ai-chat-send');
    const statusBox = $('ai-chat-status');
    const counter = $('ai-chat-count');

    let csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    let sessionToken = null;
    let isOpen = false;
    let isSending = false;
    let isStarting = false;
    let generation = 0;          // menandai sesi aktif, agar respons lama diabaikan
    let activeTyper = null;      // animasi mengetik yang sedang berjalan
    let stickToBottom = true;    // ikuti pesan terbaru bila pengguna berada di dasar
    let teaserTimer = null;

    if (typeof marked !== 'undefined') {
        marked.setOptions({ gfm: true, breaks: true, async: false });
    }

    /* ---------- Util ---------- */
    const el = (tag, cls, text) => {
        const node = document.createElement(tag);
        if (cls) node.className = cls;
        if (text != null) node.textContent = text;
        return node;
    };

    const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const timeNow = () => new Date()
        .toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
        .replace('.', ':');

    const escapeHtml = (text) => {
        const node = document.createElement('div');
        node.textContent = String(text ?? '');
        return node.innerHTML;
    };

    const renderMarkdown = (text) => {
        const content = String(text ?? '');

        if (typeof marked === 'undefined' || typeof DOMPurify === 'undefined') {
            return escapeHtml(content).replace(/\n/g, '<br>');
        }

        return DOMPurify.sanitize(marked.parse(content), {
            USE_PROFILES: { html: true },
            ADD_TAGS: ['u'],
            ADD_ATTR: ['target', 'rel'],
            FORBID_TAGS: ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button'],
            FORBID_ATTR: ['style', 'onerror', 'onclick', 'onload']
        });
    };

    const secureLinks = (root) => root.querySelectorAll('a').forEach((link) => {
        link.setAttribute('target', '_blank');
        link.setAttribute('rel', 'noopener noreferrer');
    });

    async function copyText(text) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch (e) {
            try {
                const area = document.createElement('textarea');
                area.value = text;
                area.style.cssText = 'position:fixed;opacity:0;top:0;left:0';
                document.body.appendChild(area);
                area.select();
                const ok = document.execCommand('copy');
                area.remove();
                return ok;
            } catch (err) {
                return false;
            }
        }
    }

    /* ---------- Jaringan ---------- */
    async function post(url, data) {
        if (!csrfToken) {
            throw new Error('Token keamanan tidak ditemukan. Silakan muat ulang halaman.');
        }

        const body = new URLSearchParams({ [CSRF_TOKEN_NAME]: csrfToken, ...data });

        const response = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'Accept': 'application/json'
            },
            body: body.toString()
        });

        const raw = await response.text();
        let result;

        try {
            result = JSON.parse(raw);
        } catch (error) {
            console.error('Respons server:', raw);
            throw new Error('Server mengirim respons bukan JSON (HTTP ' + response.status + ').');
        }

        if (result.csrf_hash) csrfToken = result.csrf_hash;

        if (!response.ok) {
            throw new Error(result.message || result.answer || 'Terjadi kesalahan pada server.');
        }

        return result;
    }

    /* ---------- Scroll ---------- */
    const distanceFromBottom = () => messages.scrollHeight - messages.scrollTop - messages.clientHeight;

    function scrollToBottom(smooth = false) {
        messages.scrollTo({ top: messages.scrollHeight, behavior: smooth && !prefersReducedMotion() ? 'smooth' : 'auto' });
    }

    messages.addEventListener('scroll', () => {
        const away = distanceFromBottom();
        stickToBottom = away < 90;
        scrollBtn.classList.toggle('is-visible', away > 160);
    }, { passive: true });

    scrollBtn.addEventListener('click', () => {
        stickToBottom = true;
        scrollToBottom(true);
    });

    /* ---------- Status & kontrol ---------- */
    function setStatus(message, visible = true, busy = false) {
        statusBox.textContent = message;
        statusBox.classList.toggle('is-visible', visible);
        statusBox.classList.toggle('is-busy', visible && busy);
    }

    function updateControls() {
        const ready = Boolean(sessionToken);
        input.disabled = !CHATBOT_ENABLED || !ready;
        input.placeholder = !CHATBOT_ENABLED ? 'Layanan belum tersedia' : (ready ? 'Tulis pertanyaan...' : 'Menyambungkan...');
        sendButton.disabled = !CHATBOT_ENABLED || !ready || isSending || input.value.trim() === '';
        panel.querySelectorAll('.alc-chip').forEach((chip) => { chip.disabled = !CHATBOT_ENABLED || !ready || isSending; });
    }

    function autosize() {
        input.style.height = 'auto';
        input.style.height = Math.min(input.scrollHeight, 112) + 'px';
    }

    function updateCounter() {
        const length = input.value.length;
        counter.textContent = length + '/2000';
        counter.classList.toggle('is-visible', length >= 1600);
        counter.classList.toggle('is-warn', length >= 1900);
    }

    /* ---------- Pembangun pesan ---------- */
    function avatarEl() {
        const avatar = el('div', 'alc-avatar');
        avatar.innerHTML = ICONS.star;
        return avatar;
    }

    function appendRow(row, forceScroll = false) {
        const follow = forceScroll || stickToBottom;
        messages.appendChild(row);
        if (follow) {
            stickToBottom = true;
            scrollToBottom();
        }
    }

    function addUser(text) {
        const row = el('div', 'alc-row alc-row--user');
        const stack = el('div', 'alc-stack');
        stack.appendChild(el('div', 'alc-bubble alc-bubble--user', String(text ?? '')));
        stack.appendChild(el('div', 'alc-meta', timeNow()));
        row.appendChild(stack);
        appendRow(row, true);
        return row;
    }

    function addTyping() {
        const row = el('div', 'alc-row');
        row.appendChild(avatarEl());
        const bubble = el('div', 'alc-bubble alc-bubble--bot alc-typing');
        bubble.setAttribute('aria-label', 'Asisten sedang mengetik');
        bubble.append(el('i'), el('i'), el('i'));
        const stack = el('div', 'alc-stack');
        stack.appendChild(bubble);
        row.appendChild(stack);
        appendRow(row, true);
        return {
            row,
            remove() {
                row.classList.add('is-leaving');
                setTimeout(() => row.remove(), 160);
            }
        };
    }

    function buildMeta(plainText) {
        const meta = el('div', 'alc-meta is-pending');
        meta.appendChild(el('span', '', timeNow()));

        const copy = el('button', 'alc-copy');
        copy.type = 'button';
        copy.setAttribute('aria-label', 'Salin jawaban');
        copy.innerHTML = ICONS.copy + '<span>Salin</span>';
        copy.addEventListener('click', async () => {
            const ok = await copyText(plainText);
            if (!ok) return;
            copy.classList.add('is-done');
            copy.innerHTML = ICONS.check + '<span>Tersalin</span>';
            setTimeout(() => {
                copy.classList.remove('is-done');
                copy.innerHTML = ICONS.copy + '<span>Salin</span>';
            }, 1800);
        });
        meta.appendChild(copy);
        return meta;
    }

    /* Efek mengetik: teks yang sudah dirender (markdown) dibuka huruf demi huruf
       sehingga struktur daftar, tabel, dan tautan tetap benar sejak awal. */
    function typewrite(target) {
        return new Promise((resolve) => {
            if (activeTyper) activeTyper.finish();

            const nodes = [];
            const blocks = [];
            const BLOCK = /^(P|LI|UL|OL|H[1-6]|BLOCKQUOTE|PRE|TABLE|TR|HR)$/;
            const walker = document.createTreeWalker(target, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
            let running = 0;
            let current;

            // Urutan dokumen: catat teks dan blok (list, paragraf, baris tabel, dll.)
            // beserta posisi karakter tempat masing-masing blok mulai.
            while ((current = walker.nextNode())) {
                if (current.nodeType === 3) {
                    if (/\S/.test(current.nodeValue)) {
                        nodes.push({ node: current, full: current.nodeValue });
                        running += current.nodeValue.length;
                    }
                } else if (BLOCK.test(current.tagName)) {
                    blocks.push({ el: current, at: running, hasText: /\S/.test(current.textContent) });
                }
            }

            const total = running;
            if (!total || prefersReducedMotion()) { resolve(); return; }

            nodes.forEach((item) => { item.node.nodeValue = ''; });
            blocks.forEach((block) => block.el.classList.add('alc-pending'));

            const caret = el('span', 'alc-caret');
            caret.setAttribute('aria-hidden', 'true');
            const duration = Math.min(4000, Math.max(700, total * 16));
            const startTime = performance.now();
            let finished = false;
            let raf = 0;
            let revealed = 0;

            // Blok baru muncul (termasuk nomor/bullet-nya) tepat saat huruf pertamanya diketik.
            function syncBlocks(count) {
                while (revealed < blocks.length) {
                    const block = blocks[revealed];
                    const ready = block.hasText ? count > block.at : count >= block.at;
                    if (!ready) break;
                    block.el.classList.remove('alc-pending');
                    block.el.classList.add('alc-reveal');
                    revealed++;
                }
            }

            function paint(count) {
                syncBlocks(count);
                let left = count;
                let placed = false;
                for (const item of nodes) {
                    const take = Math.min(left, item.full.length);
                    if (item.node.nodeValue.length !== take) item.node.nodeValue = item.full.slice(0, take);
                    left -= take;
                    if (!placed && take < item.full.length) {
                        item.node.parentNode.insertBefore(caret, item.node.nextSibling);
                        placed = true;
                    }
                }
            }

            function tick(now) {
                if (finished) return;
                const progress = Math.min(1, (now - startTime) / duration);
                paint(Math.floor(progress * total));
                if (stickToBottom) messages.scrollTop = messages.scrollHeight;
                if (progress < 1) raf = requestAnimationFrame(tick);
                else finish();
            }

            function finish() {
                if (finished) return;
                finished = true;
                cancelAnimationFrame(raf);
                nodes.forEach((item) => { if (item.node.nodeValue !== item.full) item.node.nodeValue = item.full; });
                blocks.forEach((block) => block.el.classList.remove('alc-pending'));
                caret.remove();
                if (activeTyper && activeTyper.finish === finish) activeTyper = null;
                if (stickToBottom) messages.scrollTop = messages.scrollHeight;
                resolve();
            }

            activeTyper = { finish };
            raf = requestAnimationFrame(tick);
        });
    }

    function addBot(text) {
        const row = el('div', 'alc-row');
        row.appendChild(avatarEl());

        const stack = el('div', 'alc-stack');
        const bubble = el('div', 'alc-bubble alc-bubble--bot');
        const content = el('div', 'ai-chat-markdown');
        content.innerHTML = renderMarkdown(text);
        secureLinks(content);
        bubble.appendChild(content);
        stack.appendChild(bubble);

        const plain = content.textContent.trim();
        const meta = buildMeta(plain);
        stack.appendChild(meta);
        row.appendChild(stack);

        // Pembaca layar membaca teks utuh, bukan huruf demi huruf.
        const reader = el('span', 'alc-sr', plain);
        bubble.setAttribute('aria-hidden', 'true');
        row.appendChild(reader);

        appendRow(row, true);

        bubble.addEventListener('click', () => { if (activeTyper) activeTyper.finish(); });

        return typewrite(content).then(() => {
            bubble.removeAttribute('aria-hidden');
            reader.remove();
            meta.classList.remove('is-pending');
        });
    }

    async function addUnavailableReply(message, onRetry) {
        await addBot(message);
        if (typeof onRetry !== 'function') return;

        const row = messages.lastElementChild;
        const stack = row && row.querySelector('.alc-stack');
        if (!stack) return;

        const retry = el('button', 'alc-retry', 'Coba lagi');
        retry.type = 'button';
        retry.addEventListener('click', () => {
            row.classList.add('is-leaving');
            setTimeout(() => row.remove(), 160);
            onRetry();
        });
        stack.appendChild(retry);
        if (stickToBottom) scrollToBottom();
    }

    function addSources(sources) {
        const items = Array.isArray(sources) ? sources.filter((s) => s && s.title) : [];
        if (!items.length) return;

        const box = el('div', 'alc-sources');
        box.appendChild(el('span', 'alc-sources__label', 'Sumber:'));

        items.forEach((source, index) => {
            if (index > 0) {
                box.appendChild(el('span', 'alc-source-separator', '·'));
            }

            const chip = el('span', 'alc-source');
            chip.style.animationDelay = (index * 70) + 'ms';
            chip.innerHTML = ICONS.doc;
            chip.appendChild(el('span', '', String(source.title)));
            chip.title = String(source.title);
            box.appendChild(chip);
        });

        appendRow(box);
    }

    /* ---------- Sambutan & saran ---------- */
    function buildIntro() {
        const intro = el('div', 'alc-intro');

        const mark = el('div', 'alc-intro__mark');
        mark.innerHTML = ICONS.star;
        intro.appendChild(mark);

        intro.appendChild(el('h4', '', "Assalamu'alaikum! \uD83D\uDC4B"));
        intro.appendChild(el('p', '', 'Selamat datang di layanan informasi PPTQ Al Lathifiyah Marzuqi. Silakan tanyakan informasi seputar pesantren, program pendidikan, atau Penerimaan Santri Baru (PSB).'));

        if (!CHATBOT_ENABLED) return intro;

        const chips = el('div', 'alc-chips');
        chips.id = 'ai-chat-suggestions';
        chips.setAttribute('role', 'group');
        chips.setAttribute('aria-label', 'Pertanyaan yang sering diajukan');

        SUGGESTIONS.forEach((question, index) => {
            const chip = el('button', 'alc-chip');
            chip.type = 'button';
            chip.disabled = true;
            chip.style.animationDelay = (220 + index * 70) + 'ms';
            chip.appendChild(el('span', '', question));
            const arrow = el('span');
            arrow.style.display = 'contents';
            arrow.innerHTML = ICONS.chevron;
            chip.appendChild(arrow);
            chip.addEventListener('click', () => {
                if (sessionToken && !isSending) sendMessage(question);
            });
            chips.appendChild(chip);
        });

        const wrap = el('div');
        wrap.style.marginTop = '14px';
        wrap.appendChild(chips);
        intro.appendChild(wrap);

        return intro;
    }

    function hideSuggestions() {
        const chips = $('ai-chat-suggestions');
        if (!chips || chips.classList.contains('is-hidden')) return;
        chips.style.maxHeight = chips.scrollHeight + 'px';
        void chips.offsetHeight;
        chips.classList.add('is-hidden');
        setTimeout(() => chips.remove(), 400);
    }

    function resetMessages() {
        stickToBottom = true;
        messages.replaceChildren(buildIntro());
        messages.scrollTop = 0;
        scrollBtn.classList.remove('is-visible');
    }

    /* ---------- Alur percakapan ---------- */
    async function startSession() {
        if (!CHATBOT_ENABLED) {
            isStarting = false;
            updateControls();
            await addUnavailableReply(SERVICE_UNAVAILABLE_REPLY);
            return;
        }
        if (sessionToken || isStarting) return;

        const gen = generation;
        isStarting = true;
        setStatus('Menyiapkan percakapan...', true, true);
        updateControls();

        try {
            const result = await post(API.start, {});
            if (gen !== generation) return;

            if (!result.session_token) {
                throw new Error('Server tidak mengirim token sesi percakapan.');
            }

            sessionToken = result.session_token;
            setStatus('', false);
            updateControls();
            input.focus();
        } catch (error) {
            if (gen !== generation) return;
            console.error('Chatbot start error:', error);
            setStatus('', false);
            addUnavailableReply(
                SERVICE_UNAVAILABLE_REPLY,
                () => startSession()
            );
        } finally {
            if (gen === generation) {
                isStarting = false;
                updateControls();
            }
        }
    }

    async function sendMessage(question, isRetry = false) {
        question = String(question ?? '').trim();
        if (!sessionToken || isSending || !question) return;

        const gen = generation;
        isSending = true;
        updateControls();
        hideSuggestions();

        if (!isRetry) addUser(question);
        const typing = addTyping();
        setStatus('Asisten sedang menyiapkan jawaban...', true, true);

        try {
            const result = await post(API.send, { session_token: sessionToken, question });
            if (gen !== generation) return;

            typing.remove();
            setStatus('', false);

            const hasAnswer = typeof result.answer === 'string' && result.answer.trim() !== '';
            await addBot(hasAnswer ? result.answer : 'Maaf, belum ada jawaban yang tersedia.');
            if (gen !== generation) return;

            addSources(result.sources);
        } catch (error) {
            if (gen !== generation) return;
            console.error('Chatbot send error:', error);
            typing.remove();
            setStatus('', false);
            addUnavailableReply(
                SERVICE_UNAVAILABLE_REPLY,
                () => sendMessage(question, true)
            );
        } finally {
            if (gen === generation) {
                isSending = false;
                updateControls();
                if (isOpen && !input.disabled) input.focus({ preventScroll: true });
            }
        }
    }

    function invalidateSession() {
        generation++;
        sessionToken = null;
        isSending = false;
        isStarting = false;
        if (activeTyper) activeTyper.finish();
    }

    function restartConversation() {
        invalidateSession();
        resetMessages();
        input.value = '';
        autosize();
        updateCounter();
        updateControls();
        startSession();
    }

    /* ---------- Teaser ---------- */
    function hideTeaser(remember = true) {
        clearTimeout(teaserTimer);
        teaser.classList.remove('is-visible');
        if (remember) {
            try { sessionStorage.setItem('alc_teaser_seen', '1'); } catch (e) { /* diabaikan */ }
        }
    }

    function scheduleTeaser() {
        let seen = false;
        try { seen = sessionStorage.getItem('alc_teaser_seen') === '1'; } catch (e) { /* diabaikan */ }
        if (seen) return;

        setTimeout(() => {
            if (isOpen) return;
            teaser.classList.add('is-visible');
            teaserTimer = setTimeout(() => hideTeaser(), 9000);
        }, 4500);
    }

    /* ---------- Buka / tutup ---------- */
    function setOpen(open) {
        isOpen = open;
        invalidateSession();

        widget.classList.toggle('is-open', open);
        panel.setAttribute('aria-hidden', String(!open));
        toggleButton.setAttribute('aria-expanded', String(open));
        toggleButton.setAttribute('aria-label', open ? 'Tutup asisten AI' : 'Buka asisten AI');

        if (open) {
            hideTeaser();
            resetMessages();
            updateControls();
            startSession();
        } else {
            input.value = '';
            autosize();
            updateCounter();
            setStatus('', false);
            updateControls();
        }
    }

    toggleButton.addEventListener('click', () => setOpen(!isOpen));
    closeButton.addEventListener('click', () => { setOpen(false); toggleButton.focus(); });
    restartButton.addEventListener('click', restartConversation);

    teaser.addEventListener('click', (event) => {
        if (event.target.closest('#ai-chat-teaser-close')) return;
        setOpen(true);
    });
    teaser.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); setOpen(true); }
    });
    teaserClose.addEventListener('click', (event) => { event.stopPropagation(); hideTeaser(); });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && isOpen) {
            setOpen(false);
            toggleButton.focus();
        }
    });

    /* ---------- Formulir ---------- */
    form.addEventListener('submit', (event) => {
        event.preventDefault();

        // Saat jawaban sedang diketik, kirim = lewati animasi.
        if (isSending) {
            if (activeTyper) activeTyper.finish();
            return;
        }

        const question = input.value.trim();
        if (!question || !sessionToken) return;

        input.value = '';
        autosize();
        updateCounter();
        updateControls();
        sendMessage(question);
    });

    input.addEventListener('input', () => {
        autosize();
        updateCounter();
        updateControls();
    });

    input.addEventListener('keydown', (event) => {
        if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
            event.preventDefault();
            form.requestSubmit();
        }
    });

    resetMessages();
    updateControls();
    scheduleTeaser();
    widget.classList.add('alc-ready');
})();
</script>

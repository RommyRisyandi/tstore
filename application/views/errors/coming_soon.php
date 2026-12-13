<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// Halaman Coming Soon / 404 — dipakai oleh controller Errors404 (404_override)
// dan sebagai fallback error_404.php. $site dioper controller bila ada;
// bila tidak, coba ambil dari konfigurasi_model yang sudah dimuat controller pemanggil.
if (empty($site)) {
    $ci = function_exists('get_instance') ? get_instance() : NULL;
    if ($ci && isset($ci->konfigurasi_model)) {
        $site = $ci->konfigurasi_model->listing();
    }
}
$namaweb = !empty($site) && !empty($site->namaweb) ? $site->namaweb : 'T-Store';
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coming Soon - <?php echo html_escape($namaweb); ?></title>
    <?php if(!empty($site) && !empty($site->icon)): ?>
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/upload/images/'.$site->icon); ?>">
    <?php else: ?>
    <link rel="icon" type="image/png" href="<?php echo base_url('asset/images/icons/favicon.png'); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            color: #1f2937;
            background:
                radial-gradient(60rem 30rem at 15% -10%, rgba(230,85,64,.35), transparent 60%),
                radial-gradient(50rem 26rem at 110% 110%, rgba(230,85,64,.22), transparent 60%),
                #0b0b0f;
        }
        .coming-soon-card {
            width: 100%;
            max-width: 560px;
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(0,0,0,.45);
            padding: 2.75rem 2.25rem 2.25rem;
            text-align: center;
        }
        .coming-soon-logo {
            width: 76px;
            height: 76px;
            object-fit: contain;
            margin: 0 auto 1.25rem;
            display: block;
        }
        .coming-soon-code {
            display: inline-block;
            background: #fde2dd;
            color: #c04232;
            font-weight: 700;
            font-size: .8rem;
            letter-spacing: .12em;
            padding: .35rem .8rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }
        .coming-soon-card h1 {
            font-size: 2.1rem;
            font-weight: 800;
            line-height: 1.2;
            color: #111827;
            margin-bottom: .85rem;
        }
        .coming-soon-card h1 .accent { color: #e65540; }
        .coming-soon-card p {
            font-size: 1rem;
            line-height: 1.65;
            color: #6b7280;
            margin-bottom: 1.85rem;
        }
        .coming-soon-actions {
            display: flex;
            gap: .75rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .coming-soon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            padding: .8rem 1.6rem;
            border-radius: 999px;
            font-weight: 600;
            font-size: .95rem;
            text-decoration: none;
            border: 2px solid transparent;
            cursor: pointer;
            transition: background-color .2s ease, color .2s ease, border-color .2s ease;
        }
        .coming-soon-btn-primary {
            background: #e65540;
            color: #ffffff;
        }
        .coming-soon-btn-primary:hover { background: #c04232; }
        .coming-soon-btn-secondary {
            background: transparent;
            color: #374151;
            border-color: #e5e7eb;
        }
        .coming-soon-btn-secondary:hover { border-color: #e65540; color: #e65540; }
        .coming-soon-footer {
            margin-top: 1.75rem;
            font-size: .82rem;
            color: #9ca3af;
        }
        @media (max-width: 480px) {
            .coming-soon-card { padding: 2rem 1.25rem 1.5rem; border-radius: 16px; }
            .coming-soon-card h1 { font-size: 1.65rem; }
            .coming-soon-actions { flex-direction: column; }
            .coming-soon-btn { width: 100%; }
        }
    </style>
</head>
<body>
    <main class="coming-soon-card">
        <?php if(!empty($site) && !empty($site->icon)): ?>
        <img class="coming-soon-logo" src="<?php echo base_url('assets/upload/images/'.$site->icon); ?>" alt="<?php echo html_escape($namaweb); ?>">
        <?php endif; ?>
        <span class="coming-soon-code">404 &middot; HALAMAN BELUM TERSEDIA</span>
        <h1>Coming <span class="accent">Soon</span></h1>
        <p>Halaman yang Anda cari sedang dalam pengembangan atau belum tersedia.
           Kami akan segera meluncurkannya &mdash; terima kasih atas kesabaran Anda.</p>
        <div class="coming-soon-actions">
            <a class="coming-soon-btn coming-soon-btn-primary" href="<?php echo base_url(); ?>">Kembali ke Beranda</a>
            <button type="button" class="coming-soon-btn coming-soon-btn-secondary" onclick="history.back()">Kembali</button>
        </div>
        <div class="coming-soon-footer">&copy; <?php echo date('Y'); ?> <?php echo html_escape($namaweb); ?></div>
    </main>
</body>
</html>

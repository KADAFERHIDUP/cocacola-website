<?php
$admin = session('admin');
$path  = uri_string();
$menunggu = db_connect()->table('kesan')->where('tampil', 0)->where('pesan IS NOT NULL')->countAllResults();
$nav = [
    ['admin', 'Dasbor', $path === 'admin', 0],
    ['admin/kesan', 'Kesan', str_starts_with($path, 'admin/kesan'), $menunggu],
    ['admin/rasa', 'Rasa', str_starts_with($path, 'admin/rasa'), 0],
    ['admin/akun', 'Akun', str_starts_with($path, 'admin/akun'), 0],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title ?? 'Admin') ?> · Admin Rasa Coca-Cola</title>
    <link rel="icon" href="<?= base_url('img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
    <script src="<?= base_url('js/admin.js') ?>" defer></script>
</head>
<body>
<div class="admin">
    <aside class="samping" id="samping">
        <a href="<?= site_url('admin') ?>" class="merek"><span class="tanda"></span>Rasa <small>admin</small></a>
        <nav>
            <?php foreach ($nav as [$url, $label, $aktif, $jumlah]): ?>
                <a href="<?= site_url($url) ?>" class="<?= $aktif ? 'aktif' : '' ?>"<?= $aktif ? ' aria-current="page"' : '' ?>>
                    <?= esc($label) ?><?php if ($jumlah): ?><span class="pil"><?= (int) $jumlah ?></span><?php endif ?>
                </a>
            <?php endforeach ?>
        </nav>
        <div class="samping-kaki">
            <a href="<?= base_url('/') ?>" target="_blank" rel="noopener">Lihat website ↗</a>
            <form action="<?= site_url('admin/logout') ?>" method="post">
                <?= csrf_field() ?>
                <button type="submit" class="tautan">Keluar</button>
            </form>
        </div>
    </aside>
    <main class="utama">
        <header class="atas">
            <button type="button" class="tombol-menu" data-buka="samping" aria-label="Buka menu">☰</button>
            <h1><?= esc($title ?? 'Admin') ?></h1>
            <span class="siapa"><?= esc($admin['nama'] ?? '') ?></span>
        </header>
        <?php if (session('success')): ?><div class="info ok"><?= esc(session('success')) ?></div><?php endif ?>
        <?php if (session('error')): ?><div class="info galat"><?= esc(session('error')) ?></div><?php endif ?>
        <?php if (session('errors')): ?><div class="info galat"><ul><?php foreach ((array) session('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach ?></ul></div><?php endif ?>
        <?= $this->renderSection('isi') ?>
    </main>
</div>
</body>
</html>

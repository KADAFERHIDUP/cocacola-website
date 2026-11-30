<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= esc($title) ?> · Rasa Coca-Cola</title>
    <link rel="icon" href="<?= base_url('img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body class="halaman-login">
<main class="kotak-login">
    <p class="merek"><span class="tanda"></span>Rasa <small>admin</small></p>
    <h1>Masuk</h1>
    <?php if (session('error')): ?><div class="info galat"><?= esc(session('error')) ?></div><?php endif ?>
    <?php if (session('success')): ?><div class="info ok"><?= esc(session('success')) ?></div><?php endif ?>
    <form action="<?= site_url('admin/login') ?>" method="post" class="form">
        <?= csrf_field() ?>
        <label>Email <input type="email" name="email" value="<?= esc(old('email')) ?>" required autocomplete="username" maxlength="120"></label>
        <label>Password <input type="password" name="password" required autocomplete="current-password" maxlength="200"></label>
        <button type="submit" class="tombol">Masuk</button>
    </form>
    <p class="kecil"><a href="<?= base_url('/') ?>">← Kembali ke website</a></p>
</main>
</body>
</html>

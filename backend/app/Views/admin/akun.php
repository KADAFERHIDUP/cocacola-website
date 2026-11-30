<?= $this->extend('admin/layout') ?>
<?= $this->section('isi') ?>
<form method="post" action="<?= site_url('admin/akun') ?>" class="form panel sempit">
    <?= csrf_field() ?>
    <h2>Ganti password</h2>
    <label>Password lama <input type="password" name="lama" required autocomplete="current-password" maxlength="200"></label>
    <label>Password baru <small>minimal 12 karakter, berisi huruf dan angka</small>
        <input type="password" name="baru" required minlength="12" autocomplete="new-password" maxlength="200"></label>
    <label>Ulangi password baru <input type="password" name="ulangi" required minlength="12" autocomplete="new-password" maxlength="200"></label>
    <button class="tombol" type="submit">Simpan password</button>
</form>
<?= $this->endSection() ?>

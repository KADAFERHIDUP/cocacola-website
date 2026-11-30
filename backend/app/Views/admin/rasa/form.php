<?= $this->extend('admin/layout') ?>
<?= $this->section('isi') ?>
<form method="post" action="<?= site_url('admin/rasa/' . $r['id']) ?>" class="form panel">
    <?= csrf_field() ?>
    <div class="dua">
        <label>Nama rasa <input name="nama" value="<?= esc(old('nama', $r['nama']), 'attr') ?>" maxlength="28" required></label>
        <label>Urutan <input name="urutan" type="number" min="0" max="999" value="<?= esc(old('urutan', $r['urutan']), 'attr') ?>" required></label>
    </div>
    <label>Kalimat <textarea name="kalimat" rows="3" maxlength="220" required><?= esc(old('kalimat', $r['kalimat'])) ?></textarea></label>
    <label>Spesifikasi <small>satu per baris, paling banyak 4; baris pertama ditulis lebih besar</small>
        <textarea name="spesifikasi" rows="4" maxlength="200" required><?= esc(old('spesifikasi', $r['spesifikasi'])) ?></textarea></label>
    <div class="tiga">
        <label>Gambar
            <select name="gambar"><?php foreach ($situs->gambar as $g): ?><option<?= old('gambar', $r['gambar']) === $g ? ' selected' : '' ?>><?= esc($g) ?></option><?php endforeach ?></select></label>
        <label>Hiasan
            <select name="hiasan"><?php foreach ($situs->hiasan as $h): ?><option<?= old('hiasan', $r['hiasan']) === $h ? ' selected' : '' ?>><?= esc($h) ?></option><?php endforeach ?></select></label>
        <label>Tata letak
            <select name="tata"><?php foreach ($situs->tata as $v => $l): ?><option value="<?= $v ?>"<?= old('tata', $r['tata']) === $v ? ' selected' : '' ?>><?= esc($l) ?></option><?php endforeach ?></select></label>
    </div>
    <div class="empat">
        <label>Warna latar <input name="latar" type="color" value="<?= esc(old('latar', $r['latar']), 'attr') ?>"></label>
        <label>Warna aksen <input name="aksen" type="color" value="<?= esc(old('aksen', $r['aksen']), 'attr') ?>"></label>
        <label>Warna teks <input name="teks" type="color" value="<?= esc(old('teks', $r['teks']), 'attr') ?>"></label>
        <label>Kemiringan (°) <input name="miring" type="number" min="-25" max="25" value="<?= esc(old('miring', $r['miring']), 'attr') ?>"></label>
    </div>
    <label class="centang"><input type="checkbox" name="aktif" value="1"<?= old('aktif', $r['aktif']) ? ' checked' : '' ?>> Tampilkan di website</label>
    <div class="baris-aksi">
        <button class="tombol" type="submit">Simpan</button>
        <a class="tombol garis" href="<?= site_url('admin/rasa') ?>">Batal</a>
    </div>
</form>
<?= $this->endSection() ?>

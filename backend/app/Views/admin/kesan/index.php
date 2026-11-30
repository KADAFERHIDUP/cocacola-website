<?= $this->extend('admin/layout') ?>
<?= $this->section('isi') ?>
<form class="saringan" method="get" action="<?= site_url('admin/kesan') ?>">
    <select name="status" aria-label="Status">
        <?php foreach (['' => 'Semua kiriman', 'menunggu' => 'Kesan menunggu', 'tampil' => 'Kesan tampil', 'suara' => 'Hanya suara'] as $v => $l): ?>
            <option value="<?= $v ?>"<?= $status === $v ? ' selected' : '' ?>><?= $l ?></option>
        <?php endforeach ?>
    </select>
    <select name="rasa" aria-label="Rasa">
        <option value="">Semua rasa</option>
        <?php foreach ($rasa as $slug => $nama): ?>
            <option value="<?= esc($slug, 'attr') ?>"<?= $pilih === $slug ? ' selected' : '' ?>><?= esc($nama) ?></option>
        <?php endforeach ?>
    </select>
    <input type="search" name="cari" value="<?= esc($cari, 'attr') ?>" placeholder="Cari nama atau kesan" maxlength="60">
    <button class="tombol kecil" type="submit">Saring</button>
    <a class="tombol garis kecil" href="<?= site_url('admin/kesan/csv') . '?' . http_build_query(['status' => $status, 'rasa' => $pilih, 'cari' => $cari]) ?>">Unduh CSV</a>
</form>

<div class="tabel-wadah">
<table class="tabel">
    <thead><tr><th>Waktu</th><th>Rasa</th><th>Nama</th><th>Kesan</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php if (! $daftar): ?><tr><td colspan="6" class="kosong">Tidak ada kiriman.</td></tr><?php endif ?>
    <?php foreach ($daftar as $k): ?>
        <tr>
            <td class="nowrap"><?= esc(tanggal_id($k['created_at'])) ?></td>
            <td><?= esc($rasa[$k['rasa_slug']] ?? $k['rasa_slug']) ?></td>
            <td><?= esc($k['nama'] ?: '-') ?></td>
            <td class="pesan"><?= $k['pesan'] === null ? '<span class="redup">hanya suara</span>' : nl2br(esc($k['pesan'])) ?></td>
            <td><?php if ($k['pesan'] !== null): ?><span class="lencana <?= $k['tampil'] ? 'hijau' : 'kuning' ?>"><?= $k['tampil'] ? 'Tampil' : 'Menunggu' ?></span><?php endif ?></td>
            <td class="aksi">
                <?php if ($k['pesan'] !== null): ?>
                <form method="post" action="<?= site_url('admin/kesan/' . $k['id'] . '/tampil') ?>"><?= csrf_field() ?>
                    <button class="tombol kecil <?= $k['tampil'] ? 'garis' : '' ?>" type="submit"><?= $k['tampil'] ? 'Sembunyikan' : 'Tampilkan' ?></button>
                </form>
                <?php endif ?>
                <form method="post" action="<?= site_url('admin/kesan/' . $k['id'] . '/hapus') ?>" data-konfirmasi="Hapus kiriman ini? Suaranya juga ikut terhapus."><?= csrf_field() ?>
                    <button class="tombol kecil bahaya" type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach ?>
    </tbody>
</table>
</div>
<?= $pager->links() ?>
<?= $this->endSection() ?>

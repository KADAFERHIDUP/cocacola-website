<?= $this->extend('admin/layout') ?>
<?= $this->section('isi') ?>
<div class="angka">
    <div class="kartu-angka"><span>Total suara</span><b><?= number_format($total, 0, ',', '.') ?></b></div>
    <div class="kartu-angka"><span>7 hari terakhir</span><b><?= number_format($pekanIni, 0, ',', '.') ?></b></div>
    <div class="kartu-angka<?= $menunggu ? ' perlu' : '' ?>"><span>Kesan menunggu dibaca</span><b><?= $menunggu ?></b>
        <?php if ($menunggu): ?><a href="<?= site_url('admin/kesan?status=menunggu') ?>">Baca sekarang</a><?php endif ?></div>
</div>

<section class="panel">
    <h2>Rasa favorit</h2>
    <?php foreach ($rasa as $r): $n = $hitungan[$r['slug']] ?? 0; $p = $total ? round($n / $total * 100) : 0; ?>
        <div class="batang">
            <span><?= esc($r['nama']) ?><?= $r['aktif'] ? '' : ' <small>(disembunyikan)</small>' ?></span>
            <span class="jalur"><span class="isi lebar-<?= (int) $p ?>" data-warna="<?= esc($r['aksen'], 'attr') ?>"></span></span>
            <span class="kanan"><?= $n ?> · <?= $p ?>%</span>
        </div>
    <?php endforeach ?>
</section>

<section class="panel">
    <h2>Kesan terbaru</h2>
    <?php if (! $terbaru): ?><p class="kosong">Belum ada kesan.</p><?php endif ?>
    <?php foreach ($terbaru as $k): ?>
        <div class="kesan-baris">
            <p><?= nl2br(esc($k['pesan'])) ?></p>
            <small><?= esc($k['nama'] ?: 'Tanpa nama') ?> · <?= esc(tanggal_id($k['created_at'])) ?> · <?= $k['tampil'] ? 'tampil' : 'menunggu' ?></small>
        </div>
    <?php endforeach ?>
</section>
<?= $this->endSection() ?>

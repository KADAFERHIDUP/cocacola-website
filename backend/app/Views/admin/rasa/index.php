<?= $this->extend('admin/layout') ?>
<?= $this->section('isi') ?>
<p class="pengantar">Urutan di sini sama dengan urutan pertunjukan di website. Perubahan terlihat di website dalam satu menit.</p>
<div class="kisi-rasa">
<?php foreach ($rasa as $r): ?>
    <article class="kartu-rasa<?= $r['aktif'] ? '' : ' mati' ?>" data-latar="<?= esc($r['latar'], 'attr') ?>" data-teks="<?= esc($r['teks'], 'attr') ?>">
        <img src="<?= base_url('img/' . $r['gambar'] . '-kecil.webp') ?>" alt="">
        <div>
            <h2><?= esc($r['nama']) ?></h2>
            <p><?= esc($r['kalimat']) ?></p>
            <p class="kecil">Urutan <?= (int) $r['urutan'] ?> · <?= $r['aktif'] ? 'tampil' : 'disembunyikan' ?></p>
            <div class="baris-aksi">
                <a class="tombol kecil" href="<?= site_url('admin/rasa/' . $r['id'] . '/edit') ?>">Ubah</a>
                <form method="post" action="<?= site_url('admin/rasa/' . $r['id'] . '/aktif') ?>"><?= csrf_field() ?>
                    <button class="tombol kecil garis" type="submit"><?= $r['aktif'] ? 'Sembunyikan' : 'Tampilkan' ?></button>
                </form>
            </div>
        </div>
    </article>
<?php endforeach ?>
</div>
<?= $this->endSection() ?>

import { RASA, GAMBAR, HIASAN } from './data.js';
import { bisa3D, buatPanggung } from './produk3d.js';
import * as api from './api.js';

const $ = (s, el = document) => el.querySelector(s);
const HEX = /^#[0-9a-f]{6}$/i;
const pelan = window.matchMedia('(prefers-reduced-motion: reduce)');
const lerp = (a, b, t) => a + (b - a) * t;
const jepit = (v, a = 0, b = 1) => Math.min(b, Math.max(a, v));
const halus = (t) => t * t * (3 - 2 * t);
const mulus = (t) => (t < 0.5 ? 4 * t * t * t : 1 - (-2 * t + 2) ** 3 / 2);

// ---------------------------------------------------------------- data

/** Gabungkan data dari backend dengan data bawaan; hanya nilai yang lolos pemeriksaan yang dipakai. */
function rapikan(dariApi) {
  if (!Array.isArray(dariApi) || !dariApi.length) return RASA;
  const hasil = [];
  for (const r of dariApi) {
    const dasar = RASA.find((x) => x.slug === r.slug) || RASA[0];
    const teks = (v, maks, cadangan) => (typeof v === 'string' && v.trim() ? v.trim().slice(0, maks) : cadangan);
    hasil.push({
      ...dasar,
      slug: teks(r.slug, 40, dasar.slug),
      nama: teks(r.nama, 28, dasar.nama),
      kalimat: teks(r.kalimat, 220, dasar.kalimat),
      spesifikasi: Array.isArray(r.spesifikasi) ? r.spesifikasi.filter((s) => typeof s === 'string').slice(0, 4).map((s) => s.slice(0, 40)) : dasar.spesifikasi,
      gambar: GAMBAR.includes(r.gambar) ? r.gambar : dasar.gambar,
      hiasan: HIASAN.includes(r.hiasan) ? r.hiasan : dasar.hiasan,
      tata: ['a', 'b', 'c'].includes(r.tata) ? r.tata : dasar.tata,
      latar: HEX.test(r.latar) ? r.latar : dasar.latar,
      aksen: HEX.test(r.aksen) ? r.aksen : dasar.aksen,
      teks: HEX.test(r.teks) ? r.teks : dasar.teks,
      miring: Number.isFinite(+r.miring) ? jepit(+r.miring, -25, 25) : dasar.miring,
    });
  }
  return hasil.slice(0, 12);
}

function hexKeRgb(h) {
  const n = parseInt(h.slice(1), 16);
  return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
}
function campurWarna(a, b, t) {
  const x = hexKeRgb(a), y = hexKeRgb(b);
  return `rgb(${x.map((v, i) => Math.round(lerp(v, y[i], t))).join(',')})`;
}
function gelap(hex) {
  const [r, g, b] = hexKeRgb(hex);
  return (0.299 * r + 0.587 * g + 0.114 * b) / 255 < 0.45;
}

// ---------------------------------------------------------------- hiasan (SVG garis tangan + blob)

const BLOB = [
  'M120 300C120 190 210 110 300 130C360 142 380 90 450 100C530 112 560 200 520 270C490 320 520 380 480 440C430 510 330 500 280 470C220 430 150 470 110 420C80 380 120 350 120 300Z',
  'M300 90C390 80 470 150 480 230C488 290 540 320 520 390C500 470 410 520 330 500C270 485 240 520 180 500C110 476 80 400 100 340C115 290 80 250 110 190C140 130 220 98 300 90Z',
  'M230 110C300 60 400 90 430 160C455 215 520 230 525 300C530 380 470 430 400 440C340 448 320 500 250 490C170 478 110 420 110 340C110 280 70 240 100 190C125 150 185 140 230 110Z',
];

const GARIS = {
  gelembung: '<circle cx="96" cy="140" r="26"/><circle cx="140" cy="88" r="12"/><circle cx="512" cy="430" r="30"/><circle cx="470" cy="500" r="13"/><circle cx="530" cy="140" r="9"/><circle cx="80" cy="470" r="16"/>',
  jeruk: '<g transform="translate(470 150)"><circle r="62"/><circle r="50"/><path d="M0-50V50M-50 0H50M-35-35L35 35M35-35L-35 35"/></g><g transform="translate(110 470) rotate(-20)"><path d="M-60 0a60 60 0 0 0 120 0z"/><path d="M-48 0a48 48 0 0 0 96 0M0 0v48M0 0l-34 34M0 0l34 34"/></g>',
  kilau: '<path d="M480 90c5 28 10 33 38 38-28 5-33 10-38 38-5-28-10-33-38-38 28-5 33-10 38-38z"/><path d="M110 420c4 20 8 24 28 28-20 4-24 8-28 28-4-20-8-24-28-28 20-4 24-8 28-28z"/><path d="M520 470c3 14 6 17 20 20-14 3-17 6-20 20-3-14-6-17-20-20 14-3 17-6 20-20z"/><path d="M92 120c3 14 6 17 20 20-14 3-17 6-20 20-3-14-6-17-20-20 14-3 17-6 20-20z"/>',
  kopi: '<g transform="translate(470 130) rotate(30)"><ellipse rx="26" ry="36"/><path d="M0-34c-12 14 12 22 0 36s12 22 0 32"/></g><g transform="translate(120 460) rotate(-25)"><ellipse rx="22" ry="30"/><path d="M0-28c-10 12 10 18 0 30s10 18 0 26"/></g><g transform="translate(520 450) rotate(70)"><ellipse rx="17" ry="24"/><path d="M0-22c-8 9 8 14 0 23s8 14 0 21"/></g>',
  vanila: '<g transform="translate(460 140)"><ellipse rx="14" ry="34" transform="rotate(0) translate(0 -30)"/><ellipse rx="14" ry="34" transform="rotate(72) translate(0 -30)"/><ellipse rx="14" ry="34" transform="rotate(144) translate(0 -30)"/><ellipse rx="14" ry="34" transform="rotate(216) translate(0 -30)"/><ellipse rx="14" ry="34" transform="rotate(288) translate(0 -30)"/><circle r="8"/></g><path d="M70 520c40-60 90-110 160-140M84 530c44-60 96-108 164-134"/>',
  kilat: '<path d="M470 70l-40 80h36l-30 74 70-96h-38l34-58z"/><path d="M120 400l-26 52h24l-20 48 46-62h-26l22-38z"/><path d="M530 380l-18 36h16l-14 34 32-44h-18l16-26z"/>',
};

function buatHiasan(r, i) {
  const ns = 'http://www.w3.org/2000/svg';
  const svg = document.createElementNS(ns, 'svg');
  svg.setAttribute('viewBox', '0 0 600 600');
  svg.setAttribute('aria-hidden', 'true');
  svg.classList.add('hiasan');
  const blob = document.createElementNS(ns, 'path');
  blob.setAttribute('d', BLOB[i % BLOB.length]);
  blob.setAttribute('fill', r.aksen);
  blob.classList.add('blob');
  svg.appendChild(blob);
  // Blob kedua yang lebih kecil, seperti dua bentuk yang bertumpuk di video.
  const kecil = document.createElementNS(ns, 'circle');
  const [cx, cy] = [[455, 455], [150, 140], [470, 140]][i % 3];
  kecil.setAttribute('cx', cx);
  kecil.setAttribute('cy', cy);
  kecil.setAttribute('r', '74');
  kecil.setAttribute('fill', r.aksen);
  svg.appendChild(kecil);
  const g = document.createElementNS(ns, 'g');
  g.classList.add('garis');
  g.setAttribute('fill', 'none');
  g.setAttribute('stroke', r.teks);
  g.setAttribute('stroke-width', '2.4');
  g.setAttribute('stroke-linecap', 'round');
  g.setAttribute('stroke-linejoin', 'round');
  // Template di atas adalah konstanta milik website ini (bukan data dari luar), jenisnya dicek dengan daftar HIASAN.
  g.innerHTML = GARIS[HIASAN.includes(r.hiasan) ? r.hiasan : 'gelembung'];
  svg.appendChild(g);
  return svg;
}

// ---------------------------------------------------------------- bangun halaman

function el(tag, kelas, teks) {
  const e = document.createElement(tag);
  if (kelas) e.className = kelas;
  if (teks !== undefined) e.textContent = teks;
  return e;
}

function bangunAdegan(daftar) {
  const wadah = $('#adegan');
  const rel = $('#rel');
  wadah.replaceChildren();
  rel.replaceChildren();
  daftar.forEach((r, i) => {
    const a = el('article', `adegan tata-${r.tata}`);
    a.id = `rasa-${r.slug}`;
    a.setAttribute('aria-label', r.nama);
    a.dataset.i = i;
    a.style.setProperty('--teks', r.teks);
    const hias = el('div', 'adegan-hias');
    hias.appendChild(buatHiasan(r, i));
    const judul = el('h2', 'adegan-nama');
    const kata = r.nama.split(' ');
    judul.classList.toggle('panjang', r.nama.length > 9);
    kata.forEach((k, j) => {
      const s = el('span', 'kata', k);
      judul.appendChild(s);
      if (j < kata.length - 1) judul.appendChild(document.createTextNode(' '));
    });
    const kal = el('p', 'adegan-kalimat', r.kalimat);
    const ul = el('ul', 'adegan-spek');
    r.spesifikasi.forEach((s) => ul.appendChild(el('li', '', s)));
    // Cadangan tanpa WebGL: foto HD dengan gerak 2D.
    const img = el('img', 'adegan-foto');
    img.src = `img/${r.gambar}.webp`;
    img.alt = `Coca-Cola ${r.nama}`;
    img.decoding = 'async';
    a.append(hias, judul, kal, ul, img);
    wadah.appendChild(a);

    const b = el('button', 'rel-tombol');
    b.type = 'button';
    b.dataset.i = i;
    b.setAttribute('aria-label', `Lihat rasa ${r.nama}`);
    b.appendChild(el('span', 'rel-nama', r.nama));
    rel.appendChild(b);
  });
  $('#penghitung-total').textContent = String(daftar.length).padStart(2, '0');
  $('#rasa').style.height = `${daftar.length * 100 + 40}vh`;
}

function bangunGaleri(daftar) {
  const grid = $('#galeri-grid');
  grid.replaceChildren();
  daftar.forEach((r, i) => {
    const k = el('button', 'kartu');
    k.type = 'button';
    k.dataset.i = i;
    k.style.setProperty('--latar', r.latar);
    k.style.setProperty('--aksen', r.aksen);
    k.style.setProperty('--teks', r.teks);
    const fotoWadah = el('div', 'kartu-foto');
    const img = el('img');
    img.src = `img/${r.gambar}-kecil.webp`;
    img.alt = '';
    img.loading = 'lazy';
    img.decoding = 'async';
    fotoWadah.appendChild(img);
    const info = el('div', 'kartu-info');
    info.append(el('span', 'kartu-nama', r.nama), el('span', 'kartu-spek', r.spesifikasi.slice(0, 2).join(' · ')));
    k.append(fotoWadah, info);
    k.setAttribute('aria-label', `${r.nama}: lihat di pertunjukan rasa`);
    grid.appendChild(k);
  });
}

function bangunPilihan(daftar) {
  const wadah = $('#pilih-rasa');
  wadah.replaceChildren();
  daftar.forEach((r, i) => {
    const lab = el('label', 'pilih');
    lab.style.setProperty('--aksen', r.aksen);
    const inp = el('input');
    inp.type = 'radio';
    inp.name = 'rasa';
    inp.value = r.slug;
    inp.required = true;
    if (i === 0) inp.checked = true;
    const foto = el('img');
    foto.src = `img/${r.gambar}-kecil.webp`;
    foto.alt = '';
    foto.loading = 'lazy';
    lab.append(inp, foto, el('span', '', r.nama));
    wadah.appendChild(lab);
  });
}

// ---------------------------------------------------------------- pertunjukan (scroll)

function mulaiPertunjukan(daftar, panggung) {
  const bagian = $('#rasa');
  const adegan = [...document.querySelectorAll('.adegan')];
  const tombolRel = [...document.querySelectorAll('.rel-tombol')];
  const latar = $('#latar');
  const penghitung = $('#penghitung-ini');
  const n = daftar.length;
  let terakhir = -1;
  let indeksLalu = -1;
  let posisi = 0;

  function posisiScroll() {
    const atas = bagian.getBoundingClientRect().top;
    return jepit(-atas / window.innerHeight, 0, n - 1);
  }

  // Tiap rasa "diam" sebentar, lalu berpindah dengan gerak mulus (seperti video referensi).
  function efektif(s) {
    const k = Math.min(n - 2, Math.floor(s));
    if (n < 2) return 0;
    const f = jepit((s - k - 0.18) / 0.64);
    return k + (pelan.matches ? (f > 0.5 ? 1 : 0) : mulus(f));
  }

  function gambarFrame() {
    const kotak = bagian.getBoundingClientRect();
    document.body.classList.toggle('lewat-rasa', kotak.bottom < 72);
    document.body.classList.toggle('lewat-awal', kotak.top < -40);
    const s = posisiScroll();
    if (Math.abs(s - terakhir) < 0.0005) return;
    terakhir = s;
    const e = efektif(s);
    posisi = e;
    const k = Math.min(n - 1, Math.floor(e));
    const g = e - k;
    const a = daftar[k], b = daftar[Math.min(n - 1, k + 1)];

    latar.style.backgroundColor = campurWarna(a.latar, b.latar, halus(g));
    const aktif = g < 0.5 ? k : Math.min(n - 1, k + 1);
    const rAktif = daftar[aktif];
    document.body.classList.toggle('tema-gelap', gelap(rAktif.latar));
    document.documentElement.style.setProperty('--teks-adegan', rAktif.teks);
    if (aktif !== indeksLalu) {
      indeksLalu = aktif;
      penghitung.textContent = String(aktif + 1).padStart(2, '0');
      tombolRel.forEach((t, i) => t.setAttribute('aria-current', i === aktif ? 'true' : 'false'));
      panggung && panggung.warnaGelembung(rAktif.aksen, gelap(rAktif.latar));
      panggung && !pelan.matches && panggung.sembur(0.8);
    }

    adegan.forEach((el, i) => {
      const d = e - i; // <0: belum, 0: tampil, >0: sudah lewat
      const jarak = Math.abs(d);
      const tampak = pelan.matches ? (i === aktif ? 1 : 0) : 1 - halus(jepit(jarak * 1.9));
      el.style.opacity = tampak.toFixed(3);
      el.style.visibility = tampak < 0.01 ? 'hidden' : 'visible';
      el.toggleAttribute('inert', i !== aktif);
      el.style.setProperty('--d', d.toFixed(4));
      el.style.setProperty('--j', jarak.toFixed(4));
      // Produk: keluar ke atas sambil memutar, yang baru naik dari bawah (lihat CSS untuk teks).
      const r = daftar[i];
      const miring = THREE_DERAJAT(r.miring);
      let st;
      if (pelan.matches) {
        st = { tampak, x: 0, y: 0, rx: 0, ry: 0, rz: miring, skala: 1 };
      } else if (d >= 0) {
        const h = jepit(d / 0.62);
        st = { tampak: 1 - halus(jepit((h - 0.35) / 0.6)), x: 0, y: h * 0.95, rx: -h * 0.2, ry: h * Math.PI * 0.95, rz: miring + h * 0.55, skala: 1 - h * 0.12 };
      } else {
        const h = jepit(-d / 0.62);
        st = { tampak: 1 - halus(jepit((h - 0.35) / 0.6)), x: 0, y: -h * 0.95, rx: h * 0.2, ry: -h * Math.PI * 0.95, rz: miring - h * 0.55, skala: 1 - h * 0.12 };
      }
      if (panggung) {
        panggung.atur(i, st);
      } else {
        const foto = el.querySelector('.adegan-foto');
        foto.style.transform = `translate(-50%, -50%) translateY(${(-st.y * 70).toFixed(2)}vh) rotate(${(st.rz * 57.2958).toFixed(2)}deg) scale(${st.skala.toFixed(3)})`;
        foto.style.opacity = st.tampak.toFixed(3);
      }
    });
  }

  function putar() {
    gambarFrame();
    requestAnimationFrame(putar);
  }
  requestAnimationFrame(putar);

  // Snap mengikuti arah: begitu pengguna menggeser sedikit dari satu rasa, halaman menyelesaikan
  // perpindahan ke rasa berikutnya (atau sebelumnya). Tidak pernah menarik balik pengguna yang
  // menggulir pelan-pelan.
  let asal = 0;
  let sedangSnap = false;
  let timerSnap = 0;
  const posisiMentah = () => -bagian.getBoundingClientRect().top / window.innerHeight;
  function snap() {
    if (window.__ujiTanpaSnap) return; // hanya untuk tes tangkapan layar
    const s = posisiMentah();
    if (sedangSnap) { sedangSnap = false; asal = Math.round(jepit(s, 0, n - 1)); return; }
    if (s < -0.02 || s > n - 1 + 0.02) { asal = Math.round(jepit(s, 0, n - 1)); return; }
    const beda = s - asal;
    let tujuan;
    if (Math.abs(beda) < 0.04) tujuan = asal;
    else tujuan = beda > 0 ? Math.ceil(s - 0.02) : Math.floor(s + 0.02);
    tujuan = jepit(tujuan, 0, n - 1);
    if (Math.abs(s - tujuan) < 0.01) { asal = tujuan; return; }
    sedangSnap = true;
    asal = tujuan;
    window.scrollTo({ top: window.scrollY + (tujuan - s) * window.innerHeight, behavior: pelan.matches ? 'auto' : 'smooth' });
    // Cadangan kalau event scrollend tidak datang (scroll sudah di posisi atau browser lama).
    setTimeout(() => { sedangSnap = false; }, 1200);
  }
  const jadwalSnap = () => { clearTimeout(timerSnap); timerSnap = setTimeout(snap, 260); };
  if ('onscrollend' in window) window.addEventListener('scrollend', jadwalSnap);
  else window.addEventListener('scroll', jadwalSnap, { passive: true });
  window.addEventListener('scroll', () => { if (!sedangSnap) clearTimeout(timerSnap); }, { passive: true });

  function keRasa(i) {
    asal = i;
    sedangSnap = true;
    setTimeout(() => { sedangSnap = false; }, 1500);
    const atas = bagian.getBoundingClientRect().top + window.scrollY;
    window.scrollTo({ top: atas + i * window.innerHeight, behavior: pelan.matches ? 'auto' : 'smooth' });
  }
  tombolRel.forEach((t) => t.addEventListener('click', () => keRasa(+t.dataset.i)));
  document.querySelectorAll('.kartu').forEach((k) => k.addEventListener('click', () => keRasa(+k.dataset.i)));

  window.addEventListener('resize', () => { terakhir = -1; panggung && panggung.ukuran(); });

  // Hemat baterai: hentikan render 3D saat pertunjukan tidak terlihat atau tab disembunyikan.
  if (panggung) {
    let terlihat = true;
    new IntersectionObserver(([e]) => { terlihat = e.isIntersecting; panggung.jeda(!terlihat || document.hidden); })
      .observe(bagian);
    document.addEventListener('visibilitychange', () => panggung.jeda(document.hidden || !terlihat));
  }
  return { posisi: () => posisi };
}

const THREE_DERAJAT = (d) => (d * Math.PI) / 180;

// ---------------------------------------------------------------- favorit & kesan

const KUNCI_LOKAL = 'coca-favorit';

function tampilkanFavorit(daftar, hitungan) {
  const wadah = $('#hasil-favorit');
  wadah.replaceChildren();
  const total = Object.values(hitungan || {}).reduce((a, b) => a + (+b || 0), 0);
  daftar.forEach((r) => {
    const jml = +(hitungan && hitungan[r.slug]) || 0;
    const persen = total ? Math.round((jml / total) * 100) : 0;
    const baris = el('div', 'batang');
    baris.style.setProperty('--aksen', r.aksen);
    baris.style.setProperty('--isi', `${persen}%`);
    const nama = el('span', 'batang-nama', r.nama);
    const angka = el('span', 'batang-angka', `${persen}%`);
    const jalur = el('span', 'batang-jalur');
    jalur.appendChild(el('span', 'batang-isi'));
    baris.append(nama, jalur, angka);
    wadah.appendChild(baris);
  });
  $('#total-suara').textContent = total ? `${total} suara` : 'Belum ada suara';
}

function tampilkanKesan(daftar, kesan) {
  const wadah = $('#daftar-kesan');
  wadah.replaceChildren();
  if (!kesan.length) {
    wadah.appendChild(el('p', 'kosong', 'Belum ada kesan yang ditampilkan. Jadilah yang pertama.'));
    return;
  }
  kesan.slice(0, 9).forEach((k) => {
    const r = daftar.find((x) => x.slug === k.rasa);
    const f = el('figure', 'kesan');
    if (r) f.style.setProperty('--aksen', r.aksen);
    f.appendChild(el('blockquote', '', String(k.pesan || '').slice(0, 280)));
    const cap = el('figcaption');
    cap.append(el('b', '', String(k.nama || 'Tanpa nama').slice(0, 40)), document.createTextNode(` · ${r ? r.nama : 'Coca-Cola'}`));
    f.appendChild(cap);
    wadah.appendChild(f);
  });
}

async function siapkanKesan(daftar) {
  const form = $('#form-kesan');
  const status = $('#status-form');
  const aktif = await api.backendAktif();
  $('#mode-backend').textContent = aktif
    ? 'Pilihanmu masuk ke hitungan bersama.'
    : 'Backend belum aktif, jadi pilihanmu hanya tersimpan di perangkat ini.';
  form.querySelectorAll('.butuh-backend').forEach((e) => { e.hidden = !aktif; });

  async function segarkan() {
    if (aktif) {
      const [fav, kesan] = await Promise.all([api.ambilFavorit(), api.ambilKesan()]);
      tampilkanFavorit(daftar, fav && fav.hitungan);
      tampilkanKesan(daftar, kesan);
    } else {
      let lokal = {};
      try { lokal = JSON.parse(localStorage.getItem(KUNCI_LOKAL) || '{}'); } catch { lokal = {}; }
      tampilkanFavorit(daftar, lokal);
      $('#bagian-kesan-publik').hidden = true;
    }
  }
  await segarkan();

  form.addEventListener('submit', async (ev) => {
    ev.preventDefault();
    const data = Object.fromEntries(new FormData(form));
    const tombol = form.querySelector('button[type=submit]');
    status.className = 'status-form';
    if (!daftar.some((r) => r.slug === data.rasa)) {
      status.textContent = 'Pilih salah satu rasa dulu.';
      status.classList.add('galat');
      return;
    }
    if (!aktif) {
      let lokal = {};
      try { lokal = JSON.parse(localStorage.getItem(KUNCI_LOKAL) || '{}'); } catch { lokal = {}; }
      lokal[data.rasa] = (lokal[data.rasa] || 0) + 1;
      try { localStorage.setItem(KUNCI_LOKAL, JSON.stringify(lokal)); } catch { /* mode privat */ }
      status.textContent = 'Tersimpan di perangkat ini.';
      status.classList.add('berhasil');
      await segarkan();
      return;
    }
    tombol.disabled = true;
    tombol.textContent = 'Mengirim…';
    try {
      const r = await api.kirimKesan({
        rasa: data.rasa,
        nama: (data.nama || '').trim(),
        pesan: (data.pesan || '').trim(),
        website: data.website || '',
      });
      if (r.ok) {
        status.textContent = (r.isi && r.isi.message) || 'Terima kasih! Pilihanmu sudah dihitung.';
        status.classList.add('berhasil');
        form.reset();
        form.querySelector('input[name=rasa]').checked = true;
        await segarkan();
      } else {
        status.textContent = (r.isi && r.isi.message) || 'Gagal mengirim. Coba lagi sebentar lagi.';
        status.classList.add('galat');
      }
    } catch {
      status.textContent = 'Tidak bisa terhubung ke server. Periksa koneksi lalu coba lagi.';
      status.classList.add('galat');
    } finally {
      tombol.disabled = false;
      tombol.textContent = 'Kirim pilihan';
    }
  });

  const pesan = form.querySelector('textarea[name=pesan]');
  const sisa = $('#sisa-huruf');
  const hitung = () => { sisa.textContent = `${pesan.value.length}/280`; };
  pesan.addEventListener('input', hitung);
  hitung();
}

// ---------------------------------------------------------------- kartu galeri miring 3D

function miringKartu() {
  if (pelan.matches || !window.matchMedia('(hover: hover)').matches) return;
  document.querySelectorAll('.kartu').forEach((k) => {
    k.addEventListener('pointermove', (e) => {
      const r = k.getBoundingClientRect();
      k.style.setProperty('--ry', `${(((e.clientX - r.left) / r.width) - 0.5) * 16}deg`);
      k.style.setProperty('--rx', `${(0.5 - ((e.clientY - r.top) / r.height)) * 12}deg`);
    });
    k.addEventListener('pointerleave', () => { k.style.setProperty('--rx', '0deg'); k.style.setProperty('--ry', '0deg'); });
  });
}

// ---------------------------------------------------------------- menu HP

function menu() {
  const tombol = $('#tombol-menu');
  const nav = $('#nav-utama');
  tombol.addEventListener('click', () => {
    const buka = tombol.getAttribute('aria-expanded') !== 'true';
    tombol.setAttribute('aria-expanded', String(buka));
    nav.classList.toggle('buka', buka);
  });
  nav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => {
    tombol.setAttribute('aria-expanded', 'false');
    nav.classList.remove('buka');
  }));
}

// ---------------------------------------------------------------- mulai

async function mulai() {
  const pemuat = $('#pemuat');
  const isiPemuat = $('#pemuat-isi');
  const setKemajuan = (v) => { isiPemuat.style.transform = `scaleX(${jepit(v)})`; };
  menu();
  $('#tahun').textContent = new Date().getFullYear();

  let daftar = RASA;
  try {
    if (await api.backendAktif()) daftar = rapikan(await api.ambilRasa());
  } catch { daftar = RASA; }

  bangunAdegan(daftar);
  bangunGaleri(daftar);
  bangunPilihan(daftar);
  miringKartu();
  setKemajuan(0.15);

  let panggung = null;
  if (bisa3D()) {
    try {
      const profil = await (await fetch('data/profil.json')).json();
      panggung = await buatPanggung($('#kanvas'), daftar, profil, (v) => setKemajuan(0.15 + v * 0.85));
      document.body.classList.add('pakai-3d');
    } catch (e) {
      panggung = null;
    }
  }
  if (!panggung) document.body.classList.add('tanpa-3d');
  setKemajuan(1);

  mulaiPertunjukan(daftar, panggung);
  pemuat.classList.add('selesai');
  setTimeout(() => pemuat.remove(), 900);
  siapkanKesan(daftar);
}

mulai();

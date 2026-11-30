// Panel admin: menu HP, konfirmasi hapus, dan warna dari atribut data (CSP melarang gaya inline).
document.querySelectorAll('[data-buka]').forEach((b) => {
  b.addEventListener('click', () => document.getElementById(b.dataset.buka).classList.toggle('buka'));
});
document.querySelectorAll('form[data-konfirmasi]').forEach((f) => {
  f.addEventListener('submit', (e) => { if (!window.confirm(f.dataset.konfirmasi)) e.preventDefault(); });
});
const hex = /^#[0-9a-f]{6}$/i;
document.querySelectorAll('[data-warna]').forEach((e) => { if (hex.test(e.dataset.warna)) e.style.background = e.dataset.warna; });
document.querySelectorAll('[data-latar]').forEach((e) => {
  if (hex.test(e.dataset.latar)) e.style.background = e.dataset.latar;
  if (hex.test(e.dataset.teks || '')) e.style.color = e.dataset.teks;
});
document.querySelectorAll('.isi[class*="lebar-"]').forEach((e) => {
  const m = e.className.match(/lebar-(\d+)/);
  if (m) e.style.width = `${Math.min(100, +m[1])}%`;
});

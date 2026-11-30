// Daftar rasa bawaan. Kalau backend aktif, isi teks, warna, urutan, dan rasa yang tampil
// diambil dari database (GET /api/rasa) dan menimpa data ini.
// Spesifikasi hanya memakai keterangan yang tercetak di kemasan pada foto produk.
export const RASA = [
  {
    slug: 'original',
    nama: 'Original',
    gambar: 'produk-1',
    kalimat: 'Rasa yang tidak berubah sejak 1886. Dingin, bersoda, dan tetap jadi teman makan paling setia.',
    spesifikasi: ['Botol kaca kontur', 'Original taste', 'Sejak 1886'],
    latar: '#F6D7D2', aksen: '#E2231A', teks: '#1A0A0C',
    hiasan: 'gelembung', tata: 'a', miring: -12,
  },
  {
    slug: 'orange-vanilla',
    nama: 'Orange Vanilla',
    gambar: 'produk-2',
    kalimat: 'Segar jeruk di depan, lembut vanila di belakang. Tanpa gula, jadi tidak perlu ragu menambah satu lagi.',
    spesifikasi: ['12 fl oz (355 ml)', 'Zero sugar', 'Rasa jeruk & vanila'],
    latar: '#FBE0C2', aksen: '#F47F20', teks: '#1A0A0C',
    hiasan: 'jeruk', tata: 'b', miring: 10,
  },
  {
    slug: 'diet-coke',
    nama: 'Diet Coke',
    gambar: 'produk-3',
    kalimat: 'Ringan, renyah, dan tetap bersoda penuh. Kaleng perak yang langsung dikenali dari ujung lorong.',
    spesifikasi: ['No sugar', 'No calories', 'Kaleng perak'],
    latar: '#E6E8EB', aksen: '#C3C8CF', teks: '#1A0A0C',
    hiasan: 'kilau', tata: 'c', miring: -8,
  },
  {
    slug: 'coffee',
    nama: 'Coffee',
    gambar: 'produk-4',
    kalimat: 'Rasa cola yang kamu kenal, dipadukan dengan biji kopi. Teman yang pas untuk jam tiga sore.',
    spesifikasi: ['Espresso', 'Dicampur biji kopi', 'No sugar'],
    latar: '#E8D7C6', aksen: '#6B3B22', teks: '#1A0A0C',
    hiasan: 'kopi', tata: 'a', miring: 9,
  },
  {
    slug: 'vanilla',
    nama: 'Vanilla',
    gambar: 'produk-5',
    kalimat: 'Manis vanila yang halus di setiap tegukan, seperti cola float tanpa perlu es krim.',
    spesifikasi: ['12 oz', '150 kalori per kaleng', 'Rasa vanila'],
    latar: '#F4E8CF', aksen: '#E2C27E', teks: '#1A0A0C',
    hiasan: 'vanila', tata: 'b', miring: -10,
  },
  {
    slug: 'energy',
    nama: 'Energy',
    gambar: 'produk-6',
    kalimat: 'Rasa Coca-Cola dengan dorongan energi dari guarana dan kafein, untuk hari yang masih panjang.',
    spesifikasi: ['Guarana', 'Vitamin B', 'Kafein'],
    latar: '#3A0A10', aksen: '#B3122A', teks: '#FBEDEE',
    hiasan: 'kilat', tata: 'c', miring: 7,
  },
];

export const GAMBAR = ['produk-1', 'produk-2', 'produk-3', 'produk-4', 'produk-5', 'produk-6'];
export const HIASAN = ['gelembung', 'jeruk', 'kilau', 'kopi', 'vanila', 'kilat'];

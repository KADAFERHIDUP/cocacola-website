<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/** Enam rasa awal (sama dengan data bawaan frontend). Aman dijalankan ulang: rasa yang sudah ada dilewati. */
class RasaSeeder extends Seeder
{
    public function run()
    {
        $rasa = [
            [
                'slug' => 'original', 'nama' => 'Original', 'gambar' => 'produk-1',
                'kalimat' => 'Rasa yang tidak berubah sejak 1886. Dingin, bersoda, dan tetap jadi teman makan paling setia.',
                'spesifikasi' => json_encode(['Botol kaca kontur', 'Original taste', 'Sejak 1886'], JSON_UNESCAPED_UNICODE),
                'latar' => '#F6D7D2', 'aksen' => '#E2231A', 'teks' => '#1A0A0C',
                'hiasan' => 'gelembung', 'tata' => 'a', 'miring' => -12, 'urutan' => 1, 'aktif' => 1,
            ],
            [
                'slug' => 'orange-vanilla', 'nama' => 'Orange Vanilla', 'gambar' => 'produk-2',
                'kalimat' => 'Segar jeruk di depan, lembut vanila di belakang. Tanpa gula, jadi tidak perlu ragu menambah satu lagi.',
                'spesifikasi' => json_encode(['12 fl oz (355 ml)', 'Zero sugar', 'Rasa jeruk & vanila'], JSON_UNESCAPED_UNICODE),
                'latar' => '#FBE0C2', 'aksen' => '#F47F20', 'teks' => '#1A0A0C',
                'hiasan' => 'jeruk', 'tata' => 'b', 'miring' => 10, 'urutan' => 2, 'aktif' => 1,
            ],
            [
                'slug' => 'diet-coke', 'nama' => 'Diet Coke', 'gambar' => 'produk-3',
                'kalimat' => 'Ringan, renyah, dan tetap bersoda penuh. Kaleng perak yang langsung dikenali dari ujung lorong.',
                'spesifikasi' => json_encode(['No sugar', 'No calories', 'Kaleng perak'], JSON_UNESCAPED_UNICODE),
                'latar' => '#E6E8EB', 'aksen' => '#C3C8CF', 'teks' => '#1A0A0C',
                'hiasan' => 'kilau', 'tata' => 'c', 'miring' => -8, 'urutan' => 3, 'aktif' => 1,
            ],
            [
                'slug' => 'coffee', 'nama' => 'Coffee', 'gambar' => 'produk-4',
                'kalimat' => 'Rasa cola yang kamu kenal, dipadukan dengan biji kopi. Teman yang pas untuk jam tiga sore.',
                'spesifikasi' => json_encode(['Espresso', 'Dicampur biji kopi', 'No sugar'], JSON_UNESCAPED_UNICODE),
                'latar' => '#E8D7C6', 'aksen' => '#6B3B22', 'teks' => '#1A0A0C',
                'hiasan' => 'kopi', 'tata' => 'a', 'miring' => 9, 'urutan' => 4, 'aktif' => 1,
            ],
            [
                'slug' => 'vanilla', 'nama' => 'Vanilla', 'gambar' => 'produk-5',
                'kalimat' => 'Manis vanila yang halus di setiap tegukan, seperti cola float tanpa perlu es krim.',
                'spesifikasi' => json_encode(['12 oz', '150 kalori per kaleng', 'Rasa vanila'], JSON_UNESCAPED_UNICODE),
                'latar' => '#F4E8CF', 'aksen' => '#E2C27E', 'teks' => '#1A0A0C',
                'hiasan' => 'vanila', 'tata' => 'b', 'miring' => -10, 'urutan' => 5, 'aktif' => 1,
            ],
            [
                'slug' => 'energy', 'nama' => 'Energy', 'gambar' => 'produk-6',
                'kalimat' => 'Rasa Coca-Cola dengan dorongan energi dari guarana dan kafein, untuk hari yang masih panjang.',
                'spesifikasi' => json_encode(['Guarana', 'Vitamin B', 'Kafein'], JSON_UNESCAPED_UNICODE),
                'latar' => '#3A0A10', 'aksen' => '#B3122A', 'teks' => '#FBEDEE',
                'hiasan' => 'kilat', 'tata' => 'c', 'miring' => 7, 'urutan' => 6, 'aktif' => 1,
            ],
        ];

        $tabel = $this->db->table('rasa');
        $sekarang = date('Y-m-d H:i:s');
        foreach ($rasa as $r) {
            if ($tabel->where('slug', $r['slug'])->countAllResults() === 0) {
                $tabel->insert($r + ['created_at' => $sekarang, 'updated_at' => $sekarang]);
            }
        }
    }
}

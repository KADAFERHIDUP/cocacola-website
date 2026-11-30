<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/** Pengaturan website. Nilai rahasia dibaca dari .env, bukan ditulis di sini. */
class Situs extends BaseConfig
{
    public string $nama = 'Rasa Coca-Cola';
    public string $pembuat = 'Ahmad Umraithi';

    /** Garam untuk menyamarkan alamat IP pengunjung (yang disimpan hanya hash-nya). */
    public string $garamIp = '';

    /** Satu kiriman favorit per perangkat (IP) per sekian detik. */
    public int $jedaSuara = DAY;

    /** Admin otomatis keluar setelah tidak aktif sekian detik. */
    public int $batasDiam = 30 * MINUTE;

    /** Pilihan yang boleh dipakai di panel admin (harus sama dengan frontend). */
    public array $gambar = ['produk-1', 'produk-2', 'produk-3', 'produk-4', 'produk-5', 'produk-6'];
    public array $hiasan = ['gelembung', 'jeruk', 'kilau', 'kopi', 'vanila', 'kilat'];
    public array $tata   = ['a' => 'Nama kiri atas', 'b' => 'Nama kanan tengah', 'c' => 'Nama kiri bawah'];

    public function __construct()
    {
        parent::__construct();
        $this->garamIp = (string) env('IP_SALT', '');
    }
}

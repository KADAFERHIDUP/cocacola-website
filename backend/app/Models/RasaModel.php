<?php

namespace App\Models;

use CodeIgniter\Model;

class RasaModel extends Model
{
    protected $table         = 'rasa';
    protected $allowedFields = ['slug', 'nama', 'kalimat', 'spesifikasi', 'gambar', 'hiasan', 'tata', 'latar', 'aksen', 'teks', 'miring', 'urutan', 'aktif'];
    protected $useTimestamps = true;
    protected $returnType    = 'array';

    /** Data untuk website: hanya rasa aktif, kolom yang dibutuhkan saja. */
    public function untukPublik(): array
    {
        $baris = $this->where('aktif', 1)->orderBy('urutan', 'ASC')->orderBy('id', 'ASC')->findAll();

        return array_map(static fn (array $r) => [
            'slug'        => $r['slug'],
            'nama'        => $r['nama'],
            'kalimat'     => $r['kalimat'],
            'spesifikasi' => json_decode((string) $r['spesifikasi'], true) ?: [],
            'gambar'      => $r['gambar'],
            'hiasan'      => $r['hiasan'],
            'tata'        => $r['tata'],
            'latar'       => $r['latar'],
            'aksen'       => $r['aksen'],
            'teks'        => $r['teks'],
            'miring'      => (int) $r['miring'],
        ], $baris);
    }

    /** @return list<string> */
    public function slugAktif(): array
    {
        return array_column($this->select('slug')->where('aktif', 1)->findAll(), 'slug');
    }
}

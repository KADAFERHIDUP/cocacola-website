<?php

namespace App\Models;

use CodeIgniter\Model;

class KesanModel extends Model
{
    protected $table         = 'kesan';
    protected $allowedFields = ['rasa_slug', 'nama', 'pesan', 'tampil', 'ip_hash'];
    protected $useTimestamps = true;
    protected $updatedField  = '';
    protected $returnType    = 'array';

    /** @return array<string,int> jumlah suara per rasa aktif */
    public function hitungPerRasa(): array
    {
        $hasil = [];
        foreach ((new RasaModel())->slugAktif() as $slug) {
            $hasil[$slug] = 0;
        }
        $baris = $this->db->table($this->table)->select('rasa_slug, COUNT(*) AS jumlah')->groupBy('rasa_slug')->get()->getResultArray();
        foreach ($baris as $b) {
            if (array_key_exists($b['rasa_slug'], $hasil)) {
                $hasil[$b['rasa_slug']] = (int) $b['jumlah'];
            }
        }

        return $hasil;
    }

    /** Kesan yang sudah disetujui admin, tanpa data pengirim selain nama yang ia tulis sendiri. */
    public function publik(int $batas): array
    {
        $baris = $this->select('nama, rasa_slug, pesan, created_at')
            ->where('tampil', 1)->where('pesan IS NOT NULL')
            ->orderBy('id', 'DESC')->findAll($batas);

        return array_map(static fn (array $k) => [
            'nama'    => $k['nama'] ?: 'Tanpa nama',
            'rasa'    => $k['rasa_slug'],
            'pesan'   => $k['pesan'],
            'tanggal' => substr((string) $k['created_at'], 0, 10),
        ], $baris);
    }

    public function sudahMemilih(string $ipHash, int $jedaDetik): bool
    {
        $sejak = date('Y-m-d H:i:s', time() - $jedaDetik);

        return $this->where('ip_hash', $ipHash)->where('created_at >=', $sejak)->countAllResults() > 0;
    }
}

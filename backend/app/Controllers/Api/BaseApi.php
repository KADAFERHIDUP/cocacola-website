<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Dasar semua endpoint API: batasi jumlah request per IP dan kirim JSON yang rapi.
 */
abstract class BaseApi extends BaseController
{
    use ResponseTrait;

    protected $format = 'json';

    /** true kalau IP ini masih boleh mengirim. */
    protected function boleh(string $ember, int $kapasitas, int $detik): bool
    {
        $kunci = 'api-' . $ember . '-' . md5((string) $this->request->getIPAddress());

        return service('throttler')->check($kunci, $kapasitas, $detik) !== false;
    }

    protected function kebanyakan(string $pesan = 'Terlalu banyak permintaan. Coba lagi sebentar lagi.'): ResponseInterface
    {
        return $this->respond(['status' => 429, 'message' => $pesan], 429);
    }

    protected function salah(string $pesan, int $kode = 422, array $galat = []): ResponseInterface
    {
        return $this->respond(['status' => $kode, 'message' => $pesan, 'errors' => $galat], $kode);
    }

    protected function cache(int $detik): void
    {
        // Ganti (bukan tambah) nilai bawaan CodeIgniter "no-store, no-cache".
        $this->response->removeHeader('Cache-Control');
        $this->response->setHeader('Cache-Control', 'public, max-age=' . $detik);
    }
}

<?php

namespace App\Controllers\Api;

use App\Models\KesanModel;
use App\Models\RasaModel;

/**
 * Kesan pengunjung. Kiriman baru tidak langsung tampil: admin membacanya dulu (moderasi),
 * jadi teks iseng atau berbahaya tidak pernah sampai ke halaman publik.
 */
class Kesan extends BaseApi
{
    /** Kesan yang sudah disetujui admin, terbaru dulu. */
    public function index()
    {
        if (! $this->boleh('kesan-baca', 120, MINUTE)) {
            return $this->kebanyakan();
        }
        $this->cache(30);

        return $this->respond(['data' => (new KesanModel())->publik(9)]);
    }

    public function create()
    {
        // Hanya JSON: form lintas situs (CSRF) tidak bisa mengirim application/json tanpa izin CORS.
        $jenis = strtolower($this->request->getHeaderLine('Content-Type'));
        if (! str_starts_with($jenis, 'application/json')) {
            return $this->salah('Format kiriman harus JSON.', 415);
        }
        if (strlen((string) $this->request->getBody()) > 4096) {
            return $this->salah('Kiriman terlalu besar.', 413);
        }
        if (! $this->boleh('kesan-kirim', 5, 10 * MINUTE)) {
            return $this->kebanyakan();
        }

        try {
            $data = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            $data = null;
        }
        if (! is_array($data)) {
            return $this->salah('Data tidak valid.', 400);
        }

        // Jebakan robot: kolom "website" tersembunyi di form. Robot mengisinya, manusia tidak.
        if (! empty($data['website'])) {
            return $this->respondCreated(['message' => 'Terima kasih! Pilihanmu sudah dihitung.']);
        }

        $slug = is_string($data['rasa'] ?? null) ? $data['rasa'] : '';
        if (! in_array($slug, (new RasaModel())->slugAktif(), true)) {
            return $this->salah('Pilih salah satu rasa yang ada.', 422, ['rasa' => 'Rasa tidak dikenal.']);
        }

        $nama  = teks_bersih(is_string($data['nama'] ?? null) ? $data['nama'] : '', 40);
        $pesan = teks_bersih(is_string($data['pesan'] ?? null) ? $data['pesan'] : '', 280);
        if (preg_match('~https?://|www\.~i', $pesan . ' ' . $nama)) {
            return $this->salah('Kesan tidak boleh berisi tautan.', 422, ['pesan' => 'Hapus tautan dari kesanmu.']);
        }

        $model = new KesanModel();
        $ipHash = hash_ip((string) $this->request->getIPAddress());
        if ($model->sudahMemilih($ipHash, config('Situs')->jedaSuara)) {
            return $this->kebanyakan('Kamu sudah memilih hari ini. Coba lagi besok, ya.');
        }

        $model->insert([
            'rasa_slug' => $slug,
            'nama'      => $nama === '' ? null : $nama,
            'pesan'     => $pesan === '' ? null : $pesan,
            'tampil'    => 0,
            'ip_hash'   => $ipHash,
        ]);

        return $this->respondCreated([
            'message' => $pesan === ''
                ? 'Terima kasih! Pilihanmu sudah dihitung.'
                : 'Terima kasih! Pilihanmu dihitung, kesanmu tampil setelah dibaca admin.',
        ]);
    }
}

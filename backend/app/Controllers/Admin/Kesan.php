<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KesanModel;
use App\Models\RasaModel;

/** Moderasi kesan pengunjung: tampilkan, sembunyikan, hapus, unduh CSV. */
class Kesan extends BaseController
{
    private function saring(KesanModel $m): KesanModel
    {
        $status = (string) $this->request->getGet('status');
        $rasa = (string) $this->request->getGet('rasa');
        $cari = teks_bersih((string) $this->request->getGet('cari'), 60);

        if ($status === 'menunggu') {
            $m->where('tampil', 0)->where('pesan IS NOT NULL');
        } elseif ($status === 'tampil') {
            $m->where('tampil', 1);
        } elseif ($status === 'suara') {
            $m->where('pesan IS NULL');
        }
        if ($rasa !== '' && in_array($rasa, array_column((new RasaModel())->select('slug')->findAll(), 'slug'), true)) {
            $m->where('rasa_slug', $rasa);
        }
        if ($cari !== '') {
            $m->groupStart()->like('nama', $cari)->orLike('pesan', $cari)->groupEnd();
        }

        return $m;
    }

    public function index()
    {
        $m = $this->saring(new KesanModel());
        $daftar = $m->orderBy('id', 'DESC')->paginate(25);

        return view('admin/kesan/index', [
            'title'  => 'Kesan pengunjung',
            'daftar' => $daftar,
            'pager'  => $m->pager,
            'rasa'   => array_column((new RasaModel())->orderBy('urutan')->findAll(), 'nama', 'slug'),
            'status' => (string) $this->request->getGet('status'),
            'pilih'  => (string) $this->request->getGet('rasa'),
            'cari'   => teks_bersih((string) $this->request->getGet('cari'), 60),
        ]);
    }

    public function tampil(int $id)
    {
        $m = new KesanModel();
        $k = $m->find($id);
        if ($k === null) {
            return redirect()->back()->with('error', 'Kesan tidak ditemukan.');
        }
        if ($k['pesan'] === null) {
            return redirect()->back()->with('error', 'Kiriman ini hanya suara, tidak ada kesan untuk ditampilkan.');
        }
        $m->update($id, ['tampil' => $k['tampil'] ? 0 : 1]);

        return redirect()->back()->with('success', $k['tampil'] ? 'Kesan disembunyikan dari website.' : 'Kesan tampil di website.');
    }

    public function hapus(int $id)
    {
        (new KesanModel())->delete($id);

        return redirect()->back()->with('success', 'Kiriman dihapus (suaranya ikut terhapus).');
    }

    public function csv()
    {
        $m = $this->saring(new KesanModel());
        $baris = $m->orderBy('id', 'DESC')->findAll(10000);
        $rasa = array_column((new RasaModel())->findAll(), 'nama', 'slug');

        $f = fopen('php://temp', 'w+');
        fwrite($f, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
        fputcsv($f, ['ID', 'Waktu', 'Rasa', 'Nama', 'Kesan', 'Tampil'], ';', '"', '');
        foreach ($baris as $b) {
            fputcsv($f, [
                $b['id'], $b['created_at'], sel_csv($rasa[$b['rasa_slug']] ?? $b['rasa_slug']),
                sel_csv($b['nama'] ?? ''), sel_csv($b['pesan'] ?? ''), $b['tampil'] ? 'Ya' : 'Tidak',
            ], ';', '"', '');
        }
        rewind($f);
        $isi = stream_get_contents($f);
        fclose($f);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="kesan-' . date('Ymd-His') . '.csv"')
            ->setBody($isi);
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KesanModel;
use App\Models\RasaModel;

class Dasbor extends BaseController
{
    public function index()
    {
        $kesan = new KesanModel();
        $rasa = (new RasaModel())->orderBy('urutan')->findAll();
        $hitungan = $kesan->hitungPerRasa();
        $total = array_sum($hitungan);

        $pekanIni = $kesan->where('created_at >=', date('Y-m-d H:i:s', time() - 7 * DAY))->countAllResults();
        $menunggu = $kesan->where('tampil', 0)->where('pesan IS NOT NULL')->countAllResults();
        $terbaru = $kesan->where('pesan IS NOT NULL')->orderBy('id', 'DESC')->findAll(5);

        return view('admin/dasbor', [
            'title'    => 'Dasbor',
            'rasa'     => $rasa,
            'hitungan' => $hitungan,
            'total'    => $total,
            'pekanIni' => $pekanIni,
            'menunggu' => $menunggu,
            'terbaru'  => $terbaru,
        ]);
    }
}

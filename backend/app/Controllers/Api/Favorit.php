<?php

namespace App\Controllers\Api;

use App\Models\KesanModel;

/** Jumlah suara per rasa. Hanya angka, tanpa data pribadi. */
class Favorit extends BaseApi
{
    public function index()
    {
        if (! $this->boleh('favorit', 120, MINUTE)) {
            return $this->kebanyakan();
        }
        $hitungan = (new KesanModel())->hitungPerRasa();

        return $this->respond(['data' => ['hitungan' => $hitungan, 'total' => array_sum($hitungan)]]);
    }
}

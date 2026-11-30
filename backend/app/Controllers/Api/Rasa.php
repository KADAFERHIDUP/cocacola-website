<?php

namespace App\Controllers\Api;

use App\Models\RasaModel;

/** Rasa yang tampil di website, urut sesuai panel admin. */
class Rasa extends BaseApi
{
    public function index()
    {
        if (! $this->boleh('rasa', 120, MINUTE)) {
            return $this->kebanyakan();
        }
        $this->cache(60);

        return $this->respond(['data' => (new RasaModel())->untukPublik()]);
    }
}

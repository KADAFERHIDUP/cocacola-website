<?php

namespace App\Controllers\Api;

class Health extends BaseApi
{
    public function index()
    {
        return $this->respond(['status' => 'ok']);
    }
}

<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * CORS untuk /api. Hanya dibutuhkan kalau frontend dibuka dari alamat lain (GitHub Pages, Live Server).
 * Atur daftar alamat di .env: CORS_ORIGINS. Cookie tidak pernah ikut (supportsCredentials = false).
 */
class Cors extends BaseConfig
{
    public array $default = [
        'allowedOrigins'         => [],
        'allowedOriginsPatterns' => [],
        'supportsCredentials'    => false,
        'allowedHeaders'         => ['Content-Type', 'Accept'],
        'exposedHeaders'         => [],
        'allowedMethods'         => ['GET', 'POST', 'OPTIONS'],
        'maxAge'                 => 7200,
    ];

    public function __construct()
    {
        parent::__construct();

        $origins = (string) env('CORS_ORIGINS', '');
        $this->default['allowedOrigins'] = array_values(array_filter(array_map('trim', explode(',', $origins))));
    }
}

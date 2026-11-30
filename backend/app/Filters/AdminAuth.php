<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Melindungi semua halaman /admin: wajib login, keluar otomatis setelah lama tidak aktif,
 * dan setiap form POST di panel admin dicek token CSRF-nya.
 */
class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $admin = session()->get('admin');

        if (! is_array($admin)) {
            return redirect()->to(site_url('admin/login'))->with('error', 'Silakan login dulu.');
        }

        $diam = config('Situs')->batasDiam;
        if (time() - (int) ($admin['aktif'] ?? 0) > $diam) {
            session()->remove('admin');
            session()->regenerate(true);

            return redirect()->to(site_url('admin/login'))->with('error', 'Sesi berakhir karena lama tidak aktif. Silakan login lagi.');
        }

        $admin['aktif'] = time();
        session()->set('admin', $admin);

        if (strtolower($request->getMethod()) === 'post') {
            service('security')->verify($request);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}

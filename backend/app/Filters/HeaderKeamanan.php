<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Header keamanan untuk semua respons dari CodeIgniter (website, API, panel admin):
 * Content-Security-Policy ketat (tanpa skrip/gaya inline), anti-clickjacking, nosniff,
 * dan HSTS kalau situs dibuka lewat HTTPS. Halaman admin dan API tidak disimpan di cache.
 */
class HeaderKeamanan implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $path = trim($request->getUri()->getPath(), '/');

        $response->setHeader('Content-Security-Policy', implode('; ', [
            "default-src 'self'",
            "script-src 'self'",
            "style-src 'self'",
            "img-src 'self' data: blob:",
            "font-src 'self'",
            "connect-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ]));
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'DENY');
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->setHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=()');
        $response->setHeader('Cross-Origin-Opener-Policy', 'same-origin');

        if ($request instanceof \CodeIgniter\HTTP\IncomingRequest && $request->isSecure()) {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        if (str_starts_with($path, 'admin')) {
            $response->setHeader('Cache-Control', 'no-store, max-age=0');
            $response->setHeader('X-Robots-Tag', 'noindex, nofollow');
        } elseif (str_starts_with($path, 'api') && ! $response->hasHeader('Cache-Control')) {
            $response->setHeader('Cache-Control', 'no-store');
        }

        // Jangan beri tahu versi PHP ke dunia luar.
        $response->removeHeader('X-Powered-By');
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }
    }
}

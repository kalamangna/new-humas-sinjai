<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class CacheControlFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // No action needed before
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // 1. Check if it's an admin route
        $uri = $request->getUri()->getPath();
        if (strpos($uri, 'admin') !== false || strpos($uri, 'masuk') !== false || strpos($uri, 'login') !== false) {
            // Hapus dulu agar setHeader() tidak menumpuk di atas array default CI4.
            $response->removeHeader('Cache-Control');
            $response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
            $response->setHeader('Pragma', 'no-cache');
            $response->setHeader('X-Robots-Tag', 'noindex, nofollow');
            return;
        }

        // 2. Set default caching for frontend (e.g., 5 minutes)
        if ($response->getStatusCode() === 200) {
            $response->removeHeader('Cache-Control');
            $response->setHeader('Cache-Control', 'public, max-age=300, stale-while-revalidate=60');
        }
    }
}

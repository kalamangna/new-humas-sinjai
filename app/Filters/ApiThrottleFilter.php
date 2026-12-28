<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class ApiThrottleFilter implements FilterInterface
{
    private const DEFAULT_LIMIT = 60;
    private const DEFAULT_WINDOW_SECONDS = 60;

    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtolower($request->getMethod()) === 'options') {
            return null;
        }

        $limit = isset($arguments[0]) && is_numeric($arguments[0]) ? max(1, (int) $arguments[0]) : self::DEFAULT_LIMIT;
        $window = isset($arguments[1]) && is_numeric($arguments[1]) ? max(1, (int) $arguments[1]) : self::DEFAULT_WINDOW_SECONDS;

        // Hash MD5 menghindari karakter titik dua IPv6 yang CI4 tolak pada key cache.
        $throttler = Services::throttler();
        $key = 'api_v1_' . md5($request->getIPAddress());

        if ($throttler->check($key, $limit, $window) === false) {
            $retryAfter = max(1, $throttler->getTokenTime());

            return Services::response()
                ->setStatusCode(429)
                ->setHeader('Retry-After', (string) $retryAfter)
                ->setHeader('X-RateLimit-Limit', (string) $limit)
                ->setHeader('X-RateLimit-Remaining', '0')
                ->setJSON([
                    'status' => 'error',
                    'message' => 'Terlalu banyak permintaan. Silakan coba lagi nanti.',
                ]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $limit = isset($arguments[0]) && is_numeric($arguments[0]) ? max(1, (int) $arguments[0]) : self::DEFAULT_LIMIT;
        $response->setHeader('X-RateLimit-Limit', (string) $limit);
    }
}

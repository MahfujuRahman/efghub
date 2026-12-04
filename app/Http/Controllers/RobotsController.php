<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function index(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /api/',
            'Disallow: /admin',
            'Disallow: /admin-login',
            'Disallow: /sanctum/',
            'Disallow: /storage/',
            'Disallow: /login',
            'Disallow: /apply',
            '',
            'Sitemap: '.route('sitemap.index'),
        ];

        return response(implode("\n", $lines), 200)->header('Content-Type', 'text/plain');
    }
}

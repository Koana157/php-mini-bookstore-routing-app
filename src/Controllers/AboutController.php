<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Response;

class AboutController
{
    public function index(): void
    {
        Response::view('about/about', [
            'title' => 'About Us',
            'message' => 'Demo for week 3 PHP Lab - Front Controller, Router, Controllers and Standard Response.'
        ]);
    }
}
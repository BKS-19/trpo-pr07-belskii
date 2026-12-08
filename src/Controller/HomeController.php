<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;

final class HomeController
{
    public function __construct(private View $view, private string $logoPath)
    {
    }

    public function index(): void
    {
        $this->view->render('home/index', ['title' => 'Главная']);
    }

    public function about(): void
    {
        $this->view->render('home/about', ['title' => 'О магазине']);
    }

    public function logo(): void
    {
        header('Content-Type: image/svg+xml');
        readfile($this->logoPath);
    }
}

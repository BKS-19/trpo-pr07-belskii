<?php

declare(strict_types=1);

namespace App\Model;

final class PreviewCatalog
{
    public function all(): array
    {
        return [
            ['name' => 'Учебное пособие', 'price' => 65000],
            ['name' => 'Рабочая тетрадь', 'price' => 29000],
            ['name' => 'Папка для конспектов', 'price' => 42000],
        ];
    }
}

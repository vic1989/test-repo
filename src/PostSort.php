<?php

declare(strict_types=1);

namespace App;

enum PostSort: string
{
    case Date = 'date';
    case Views = 'views';

    public function label(): string
    {
        if ($this === self::Views) {
            return 'По просмотрам';
        }

        return 'По дате';
    }

    public function orderBy(): string
    {
        if ($this === self::Views) {
            return 'p.views DESC, p.id DESC';
        }

        return 'p.published_at DESC, p.id DESC';
    }
}

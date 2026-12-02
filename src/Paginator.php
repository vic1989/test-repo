<?php

declare(strict_types=1);

namespace App;

final class Paginator
{
    public readonly int $pages;

    public function __construct(
        int $total,
        public readonly int $perPage,
        public readonly int $page
    ) {
        $this->pages = max(1, (int) ceil($total / $perPage));
    }

    public function offset(): int
    {
        return ($this->page - 1) * $this->perPage;
    }

    public function isOutOfRange(): bool
    {
        return $this->page > $this->pages;
    }
}

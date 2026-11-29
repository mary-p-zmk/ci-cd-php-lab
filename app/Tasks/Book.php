<?php

declare(strict_types=1);

namespace App\Tasks;

class Book
{
    public function __construct(
        private int $id,
        private string $title,
        private array $authors,
        private int $pubYear
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getDetails(): string
    {
        return "{$this->title} ({$this->pubYear}), автори: "
            .implode(', ', $this->authors);
    }
}

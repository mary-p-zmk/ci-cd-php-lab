<?php

declare(strict_types=1);

namespace App\Models;

use DateTime;

abstract class AbstractEntity
{
    public function __construct(
        protected int $id,
        protected DateTime $createdAt
    ) {}

    abstract public function getDetails(): string;
}

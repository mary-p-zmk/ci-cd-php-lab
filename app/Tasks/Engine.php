<?php

declare(strict_types=1);

namespace App\Tasks;

abstract class Engine
{
    public function __construct(
        protected string $model
    ) {}

    protected function getEngineDescription(): string
    {
        return "Двигун {$this->model}";
    }

    abstract public function startEngine(): string;
}

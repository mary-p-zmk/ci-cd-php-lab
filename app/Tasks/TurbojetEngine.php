<?php

declare(strict_types=1);

namespace App\Tasks;

class TurbojetEngine extends DieselEngine
{
    public function startEngine(): string
    {
        return parent::getEngineDescription()
            .' запущено. Турбореактивний двигун працює.';
    }
}

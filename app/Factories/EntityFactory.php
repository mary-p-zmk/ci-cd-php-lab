<?php

declare(strict_types=1);

namespace App\Factories;

use App\Models\AbstractEntity;
use App\Models\Product;
use App\Models\User;
use DateTime;
use InvalidArgumentException;

class EntityFactory
{
    public static function createEntity(
        string $type,
        array $data
    ): AbstractEntity {
        $id = (int) ($data['id'] ?? 0);
        $createdAt = new DateTime($data['createdAt'] ?? 'now');

        return match ($type) {
            'product' => new Product(
                $id,
                $createdAt,
                (string) ($data['name'] ?? ''),
                (float) ($data['price'] ?? 0)
            ),
            'user' => new User(
                $id,
                $createdAt,
                (string) ($data['name'] ?? ''),
                (string) ($data['email'] ?? '')
            ),
            default => throw new InvalidArgumentException(
                "Невідомий тип сутності: {$type}"
            ),
        };
    }
}

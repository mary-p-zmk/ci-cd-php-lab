<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    title: 'Fitness Center API',
    version: '1.0.0',
    description: 'REST API для управління абонементами фітнес-центру з авторизацією через Laravel Sanctum.'
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Token',
    description: 'Введіть токен, отриманий після реєстрації або входу.'
)]
#[OA\Server(
    url: '/api/v1',
    description: 'Основний API сервер'
)]
#[OA\Tag(
    name: 'Authentication',
    description: 'Реєстрація, вхід та вихід користувачів'
)]
#[OA\Tag(
    name: 'Memberships',
    description: 'Перегляд та управління абонементами'
)]
#[OA\Get(
    path: '/memberships',
    operationId: 'getMemberships',
    summary: 'Отримати список абонементів',
    tags: ['Memberships'],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Список абонементів успішно отримано'
        ),
    ]
)]
#[OA\Post(
    path: '/register',
    operationId: 'registerUser',
    summary: 'Реєстрація користувача',
    tags: ['Authentication'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'email', 'password', 'password_confirmation'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Іван'),
                new OA\Property(property: 'email', type: 'string', example: 'user@example.com'),
                new OA\Property(property: 'password', type: 'string', example: 'password123'),
                new OA\Property(property: 'password_confirmation', type: 'string', example: 'password123'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, description: 'Користувача зареєстровано'),
        new OA\Response(response: 422, description: 'Помилка валідації'),
    ]
)]
#[OA\Post(
    path: '/login',
    operationId: 'loginUser',
    summary: 'Вхід користувача',
    tags: ['Authentication'],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['email', 'password'],
            properties: [
                new OA\Property(property: 'email', type: 'string', example: 'user@example.com'),
                new OA\Property(property: 'password', type: 'string', example: 'password123'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, description: 'Вхід успішний'),
        new OA\Response(response: 422, description: 'Неправильні облікові дані'),
    ]
)]
#[OA\Get(
    path: '/memberships/{membership}',
    operationId: 'getMembership',
    summary: 'Отримати абонемент за ID',
    tags: ['Memberships'],
    parameters: [
        new OA\Parameter(
            name: 'membership',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
    responses: [
        new OA\Response(response: 200, description: 'Абонемент знайдено'),
        new OA\Response(response: 404, description: 'Абонемент не знайдено'),
    ]
)]
#[OA\Post(
    path: '/memberships',
    operationId: 'createMembership',
    summary: 'Створити абонемент',
    tags: ['Memberships'],
    security: [['sanctum' => []]],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ['name', 'duration', 'price'],
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Преміум'),
                new OA\Property(property: 'duration', type: 'integer', example: 30),
                new OA\Property(property: 'price', type: 'number', example: 1500),
                new OA\Property(property: 'description', type: 'string', example: 'Повний доступ до залу'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 201, description: 'Абонемент створено'),
        new OA\Response(response: 401, description: 'Необхідна авторизація'),
        new OA\Response(response: 422, description: 'Помилка валідації'),
    ]
)]
#[OA\Put(
    path: '/memberships/{membership}',
    operationId: 'updateMembership',
    summary: 'Оновити абонемент',
    tags: ['Memberships'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'membership',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
    requestBody: new OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: 'name', type: 'string', example: 'Стандартний'),
                new OA\Property(property: 'duration', type: 'integer', example: 30),
                new OA\Property(property: 'price', type: 'number', example: 1200),
                new OA\Property(property: 'description', type: 'string', example: 'Доступ до тренажерної зали'),
            ]
        )
    ),
    responses: [
        new OA\Response(response: 200, description: 'Абонемент оновлено'),
        new OA\Response(response: 403, description: 'Недостатньо прав'),
        new OA\Response(response: 404, description: 'Абонемент не знайдено'),
    ]
)]
#[OA\Delete(
    path: '/memberships/{membership}',
    operationId: 'deleteMembership',
    summary: 'Видалити абонемент',
    tags: ['Memberships'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'membership',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
    responses: [
        new OA\Response(response: 204, description: 'Абонемент видалено'),
        new OA\Response(response: 403, description: 'Недостатньо прав'),
        new OA\Response(response: 404, description: 'Абонемент не знайдено'),
    ]
)]
#[OA\Post(
    path: '/logout',
    operationId: 'logoutUser',
    summary: 'Вихід користувача',
    tags: ['Authentication'],
    security: [['sanctum' => []]],
    responses: [
        new OA\Response(response: 200, description: 'Вихід успішний'),
        new OA\Response(response: 401, description: 'Необхідна авторизація'),
    ]
)]
#[OA\Get(
    path: '/user',
    operationId: 'getAuthenticatedUser',
    summary: 'Отримати дані авторизованого користувача',
    tags: ['Authentication'],
    security: [['sanctum' => []]],
    parameters: [
        new OA\Parameter(
            name: 'Accept',
            in: 'header',
            required: true,
            schema: new OA\Schema(
                type: 'string',
                default: 'application/json'
            )
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'Дані користувача успішно отримано'
        ),
        new OA\Response(
            response: 401,
            description: 'Необхідна авторизація'
        ),
    ]
)]
class OpenApiSpec {}

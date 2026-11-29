<?php
declare(strict_types=1);

use App\Core\Database;
use App\Factories\EntityFactory;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Services\MembershipService;
use App\Tasks\Book;
use App\Tasks\Category;
use App\Tasks\DieselEngine;
use App\Tasks\Triangle;
use App\Tasks\TurbojetEngine;
use Faker\Factory;

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/app/Models/EntityArray.php';
require_once __DIR__.'/app/Services/DataProcessor.php';

// Лабораторна робота №3

$faker = Factory::create();

$membershipPrices = [];

for ($i = 0; $i < 10; $i++) {
    $membershipPrices[] = $faker->numberBetween(300, 5000);
}

$minPrice = 1500;

$filteredPrices = array_filter(
    $membershipPrices,
    function ($price) use ($minPrice) {
        return $price >= $minPrice;
    }
);

$totalCost = MembershipService::calculateMembershipCost(1200, 3);
$discountedPrice = MembershipService::applyDiscount(1200, 10);

try {
    $result = MembershipService::applyDiscount(1200, 150);
    echo "Вартість зі знижкою: {$result} грн";
} catch (Exception $e) {
    $discountError = $e->getMessage();
}

$numbers = [15, 4, 28, 9, 12];
$sortedNumbers = sortArrayDescending($numbers);

$sentence = 'Фітнес центр пропонує різноманітні тренування';
$lastWords = getLastThreeWords($sentence);

$latinText = 'AbcDef';
$ascending = areLatinLettersAscending($latinText);

// Індивідуальні завдання — варіант 19

// 1. Композиція класів Book і Category

$book1 = new Book(
    1,
    'Основи програмування PHP',
    ['Іван Петренко'],
    2024
);

$book2 = new Book(
    2,
    'Об’єктно-орієнтоване програмування',
    ['Олена Коваленко'],
    2023
);

$category = new Category(
    [$book1, $book2],
    1,
    'Програмування'
);

$category->addBook(
    new Book(3, 'Веброзробка', ['Андрій Іванов'], 2025)
);

$foundBook = $category->searchBook('PHP');
$deletedBook = $category->deleteBook(2);

// 2. Наслідування класів Engine

$dieselEngine = new DieselEngine('D-100');
$turbojetEngine = new TurbojetEngine('TJ-200');

// 3. Обчислення параметрів трикутника

$triangle = new Triangle(3, 4, 5);

// Лабораторна робота №4

// 1. Singleton

$database = Database::getInstance();

// 2. Factory

$product = EntityFactory::createEntity('product', [
    'id' => 1,
    'createdAt' => '2026-11-29',
    'name' => 'Абонемент у фітнес-центр',
    'price' => 1200.00,
]);

$user = EntityFactory::createEntity('user', [
    'id' => 2,
    'createdAt' => '2026-11-29',
    'name' => 'Олександр',
    'email' => 'user@example.com',
]);

// 3. Експорт Product у JSON

$productJson = $product->exportToJson();

// 4. Dependency Injection

$logger = new ConsoleLogger;
$entityService = new EntityService($logger);

$entityService->processEntity($product);
$entityService->processEntity($user);

?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Система управління фітнес-центром</title>
</head>
<body>

<h1>Система управління фітнес-центром</h1>

<h2>1. Генерація даних за допомогою Faker</h2>

<p>Згенеровані ціни абонементів:</p>
<p><?= implode(', ', $membershipPrices) ?> грн</p>

<p>Ціни від <?= $minPrice ?> грн:</p>
<p><?= implode(', ', $filteredPrices) ?> грн</p>

<h2>2. Розрахунок вартості абонемента</h2>

<p>Вартість за 3 місяці: <?= $totalCost ?> грн</p>
<p>Вартість зі знижкою 10%: <?= $discountedPrice ?> грн</p>

<p>
    Перевірка некоректної знижки:
    <?= htmlspecialchars($discountError ?? 'Помилок немає') ?>
</p>

<h2>3. Завдання варіанта 19 — лабораторна №3</h2>

<h3>Сортування масиву за спаданням</h3>

<p>Початковий масив: <?= implode(', ', $numbers) ?></p>
<p>Відсортований масив: <?= implode(', ', $sortedNumbers) ?></p>

<h3>Останні три слова рядка</h3>

<p><?= htmlspecialchars($sentence) ?></p>
<p>Результат: <?= htmlspecialchars($lastWords) ?></p>

<h3>Перевірка порядку латинських літер</h3>

<p>Початковий рядок: <?= htmlspecialchars($latinText) ?></p>

<p>
    <?= $ascending
        ? 'Літери розташовані за зростанням.'
        : 'Літери не розташовані за зростанням.' ?>
</p>

<h2>4. ООП та патерни проєктування — лабораторна №4</h2>

<h3>Singleton</h3>

<p>Екземпляр класу Database успішно отримано.</p>

<h3>Factory</h3>

<p><?= htmlspecialchars($product->getDetails()) ?></p>
<p><?= htmlspecialchars($user->getDetails()) ?></p>

<h3>Експорт об'єкта Product у JSON</h3>

<pre><?= htmlspecialchars($productJson) ?></pre>

<h3>Dependency Injection</h3>

<p>Сутності передано до EntityService.</p>
<p>Повідомлення логера виведено в консоль.</p>

<h2>5. Завдання варіанта 19 — лабораторна №4</h2>

<h3>Композиція класів Book і Category</h3>

<p>Категорія: <?= htmlspecialchars($category->getName()) ?></p>

<p>Книги в категорії:</p>

<?php foreach ($category->getBooks() as $book) { ?>
    <p><?= htmlspecialchars($book->getDetails()) ?></p>
<?php } ?>

<p>
    Результат пошуку:
    <?= $foundBook
        ? htmlspecialchars($foundBook->getDetails())
        : 'Книгу не знайдено' ?>
</p>

<p>
    Видалення книги:
    <?= $deletedBook ? 'Книгу видалено' : 'Книгу не знайдено' ?>
</p>

<h3>Наслідування класів Engine</h3>

<p><?= htmlspecialchars($dieselEngine->startEngine()) ?></p>
<p><?= htmlspecialchars($turbojetEngine->startEngine()) ?></p>

<h3>Обчислення параметрів трикутника</h3>

<p>Сторони: 3, 4, 5</p>
<p>Периметр: <?= $triangle->calculatePerimeter() ?></p>
<p>Площа: <?= $triangle->calculateArea() ?></p>

</body>
</html>

<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/src/database.php';

$databaseDirectory = dirname(__DIR__) . '/data';
if (!is_dir($databaseDirectory) && !mkdir($databaseDirectory, 0775, true) && !is_dir($databaseDirectory)) {
    throw new RuntimeException('Could not create the SQLite data directory.');
}

$pdo = connectToCatalogDatabase();
$pdo->exec(
    'CREATE TABLE IF NOT EXISTS products (
        id INTEGER PRIMARY KEY,
        name TEXT NOT NULL,
        price INTEGER NOT NULL,
        rental_price INTEGER NOT NULL,
        category TEXT NOT NULL,
        image TEXT NOT NULL
    )'
);

$products = [
    [1, 'Рюкзак Summit 45', 3200, 450, 'Рюкзаки', './products/backpack.jpg'],
    [2, 'Трекінгові черевики Alpine', 2900, 350, 'Взуття', './products/boots-white.png'],
    [3, 'Страхувальна система Pro', 2100, 300, 'Альпініст', './products/harness.jpg'],
    [4, 'Термос Expedition 1 л', 1100, 120, 'Гірська кухня', './products/thermos.jpg'],
    [5, 'Мультитул Explorer', 1450, 180, 'Аксесуари', './products/multitool.jpg'],
    [6, 'Палатка Base Camp 2', 6800, 700, 'Наметове містечко', './products/tent.jpg'],
    [7, 'Газовий пальник Mini', 950, 140, 'Гірська кухня', './products/stove.jpg'],
    [8, 'Термоспальний мішок -10', 2700, 380, 'Наметове містечко', './products/sleeping-bag.jpg'],
    [9, 'Набір карабінів Rock', 1250, 180, 'Альпініст', './products/carabiners.png'],
];

$statement = $pdo->prepare(
    'INSERT INTO products (id, name, price, rental_price, category, image)
     VALUES (:id, :name, :price, :rental_price, :category, :image)
     ON CONFLICT(id) DO UPDATE SET
        name = excluded.name,
        price = excluded.price,
        rental_price = excluded.rental_price,
        category = excluded.category,
        image = excluded.image'
);

foreach ($products as [$id, $name, $price, $rentalPrice, $category, $image]) {
    $statement->execute([
        ':id' => $id,
        ':name' => $name,
        ':price' => $price,
        ':rental_price' => $rentalPrice,
        ':category' => $category,
        ':image' => $image,
    ]);
}

printf("Seeded %d products into %s\n", count($products), $databaseDirectory . '/catalog.sqlite');

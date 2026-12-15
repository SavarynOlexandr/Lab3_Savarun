<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/src/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

try {
    $pdo = connectToCatalogDatabase();
    $products = $pdo->query(
        'SELECT id, name, price, rental_price AS rentalPrice, category, image
         FROM products
         ORDER BY id'
    )->fetchAll();

    echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (PDOException $error) {
    error_log('Product catalog API database error: ' . $error->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Could not load the product catalog']);
}

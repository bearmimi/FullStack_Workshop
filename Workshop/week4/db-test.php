<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->prepare(
    'SELECT * FROM WSP_Course'
);

$stmt->execute();

$courses = $stmt->fetchAll();

echo '<pre>';
print_r($courses);
echo '</pre>';
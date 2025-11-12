<?php
include "./catconfig.php";

$category = $_GET['category'] ?? '';

if ($category == '') {
    echo json_encode([]);
    exit;
}

$sel = $conn->prepare("SELECT * FROM products WHERE category = :category");
$sel->bindParam(':category', $category);
$sel->execute();
$products = $sel->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($products);
?>
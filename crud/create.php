<?php
require 'database.php';
require 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];


    if (!validateNumber($price) || !validateNumber($qty)) {
        die("Error: Price and Quantity must not be negative.");
    }

   
    $total = computeTotal($price, $qty);

    $sql  = "INSERT INTO transactions (item, price, qty, total)
             VALUES (:item, :price, :qty, :total)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item'  => $item,
        ':price' => $price,
        ':qty'   => $qty,
        ':total' => $total
    ]);

    redirectTo("read.php");
}
?>
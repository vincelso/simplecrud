<?php
require 'database.php';
require 'functions.php';

$id    = $_GET['id'];
$error = '';

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item  = trim($_POST['item']);
    $price = $_POST['price'];
    $qty   = $_POST['qty'];

    if (!validateNumber($price) || !validateNumber($qty)) {
        $error = "Price and Quantity must not be negative.";
    } else {
        $total = computeTotal($price, $qty);
        $stmt  = $pdo->prepare("UPDATE transactions SET item=:item, price=:price, qty=:qty, total=:total WHERE id=:id");
        $stmt->execute([':item'=>$item,':price'=>$price,':qty'=>$qty,':total'=>$total,':id'=>$id]);
        redirectTo("read.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Transaction — Ledger</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <span class="nav-brand">Ledger</span>
    <div class="nav-links">
        <a href="index.php" class="nav-cta">+ New</a>
        <a href="read.php">Records</a>
    </div>
</nav>
<div class="container">

    <div class="page-header">
        <div class="page-header-left">
            <h1>Edit Transaction</h1>
            <p>Updating record <strong>#<?= $id ?></strong></p>
        </div>
    </div>

    <?php if ($error): ?>
    <div class="alert alert-error">&#9888; <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label>Item Name</label>
                    <input type="text" name="item" value="<?= htmlspecialchars($data['item']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Price (₱)</label>
                    <input type="number" step="0.01" min="0" name="price" value="<?= htmlspecialchars($data['price']) ?>" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" min="0" name="qty" value="<?= htmlspecialchars($data['qty']) ?>" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Record</button>
                <a href="read.php" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>

</div>
</body>
</html>
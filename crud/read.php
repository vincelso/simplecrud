<?php
require 'database.php';
$stmt = $pdo->query("SELECT * FROM transactions ORDER BY id DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$count = count($rows);
$grandTotal = array_sum(array_column($rows, 'total'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Records — Ledger</title>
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
            <h1>Transaction Records</h1>
            <p>All recorded items in the system.</p>
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-pill">Total Entries: <strong><?= $count ?></strong></div>
        <div class="stat-pill">Grand Total: <strong>&#8369;<?= number_format($grandTotal, 2) ?></strong></div>
    </div>

    <?php if (empty($rows)): ?>
    <div class="empty-state">
        <span class="icon">📭</span>
        <p>No transactions recorded yet.</p>
        <a href="index.php" class="btn btn-primary">Add First Entry</a>
    </div>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
            <tr>
                <td><span class="cell-id">#<?= $row['id'] ?></span></td>
                <td class="cell-item"><?= htmlspecialchars($row['item']) ?></td>
                <td>&#8369;<?= number_format($row['price'], 2) ?></td>
                <td><?= $row['qty'] ?></td>
                <td class="cell-total">&#8369;<?= number_format($row['total'], 2) ?></td>
                <td>
                    <div class="td-actions">
                        <a href="update.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this record?')">Delete</a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

</div>
</body>
</html>
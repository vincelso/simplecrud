<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Transaction — Ledger</title>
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
            <h1>New Transaction</h1>
            <p>Record a new item into the system.</p>
        </div>
    </div>

    <div class="card">
        <form method="post" action="create.php">
            <div class="form-grid">
                <div class="form-group">
                    <label>Item Name</label>
                    <input type="text" name="item" placeholder="e.g. Office Chair" required>
                </div>
                <div class="form-group">
                    <label>Price (₱)</label>
                    <input type="number" step="0.01" min="0" name="price" placeholder="0.00" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" min="0" name="qty" placeholder="1" required>
                </div>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Transaction</button>
                <a href="read.php" class="btn btn-ghost">View Records</a>
            </div>
        </form>
    </div>

</div>
</body>
</html>
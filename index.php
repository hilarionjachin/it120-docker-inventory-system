<?php
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/repositories/ProductRepository.php';

$pdo = Database::getConnection();
$productRepo = new ProductRepository($pdo);

$message = '';
$editProduct = null;

// Handle Delete
if (isset($_GET['delete'])) {
    $productRepo->delete((int) $_GET['delete']);
    header("Location: index.php?msg=deleted");
    exit;
}

// Handle Edit Form Load
if (isset($_GET['edit'])) {
    $editProduct = $productRepo->getById((int) $_GET['edit']);
}

// Handle Create or Update Submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payload = [
        'sku'        => trim($_POST['sku']),
        'name'       => trim($_POST['name']),
        'category'   => trim($_POST['category']),
        'quantity'   => (int) $_POST['quantity'],
        'unit_price' => (float) $_POST['unit_price'],
    ];

    if (!empty($_POST['id'])) {
        $productRepo->update((int) $_POST['id'], $payload);
        header("Location: index.php?msg=updated");
    } else {
        $productRepo->create($payload);
        header("Location: index.php?msg=created");
    }
    exit;
}

if (isset($_GET['msg'])) {
    $actions = [
        'created' => 'New product added to inventory.',
        'updated' => 'Product details updated successfully.',
        'deleted' => 'Product removed from inventory.',
    ];
    $message = $actions[$_GET['msg']] ?? 'Action completed.';
}

$products = $productRepo->getAll();

// Compute Dashboard KPIs
$totalProducts = count($products);
$totalUnits    = 0;
$lowStockCount = 0;
$totalValue    = 0.0;

foreach ($products as $item) {
    $qty   = (int) $item['quantity'];
    $price = (float) $item['unit_price'];
    $totalUnits += $qty;
    $totalValue += ($qty * $price);
    if ($qty < 10) {
        $lowStockCount++;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StockFlow | Inventory Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="navbar">
        <div class="brand">
            <span class="brand-badge">SF</span>
            <span>StockFlow Inventory</span>
        </div>
        <div class="nav-tag">IT 120 • Repository Pattern • Docker Ready</div>
    </header>

    <main class="container">
        <?php if ($message): ?>
            <div class="alert"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- KPI Summary Row -->
        <section class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Total Products</div>
                <div class="kpi-value"><?= $totalProducts ?></div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Total Units in Stock</div>
                <div class="kpi-value"><?= number_format($totalUnits) ?></div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Low Stock Alerts (<10)</div>
                <div class="kpi-value <?= $lowStockCount > 0 ? 'warning' : '' ?>"><?= $lowStockCount ?></div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Total Inventory Value</div>
                <div class="kpi-value">₱<?= number_format($totalValue, 2) ?></div>
            </div>
        </section>

        <!-- 2-Column Main Content -->
        <section class="main-grid">
            <!-- Left Column: Product Form -->
            <div class="card">
                <h2 class="card-title"><?= $editProduct ? 'Edit Product' : 'Add New Product' ?></h2>
                <form method="POST">
                    <input type="hidden" name="id" value="<?= $editProduct['id'] ?? '' ?>">

                    <div class="form-group">
                        <label for="sku">SKU Code</label>
                        <input type="text" id="sku" name="sku" placeholder="e.g. PRD-004" required
                               value="<?= htmlspecialchars($editProduct['sku'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="name">Product Name</label>
                        <input type="text" id="name" name="name" placeholder="e.g. Gaming Headset" required
                               value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" id="category" name="category" placeholder="e.g. Peripherals" required
                               value="<?= htmlspecialchars($editProduct['category'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="quantity">Stock Quantity</label>
                        <input type="number" id="quantity" name="quantity" min="0" placeholder="0" required
                               value="<?= htmlspecialchars($editProduct['quantity'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="unit_price">Unit Price (₱)</label>
                        <input type="number" step="0.01" id="unit_price" name="unit_price" min="0" placeholder="0.00" required
                               value="<?= htmlspecialchars($editProduct['unit_price'] ?? '') ?>">
                    </div>

                    <div class="btn-group">
                        <button type="submit" class="btn btn-primary">
                            <?= $editProduct ? 'Save Changes' : 'Add Product' ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="index.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Right Column: Product Table -->
            <div class="card">
                <div class="table-header">
                    <h2 class="card-title" style="border:none; margin:0; padding:0;">Product Catalog</h2>
                    <input type="text" id="searchInput" class="search-input" placeholder="Search SKU, name, or category...">
                </div>

                <div class="table-wrapper">
                    <table id="productTable">
                        <thead>
                            <tr>
                                <th>SKU</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Qty</th>
                                <th>Unit Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                                <tr>
                                    <td colspan="7" style="text-align:center; color:#64748b; padding:2rem;">
                                        No products found. Add your first item using the form.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($products as $p): ?>
                                    <?php
                                        $qty = (int) $p['quantity'];
                                        if ($qty === 0) {
                                            $badgeClass = 'badge-danger';
                                            $statusText = 'Out of Stock';
                                        } elseif ($qty < 10) {
                                            $badgeClass = 'badge-warning';
                                            $statusText = 'Low Stock';
                                        } else {
                                            $badgeClass = 'badge-success';
                                            $statusText = 'In Stock';
                                        }
                                    ?>
                                    <tr>
                                        <td><span class="sku-code"><?= htmlspecialchars($p['sku']) ?></span></td>
                                        <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
                                        <td><?= htmlspecialchars($p['category']) ?></td>
                                        <td><?= $qty ?></td>
                                        <td>₱<?= number_format((float) $p['unit_price'], 2) ?></td>
                                        <td><span class="badge <?= $badgeClass ?>"><?= $statusText ?></span></td>
                                        <td>
                                            <div class="action-links">
                                                <a class="action-btn edit-btn" href="?edit=<?= (int) $p['id'] ?>">Edit</a>
                                                <a class="action-btn del-btn" href="?delete=<?= (int) $p['id'] ?>"
                                                   onclick="return confirm('Remove this product from inventory?')">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function () {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#productTable tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    </script>
</body>
</html>

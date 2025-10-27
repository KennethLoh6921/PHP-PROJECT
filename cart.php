<?php
require 'header.php';

$db = new PDO("mysql:host=localhost;dbname=project", "root");

// If cart is empty
if (empty($_SESSION['cart'])) {
    echo "
    <div class='container my-5 text-center'>
        <h3 class='mb-4'>Your cart is empty</h3>
        <a href='index.php' class='btn btn-primary rounded-pill px-4'>Continue Shopping</a>
    </div>";
    require 'footer.php';
    exit;
}

// Get product details
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $db->prepare("SELECT product.*, model.model_name FROM project.product left join model ON product.model_id = model.id WHERE product.id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculate total
$total = 0;
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">🛒 Your Cart</h2>

    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>Product</th>
                <th>Model</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product):
                $qty = $_SESSION['cart'][$product['id']];
                $subtotal = $product['price'] * $qty;
                $total += $subtotal;
            ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Product Image" style="width:60px; height:40px; object-fit:cover; margin-right:10px;">
                            <?= htmlspecialchars($product['title']) ?>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($product['model_name']) ?></td>
                    <td>$<?= number_format($product['price'], 2) ?></td>
                    <td><?= $qty ?></td>
                    <td>$<?= number_format($subtotal, 2) ?></td>
                    <td>
                        <a href="remove-cart.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-danger">Remove</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="text-end mt-4">
        <h4>Total: $<?= number_format($total, 2) ?></h4>
        <div class="mt-3">
            <a href="index.php" class="btn btn-outline-secondary rounded-pill px-4 me-2">← Continue Shopping</a>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
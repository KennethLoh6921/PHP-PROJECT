<?php require 'header.php'; ?>
<?php
$db = new PDO("mysql:host=localhost;dbname=project", "root");

// Fetch all products
$query = "SELECT product.*, model.model_name FROM project.product left join model ON product.model_id = model.id ORDER BY id DESC";
$statement = $db->prepare($query);
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);
?>  

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Manage Products</h2>

    <div class="d-flex justify-content-between mb-3">
        <!-- 👇 Go Back Button -->
        <a href="intel-mini-pc.php" class="btn btn-outline-secondary rounded-pill px-4">
            ← Go Back
        </a>

        <!-- Add Product Button -->
        <a href="add-product.php" class="btn btn-success rounded-pill px-4">+ Add Product</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Model</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Image</th>
                        <th>Description</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['id']) ?></td>
                            <td><?= htmlspecialchars($product['title']) ?></td>
                            <td><?= htmlspecialchars($product['model_name']) ?></td>
                            <td>$<?= htmlspecialchars($product['price']) ?></td>
                            <td><?= htmlspecialchars($product['stock']) ?></td>
                            <td>
                                <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?= htmlspecialchars($product['image_url']) ?>"
                                        alt="Product Image"
                                        style="width:60px; height:40px; object-fit:cover;">
                                <?php endif; ?>
                            </td>
                            <td style="max-width:200px;">
                                <?= htmlspecialchars(mb_strimwidth($product['description'] ?? '', 0, 100, '...')) ?>
                            </td>
                            <td>
                                <a href="edit-product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete-product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="text-center text-muted">No products found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
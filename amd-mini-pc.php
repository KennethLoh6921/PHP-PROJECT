<?php require 'header.php'; ?>
<?php
$db = new PDO("mysql:host=localhost;dbname=project", "root");

// Fetch all AMD products
$query = "SELECT product.*, model.model_name FROM project.product left join model ON product.model_id = model.id WHERE model_id = 2 ORDER BY id DESC";
$statement = $db->prepare($query);
$statement->execute();
$products = $statement->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <!-- Top navigation -->
    <div class="row mb-3 align-items-center">
        <div class="col-5 text-end">
            <a href="intel-mini-pc.php" class="fw-semibold text-dark" style="text-decoration:none; border-bottom:2px solid #009fe3; padding-bottom:4px;">
                Intel Mini PC Series
            </a>
        </div>
        <div class="col-2"></div>
        <div class="col-5 text-start">
            <a href="amd-mini-pc.php" class="fw-semibold text-dark" style="text-decoration:none; border-bottom:2px solid #e36a2c; padding-bottom:4px;">
                AMD Mini PC Series
            </a>
        </div>
    </div>
    <hr>

    <div class="text-center mb-4">
        <span class="fw-bold" style="font-size:2.2rem;">AMD Mini PC Series</span>
    </div>

    <div class="d-flex justify-content-center mb-5">
        <img src="image/image.png" alt="AMD Mini PC Banner" class="img-fluid rounded-4" style="max-width:1200px;">
    </div>

    <div class="text-center mb-3">
        <h6 class="fw-bold">
            The A series is crafted as the AMD Ryzen Mini PC with exceptional aesthetic appeal, engineered to fully unleash its gaming capabilities and power for creative tasks.
        </h6>
    </div>

    <!-- Product Cards -->
    <div class="row g-4 justify-content-center">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" class="card-img-top rounded-4" alt="<?= htmlspecialchars($product['title']) ?>">
                        <div class="card-body text-center">
                            <h5 class="fw-bold mb-2"><?= htmlspecialchars($product['title']) ?></h5>
                            <p class="mb-2">Model: <?= htmlspecialchars($product['model_name']) ?></p>
                            <p class="mb-2"><?= htmlspecialchars($product['description']) ?></p>
                            <p class="mb-2 fw-bold">From <span style="color:#009fe3;">$<?= htmlspecialchars($product['price']) ?></span></p>
                            <a href="buying.php?id=<?= $product['id'] ?>" class="btn btn-outline-dark rounded-pill px-4">BUY NOW &gt;</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">No AMD products found.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'footer.php'; ?>
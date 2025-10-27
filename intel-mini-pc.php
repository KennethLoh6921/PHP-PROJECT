<?php require 'header.php'; ?>

<?php
$db = new PDO("mysql:host=localhost;dbname=project", "root");

// Fetch only Intel products
$stmt = $db->prepare("SELECT product.*, model.model_name FROM project.product left join model ON product.model_id = model.id WHERE model_id = 1 ORDER BY id DESC");
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container my-5">
    <!-- Top navigation: IT Series and Air Series -->
    <div class="row mb-3 align-items-center">
        <div class="col-5 text-end">
            <a href="intel-mini-pc.php" class="fw-semibold text-dark"
                style="text-decoration:none; border-bottom:2px solid #009fe3; padding-bottom:4px;">
                Intel Mini PC Series
            </a>
        </div>
        <div class="col-2"></div>
        <div class="col-5 text-start">
            <a href="amd-mini-pc.php" class="fw-semibold text-dark"
                style="text-decoration:none; border-bottom:2px solid #e36a2c; padding-bottom:4px;">
                AMD Mini PC Series
            </a>
        </div>
    </div>

    <hr>

    <div class="text-center mb-4">
        <span class="fw-bold" style="font-size:2.2rem;">Intel Mini PC Series</span>
    </div>

    <div class="d-flex justify-content-center">
        <img src="image/intel.png" alt="Intel Mini PC Banner" class="img-fluid rounded-4" style="max-width:1200px;">
    </div>
</div>

<div class="container my-5">
    <!-- IT Series Section -->
    <div class="row mb-3 justify-content-center">
        <div class="col-6 text-center">
            <a href="#" class="fw-semibold text-dark"
                style="text-decoration:none; border-bottom:2px solid #222; padding-bottom:4px; font-size:1.3rem; margin-right:40px;">
                IT Series
            </a>
        </div>
    </div>
    <hr>

    <div class="text-center mb-3">
        <h6 class="fw-bold">
            The IT series represents a range of high-performance, cost-effective Mini PCs on the Intel platform,
            adept at fulfilling the computing needs in both home and office settings across various scenarios.
        </h6>
    </div>

    <!-- Product Cards from Database -->
    <div class="row g-4 justify-content-center">
        <?php if ($products): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <?php if (!empty($product['image_url'])): ?>
                            <img src="<?= htmlspecialchars($product['image_url']) ?>" class="card-img-top rounded-4" alt="<?= htmlspecialchars($product['title']) ?>">
                        <?php else: ?>
                            <img src="image/default.jpg" class="card-img-top rounded-4" alt="No Image">
                        <?php endif; ?>
                        <div class="card-body text-center">
                            <h5 class="fw-bold mb-2"><?= htmlspecialchars($product['title']) ?></h5>
                            <p class="mb-2">Model: <?= htmlspecialchars($product['model_name']) ?></p>
                            <p class="mb-2 fw-bold">From <span style="color:#009fe3;">$<?= htmlspecialchars($product['price']) ?></span></p>
                            <a href="buying.php?id=<?= $product['id'] ?>" class="btn btn-outline-dark rounded-pill px-4">BUY NOW &gt;</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-muted">No Intel Mini PCs found.</p>
        <?php endif; ?>
    </div>
</div>

<?php require 'footer.php'; ?>
<?php
require 'header.php';

// ✅ Connect to database
$db = new PDO("mysql:host=localhost;dbname=project", "root");

// ✅ Get product ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;

// ✅ Fetch the product
if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

// ✅ If product not found
if (!$product) {
    echo "<div class='container my-5'><h3 class='text-danger'>Product not found.</h3></div>";
    require 'footer.php';
    exit;
}

// ✅ Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['qty'])) {
    $qty = max(1, intval($_POST['qty']));
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
    header("Location: cart.php");
    exit;
}

// ✅ Post Comment (only for logged-in users)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['comment'])) {
    if (!isset($_SESSION['user_id'])) {
        echo "<script>alert('Please log in to post a comment.'); window.location.href='login.php';</script>";
        exit;
    }

    $comment = trim($_POST['comment']);
    $user_id = $_SESSION['user_id'];

    if ($comment !== '') {
        $stmt = $db->prepare("INSERT INTO comment (product_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->execute([$id, $user_id, $comment]);
    }
}

// ✅ Fetch Comments (with user names)
$stmt = $db->prepare("
    SELECT c.*, u.name 
    FROM comment c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.product_id = ? 
    ORDER BY c.created_at DESC
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- ✅ Product Display Section -->
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-5 text-center">
            <img src="<?= htmlspecialchars($product['image_url'] ?: 'uploads/default.jpg') ?>"
                class="img-fluid rounded-4 mb-3"
                alt="<?= htmlspecialchars($product['title']) ?>"
                style="max-height: 300px; object-fit: cover;">
        </div>

        <div class="col-md-7">
            <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['title']) ?></h2>
            <p class="text-muted mb-1"><?= htmlspecialchars($product['model']) ?></p>

            <ul class="list-unstyled">
                <li><strong>Price:</strong> $<?= htmlspecialchars($product['price']) ?></li>
                <li><strong>Stock:</strong> <?= htmlspecialchars($product['stock']) ?></li>
            </ul>

            <?php if (!empty($product['description'])): ?>
                <div class="mt-4 mb-4">
                    <h5 class="fw-bold">Description</h5>
                    <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                </div>
            <?php endif; ?>

            <!-- ✅ Add to Cart Form -->
            <form method="post" action="">
                <div class="d-flex align-items-center mb-3" style="max-width: 200px;">
                    <button type="button" class="btn btn-outline-secondary" onclick="changeQty(-1)">-</button>
                    <input type="number" id="qty" name="qty" value="1" min="1"
                        class="form-control text-center mx-2" style="width:60px;">
                    <button type="button" class="btn btn-outline-secondary" onclick="changeQty(1)">+</button>
                </div>

                <button type="submit" class="btn btn-info rounded-pill px-4 fw-bold">ADD TO CART</button>
                <a href="javascript:history.back()" class="btn btn-outline-secondary rounded-pill px-4 ms-2">← Go Back</a>
            </form>
        </div>
    </div>

    <!-- ✅ Comments Section -->
    <div class="mt-5">
        <h4 class="fw-bold mb-3">Comments</h4>

        <!-- Add Comment Form -->
        <form method="post" action="" class="mb-4">
            <div class="mb-3">
                <textarea name="comment" class="form-control" rows="3" placeholder="Write your comment..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Post Comment</button>
        </form>

        <!-- Show Comments -->
        <?php if (!empty($comments)): ?>
            <div class="list-group">
                <?php foreach ($comments as $c): ?>
                    <div class="list-group-item">
                        <strong><?= htmlspecialchars($c['name']) ?></strong>
                        <small class="text-muted float-end"><?= htmlspecialchars($c['created_at']) ?></small>
                        <p class="mb-1 mt-2"><?= nl2br(htmlspecialchars($c['comment'])) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted">No comments yet. Be the first to comment!</p>
        <?php endif; ?>
    </div>
</div>

<!-- ✅ Quantity Button Script -->
<script>
    function changeQty(val) {
        var qty = document.getElementById('qty');
        var newVal = parseInt(qty.value) + val;
        if (newVal < 1) newVal = 1;
        qty.value = newVal;
    }
</script>

<?php require 'footer.php'; ?>
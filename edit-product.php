<?php require 'header.php'; ?>
<?php
$db = new PDO("mysql:host=localhost;dbname=project", "root");
$query = "SELECT * FROM model";
$statement = $db->prepare($query);
$statement->execute();
$models = $statement->fetchAll(PDO::FETCH_ASSOC);
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$product = null;

// Fetch product
if ($id > 0) {
    $stmt = $db->prepare("SELECT * FROM product WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$product) {
    echo "<div class='container my-5'><h3 class='text-danger'>Product not found.</h3></div>";
    require 'footer.php';
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $model = $_POST["model"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $image_url = $_POST["image_url"];
    $description = $_POST["description"];

    $update = "UPDATE product 
               SET title = :title, model_id = :model, price = :price, stock = :stock, 
                   image_url = :image_url, description = :description 
               WHERE id = :id";

    $statement = $db->prepare($update);
    $result = $statement->execute([
        ':title' => $title,
        ':model' => $model,
        ':price' => $price,
        ':stock' => $stock,
        ':image_url' => $image_url,
        ':description' => $description,
        ':id' => $id
    ]);

    if ($result) {
        echo "<h5 class='text-success text-center'>Product updated successfully!</h5>";
        echo "<div class='text-center'><a href='manage-product.php' class='btn btn-info rounded-pill mt-2'>Back to Products</a></div>";
        require 'footer.php';
        exit;
    } else {
        echo "<h5 class='text-danger text-center'>Failed to update product.</h5>";
    }
}
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Edit Product</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control rounded-pill" id="title" name="title"
                        value="<?= htmlspecialchars($product['title']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                    <select class="form-control rounded-pill" id="model" name="model" required>
                        <option value="">Select Model</option>
                        <?php foreach ($models as $model): ?>
                            <option value="<?= htmlspecialchars($model['id']) ?>"><?= htmlspecialchars($model['model_name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control rounded-pill" id="price" name="price"
                        value="<?= htmlspecialchars($product['price']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                    <input type="number" class="form-control rounded-pill" id="stock" name="stock"
                        value="<?= htmlspecialchars($product['stock']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="image_url" class="form-label">Image URL</label>
                    <input type="text" class="form-control rounded-pill" id="image_url" name="image_url"
                        value="<?= htmlspecialchars($product['image_url']) ?>">
                </div>

                <!-- ✅ Added Description Field -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4"
                        placeholder="Enter product description..."><?= htmlspecialchars($product['description'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-2 mb-2">Update Product</button>
                <div class="text-center mt-2">
                    <a href="manage-product.php">Back to Products</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require 'footer.php'; ?>
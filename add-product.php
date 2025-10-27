<?php require 'header.php'; ?>
<?php

$db = new PDO("mysql:host=localhost;dbname=project", "root");
$query = "SELECT * FROM model";
$statement = $db->prepare($query);
$statement->execute();
$models = $statement->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $model = isset($_POST["model"]) ? $_POST["model"] : '';
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $image_url = $_POST["image_url"];
    $description = $_POST["description"];

    if ($model == '') {
        echo "<h5 class='text-danger text-center'>Please select a model.</h5>";
    } else {
        $db = new PDO("mysql:host=localhost;dbname=project", "root");
        $insert = "INSERT INTO product (title, model, price, stock, image_url, description)
                   VALUES (:title, :model, :price, :stock, :image_url, :description)";
        $statement = $db->prepare($insert);
        $result = $statement->execute([
            ':title' => $title,
            ':model' => $model,
            ':price' => $price,
            ':stock' => $stock,
            ':image_url' => $image_url,
            ':description' => $description
        ]);
        if ($result) {
            echo "<h5 class='text-success text-center'>Product added successfully!</h5>";
            echo "<div class='text-center'><a href='manage-product.php' class='btn btn-info rounded-pill mt-2'>Back to Products</a></div>";
            exit;
        } else {
            echo "<h5 class='text-danger text-center'>Failed to add product.</h5>";
        }
    }
}
?>

<div class="container my-5">
    <h2 class="fw-bold mb-4 text-center">Add Product</h2>
    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="post" action="">
                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control rounded-pill" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="model" class="form-label">Model <span class="text-danger">*</span></label>
                    <select class="form-control rounded-pill" id="model" name="model" required>
                        <option value="">Select Model</option>
                        <!-- <option value="INTEL">INTEL</option>
                        <option value="AMD">AMD</option> -->
                        <?php foreach ($models as $model): ?>
                            <option value="<?= htmlspecialchars($model['id']) ?>"><?= htmlspecialchars($model['model_name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" class="form-control rounded-pill" id="price" name="price" required>
                </div>
                <div class="mb-3">
                    <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                    <input type="number" class="form-control rounded-pill" id="stock" name="stock" required>
                </div>
                <div class="mb-3">
                    <label for="image_url" class="form-label">Image URL</label>
                    <input type="text" class="form-control rounded-pill" id="image_url" name="image_url">
                </div>
                <!-- ✅ NEW DESCRIPTION FIELD -->
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter product description..."></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100 rounded-pill fw-bold py-2 mb-2">Add Product</button>
                <div class="text-center mt-2">
                    <a href="manage-product.php">Back to Products</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
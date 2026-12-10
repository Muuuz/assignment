<?php
include 'connection.php';

$form_error = '';
$id = filter_var($_POST['id'] ?? $_GET['id'] ?? '', FILTER_VALIDATE_INT);
$product = null;

if ($id === false || $id < 1) {
    $form_error = 'Invalid product.';
} else {
    $stmt = $conn->prepare("SELECT name, price, qty, photo FROM product WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if (!$product) {
        $form_error = 'Product not found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $product) {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';
    $qty = $_POST['qty'] ?? '';
    $photo_name = $product['photo'] ?? '';

    if ($name === '' || !is_numeric($price) || (float) $price < 0 || filter_var($qty, FILTER_VALIDATE_INT) === false || (int) $qty < 0) {
        $form_error = 'Please enter a product name, valid price, and quantity.';
    } else {
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
            $extension = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            $image_info = $_FILES['photo']['error'] === UPLOAD_ERR_OK ? getimagesize($_FILES['photo']['tmp_name']) : false;
            if ($image_info === false || !in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                $form_error = 'Please choose a valid image file.';
            } else {
                $photo_name = date('Ymd_His') . '_' . uniqid() . '.' . $extension;
                $image_folder = __DIR__ . '/img';
                if (!is_dir($image_folder) && !mkdir($image_folder, 0777, true)) {
                    $form_error = 'Unable to save the uploaded photo.';
                } elseif (!move_uploaded_file($_FILES['photo']['tmp_name'], $image_folder . '/' . $photo_name)) {
                    $form_error = 'Unable to save the uploaded photo.';
                }
            }
        }

        if ($form_error === '') {
            $price = (float) $price;
            $qty = (int) $qty;
            $stmt = $conn->prepare("UPDATE product SET name = ?, price = ?, qty = ?, photo = ? WHERE id = ?");
            $stmt->bind_param('sdisi', $name, $price, $qty, $photo_name, $id);
            if ($stmt->execute()) {
                header('Location: product.php');
                exit;
            }
            $form_error = 'Error updating product.';
        }
    }
}

include 'header.php';
?>
<div class="row">
    <?php include 'menu.php'; ?>
    <div class="col-lg-9 app-content p-3 vh-100">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="mb-0">Edit Product</h3>
            </div>
            <div class="card-body">
                <?php if ($form_error !== '') {
                    echo "<div class='alert alert-danger'>" . htmlspecialchars($form_error, ENT_QUOTES, 'UTF-8') . "</div>";
                } ?>
                <?php if ($product) { ?>
                    <form method="post" action="product_edit.php" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
                        <?php if (!empty($product['photo']) && is_file(__DIR__ . '/img/' . basename($product['photo']))) { ?>
                            <div class="mb-3">
                                <img src="img/<?php echo rawurlencode(basename($product['photo'])); ?>" width="120"
                                    alt="Product photo">
                            </div>
                        <?php } ?>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="<?php echo htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="price" class="form-label">Price (USD)</label>
                            <input type="number" min="0" step="0.01" class="form-control" id="price" name="price"
                                value="<?php echo htmlspecialchars((string) $product['price'], ENT_QUOTES, 'UTF-8'); ?>"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="qty" class="form-label">Quantity</label>
                            <input type="number" min="0" class="form-control" id="qty" name="qty"
                                value="<?php echo (int) $product['qty']; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="product.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php } else { ?>
                    <a href="product.php" class="btn btn-secondary">Back to Products</a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</div>
</body>

</html>
<?php
include 'connection.php';

$form_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_product'])) {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        $form_error = 'Invalid product.';
    } else {
        $stmt = $conn->prepare("DELETE FROM product WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            header('Location: product.php');
            exit;
        }
        $form_error = 'Error deleting product.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_product'])) {
    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';
    $qty = $_POST['qty'] ?? '';
    $photo_name = '';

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
            $stmt = $conn->prepare("INSERT INTO product (name, price, qty, photo) VALUES (?, ?, ?, ?)");
            $stmt->bind_param('sdis', $name, $price, $qty, $photo_name);
            if ($stmt->execute()) {
                header('Location: product.php');
                exit;
            }
            $form_error = 'Error saving product.';
        }
    }
}

include 'header.php';
?>

<div class="row">
    <!-- Menu -->
    <?php include 'menu.php'; ?>
    <!-- Main Content -->
    <div class="col-lg-9 app-content p-3 vh-100">

        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="text-white float-start">Product List</h3>
                <button class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addProductModal">
                    Add Product
                </button>
            </div>
            <div class="card-body">
                <?php if ($form_error !== '') {
                    echo "<div class='alert alert-danger'>" . htmlspecialchars($form_error, ENT_QUOTES, 'UTF-8') . "</div>";
                } ?>
                <table class="table bordered table-striped">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Price (USD)</th>
                            <th>Quantity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM product";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                if (!empty($row['photo']) && is_file(__DIR__ . '/img/' . basename($row['photo']))) {
                                    echo "<td><img src='img/" . rawurlencode(basename($row['photo'])) . "' width='50' height='50' alt='Product photo'></td>";
                                } else {
                                    echo "<td>No photo</td>";
                                }
                                echo "<td>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</td>";
                                echo '<td>$' . number_format((float) $row['price'], 2) . '</td>';
                                echo "<td>" . $row['qty'] . "</td>";
                                echo "<td>
                                                    <a class='btn btn-warning btn-sm' href='product_edit.php?id=" . $row['id'] . "'>Edit</a>
                                                    <form method='post' action='product.php' class='d-inline' onsubmit=\"return confirm('Delete this product?')\">
                                                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                                                        <button type='submit' class='btn btn-danger btn-sm' name='delete_product' value='1'>Delete</button>
                                                    </form>
                                                  </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>No products found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add Product Modal -->
<div class="modal fade" id="addProductModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Add Product</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="post" action="" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="form-group">
                        <label for="photo">Photo</label>
                        <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    </div>
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter product name"
                            required>
                    </div>
                    <div class="form-group">
                        <label for="price">Price (USD)</label>
                        <input type="number" min="0" step="0.01" class="form-control" id="price" name="price"
                            placeholder="Enter price in USD" required>
                    </div>
                    <div class="form-group">
                        <label for="qty">Quantity</label>
                        <input type="number" min="0" class="form-control" id="qty" name="qty"
                            placeholder="Enter quantity" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="save_product">Save Product</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<?php include 'footer.php'; ?>

</div>
</body>

</html>
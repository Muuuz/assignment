<?php
include 'connection.php';

$form_error = '';
$id = filter_var($_POST['id'] ?? $_GET['id'] ?? '', FILTER_VALIDATE_INT);
$user = null;

if ($id === false || $id < 1) {
    $form_error = 'Invalid user.';
} else {
    $stmt = $conn->prepare("SELECT name, username, password, utype, photo FROM `user` WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        $form_error = 'User not found.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user) {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? '';
    $photo_name = $user['photo'] ?? '';

    if ($name === '' || $username === '') {
        $form_error = 'Please enter a name and username.';
    } elseif (!in_array($role, ['admin', 'user'], true)) {
        $form_error = 'Please select a valid role.';
    } elseif ($password !== '' && $password !== $confirm_password) {
        $form_error = 'Passwords do not match.';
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
            if ($password === '') {
                $password = $user['password'];
            }
            $stmt = $conn->prepare("UPDATE `user` SET name = ?, username = ?, password = ?, utype = ?, photo = ? WHERE id = ?");
            $stmt->bind_param('sssssi', $name, $username, $password, $role, $photo_name, $id);
            if ($stmt->execute()) {
                header('Location: user.php');
                exit;
            }
            $form_error = 'Error updating user.';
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
                <h3 class="mb-0">Edit User</h3>
            </div>
            <div class="card-body">
                <?php if ($form_error !== '') {
                    echo "<div class='alert alert-danger'>" . htmlspecialchars($form_error, ENT_QUOTES, 'UTF-8') . "</div>";
                } ?>
                <?php if ($user) { ?>
                    <form method="post" action="user_edit.php" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo (int) $id; ?>">
                        <?php if (!empty($user['photo']) && is_file(__DIR__ . '/img/' . basename($user['photo']))) { ?>
                            <div class="mb-3">
                                <img src="img/<?php echo rawurlencode(basename($user['photo'])); ?>" width="120"
                                    alt="User photo">
                            </div>
                        <?php } ?>
                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                value="<?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username"
                                value="<?php echo htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">New Password (optional)</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="admin" <?php echo $user['utype'] === 'admin' ? 'selected' : ''; ?>>Admin
                                </option>
                                <option value="user" <?php echo $user['utype'] === 'user' ? 'selected' : ''; ?>>User</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="user.php" class="btn btn-secondary">Cancel</a>
                    </form>
                <?php } else { ?>
                    <a href="user.php" class="btn btn-secondary">Back to Users</a>
                <?php } ?>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
</div>
</body>

</html>
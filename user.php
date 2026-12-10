<?php
include 'connection.php';

$form_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_user'])) {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        $form_error = 'Invalid user.';
    } else {
        $stmt = $conn->prepare("DELETE FROM `user` WHERE id = ?");
        $stmt->bind_param('i', $id);
        if ($stmt->execute()) {
            header('Location: user.php');
            exit;
        }
        $form_error = 'Error deleting user.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_user'])) {
    $name = trim($_POST['name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $photo_name = '';

    if ($name === '' || $username === '' || $password === '') {
        $form_error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $form_error = 'Passwords do not match.';
    } elseif (!in_array($role, ['admin', 'user'], true)) {
        $form_error = 'Please select a valid role.';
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
            $stmt = $conn->prepare("INSERT INTO `user` (name, username, password, utype, photo) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $name, $username, $password, $role, $photo_name);
            if ($stmt->execute()) {
                header('Location: user.php');
                exit;
            }
            $form_error = 'Error saving user.';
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
                <h3 class="text-white float-start">User List</h3>
                <button class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    Add User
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
                            <th>Username</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM user";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                if (!empty($row['photo']) && is_file(__DIR__ . '/img/' . basename($row['photo']))) {
                                    echo "<td><img src='img/" . rawurlencode(basename($row['photo'])) . "' width='50' height='50' alt='User photo'></td>";
                                } else {
                                    echo "<td>No photo</td>";
                                }
                                echo "<td>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</td>";
                                echo "<td>" . htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8') . "</td>";
                                echo "<td>
                                                    <a class='btn btn-warning btn-sm' href='user_edit.php?id=" . $row['id'] . "'>Edit</a>
                                                    <form method='post' action='user.php' class='d-inline' onsubmit=\"return confirm('Delete this user?')\">
                                                        <input type='hidden' name='id' value='" . $row['id'] . "'>
                                                        <button type='submit' class='btn btn-danger btn-sm' name='delete_user' value='1'>Delete</button>
                                                    </form>
                                                  </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No users found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Add User</h4>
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
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter name" required>
                    </div>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" class="form-control" id="username" name="username"
                            placeholder="Enter username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Enter password" required>
                    </div>
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                            placeholder="Confirm password">
                    </div>
                    <div class="form-group">
                        <label for="role">Role</label>
                        <select class="form-control" id="role" name="role">
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" name="save_user">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->



<!-- Delete User Modal -->





<!-- Footer -->
<?php include 'footer.php'; ?>

</div>
</body>

</html>
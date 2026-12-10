<?php
    include 'connection.php';

    $user_summary = $conn->query("
        SELECT
            COUNT(*) AS total_users,
            COALESCE(SUM(utype = 'admin'), 0) AS admin_users,
            COALESCE(SUM(utype = 'user'), 0) AS regular_users
        FROM `user`
    ");
    $product_summary = $conn->query("
        SELECT
            COUNT(*) AS total_products,
            COALESCE(SUM(qty), 0) AS total_stock,
            COALESCE(SUM(price * qty), 0) AS inventory_value,
            COALESCE(SUM(qty = 0), 0) AS out_of_stock,
            COALESCE(SUM(qty > 0 AND qty <= 5), 0) AS low_stock
        FROM product
    ");
    $recent_users = $conn->query("SELECT name, username, utype, photo FROM `user` ORDER BY id DESC LIMIT 5");
    $recent_products = $conn->query("SELECT name, price, qty, photo FROM product ORDER BY id DESC LIMIT 5");

    if($user_summary === false || $product_summary === false || $recent_users === false || $recent_products === false){
        die('Unable to load dashboard data: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8'));
    }

    $users = $user_summary->fetch_assoc();
    $products = $product_summary->fetch_assoc();

    include 'header.php';
?>
<style>
    .dashboard-heading {
        color: #173b63;
    }
    .dashboard-subtitle {
        color: #68809a;
    }
    .dashboard-stat {
        border: 1px solid #e0eaf5;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(27, 73, 118, .05);
    }
    .dashboard-stat-label {
        color: #68809a;
        font-size: .85rem;
        font-weight: 600;
    }
    .dashboard-stat-value {
        color: #173b63;
        font-size: 1.65rem;
        font-weight: 700;
    }
    .dashboard-stat-icon {
        align-items: center;
        background: #eaf3ff;
        border-radius: 10px;
        color: #1769aa;
        display: flex;
        font-size: 1.1rem;
        height: 42px;
        justify-content: center;
        width: 42px;
    }
    .dashboard-panel {
        border: 1px solid #e0eaf5;
        border-radius: 12px;
        box-shadow: 0 4px 16px rgba(27, 73, 118, .05);
    }
    .dashboard-panel .card-header {
        background: #fff;
        border-bottom: 1px solid #edf2f8;
        border-radius: 12px 12px 0 0;
    }
    .dashboard-avatar {
        align-items: center;
        background: #eaf3ff;
        border-radius: 50%;
        color: #1769aa;
        display: inline-flex;
        height: 36px;
        justify-content: center;
        object-fit: cover;
        width: 36px;
    }
</style>

<div class="row">
    <?php include 'menu.php'; ?>
    <main class="col-lg-9 app-content p-3 p-lg-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
            <div>
                <h2 class="dashboard-heading mb-1">Store overview</h2>
                <p class="dashboard-subtitle mb-0">A live snapshot of your users and product inventory.</p>
            </div>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-primary" href="user.php"><i class="fa-solid fa-users me-2" aria-hidden="true"></i>Manage users</a>
                <a class="btn btn-primary" href="product.php"><i class="fa-solid fa-box me-2" aria-hidden="true"></i>Manage products</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-sm-6 col-xl">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Total users</div><div class="dashboard-stat-value"><?php echo number_format((int)$users['total_users']); ?></div></div>
                    <span class="dashboard-stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Admins</div><div class="dashboard-stat-value"><?php echo number_format((int)$users['admin_users']); ?></div></div>
                    <span class="dashboard-stat-icon"><i class="fa-solid fa-user-shield" aria-hidden="true"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Products</div><div class="dashboard-stat-value"><?php echo number_format((int)$products['total_products']); ?></div></div>
                    <span class="dashboard-stat-icon"><i class="fa-solid fa-box" aria-hidden="true"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Units in stock</div><div class="dashboard-stat-value"><?php echo number_format((int)$products['total_stock']); ?></div></div>
                    <span class="dashboard-stat-icon"><i class="fa-solid fa-cubes-stacked" aria-hidden="true"></i></span>
                </div></div>
            </div>
            <div class="col-sm-6 col-xl">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Inventory value</div><div class="dashboard-stat-value">$<?php echo number_format((float)$products['inventory_value'], 2); ?></div></div>
                    <span class="dashboard-stat-icon"><i class="fa-solid fa-sack-dollar" aria-hidden="true"></i></span>
                </div></div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Regular users</div><div class="dashboard-stat-value"><?php echo number_format((int)$users['regular_users']); ?></div></div>
                    <span class="dashboard-stat-icon"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Low stock (5 or fewer)</div><div class="dashboard-stat-value"><?php echo number_format((int)$products['low_stock']); ?></div></div>
                    <span class="dashboard-stat-icon text-warning"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i></span>
                </div></div>
            </div>
            <div class="col-md-4">
                <div class="card dashboard-stat h-100"><div class="card-body d-flex align-items-center justify-content-between">
                    <div><div class="dashboard-stat-label">Out of stock</div><div class="dashboard-stat-value"><?php echo number_format((int)$products['out_of_stock']); ?></div></div>
                    <span class="dashboard-stat-icon text-danger"><i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i></span>
                </div></div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-xl-6">
                <section class="card dashboard-panel h-100">
                    <div class="card-header d-flex align-items-center justify-content-between p-3">
                        <h3 class="h5 mb-0">Recently added users</h3>
                        <a href="user.php" class="small text-decoration-none">View all</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light"><tr><th class="ps-3">User</th><th>Username</th><th class="pe-3">Role</th></tr></thead>
                                <tbody>
                                    <?php if($recent_users->num_rows > 0){ ?>
                                        <?php while($row = $recent_users->fetch_assoc()){ ?>
                                            <tr>
                                                <td class="ps-3">
                                                    <?php if(!empty($row['photo']) && is_file(__DIR__ . '/img/' . basename($row['photo']))){ ?>
                                                        <img class="dashboard-avatar me-2" src="img/<?php echo rawurlencode(basename($row['photo'])); ?>" alt="">
                                                    <?php } else { ?>
                                                        <span class="dashboard-avatar me-2"><i class="fa-solid fa-user" aria-hidden="true"></i></span>
                                                    <?php } ?>
                                                    <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>
                                                <td><?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td class="pe-3"><span class="badge text-bg-light"><?php echo htmlspecialchars(ucfirst($row['utype']), ENT_QUOTES, 'UTF-8'); ?></span></td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr><td class="p-3 text-muted" colspan="3">No users have been added yet.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>

            <div class="col-xl-6">
                <section class="card dashboard-panel h-100">
                    <div class="card-header d-flex align-items-center justify-content-between p-3">
                        <h3 class="h5 mb-0">Recently added products</h3>
                        <a href="product.php" class="small text-decoration-none">View all</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light"><tr><th class="ps-3">Product</th><th>Price</th><th class="pe-3">Stock</th></tr></thead>
                                <tbody>
                                    <?php if($recent_products->num_rows > 0){ ?>
                                        <?php while($row = $recent_products->fetch_assoc()){ ?>
                                            <tr>
                                                <td class="ps-3">
                                                    <?php if(!empty($row['photo']) && is_file(__DIR__ . '/img/' . basename($row['photo']))){ ?>
                                                        <img class="dashboard-avatar me-2 rounded" src="img/<?php echo rawurlencode(basename($row['photo'])); ?>" alt="">
                                                    <?php } else { ?>
                                                        <span class="dashboard-avatar me-2 rounded"><i class="fa-solid fa-box" aria-hidden="true"></i></span>
                                                    <?php } ?>
                                                    <?php echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8'); ?>
                                                </td>
                                                <td>$<?php echo number_format((float)$row['price'], 2); ?></td>
                                                <td class="pe-3">
                                                    <?php if((int)$row['qty'] === 0){ ?>
                                                        <span class="badge text-bg-danger">Out</span>
                                                    <?php } elseif((int)$row['qty'] <= 5){ ?>
                                                        <span class="badge text-bg-warning"><?php echo number_format((int)$row['qty']); ?> left</span>
                                                    <?php } else { ?>
                                                        <span class="badge text-bg-success"><?php echo number_format((int)$row['qty']); ?></span>
                                                    <?php } ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <tr><td class="p-3 text-muted" colspan="3">No products have been added yet.</td></tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>
<?php include 'footer.php'; ?>
    </div>
</body>
</html>

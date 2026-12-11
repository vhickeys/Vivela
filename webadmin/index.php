<?php
    require 'classes/functions.php';
    adminAuth(); // Ensure only authenticated admins access

    $title = "Dashboard";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

    // ---------- DASHBOARD DATA ----------
    $db = $database->getConnection();

    // Safe query helper: returns [] instead of crashing if a table is missing
    function dashRows($db, $sql, $params = [])
    {
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        return [];
    }
    }

    // Products
    $prodStats = dashRows($db, "SELECT COUNT(*) AS total,
        COALESCE(SUM(status='active'),0) AS active,
        COALESCE(SUM(status='inactive'),0) AS inactive,
        COALESCE(SUM(category_id IS NULL),0) AS uncategorised
    FROM products")[0] ?? [];
    $total_products    = (int) ($prodStats['total'] ?? 0);
    $active_products   = (int) ($prodStats['active'] ?? 0);
    $inactive_products = (int) ($prodStats['inactive'] ?? 0);
    $uncategorised     = (int) ($prodStats['uncategorised'] ?? 0);

    // Categories
    $catStats          = dashRows($db, "SELECT COUNT(*) AS total, COALESCE(SUM(status='active'),0) AS active FROM categories")[0] ?? [];
    $total_categories  = (int) ($catStats['total'] ?? 0);
    $active_categories = (int) ($catStats['active'] ?? 0);

    // Order requests
    $orderStats = dashRows($db, "SELECT COUNT(*) AS total,
        COALESCE(SUM(status='new'),0) AS new_count,
        COALESCE(SUM(status='contacted'),0) AS contacted,
        COALESCE(SUM(status='completed'),0) AS completed,
        COALESCE(SUM(DATE(created_at)=CURDATE()),0) AS today,
        COALESCE(SUM(YEAR(created_at)=YEAR(CURDATE()) AND MONTH(created_at)=MONTH(CURDATE())),0) AS this_month
    FROM order_requests")[0] ?? [];
    $total_orders     = (int) ($orderStats['total'] ?? 0);
    $new_orders       = (int) ($orderStats['new_count'] ?? 0);
    $contacted_orders = (int) ($orderStats['contacted'] ?? 0);
    $completed_orders = (int) ($orderStats['completed'] ?? 0);
    $orders_today     = (int) ($orderStats['today'] ?? 0);
    $orders_month     = (int) ($orderStats['this_month'] ?? 0);

    // Existing counters
    $total_contacts = countTable('contacts');
    $users_count    = countTable('users');
    $visitors_count = countTable('visitors');

    // Recent order requests
    $recentOrders = dashRows($db, "SELECT * FROM order_requests ORDER BY created_at DESC, id DESC LIMIT 6");

    // Requests for the last 7 days
    $last7 = [];
    for ($i = 6; $i >= 0; $i--) {
    $last7[date('Y-m-d', strtotime("-$i day"))] = 0;
    }
    $dayRows = dashRows($db, "SELECT DATE(created_at) AS d, COUNT(*) AS c FROM order_requests
    WHERE created_at >= (CURDATE() - INTERVAL 6 DAY) GROUP BY DATE(created_at)");
    foreach ($dayRows as $r) {
    if (isset($last7[$r['d']])) {
        $last7[$r['d']] = (int) $r['c'];
    }
    }
    $maxDay = max(1, max($last7));

    // Products per category
    $catBreakdown = dashRows($db, "SELECT c.name, COUNT(p.id) AS total
    FROM categories c
    LEFT JOIN products p ON p.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY total DESC, c.name ASC
    LIMIT 6");
    $maxCat = 1;
    foreach ($catBreakdown as $row) {
    $maxCat = max($maxCat, (int) $row['total']);
    }

    // Latest products
    $latestProducts = dashRows($db, "SELECT p.*, c.name AS category_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at DESC, p.id DESC LIMIT 5");

    $statusBadge = ['new' => 'bg-danger', 'contacted' => 'bg-warning', 'completed' => 'bg-success'];
?>

<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li>
                <h5 class="bc-title">Dashboard</h5>
            </li>
        </ol>
    </div>

    <div class="container-fluid">

        <!-- SESSION FLASH MESSAGES -->
        <?php if (! empty($_SESSION['message'])): ?>
            <div class="alert alert-danger solid alert-dismissible fade show">
                <strong>Hey!</strong> <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (! empty($_SESSION['user_data']['interaction'])): ?>
            <div class="alert alert-success solid alert-dismissible fade show">
                <strong>Welcome!</strong> <?php echo $_SESSION['user_data']['fullName']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['user_data']['interaction']); ?>
        <?php endif; ?>

        <div class="row">

            <!-- ACCOUNT ROLE CARD -->
            <div class="col-12">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body d-flex align-items-center justify-content-between p-4">
                        <div>
                            <h6 class="text-muted mb-1">Your Account Role</h6>
                            <h3 class="fw-bold text-dark mb-0">Admin</h3>
                            <p class="small text-muted mb-0">This determines what actions you can perform on the Vivela store.</p>
                        </div>
                        <div class="icon-box <?php echo $roleColor ?? 'bg-primary'; ?> rounded-circle d-flex align-items-center justify-content-center" style="width:70px; height:70px;">
                            <i class="fa-solid <?php echo $roleIcon ?? 'fa-user-shield'; ?> fa-2x text-dark"></i>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ((int) $_SESSION['user_data']['role'] === ROLE_ADMIN): ?>

                <!-- ============ ROW 1: STORE METRICS ============ -->
                <div class="row">

                    <!-- PRODUCTS -->
                    <div class="col-sm-6 col-xl-3 mb-4">
                        <a href="view-products.php" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Total Products</h6>
                                        <h3><?php echo $total_products ?></h3>
                                        <small class="text-muted"><?php echo $active_products ?> active &middot; <?php echo $inactive_products ?> inactive</small>
                                    </div>
                                    <div class="icon-box bg-primary-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fa-solid fa-shirt"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- CATEGORIES -->
                    <div class="col-sm-6 col-xl-3 mb-4">
                        <a href="view-categories.php" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Categories</h6>
                                        <h3><?php echo $total_categories ?></h3>
                                        <small class="text-muted"><?php echo $active_categories ?> active</small>
                                    </div>
                                    <div class="icon-box bg-success-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fa-solid fa-layer-group"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- NEW ORDER REQUESTS -->
                    <div class="col-sm-6 col-xl-3 mb-4">
                        <a href="view-order-requests.php" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>New Order Requests</h6>
                                        <h3 class="<?php echo $new_orders > 0 ? 'text-danger' : '' ?>"><?php echo $new_orders ?></h3>
                                        <small class="text-muted"><?php echo $new_orders > 0 ? 'Waiting for your reply' : 'All caught up' ?></small>
                                    </div>
                                    <div class="icon-box bg-warning-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <!-- ALL ORDER REQUESTS -->
                    <div class="col-sm-6 col-xl-3 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>All Order Requests</h6>
                                    <h3><?php echo $total_orders ?></h3>
                                    <small class="text-muted">Today <?php echo $orders_today ?> &middot; This month <?php echo $orders_month ?></small>
                                </div>
                                <div class="icon-box bg-info-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ============ ROW 2: ORDER PIPELINE + SITE METRICS ============ -->
                <div class="row">

                    <div class="col-sm-6 col-xl-3 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Contacted</h6>
                                    <h3><?php echo $contacted_orders ?></h3>
                                    <small class="text-muted">In conversation</small>
                                </div>
                                <div class="icon-box bg-warning-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                    <i class="fa-solid fa-comments"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-3 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h6>Completed Orders</h6>
                                    <h3><?php echo $completed_orders ?></h3>
                                    <small class="text-muted">Sales closed</small>
                                </div>
                                <div class="icon-box bg-success-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                    <i class="fa-solid fa-circle-check"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6 col-xl-2 mb-4">
                        <a href="contacts-requests.php" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Messages</h6>
                                        <h3><?php echo $total_contacts ?></h3>
                                    </div>
                                    <div class="icon-box bg-primary-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fa-solid fa-envelope"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-xl-2 mb-4">
                        <a href="view-users.php" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Users</h6>
                                        <h3><?php echo $users_count ?></h3>
                                    </div>
                                    <div class="icon-box bg-warning-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                    <div class="col-sm-6 col-xl-2 mb-4">
                        <a href="view-visitors.php" class="text-decoration-none">
                            <div class="card shadow-sm border-0 rounded-4 h-100">
                                <div class="card-body d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Visitors</h6>
                                        <h3><?php echo $visitors_count ?></h3>
                                    </div>
                                    <div class="icon-box bg-info-light rounded-circle d-flex align-items-center justify-content-center" style="width:50px; height:50px;">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>

                </div>

                <!-- ============ ROW 3: RECENT ORDERS + QUICK ACTIONS ============ -->
                <div class="row">

                    <div class="col-xl-8 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Recent Order Requests</h4>
                                <a href="view-order-requests.php" class="text-primary fs-13">View all</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table" style="min-width:560px">
                                        <thead>
                                            <tr>
                                                <th>Ref</th>
                                                <th>Customer</th>
                                                <th>Item / Enquiry</th>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (! empty($recentOrders)) {
                                                foreach ($recentOrders as $ord) {?>
                                                <tr>
                                                    <td>#<?php echo (int) $ord['id'] ?></td>
                                                    <td><?php echo e($ord['full_name']) ?></td>
                                                    <td><?php echo e($ord['item'] ?: '-') ?></td>
                                                    <td><?php echo date("d-M H:i", strtotime($ord['created_at'])) ?></td>
                                                    <td><span class="badge <?php echo $statusBadge[$ord['status']] ?? 'bg-secondary' ?>"><?php echo ucfirst(e($ord['status'])) ?></span></td>
                                                    <td>
                                                        <a href="https://wa.me/<?php echo $orderRequest->waNumber($ord['phone']) ?>" target="_blank" rel="noopener" class="text-success" title="Reply on WhatsApp">
                                                            <i class="fa-brands fa-whatsapp fa-lg"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php }
                                            } else {?>
                                                <tr><td colspan="6" class="text-center text-muted">No order requests yet.</td></tr>
                                            <?php }?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Quick Actions</h4>
                            </div>
                            <div class="card-body d-grid gap-2 align-content-start">
                                <a href="create-product.php" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Add a Product</a>
                                <a href="create-category.php" class="btn btn-outline-primary"><i class="fa-solid fa-plus me-2"></i>Add a Category</a>
                                <a href="view-order-requests.php" class="btn btn-outline-primary"><i class="fa-brands fa-whatsapp me-2"></i>Open Order Requests</a>
                                <a href="../index.php" target="_blank" class="btn btn-outline-secondary"><i class="fa-solid fa-up-right-from-square me-2"></i>View Website</a>

                                <?php if ($total_categories === 0): ?>
                                    <div class="alert alert-warning mt-3 mb-0 p-2 small">No categories yet. Create one before adding products.</div>
                                <?php endif; ?>
                                <?php if ($uncategorised > 0): ?>
                                    <div class="alert alert-warning mt-2 mb-0 p-2 small"><?php echo $uncategorised ?> product(s) have no category. <a href="view-products.php">Fix now</a></div>
                                <?php endif; ?>
                                <?php if ($inactive_products > 0): ?>
                                    <div class="alert alert-info mt-2 mb-0 p-2 small"><?php echo $inactive_products ?> product(s) are hidden from the website (inactive).</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ============ ROW 4: CHART + CATEGORIES + LATEST PRODUCTS ============ -->
                <div class="row">

                    <!-- REQUESTS LAST 7 DAYS -->
                    <div class="col-xl-4 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Requests: Last 7 Days</h4>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-end justify-content-between" style="height:160px;">
                                    <?php foreach ($last7 as $day => $count):
                                            $h = $count > 0 ? max(10, round(($count / $maxDay) * 110)) : 4;
                                    ?>
                                        <div class="text-center flex-fill">
                                            <small class="d-block"><?php echo $count ?></small>
                                            <div class="mx-1 rounded bg-primary" style="height:<?php echo $h ?>px;"></div>
                                            <small class="text-muted d-block mt-1"><?php echo date('D', strtotime($day)) ?></small>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- PRODUCTS BY CATEGORY -->
                    <div class="col-xl-4 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-header">
                                <h4 class="card-title mb-0">Products by Category</h4>
                            </div>
                            <div class="card-body">
                                <?php if (! empty($catBreakdown)) {
                                        foreach ($catBreakdown as $row) {
                                            $pct = round(((int) $row['total'] / $maxCat) * 100);
                                        ?>
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between">
                                            <span><?php echo e($row['name']) ?></span>
                                            <strong><?php echo (int) $row['total'] ?></strong>
                                        </div>
                                        <div class="progress" style="height:8px;">
                                            <div class="progress-bar" style="width:<?php echo $pct ?>%;"></div>
                                        </div>
                                    </div>
                                <?php }
                                } else {?>
                                    <p class="text-muted mb-0">No categories yet.</p>
                                <?php }?>
                            </div>
                        </div>
                    </div>

                    <!-- LATEST PRODUCTS -->
                    <div class="col-xl-4 mb-4">
                        <div class="card shadow-sm border-0 rounded-4 h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="card-title mb-0">Latest Products</h4>
                                <a href="view-products.php" class="text-primary fs-13">View all</a>
                            </div>
                            <div class="card-body">
                                <?php if (! empty($latestProducts)) {
                                    foreach ($latestProducts as $lp) {?>
                                    <div class="d-flex align-items-center mb-3">
                                        <img src="../assets/img/products/<?php echo e($lp['image']) ?>" alt="<?php echo e($lp['name']) ?>"
                                            class="rounded me-3" style="width:48px; height:48px; object-fit:cover;">
                                        <div class="flex-grow-1">
                                            <a href="edit-product.php?id=<?php echo (int) $lp['id'] ?>" class="fw-semibold text-dark"><?php echo e($lp['name']) ?></a>
                                            <div class="small text-muted"><?php echo e($lp['category_name'] ?? 'Uncategorized') ?></div>
                                        </div>
                                        <div class="text-end">
                                            <div class="fw-semibold"><?php echo formatNaira($lp['price']) ?></div>
                                            <span class="badge <?php echo $lp['status'] == 'active' ? 'bg-success' : 'bg-secondary' ?>"><?php echo ucfirst(e($lp['status'])) ?></span>
                                        </div>
                                    </div>
                                <?php }
                                } else {?>
                                    <p class="text-muted mb-0">No products yet.</p>
                                <?php }?>
                            </div>
                        </div>
                    </div>

                </div>

            <?php endif; ?>
        </div>
    </div>
</div>
<!--**********************************
    Content body end
***********************************-->

<?php
    include_once 'components/footer.php';
include_once 'components/scripts.php';
?>
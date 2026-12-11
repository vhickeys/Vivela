<?php

    require 'classes/functions.php';

    adminAuth();

    $title = "View Products";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

    $allProducts = $product->getAdminProducts();
?>

<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li><h5 class="bc-title">View Products</h5></li>
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        </ol>
        <a class="text-primary fs-13" href="create-product.php">+ Add Product</a>
    </div>

    <div class="container-fluid">
        <div class="row">

            <?php include_once 'components/alert_messages.php'?>

            <div class="col-xl-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">All Products</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display table" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Image</th>
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Badge</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                        $id = 1;
                                        if (! empty($allProducts)) {
                                            foreach ($allProducts as $prd) {
                                        ?>
                                        <tr>
                                            <td><?php echo $id ?></td>
                                            <td>
                                                <img src="../assets/img/products/<?php echo e($prd['image']) ?>"
                                                    class="avatar avatar-md" alt="<?php echo e($prd['name']) ?>">
                                            </td>
                                            <td><?php echo e($prd['name']) ?></td>
                                            <td><?php echo e($prd['category_name'] ?? 'Uncategorized') ?></td>
                                            <td><?php echo formatNaira($prd['price']) ?></td>
                                            <td><?php echo ! empty($prd['badge']) ? e($prd['badge']) : '-' ?></td>
                                            <td>
                                                <?php if ($prd['status'] == 'active') {?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php } else {?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php }?>
                                            </td>
                                            <td><?php echo date("d-M-Y", strtotime($prd['created_at'])) ?></td>
                                            <td>
                                                <a href="edit-product.php?id=<?php echo $prd['id'] ?>"
                                                    class="btn btn-primary shadow btn-xs sharp" title="Edit Product">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>

                                                <form action="classes/process.php?action=delete-product" method="POST" class="d-inline"
                                                    onsubmit="return confirm('Delete this product? This cannot be undone.');">
                                                    <input type="hidden" name="product_id" value="<?php echo $prd['id'] ?>">
                                                    <button type="submit" name="delete-product" class="btn btn-danger shadow btn-xs sharp" title="Delete Product">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php
                                        $id++;
                                            }
                                        } else {
                                            echo '<tr><td colspan="9" class="text-center text-muted">No products found.</td></tr>';
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
    include_once 'components/footer.php';
    include_once 'components/scripts.php';
?>

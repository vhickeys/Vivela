<?php

    require 'classes/functions.php';

    adminAuth();

    $title = "View Categories";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

    $allCategories = $category->getAdminCategories();
?>

<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li><h5 class="bc-title">View Categories</h5></li>
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        </ol>
        <a class="text-primary fs-13" href="create-category.php">+ Add Category</a>
    </div>

    <div class="container-fluid">
        <div class="row">

            <?php include_once 'components/alert_messages.php'?>

            <div class="col-xl-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">All Categories</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display table" style="min-width: 845px">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Products</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                        $id = 1;
                                        if (! empty($allCategories)) {
                                            foreach ($allCategories as $cat) {
                                        ?>
                                        <tr>
                                            <td><?php echo $id ?></td>
                                            <td><?php echo e($cat['name']) ?></td>
                                            <td><?php echo (int) $cat['product_count'] ?></td>
                                            <td>
                                                <?php if ($cat['status'] == 'active') {?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php } else {?>
                                                    <span class="badge bg-secondary">Inactive</span>
                                                <?php }?>
                                            </td>
                                            <td><?php echo date("d-M-Y", strtotime($cat['created_at'])) ?></td>
                                            <td>
                                                <a href="edit-category.php?id=<?php echo $cat['id'] ?>"
                                                    class="btn btn-primary shadow btn-xs sharp" title="Edit Category">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                        $id++;
                                            }
                                        } else {
                                            echo '<tr><td colspan="6" class="text-center text-muted">No categories found.</td></tr>';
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

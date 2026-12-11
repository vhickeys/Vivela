<?php

    require 'classes/functions.php';

    adminAuth();

    $title = "Create Product";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

    $categories = $category->getActiveCategories();

?>

<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li><h5 class="bc-title">Create Product</h5></li>
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        </ol>
        <a class="text-primary fs-13" href="view-products.php">View Products</a>
    </div>

    <div class="container-fluid">
        <div class="row">

            <?php include_once 'components/alert_messages.php'?>

            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Create New Product</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="classes/process.php?action=create-product" method="POST" enctype="multipart/form-data">

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Product Name:</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="name" class="form-control" placeholder="e.g. The Noir Column" required>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Category:</label>
                                    <div class="col-sm-9">
                                        <select name="category_id" class="form-control" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach ($categories as $cat) {?>
                                                <option value="<?php echo $cat['id'] ?>"><?php echo e($cat['name']) ?></option>
                                            <?php }?>
                                        </select>
                                        <?php if (empty($categories)) {?>
                                            <small class="text-danger">Create at least one <a href="create-category.php">category</a> first.</small>
                                        <?php }?>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Short Description:</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="description" maxlength="255" class="form-control" placeholder="One line shown on the product card">
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Price (₦):</label>
                                    <div class="col-sm-9">
                                        <input type="number" name="price" class="form-control" min="0" step="0.01" placeholder="e.g. 185000" required>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Badge:</label>
                                    <div class="col-sm-9">
                                        <select name="badge" class="form-control">
                                            <option value="">None</option>
                                            <option value="New">New</option>
                                            <option value="Bestseller">Bestseller</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Product Image:</label>
                                    <div class="col-sm-9">
                                        <p class="text-danger"><small>Max size: 2MB (JPG, PNG, WEBP)</small></p>
                                        <input class="form-control" name="image" type="file" accept=".jpg, .jpeg, .png, .webp" required>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Status:</label>
                                    <div class="col-sm-9">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" value="active" checked>
                                            <label class="form-check-label">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" name="status" value="inactive">
                                            <label class="form-check-label">Inactive</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="my-3 row">
                                    <div class="col-sm-12 text-end">
                                        <button type="submit" name="submit-product" class="btn btn-primary">Create Product</button>
                                    </div>
                                </div>

                            </form>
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

<?php
    require 'classes/functions.php';

    $product_id = $_GET["id"] ?? null;

    adminCheckById($product_id, "view-products");

    $productData = $product->getProductById($product_id);

    if (! $productData) {
        $_SESSION['errorMessage'] = "Product not found.";
        header("location: view-products.php");
        exit;
    }

    $title = "Edit Product";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

    $categories = $category->getActiveCategories();
?>

<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li><h5 class="bc-title">Edit Product</h5></li>
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        </ol>
        <a class="text-primary fs-13" href="view-products.php">View Products</a>
    </div>

    <div class="container-fluid">
        <div class="row">

            <?php include_once 'components/alert_messages.php'?>

            <form action="classes/process.php?action=update-product" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?php echo (int) $product_id ?>">

                <div class="row">
                    <div class="col-xl-8 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Edit This Product</h4>
                            </div>

                            <div class="card-body">
                                <div class="basic-form">

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Product Name:</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="name" class="form-control" value="<?php echo e($productData['name']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Category:</label>
                                        <div class="col-sm-9">
                                            <select name="category_id" class="form-control" required>
                                                <option value="">-- Select Category --</option>
                                                <?php foreach ($categories as $cat) {?>
                                                    <option value="<?php echo $cat['id'] ?>"
                                                        <?php echo $cat['id'] == $productData['category_id'] ? 'selected' : '' ?>>
                                                        <?php echo e($cat['name']) ?>
                                                    </option>
                                                <?php }?>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Short Description:</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="description" maxlength="255" class="form-control" value="<?php echo e($productData['description']) ?>">
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Price (₦):</label>
                                        <div class="col-sm-9">
                                            <input type="number" name="price" class="form-control" min="0" step="0.01" value="<?php echo e($productData['price']) ?>" required>
                                        </div>
                                    </div>

                                    <div class="mb-3 row">
                                        <label class="col-sm-3 col-form-label">Badge:</label>
                                        <div class="col-sm-9">
                                            <select name="badge" class="form-control">
                                                <option value="">None</option>
                                                <option value="New" <?php echo $productData['badge'] == 'New' ? 'selected' : '' ?>>New</option>
                                                <option value="Bestseller" <?php echo $productData['badge'] == 'Bestseller' ? 'selected' : '' ?>>Bestseller</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Other Settings</h4>
                            </div>

                            <div class="card-body">

                                <div class="mb-3">
                                    <label class="form-label">Product Image</label>
                                    <p class="text-danger"><small>Max size: 2MB. Leave empty to keep current image.</small></p>
                                    <input class="form-control" name="image" type="file" accept=".jpg, .jpeg, .png, .webp">

                                    <?php if (! empty($productData['image'])) {?>
                                        <div class="mt-3">
                                            <img src="../assets/img/products/<?php echo e($productData['image']) ?>"
                                                alt="<?php echo e($productData['name']) ?>" class="img-fluid rounded" style="max-height:150px;">
                                        </div>
                                    <?php }?>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="active"
                                            <?php echo $productData['status'] == 'active' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Active</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="inactive"
                                            <?php echo $productData['status'] == 'inactive' ? 'checked' : '' ?>>
                                        <label class="form-check-label">Inactive</label>
                                    </div>
                                </div>

                                <div class="mt-4 text-end">
                                    <button type="submit" name="edit-product" class="btn btn-primary">Update Product</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<?php
    include_once 'components/footer.php';
    include_once 'components/scripts.php';
?>

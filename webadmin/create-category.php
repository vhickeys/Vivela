<?php

    require 'classes/functions.php';

    adminAuth();

    $title = "Create Category";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

?>

<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li><h5 class="bc-title">Create Category</h5></li>
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        </ol>
        <a class="text-primary fs-13" href="view-categories.php">View Categories</a>
    </div>

    <div class="container-fluid">
        <div class="row">

            <?php include_once 'components/alert_messages.php'?>

            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Create New Category</h4>
                    </div>

                    <div class="card-body">
                        <div class="basic-form">
                            <form action="classes/process.php?action=create-category" method="POST">

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Category Name:</label>
                                    <div class="col-sm-9">
                                        <input type="text" name="name" class="form-control" placeholder="e.g. Evening Gowns" required>
                                    </div>
                                </div>

                                <div class="mb-3 row">
                                    <label class="col-sm-3 col-form-label">Description:</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="description" rows="4" placeholder="Optional short description"></textarea>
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
                                        <button type="submit" name="submit-category" class="btn btn-primary">Create Category</button>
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

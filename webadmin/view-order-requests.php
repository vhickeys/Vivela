<?php

    require 'classes/functions.php';

    adminAuth();

    $title = "Order Requests";
    include_once 'components/head.php';
    include_once 'components/nav-header.php';
    include_once 'components/header.php';
    include_once 'components/sidebar.php';

    $allRequests = $orderRequest->getAll();
?>

<div class="content-body">
    <div class="page-titles">
        <ol class="breadcrumb">
            <li><h5 class="bc-title">Order Requests</h5></li>
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        </ol>
    </div>

    <div class="container-fluid">
        <div class="row">

            <?php include_once 'components/alert_messages.php'?>

            <div class="col-xl-12 col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">All Order Requests</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="display table" style="min-width: 900px">
                                <thead>
                                    <tr>
                                        <th>Ref</th>
                                        <th>Date</th>
                                        <th>Customer</th>
                                        <th>Phone</th>
                                        <th>Item / Enquiry</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php if (! empty($allRequests)) {
                                            foreach ($allRequests as $req) {
                                                $badge = ['new' => 'bg-danger', 'contacted' => 'bg-warning', 'completed' => 'bg-success'][$req['status']] ?? 'bg-secondary';
                                            ?>
                                    <tr>
                                        <td>#<?php echo (int) $req['id'] ?></td>
                                        <td><?php echo date("d-M-Y H:i", strtotime($req['created_at'])) ?></td>
                                        <td><?php echo e($req['full_name']) ?></td>
                                        <td>
                                            <?php echo e($req['phone']) ?><br>
                                            <a href="https://wa.me/<?php echo $orderRequest->waNumber($req['phone']) ?>" target="_blank" rel="noopener" class="text-success fs-13">
                                                <i class="fa-brands fa-whatsapp"></i> Reply
                                            </a>
                                        </td>
                                        <td><?php echo e($req['item']) ?></td>
                                        <td style="max-width:260px; white-space:normal;"><?php echo nl2br(e($req['message'])) ?></td>
                                        <td>
                                            <form action="classes/process.php?action=update-order-status" method="POST">
                                                <input type="hidden" name="request_id" value="<?php echo (int) $req['id'] ?>">
                                                <input type="hidden" name="update-order-status" value="1">
                                                <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
                                                    <option value="new" <?php echo $req['status'] == 'new' ? 'selected' : '' ?>>New</option>
                                                    <option value="contacted" <?php echo $req['status'] == 'contacted' ? 'selected' : '' ?>>Contacted</option>
                                                    <option value="completed" <?php echo $req['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form action="classes/process.php?action=delete-order-request" method="POST" class="d-inline"
                                                onsubmit="return confirm('Delete this request?');">
                                                <input type="hidden" name="request_id" value="<?php echo (int) $req['id'] ?>">
                                                <button type="submit" name="delete-order-request" class="btn btn-danger shadow btn-xs sharp" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php }
                                        } else {
                                            echo '<tr><td colspan="8" class="text-center text-muted">No order requests yet.</td></tr>';
                                    }?>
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
<?php
require 'functions.php';

if (isset($_GET['action'])) {
    switch ($_GET['action']) {

        // Create Normal User
        case 'create-user':
            $full_name     = $_POST['full_name'];
            $email         = $_POST['email'];
            $password      = password_hash($_POST['password'], PASSWORD_BCRYPT);
            $phone         = $_POST['phone'] ?? null;
            $address       = $_POST['address'] ?? null;
            $role          = $_POST['role'] ?? '0';
            $profile_photo = $_FILES['profile_photo'] ?? null;

            $user->createUser($full_name, $email, $password, $phone, $address, $role, $profile_photo);
            break;

        case 'registerUser':
            if (isset($_POST)) {
                $adminFname    = $_POST['adminFname'];
                $adminEmail    = $_POST['adminEmail'];
                $adminPassword = $_POST['adminPassword'];
                $role          = $_POST['role'];

                $user->registerUser($adminFname, $adminEmail, $adminPassword, $role);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'loginUser':
            if (isset($_POST)) {
                $adminEmail    = $_POST['adminEmail'];
                $adminPassword = $_POST['adminPassword'];

                $user->loginUser($adminEmail, $adminPassword);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'changePassword':
            if (isset($_POST)) {
                $userId       = $_POST['userId'];
                $new_password = $_POST['new_password'];

                $user->changePassword($userId, $new_password);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'contactSubmit':
            if (isset($_POST)) {
                $firstname = $_POST['firstname'];
                $lastname  = $_POST['lastname'];
                $email     = $_POST['email'];
                $phone     = $_POST['phone'];
                $subject   = $_POST['subject'];
                $message   = $_POST['message'];

                $contact->contactSubmit($firstname, $lastname, $email, $phone, $subject, $message);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'loginAdmin':
            if (isset($_POST['adminLoginSubmit'])) {
                $adminEmail    = $_POST['adminEmail'];
                $adminPassword = $_POST['adminPassword'];

                $user->loginAdmin($adminEmail, $adminPassword);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'logout':
            if (isset($_POST)) {

                $user->logoutUser();
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        // Category

        case 'create-category':
            adminProcessGuard();
            if (isset($_POST['submit-category'])) {
                $category->createCategory($_POST['name'] ?? '', $_POST['description'] ?? '', $_POST['status'] ?? 'active');
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'update-category':
            adminProcessGuard();
            if (isset($_POST['edit-category'])) {
                $category->updateCategory($_POST['category_id'], $_POST['name'] ?? '', $_POST['description'] ?? '', $_POST['status'] ?? 'active');
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'delete-category':
            adminProcessGuard();
            if (isset($_POST['delete-category'])) {
                $category->deleteCategory($_POST['category_id']);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        // PRODUCTS

        case 'create-product':
            adminProcessGuard();
            if (isset($_POST['submit-product'])) {
                $product->createProduct(
                    $_POST['category_id'] ?? '',
                    $_POST['name'] ?? '',
                    $_POST['description'] ?? '',
                    $_POST['price'] ?? '',
                    $_POST['badge'] ?? '',
                    $_FILES['image'],
                    $_POST['status'] ?? 'active'
                );
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'update-product':
            adminProcessGuard();
            if (isset($_POST['edit-product'])) {
                $product->updateProduct(
                    $_POST['product_id'],
                    $_POST['category_id'] ?? '',
                    $_POST['name'] ?? '',
                    $_POST['description'] ?? '',
                    $_POST['price'] ?? '',
                    $_POST['badge'] ?? '',
                    $_FILES['image'],
                    $_POST['status'] ?? 'active'
                );
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'delete-product':
            adminProcessGuard();
            if (isset($_POST['delete-product'])) {
                $product->deleteProduct($_POST['product_id']);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        // ORDER REQUESTS
        case 'submit-order-request':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $orderRequest->submit(
                    $_POST['full_name'] ?? '',
                    $_POST['phone'] ?? '',
                    $_POST['item'] ?? '',
                    $_POST['message'] ?? '',
                    $_POST['website'] ?? ''
                );
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;
 
        case 'update-order-status':
            adminProcessGuard();
            if (isset($_POST['update-order-status'])) {
                $orderRequest->updateStatus($_POST['request_id'], $_POST['status'] ?? '');
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;
 
        case 'delete-order-request':
            adminProcessGuard();
            if (isset($_POST['delete-order-request'])) {
                $orderRequest->deleteRequest($_POST['request_id']);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'settings':
            if (isset($_POST['submit-settings'])) {

                $discount_offer = $_POST['discount_offer'];
                $about          = $_POST['about'];

                $phone          = $_POST['phone'];
                $email          = $_POST['email'];
                $office_address = $_POST['office_address'];

                $error_message  = $_POST['error_message'];
                $payment_notice = $_POST['payment_notice'];

                $facebook       = $_POST['facebook'];
                $instagram      = $_POST['instagram'];
                $twitter        = $_POST['twitter'];
                $linkedIn       = $_POST['linkedIn'];
                $youtube        = $_POST['youtube'];
                $whatsapp       = $_POST['whatsapp'];
                $whatsapp_group = $_POST['whatsapp_group'];

                $logo      = $_FILES['logo'];
                $old_image = $_POST['old_image'];
                $status    = $_POST['status'] == true ? '1' : '0';

                $settings->modifySettings($discount_offer, $about, $phone, $email, $office_address, $error_message, $payment_notice, $facebook, $instagram, $twitter, $linkedIn, $youtube, $whatsapp, $whatsapp_group, $logo, $old_image, $status, "1");
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'delete-user':
            if (isset($_POST['delete-user'])) {
                $user_Id = $_POST['userDeleteModalId'];
                $record->deleteRecord("users", $user_Id, "User", "view-users.php");
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'changeUserRole':
            if (isset($_POST['changeUserRoleBtn'])) {
                $user_Id   = $_POST['userId'];
                $user_role = $_POST['user_role'];
                $user->updateUserRole($user_role, $user_Id);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        case 'setUserAccess':
            if (isset($_POST['userAccessBtn'])) {
                $userAccess = $_POST['userAccess'];
                $user_Id    = $_POST['user_id'];

                $userAccess == 1 ? $userAccess = 0 : $userAccess = 1;
                $user->userAccess($userAccess, $user_Id);
            } else {
                echo "<script>window.location.href='../../index.php'</script>";
            }
            break;

        default:
            # code...
            break;
    }
} else {
    echo "<script>window.location.href='../../index.php'</script>";
}

<?php
// Save as: admin/classes/Product.php (same folder as Project.php)

class Product
{
    private $db;

    public function __construct(Database $database)
    {
        $this->db = $database->getConnection();
    }

    private function go($type, $message, $url)
    {
        $_SESSION[$type] = $message;
        header("location: $url");
        exit(0);
    }

    private function uniqueSlug($slug, $ignoreId = 0)
    {
        if ($slug === '') {
            $slug = 'product';
        }
        $original = $slug;
        $count    = 1;

        while (true) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, (int) $ignoreId]);

            if ($stmt->fetchColumn() == 0) {
                return $slug;
            }
            $slug = $original . '-' . $count;
            $count++;
        }
    }

    // Validates + saves an uploaded image. Returns filename, or null if no file was chosen.
    private function uploadImage($file, $errorUrl)
    {
        if (empty($file['name'])) {
            return null;
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->go('errorMessage', "Image upload failed. Try again.", $errorUrl);
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $this->go('errorMessage', "Invalid file format! Use JPG, PNG or WEBP.", $errorUrl);
        }

        if ($file['size'] > 2097152) { // 2MB
            $this->go('errorMessage', "File too large! Max 2MB.", $errorUrl);
        }

        if (@getimagesize($file['tmp_name']) === false) {
            $this->go('errorMessage', "That file is not a valid image.", $errorUrl);
        }

        $dir = "../../assets/img/products/";
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = uniqid('prd_') . '.' . $ext;
        if (! move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            $this->go('errorMessage', "Could not save the image. Check folder permissions.", $errorUrl);
        }

        return $filename;
    }

    private function cleanBadge($badge)
    {
        return in_array($badge, ['New', 'Bestseller'], true) ? $badge : null;
    }

    public function createProduct($category_id, $name, $description, $price, $badge, $image, $status)
    {
        $back   = "../create-product.php";
        $name   = trim($name);
        $status = $status === 'inactive' ? 'inactive' : 'active';

        if ($name === '') {
            $this->go('errorMessage', "Product name is required.", $back);
        }
        if (! is_numeric($category_id) || (int) $category_id < 1) {
            $this->go('errorMessage', "Please select a category.", $back);
        }
        if (! is_numeric($price) || $price < 0) {
            $this->go('errorMessage', "Enter a valid price.", $back);
        }

        $filename = $this->uploadImage($image, $back);
        if ($filename === null) {
            $this->go('errorMessage', "Please upload an image.", $back);
        }

        $slug = $this->uniqueSlug(generateSlug($name));

        $sql  = "INSERT INTO products (category_id, name, slug, description, price, image, badge, status)
                 VALUES (?,?,?,?,?,?,?,?)";
        $stmt = $this->db->prepare($sql);
        $ok   = $stmt->execute([(int) $category_id, $name, $slug, trim($description), $price, $filename, $this->cleanBadge($badge), $status]);

        if ($ok) {
            $this->go('successMessage', "Product created successfully!", "../view-products.php");
        }
        $this->go('errorMessage', "Something went wrong!", $back);
    }

    public function updateProduct($id, $category_id, $name, $description, $price, $badge, $image, $status)
    {
        $back   = "../edit-product.php?id=$id";
        $name   = trim($name);
        $status = $status === 'inactive' ? 'inactive' : 'active';

        $existing = $this->getProductById($id);
        if (! $existing) {
            $this->go('errorMessage', "Product not found.", "../view-products.php");
        }
        if ($name === '') {
            $this->go('errorMessage', "Product name is required.", $back);
        }
        if (! is_numeric($category_id) || (int) $category_id < 1) {
            $this->go('errorMessage', "Please select a category.", $back);
        }
        if (! is_numeric($price) || $price < 0) {
            $this->go('errorMessage', "Enter a valid price.", $back);
        }

        $slug     = $this->uniqueSlug(generateSlug($name), $id);
        $filename = $this->uploadImage($image, $back); // null = keep old image

        if ($filename !== null) {
            if (! empty($existing['image'])) {
                $old = "../../assets/img/products/" . basename($existing['image']);
                if (file_exists($old)) {
                    unlink($old);
                }
            }
        } else {
            $filename = $existing['image'];
        }

        $sql  = "UPDATE products
                 SET category_id=?, name=?, slug=?, description=?, price=?, image=?, badge=?, status=?
                 WHERE id=?";
        $stmt = $this->db->prepare($sql);
        $ok   = $stmt->execute([(int) $category_id, $name, $slug, trim($description), $price, $filename, $this->cleanBadge($badge), $status, $id]);

        if ($ok) {
            $this->go('successMessage', "Product updated successfully!", "../view-products.php");
        }
        $this->go('errorMessage', "Something went wrong!", $back);
    }

    public function deleteProduct($id)
    {
        $existing = $this->getProductById($id);

        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        if ($stmt->execute([$id])) {
            if ($existing && ! empty($existing['image'])) {
                $path = "../../assets/img/products/" . basename($existing['image']);
                if (file_exists($path)) {
                    unlink($path);
                }
            }
            $this->go('successMessage', "Product deleted.", "../view-products.php");
        }
        $this->go('errorMessage', "Failed to delete product.", "../view-products.php");
    }

    // ADMIN: all products with category name
    public function getAdminProducts()
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                ORDER BY p.created_at DESC, p.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById($id)
    {
        $sql = "SELECT p.*, c.name AS category_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // PUBLIC: active products (optionally one category, optionally limited)
    public function getProducts($category_id = null, $limit = null)
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'active' AND (c.id IS NULL OR c.status = 'active')";
        $params = [];

        if (! empty($category_id)) {
            $sql .= " AND p.category_id = ?";
            $params[] = (int) $category_id;
        }

        $sql .= " ORDER BY p.created_at DESC, p.id DESC";

        if (! empty($limit)) {
            $sql .= " LIMIT " . (int) $limit;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getLatestProducts($limit = 4)
    {
        return $this->getProducts(null, $limit);
    }
}

<?php
// Save as: admin/classes/Category.php (same folder as Project.php)

class Category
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

    // Unique slug; $ignoreId lets a category keep its own slug when edited
    private function uniqueSlug($slug, $ignoreId = 0)
    {
        if ($slug === '') {
            $slug = 'category';
        }
        $original = $slug;
        $count    = 1;

        while (true) {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM categories WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, (int) $ignoreId]);

            if ($stmt->fetchColumn() == 0) {
                return $slug;
            }
            $slug = $original . '-' . $count;
            $count++;
        }
    }

    public function createCategory($name, $description, $status)
    {
        $name   = trim($name);
        $status = $status === 'inactive' ? 'inactive' : 'active';

        if ($name === '') {
            $this->go('errorMessage', "Category name is required.", "../create-category.php");
        }

        $slug = $this->uniqueSlug(generateSlug($name));

        $stmt   = $this->db->prepare("INSERT INTO categories (name, slug, description, status) VALUES (?,?,?,?)");
        $insert = $stmt->execute([$name, $slug, trim($description), $status]);

        if ($insert) {
            $this->go('successMessage', "Category created successfully!", "../view-categories.php");
        }
        $this->go('errorMessage', "Something went wrong!", "../create-category.php");
    }

    public function updateCategory($id, $name, $description, $status)
    {
        $name   = trim($name);
        $status = $status === 'inactive' ? 'inactive' : 'active';

        if ($name === '') {
            $this->go('errorMessage', "Category name is required.", "../edit-category.php?id=$id");
        }

        $slug = $this->uniqueSlug(generateSlug($name), $id);

        $stmt   = $this->db->prepare("UPDATE categories SET name=?, slug=?, description=?, status=? WHERE id=?");
        $update = $stmt->execute([$name, $slug, trim($description), $status, $id]);

        if ($update) {
            $this->go('successMessage', "Category updated successfully!", "../view-categories.php");
        }
        $this->go('errorMessage', "Something went wrong!", "../edit-category.php?id=$id");
    }

    public function deleteCategory($id)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
        $stmt->execute([$id]);

        if ($stmt->fetchColumn() > 0) {
            $this->go('errorMessage', "This category still has products. Move or delete them first.", "../view-categories.php");
        }

        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        if ($stmt->execute([$id])) {
            $this->go('successMessage', "Category deleted.", "../view-categories.php");
        }
        $this->go('errorMessage', "Failed to delete category.", "../view-categories.php");
    }

    // Admin table: all categories + number of products
    public function getAdminCategories()
    {
        $sql = "SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id = c.id) AS product_count
                FROM categories c
                ORDER BY c.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Public site + product dropdowns. $onlyWithProducts = true hides empty categories (used for filter buttons)
    public function getActiveCategories($onlyWithProducts = false)
    {
        $sql = "SELECT c.* FROM categories c WHERE c.status = 'active'";
        if ($onlyWithProducts) {
            $sql .= " AND EXISTS (SELECT 1 FROM products p WHERE p.category_id = c.id AND p.status = 'active')";
        }
        $sql .= " ORDER BY c.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategoryById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}

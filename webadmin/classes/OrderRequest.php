<?php
// Save as: admin/classes/OrderRequest.php (same folder as Contact.php)

class OrderRequest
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

    // PUBLIC: save the request, then send the customer to WhatsApp with the message ready
    public function submit($full_name, $phone, $item, $message, $honeypot = '')
    {
        $back = "../../contact.php";

        // Bots fill hidden fields. Pretend all is fine and do nothing.
        if (trim($honeypot) !== '') {
            header("location: $back");
            exit(0);
        }

        $full_name = mb_substr(trim($full_name), 0, 120);
        $phone     = mb_substr(trim($phone), 0, 30);
        $item      = mb_substr(trim($item), 0, 255);
        $message   = mb_substr(trim($message), 0, 2000);

        if ($full_name === '' || $phone === '') {
            $this->go('errorMessage', "Please enter your name and phone number.", $back);
        }
        if (strlen(preg_replace('/\D/', '', $phone)) < 7) {
            $this->go('errorMessage', "Please enter a valid phone number.", $back);
        }

        // Simple throttle: one request per 15 seconds per visitor
        if (isset($_SESSION['last_order_request']) && (time() - $_SESSION['last_order_request']) < 15) {
            $this->go('errorMessage', "Please wait a few seconds before sending another request.", $back);
        }
        $_SESSION['last_order_request'] = time();

        // Save to the database
        $ref = null;
        try {
            $stmt = $this->db->prepare("INSERT INTO order_requests (full_name, phone, item, message) VALUES (?,?,?,?)");
            if ($stmt->execute([$full_name, $phone, $item, $message])) {
                $ref = $this->db->lastInsertId();
            }
        } catch (PDOException $e) {
            $ref = null; // still send to WhatsApp so the sale is not lost
        }

        // Build the WhatsApp message
        $lines   = [];
        $lines[] = "Hello Vivela, I'd like to place a request.";
        $lines[] = "";
        $lines[] = "Name: " . $full_name;
        $lines[] = "Phone: " . $phone;
        if ($item !== '') {
            $lines[] = "Item/Enquiry: " . $item;
        }
        if ($message !== '') {
            $lines[] = "Message: " . $message;
        }
        if ($ref) {
            $lines[] = "";
            $lines[] = "Ref: #" . $ref;
        }

        $url = 'https://wa.me/' . STORE_WHATSAPP . '?text=' . rawurlencode(implode("\n", $lines));

        header("location: $url");
        exit(0);
    }

    // ADMIN
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM order_requests ORDER BY created_at DESC, id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countNew()
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM order_requests WHERE status = 'new'");
        $stmt->execute();
        return (int) $stmt->fetchColumn();
    }

    public function updateStatus($id, $status)
    {
        if (! in_array($status, ['new', 'contacted', 'completed'], true)) {
            $this->go('errorMessage', "Invalid status.", "../view-order-requests.php");
        }

        $stmt = $this->db->prepare("UPDATE order_requests SET status = ? WHERE id = ?");
        if ($stmt->execute([$status, $id])) {
            $this->go('successMessage', "Request marked as $status.", "../view-order-requests.php");
        }
        $this->go('errorMessage', "Could not update status.", "../view-order-requests.php");
    }

    public function deleteRequest($id)
    {
        $stmt = $this->db->prepare("DELETE FROM order_requests WHERE id = ?");
        if ($stmt->execute([$id])) {
            $this->go('successMessage', "Request deleted.", "../view-order-requests.php");
        }
        $this->go('errorMessage', "Could not delete request.", "../view-order-requests.php");
    }

    // Turns 0803... or +234803... into 234803... for a wa.me link
    public function waNumber($phone)
    {
        $d = preg_replace('/\D/', '', $phone);

        if (strpos($d, '234') === 0) {
            return $d;
        }
        if (strpos($d, '0') === 0) {
            return '234' . substr($d, 1);
        }
        if (strlen($d) === 10) {
            return '234' . $d;
        }
        return $d;
    }
}
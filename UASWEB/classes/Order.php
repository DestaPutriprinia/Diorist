<?php
// classes/Order.php
require_once __DIR__ . '/Observer.php';

class Order {
    private $conn;
    private $table_name = "orders";
    
    public function __construct($db) {
        $this->conn = $db;
    }

    private function generateOrderNumber() {
        // Menggunakan timestamp (YmdHis) + random string (uniqid) agar selalu unik
        return 'ORD-' . date('YmdHis') . '-' . strtoupper(uniqid());
    }
    
    public function create($userId, $items, $total, $shippingAddress, $paymentMethod) {
        $orderNumber = $this->generateOrderNumber();
        
        try {
            $this->conn->beginTransaction();
            
            // Insert order
            $query = "INSERT INTO " . $this->table_name . "
                      (user_id, order_number, total_amount, status, payment_method, shipping_address)
                      VALUES (?, ?, ?, 'pending', ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$userId, $orderNumber, $total, $paymentMethod, $shippingAddress]);
            $orderId = $this->conn->lastInsertId();
            
            // Insert order items
            $query = "INSERT INTO order_items (order_id, product_id, quantity, price)
                      VALUES (?, ?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            foreach ($items as $item) {
                $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
            }
            
            $this->conn->commit();
            
            // Trigger Observer Pattern untuk notifikasi
            $orderSubject = new OrderSubject();
            $orderSubject->attach(new EmailNotifier());
            $orderSubject->attach(new SMSNotifier());
            $orderSubject->notify($orderId, 'created');
            
            return ['order_id' => $orderId, 'order_number' => $orderNumber];
            
        } catch (Exception $e) {
            $this->conn->rollBack();
            throw $e;
        }
    }
    
    public function getOrdersByUser($userId) {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE user_id = ? 
                  ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function getOrderById($orderId) {
        // FIX: kolom di tabel users bernama 'nama' (bukan 'name'), disamakan dengan login.php
        $query = "SELECT o.*, u.nama as user_name, u.email as user_email 
                  FROM " . $this->table_name . " o
                  JOIN users u ON o.user_id = u.id
                  WHERE o.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$orderId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function getOrderItems($orderId) {
        $query = "SELECT oi.*, p.name as product_name, p.image 
                  FROM order_items oi
                  JOIN products p ON oi.product_id = p.id
                  WHERE oi.order_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function updateStatus($orderId, $status) {
        $query = "UPDATE " . $this->table_name . " SET status = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $result = $stmt->execute([$status, $orderId]);
        
        if ($result) {
            // Trigger Observer
            $orderSubject = new OrderSubject();
            $orderSubject->attach(new EmailNotifier());
            $orderSubject->attach(new SMSNotifier());
            $orderSubject->notify($orderId, $status);
        }
        
        return $result;
    }
    
    public function getAllOrders() {
        // FIX: kolom di tabel users bernama 'nama' (bukan 'name')
        $query = "SELECT o.*, u.nama as user_name 
                  FROM " . $this->table_name . " o
                  JOIN users u ON o.user_id = u.id
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ BARU: searching untuk admin/orders.php (poin "Searching di CRUD")
    // Mencari berdasarkan nomor order ATAU nama customer
    public function searchOrders($keyword) {
        $query = "SELECT o.*, u.nama as user_name 
                  FROM " . $this->table_name . " o
                  JOIN users u ON o.user_id = u.id
                  WHERE o.order_number LIKE :keyword OR u.nama LIKE :keyword
                  ORDER BY o.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $like = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $like);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
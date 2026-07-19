<?php
// classes/Observer.php

interface Observer {
    public function update($orderId, $status);
}

interface Subject {
    public function attach(Observer $observer);
    public function detach(Observer $observer);
    public function notify($orderId, $status);
}

class OrderSubject implements Subject {
    private $observers = [];

    public function attach(Observer $observer) {
        $this->observers[] = $observer;
    }

    public function detach(Observer $observer) {
        $key = array_search($observer, $this->observers, true);
        if ($key !== false) {
            unset($this->observers[$key]);
        }
    }

    public function notify($orderId, $status) {
        foreach ($this->observers as $observer) {
            $observer->update($orderId, $status);
        }
    }
}

class EmailNotifier implements Observer {
    public function update($orderId, $status) {
        // Simulasi kirim email
        error_log("📧 Email sent: Order #$orderId status changed to $status");
        
        // Di implementasi nyata, simpan ke database notifications
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO notifications (user_id, order_id, type, message) 
                              VALUES (?, ?, 'email', ?)");
        $message = "Your order #$orderId has been updated to: $status";
        $stmt->execute([1, $orderId, $message]); // user_id = 1 (admin)
    }
}

class SMSNotifier implements Observer {
    public function update($orderId, $status) {
        // Simulasi kirim SMS
        error_log("📱 SMS sent: Order #$orderId status changed to $status");
        
        $db = Database::getInstance()->getConnection();
        $stmt = $db->prepare("INSERT INTO notifications (user_id, order_id, type, message) 
                              VALUES (?, ?, 'sms', ?)");
        $message = "SMS: Order #$orderId updated to: $status";
        $stmt->execute([1, $orderId, $message]);
    }
}
?>
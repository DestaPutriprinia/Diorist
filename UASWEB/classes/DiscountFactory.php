<?php
// classes/DiscountFactory.php

interface DiscountStrategy {
    public function applyDiscount($price);
}

class GoldDiscount implements DiscountStrategy {
    public function applyDiscount($price) {
        return $price * 0.8; // 20% discount
    }
}

class SilverDiscount implements DiscountStrategy {
    public function applyDiscount($price) {
        return $price * 0.9; // 10% discount
    }
}

class RegularDiscount implements DiscountStrategy {
    public function applyDiscount($price) {
        return $price * 0.95; // 5% discount
    }
}

class GuestDiscount implements DiscountStrategy {
    public function applyDiscount($price) {
        return $price; // No discount
    }
}

class DiscountFactory {
    public static function getDiscountStrategy($memberLevel) {
        switch ($memberLevel) {
            case 'Gold':
                return new GoldDiscount();
            case 'Silver':
                return new SilverDiscount();
            case 'Regular':
                return new RegularDiscount();
            default:
                return new GuestDiscount();
        }
    }
}
?>
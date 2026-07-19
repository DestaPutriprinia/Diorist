<?php
// classes/Product.php

class Product {
    private $conn;
    private $table_name = "products";
    public $id;
    public $name;
    public $description;
    public $price;
    public $category;
    public $image;
    public $rating;
    public $stock;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // ✅ BARU: helper untuk mengubah pilihan dropdown sort menjadi klausa ORDER BY yang aman.
    // Whitelist manual dipakai (bukan langsung menyisipkan $_GET ke SQL) supaya tidak SQL Injection.
    private function buildOrderClause($sort) {
        switch ($sort) {
            case 'price_asc':
                return 'price ASC';
            case 'price_desc':
                return 'price DESC';
            case 'name_asc':
                return 'name ASC';
            default:
                return 'id DESC';
        }
    }

    public function read($sort = 'default') {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY " . $this->buildOrderClause($sort);
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    
    // ✅ METHOD UNTUK FILTER KATEGORI
    public function readByCategory($category, $sort = 'default') {
        if ($category == 'all' || empty($category)) {
            return $this->read($sort);
        }
        $query = "SELECT * FROM " . $this->table_name . " WHERE category = :category ORDER BY " . $this->buildOrderClause($sort);
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        return $stmt;
    }
    
    public function readById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    public function search($keyword, $sort = 'default') {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE name LIKE :keyword 
                  OR description LIKE :keyword 
                  OR category LIKE :keyword
                  ORDER BY " . $this->buildOrderClause($sort);
        $stmt = $this->conn->prepare($query);
        $like = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $like);
        $stmt->execute();
        return $stmt;
    }
    
    // ✅ METHOD SEARCH + CATEGORY
    public function searchByCategory($keyword, $category, $sort = 'default') {
        $query = "SELECT * FROM " . $this->table_name . " 
                  WHERE (name LIKE :keyword OR description LIKE :keyword)
                  AND category = :category
                  ORDER BY " . $this->buildOrderClause($sort);
        $stmt = $this->conn->prepare($query);
        $like = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $like);
        $stmt->bindParam(':category', $category);
        $stmt->execute();
        return $stmt;
    }
    
    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . "
                  (name, description, price, category, image, rating, stock)
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category'],
            $data['image'],
            $data['rating'] ?? 4.5,
            $data['stock'] ?? 10
        ]);
    }
    
    public function update($data) {
        $query = "UPDATE " . $this->table_name . "
                  SET name = ?, description = ?, price = ?, category = ?, 
                      image = ?, rating = ?, stock = ?
                  WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            $data['name'],
            $data['description'],
            $data['price'],
            $data['category'],
            $data['image'],
            $data['rating'] ?? 4.5,
            $data['stock'] ?? 10,
            $data['id']
        ]);
    }
    
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
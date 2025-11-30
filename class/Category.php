<?php
require_once 'Database.php';

class Category extends Database {

    public function createCategory($name) {
        $sql = "INSERT INTO categories (category_name) VALUES (:category_name)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':category_name', $name);
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getAllCategories() {
        $sql = "SELECT * FROM categories";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

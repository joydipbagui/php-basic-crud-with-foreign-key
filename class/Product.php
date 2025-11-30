<?php
require_once 'Database.php';

class Product extends Database
{

    public function createProduct($product_name, $price, $description, $category_id)
    {
        $sql = "INSERT INTO products (product_name, price, description, category_id) 
                VALUES (:product_name, :price, :description, :category_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':product_name', $product_name);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':category_id', $category_id);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function getAllProducts()
    {
        $sql = "SELECT p.*, c.category_name 
                FROM products p 
                JOIN categories c ON p.category_id = c.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getSingleProductById($id)
    {
        // SQL query joining products and categories (no alias used)
        $sql = "SELECT products.*, categories.category_name
            FROM products
            JOIN categories ON products.category_id = categories.id
            WHERE products.id = :id AND products.is_deleted = 0";

        // Prepare and execute
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        // Fetch one record (single product)
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteProduct($id)
    {
        $sql = "DELETE FROM products WHERE id=:id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}

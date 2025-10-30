<?php
require_once __DIR__ . '/../database/database.php';

class Product
{
    private $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/../config.php';
        $database = new Database($config);
        $this->conn = $database->getConnection();
    }


    public function checkProduct($productName, $productCategory)
    {
        $query = "SELECT * FROM product WHERE product_name = :productName AND product_category = :productCategory";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ":productName" => $productName,
            ":productCategory" => $productCategory,
        ]);

        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        return $product ?: null;
    }

    public function fetchLatestProduct()
    {
        $query = "SELECT * FROM product ORDER BY date_added DESC LIMIT 20";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $product = $stmt->fetchall(PDO::FETCH_ASSOC);

        return $product ?: null;
    }


    public function fetchallProducts()
    {
        $query = "SELECT * FROM product ORDER BY date_added DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        $product = $stmt->fetchall(PDO::FETCH_ASSOC);

        return $product ?: null;
    }

    public function addProduct($productName, $productCategory, $productQuantity, $productPrice)
    {
        $query = "INSERT INTO product (product_name,product_category,product_quantity,product_price) VALUES (:productName, :productCategory, :productQuantity, :productPrice)";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ":productName" => $productName,
            ":productCategory" => $productCategory,
            ":productQuantity" => $productQuantity,
            ":productPrice" => $productPrice,

        ]);
    }


    public function updateProducts($productId, $productName, $productCategory, $productQuantity, $productPrice)
    {
        $query = "UPDATE product set product_name = :productName, product_category = :productCategory, product_quantity = :productQuantity, product_price = :productPrice WHERE product_id = :productID";

        $stmt = $this->conn->prepare($query);

        $stmt->execute([
            ":productID" => $productId,
            ":productName" => $productName,
            ":productCategory" => $productCategory,
            ":productQuantity" => $productQuantity,
            ":productPrice" => $productPrice,
        ]);
    }


    public function delete($productId)
    {
        $query = "DELETE FROM product WHERE product_id = :productId";

        $stmt = $this->conn->prepare($query);

        $stmt->execute(
            [
                ':productId' => $productId,
            ]
        );
    }
}
<?php

require_once __DIR__ . '/../model/Product.php';

class ProductController
{
    private $model;

    public function __construct()
    {
        $this->model = new Product();
    }

    public function fetchLatestProduct()
    {
        return $this->model->fetchLatestProduct();
    }

    public function fetchAllProduct()
    {
        return $this->model->fetchallProducts();
    }

    public function updateProduct($productId, $productName, $productCategory, $productQuantity, $productPrice)
    {
        $productName = trim($productName);
        $productCategory = trim($productCategory);
        $productQuantity = trim($productQuantity);
        $productPrice = trim($productPrice);

        if (empty($productName) || empty($productCategory) || empty($productQuantity) || empty($productPrice)) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }

        $this->model->updateProducts($productId ,$productName, $productCategory, $productQuantity, $productPrice);

        return ['success' => true];
    }

    public function addProduct($productName, $productCategory, $productQuantity, $productPrice)
    {
        $productName = trim($productName);
        $productCategory = trim($productCategory);
        $productQuantity = trim($productQuantity);
        $productPrice = trim($productPrice);

        if (empty($productName) || empty($productCategory) || empty($productQuantity) || empty($productPrice)) {
            return ['success' => false, 'message' => 'All fields are required.'];
        }

        $product = $this->model->checkProduct($productName, $productCategory);
        if ($product) {
            return ['success' => false, 'message' => 'Product already exists.'];
        }

        $this->model->addProduct($productName, $productCategory, $productQuantity, $productPrice);
        return ['success' => true];
    }

    public function deleteProduct($productId){
        if (empty($productId)) {
            return ['success' => false, 'message' => 'Need Product Id'];
        }

        $this -> model -> delete($productId);
             return ['success' => true];
    }

}
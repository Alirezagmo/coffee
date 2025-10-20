<?php
require_once __DIR__ . "/../models/Product.php";

class ProductController{
    private $db;
    public function __construct($db){
        $this->db = $db;
    }

    public function index(){
        $productModel = new Product($this->db);
        $products = $productModel->all();
        include __DIR__ . "/../views/products/index.php";
}

public function show(){
    $id =$_GET['id'] ?? null;
    if(!$id) {header("Location: index.php" ); exit;}
    $productModel = new Product($this->db);
    $product = $productModel->find($id);
    if(!$product){
header("Location: index.php");
exit;
    }
    include __DIR__ . "/../views/products/show.php";
}
}
?>
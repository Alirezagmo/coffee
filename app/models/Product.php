<?php
class Product{
    private $conn;
    private $table = "products";
    public function __construct($db){
        $this->conn = $db;
    }
    
      public function all(){
        $query = $this->conn->query("SELECT * FROM {$this->table}");
        return $query->fetchAll(PDO::FETCH_ASSOC);
      }  

      public function find($id){
        $query = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $query->execute([$id]);
        return $query->fetch(PDO::FETCH_ASSOC);
      }
    }
?>
<?php
class Database{
    private $host = 'localhost:3308';
    private $db_name = 'coffee_shop';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection(){
        if($this->conn) return $this->conn;

        try{
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}; charset=utf8mb4",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        }
        catch(PDOException $exception){
            echo "Connection error: " . $exception->getMessage();

        }
        return $this->conn;
    }
}
?>
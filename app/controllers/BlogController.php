<?php
class BlogController{
    private $db;
    public function __construct($db){
        $this->db = $db;
    }

    public function index(){
        // For now the blog is static content; include the view
        include __DIR__ . "/../views/blog/index.php";
    }
}

?>

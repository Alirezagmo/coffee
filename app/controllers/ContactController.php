<?php
class ContactController {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    public function index() {
        $success = false;
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $message = $_POST['message'] ?? '';
            
            if (empty($name) || empty($email) || empty($message)) {
                $_SESSION['flash_error'] = 'لطفاً تمام فیلدها را پر کنید.';
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash_error'] = 'لطفاً یک ایمیل معتبر وارد کنید.';
            } else {
                // Here you would typically save to database or send email
                $_SESSION['flash_success'] = 'پیام شما با موفقیت ارسال شد.';
                header('Location: index.php?controller=contact');
                exit;
            }
        }
        
        include __DIR__ . '/../views/contact/index.php';
    }
}
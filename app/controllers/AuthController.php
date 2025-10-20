<?php
require_once __DIR__ . "/../models/User.php";

class AuthController {
  private $db;
  public function __construct($db) { $this->db = $db; }

  public function register() {
    $errors = []; $old = ['name'=>'','email'=>''];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $name = trim($_POST['name'] ?? '');
      $email = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';
      $confirm = $_POST['confirm'] ?? '';
      $old = ['name'=>$name,'email'=>$email];

      if ($name === '') $errors[] = "نام الزامی است.";
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "ایمیل معتبر نیست.";
      if (strlen($password) < 6) $errors[] = "رمز عبور حداقل ۶ کاراکتر.";
      if ($password !== $confirm) $errors[] = "تکرار رمز عبور مطابقت ندارد.";

      $userModel = new User($this->db);
      if (!$errors && $userModel->findByEmail($email)) {
        $errors[] = "این ایمیل قبلاً ثبت شده است.";
      }

      if (!$errors) {
        $ok = $userModel->create($name, $email, $password);
        if ($ok) {
          $_SESSION['flash_success'] = "ثبت‌ نام موفق بود. لطفاً وارد شوید.";
          header("Location: index.php?controller=auth&action=login");
          exit;
        } else {
          $errors[] = "خطا در ثبت کاربر.";
        }
      }
    }
    include __DIR__ . "/../views/auth/register.php";
  }

  public function login() {
    $errors = []; $old = ['email'=>''];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $email = trim($_POST['email'] ?? '');
      $password = $_POST['password'] ?? '';
      $old = ['email'=>$email];

      $userModel = new User($this->db);
      $user = $userModel->verifyPassword($email, $password);
      if (!$user) {
        $errors[] = "ایمیل یا رمز عبور نادرست است.";
      } else {
        $_SESSION['user'] = ['id'=>$user['id'], 'name'=>$user['name'], 'email'=>$user['email']];
        $_SESSION['flash_success'] = "ورود موفق.";
        header("Location: index.php");
        exit;
      }
    }
    include __DIR__ . "/../views/auth/login.php";
  }

  public function logout() {
    unset($_SESSION['user']);
    $_SESSION['flash_success'] = "خروج انجام شد.";
    header("Location: index.php");
    exit;
  }
}
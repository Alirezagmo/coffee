<?php
/**
 * Cart Controller
 * 
 * Handles all shopping cart related operations including:
 * - Viewing cart contents
 * - Adding/removing items
 * - Updating quantities
 * - Cart management
 */

require_once __DIR__ . "/../models/CartItem.php";
require_once __DIR__ . "/../models/Product.php";

class CartController {
    /** @var PDO Database connection */
    private $db;

    /**
     * Constructor - initializes database connection
     * 
     * @param PDO $db Database connection object
     */
    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Increase cart item quantity by one
     * Requires authentication
     */
    public function increase() {
        $this->requireAuth();
        $itemId = (int)($_GET['id'] ?? 0);
        if ($itemId <= 0) {
            header("Location: index.php?controller=cart&action=index");
            exit;
        }
        $cartModel = new CartItem($this->db);
        $cartModel->increase($_SESSION['user']['id'], $itemId);
        $_SESSION['flash_success'] = "تعداد افزایش یافت.";
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /**
     * Decrease cart item quantity by one
     * Requires authentication
     */
    public function decrease() {
        $this->requireAuth();
        $itemId = (int)($_GET['id'] ?? 0);
        if ($itemId <= 0) {
            header("Location: index.php?controller=cart&action=index");
            exit;
        }
        $cartModel = new CartItem($this->db);
        $cartModel->decrease($_SESSION['user']['id'], $itemId);
        $_SESSION['flash_success'] = "تعداد کاهش یافت.";
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /**
     * Check if user is authenticated
     * Redirect to login if not
     */
    private function requireAuth() {
    if (!isset($_SESSION['user'])) {
      $_SESSION['flash_error'] = "برای افزودن به سبد، ابتدا وارد شوید.";
      header("Location: index.php?controller=auth&action=login");
      exit;
    }
  }

    /**
     * Display cart contents
     * Requires authentication
     */
    public function index() {
        $this->requireAuth();
        $cartModel = new CartItem($this->db);
        $items = $cartModel->itemByUser($_SESSION['user']['id']);
        include __DIR__ . "/../views/cart/index.php";
    }

    /**
     * Add a product to cart
     * Requires authentication
     */
    public function add() {
        $this->requireAuth();
        $productId = (int)($_GET['id'] ?? 0);
        if ($productId <= 0) {
            header("Location: index.php");
            exit;
        }
        $cartModel = new CartItem($this->db);
        $cartModel->add($_SESSION['user']['id'], $productId, 1);
        $_SESSION['flash_success'] = "به سبد اضافه شد.";
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /**
     * Remove an item from cart
     * Requires authentication
     */
    public function remove() {
        $this->requireAuth();
        $itemId = (int)($_GET['id'] ?? 0);
        if ($itemId <= 0) {
            header("Location: index.php?controller=cart&action=index");
            exit;
        }
        $cartModel = new CartItem($this->db);
        $cartModel->remove($_SESSION['user']['id'], $itemId);
        $_SESSION['flash_success'] = "آیتم حذف شد.";
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

    /**
     * Clear all items from cart
     * Requires authentication
     */
    public function clear() {
        $this->requireAuth();
        $cartModel = new CartItem($this->db);
        $cartModel->clear($_SESSION['user']['id']);
        $_SESSION['flash_success'] = "سبد پاک شد.";
        header("Location: index.php?controller=cart&action=index");
        exit;
    }

}
?>
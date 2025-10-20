<?php
/**
 * CartItem Model
 * 
 * Handles all shopping cart operations including:
 * - Adding/removing items
 * - Updating quantities
 * - Retrieving cart contents
 */
class CartItem {
    /** @var PDO Database connection */
    private $conn;
    
    /** @var string Database table name */
    private $table = 'cart_items';
    
    /**
     * Constructor - initializes database connection
     * 
     * @param PDO $db Database connection object
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Increase item quantity by one
     * 
     * @param int $userId User ID
     * @param int $itemId Cart item ID
     * @return bool Success status
     */
    public function increase($userId, $itemId) {
        $query = $this->conn->prepare("UPDATE {$this->table} SET quantity = quantity + 1 WHERE id = ? AND user_id = ?");
        return $query->execute([$itemId, $userId]);
    }

    /**
     * Decrease item quantity by one if greater than 1
     * 
     * @param int $userId User ID
     * @param int $itemId Cart item ID
     * @return bool Success status
     */
    public function decrease($userId, $itemId) {
        $query = $this->conn->prepare("UPDATE {$this->table} SET quantity = quantity - 1 WHERE id = ? AND user_id = ? AND quantity > 1");
        return $query->execute([$itemId, $userId]);
    }

    /**
     * Add an item to cart or update quantity if exists
     * 
     * @param int $userId User ID
     * @param int $productId Product ID
     * @param int $quantity Quantity to add (default 1)
     * @return bool Success status
     */
    public function add($userId, $productId, $quantity = 1) {
        // Check if product already exists in cart
        $query = $this->conn->prepare("SELECT id, quantity FROM {$this->table} WHERE user_id = ? AND product_id = ?");
        $query->execute([$userId, $productId]);
        $result = $query->fetch(PDO::FETCH_ASSOC);

        // Update quantity if exists
        if ($result) {
            $newQuantity = $result['quantity'] + $quantity;
            $updatedQuantity = $this->conn->prepare("UPDATE {$this->table} SET quantity = ? WHERE id = ?");
            return $updatedQuantity->execute([$newQuantity, $result['id']]);
        }

        // Insert new item if doesn't exist
        $insert = $this->conn->prepare("INSERT INTO {$this->table} (user_id, product_id, quantity) VALUES (?,?,?)");
        return $insert->execute([$userId, $productId, $quantity]);
    }

    /**
     * Get all cart items for a user with product details
     * 
     * @param int $userid User ID
     * @return array List of cart items with product information
     */
    public function itemByUser($userid) {
        $query = $this->conn->prepare("
            SELECT ci.id, ci.quantity, p.name, p.price, p.image, p.id as product_id
            FROM {$this->table} ci
            JOIN products p ON p.id = ci.product_id
            WHERE ci.user_id = ?
            ORDER BY ci.id DESC
        ");
        $query->execute([$userid]);
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Remove a specific item from cart
     * 
     * @param int $userId User ID
     * @param int $itemId Cart item ID
     * @return bool Success status
     */
    public function remove($userId, $itemId) {
        $query = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ? AND user_id = ?");
        return $query->execute([$itemId, $userId]);
    }

    /**
     * Clear all items from user's cart
     * 
     * @param int $userId User ID
     * @return bool Success status
     */
    public function clear($userId) {
        $query = $this->conn->prepare("DELETE FROM {$this->table} WHERE user_id = ?");
        return $query->execute([$userId]);
    }
}

?>
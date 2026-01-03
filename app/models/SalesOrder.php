<?php
class SalesOrder extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Generate unique order number with database check
    private function generateOrderNumber() {
        $prefix = 'SO-';
        $date = date('Ymd');
        $maxAttempts = 10;
        
        for ($i = 0; $i < $maxAttempts; $i++) {
            $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
            $orderNumber = $prefix . $date . '-' . $random;
            
            // Check if order number already exists
            $this->db->query('SELECT id FROM sales_orders WHERE order_number = :order_number');
            $this->db->bind(':order_number', $orderNumber);
            
            if (!$this->db->single()) {
                return $orderNumber; // Unique number found
            }
        }
        
        // Fallback: use timestamp if random fails
        return $prefix . $date . '-' . time();
    }

    // Create sales order
    public function createOrder($data) {
        try {
            // Start transaction
            $this->db->query('START TRANSACTION');

            // Validate stock availability first
            foreach ($data['items'] as $item) {
                $this->db->query('SELECT i.quantity, p.name 
                                 FROM inventory i 
                                 JOIN products p ON i.product_id = p.id
                                 WHERE i.product_id = :product_id AND i.branch_id = :branch_id');
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':branch_id', $data['branch_id']);
                $stock = $this->db->single();
                
                if (!$stock) {
                    // Product exists but no inventory record for this branch
                    // Auto-create inventory record with 0 quantity
                    $this->db->query('SELECT name FROM products WHERE id = :product_id');
                    $this->db->bind(':product_id', $item['product_id']);
                    $product = $this->db->single();
                    
                    if (!$product) {
                        throw new Exception("Product ID {$item['product_id']} does not exist");
                    }
                    
                    // Create inventory record
                    $this->db->query('INSERT INTO inventory (product_id, branch_id, quantity) 
                                     VALUES (:product_id, :branch_id, 0)');
                    $this->db->bind(':product_id', $item['product_id']);
                    $this->db->bind(':branch_id', $data['branch_id']);
                    $this->db->execute();
                    
                    // Now throw insufficient stock error since we just created with 0
                    throw new Exception("Insufficient stock for {$product->name}. Available: 0, Required: {$item['quantity']}. Please add stock first.");
                }
                
                if ($stock->quantity < $item['quantity']) {
                    throw new Exception("Insufficient stock for {$stock->name}. Available: {$stock->quantity}, Required: {$item['quantity']}");
                }
            }

            // Generate order number
            $orderNumber = $this->generateOrderNumber();

            // Insert sales order
            $this->db->query('INSERT INTO sales_orders (order_number, branch_id, customer_name, customer_phone, customer_email, total_amount, payment_method, status, created_by) 
                             VALUES (:order_number, :branch_id, :customer_name, :customer_phone, :customer_email, :total_amount, :payment_method, :status, :created_by)');
            
            $this->db->bind(':order_number', $orderNumber);
            $this->db->bind(':branch_id', $data['branch_id']);
            $this->db->bind(':customer_name', $data['customer_name']);
            $this->db->bind(':customer_phone', $data['customer_phone']);
            $this->db->bind(':customer_email', $data['customer_email']);
            $this->db->bind(':total_amount', $data['total_amount']);
            $this->db->bind(':payment_method', $data['payment_method']);
            $this->db->bind(':status', $data['status']);
            $this->db->bind(':created_by', $data['created_by']);
            
            $this->db->execute();
            $orderId = $this->db->lastInsertId();

            // Insert order items and update inventory
            foreach ($data['items'] as $item) {
                // Insert order item
                $this->db->query('INSERT INTO sales_order_items (sales_order_id, product_id, quantity, unit_price, subtotal) 
                                 VALUES (:sales_order_id, :product_id, :quantity, :unit_price, :subtotal)');
                
                $this->db->bind(':sales_order_id', $orderId);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':unit_price', $item['unit_price']);
                $this->db->bind(':subtotal', $item['subtotal']);
                
                $this->db->execute();

                // Deduct from inventory (already validated above)
                $this->db->query('UPDATE inventory SET quantity = quantity - :quantity 
                                 WHERE product_id = :product_id AND branch_id = :branch_id');
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':branch_id', $data['branch_id']);
                $this->db->execute();

                // Record transaction
                $this->db->query('INSERT INTO transactions (product_id, branch_id, type, quantity, reference, user_id) 
                                 VALUES (:product_id, :branch_id, "sale", :quantity, :reference, :user_id)');
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':branch_id', $data['branch_id']);
                $this->db->bind(':quantity', -$item['quantity']);
                $this->db->bind(':reference', $orderNumber);
                $this->db->bind(':user_id', $data['created_by']);
                $this->db->execute();
                
                // Check if stock is now below reorder level and create notification
                $this->db->query('SELECT p.name, p.reorder_level, i.quantity 
                                 FROM products p 
                                 JOIN inventory i ON p.id = i.product_id 
                                 WHERE p.id = :product_id AND i.branch_id = :branch_id');
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':branch_id', $data['branch_id']);
                $stockCheck = $this->db->single();
                
                if ($stockCheck && $stockCheck->quantity < $stockCheck->reorder_level) {
                    // Create low stock notification
                    $notificationModel = new Notification();
                    $notificationModel->create([
                        'user_id' => $data['created_by'],
                        'title' => 'Low Stock Alert',
                        'message' => "{$stockCheck->name} is running low on stock ({$stockCheck->quantity} remaining). Reorder level: {$stockCheck->reorder_level}",
                        'type' => 'warning',
                        'link' => '/inventory/stock'
                    ]);
                }
            }

            // Commit transaction
            $this->db->query('COMMIT');
            
            return ['success' => true, 'order_id' => $orderId, 'order_number' => $orderNumber];
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            
            // Log error for debugging
            error_log('Sales Order Creation Failed: ' . $e->getMessage());
            
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Get all sales orders
    public function getAllOrders($branch_id = null, $status = null) {
        $sql = 'SELECT so.*, u.full_name as created_by_name, b.name as branch_name 
                FROM sales_orders so 
                LEFT JOIN users u ON so.created_by = u.id 
                LEFT JOIN branches b ON so.branch_id = b.id 
                WHERE 1=1';
        
        $params = [];

        if ($branch_id) {
            $sql .= ' AND so.branch_id = :branch_id';
            $params[':branch_id'] = $branch_id;
        }

        if ($status) {
            $sql .= ' AND so.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY so.created_at DESC';

        $this->db->query($sql);
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    // Get order by ID
    public function getOrderById($id) {
        $this->db->query('SELECT so.*, u.full_name as created_by_name, b.name as branch_name, 
                         c.name as company_name, c.email as company_email, c.phone as company_phone, c.address as company_address
                         FROM sales_orders so 
                         LEFT JOIN users u ON so.created_by = u.id 
                         LEFT JOIN branches b ON so.branch_id = b.id 
                         LEFT JOIN companies c ON b.company_id = c.id
                         WHERE so.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get order items
    public function getOrderItems($order_id) {
        $this->db->query('SELECT soi.*, p.name as product_name, p.sku as product_sku 
                         FROM sales_order_items soi 
                         JOIN products p ON soi.product_id = p.id 
                         WHERE soi.sales_order_id = :order_id');
        $this->db->bind(':order_id', $order_id);
        return $this->db->resultSet();
    }

    // Update order status
    public function updateOrderStatus($id, $status) {
        $this->db->query('UPDATE sales_orders SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}

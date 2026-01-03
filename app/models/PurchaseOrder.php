<?php
class PurchaseOrder extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Generate unique order number
    private function generateOrderNumber() {
        $prefix = 'PO-';
        $date = date('Ymd');
        $random = str_pad(rand(0, 9999), 4, '0', STR_PAD_LEFT);
        return $prefix . $date . '-' . $random;
    }

    // Create purchase order
    public function createOrder($data) {
        try {
            // Start transaction
            $this->db->query('START TRANSACTION');

            // Generate order number
            $orderNumber = $this->generateOrderNumber();

            // Insert purchase order
            $this->db->query('INSERT INTO purchase_orders (order_number, branch_id, supplier_name, supplier_phone, supplier_email, total_amount, created_by) 
                             VALUES (:order_number, :branch_id, :supplier_name, :supplier_phone, :supplier_email, :total_amount, :created_by)');
            
            $this->db->bind(':order_number', $orderNumber);
            $this->db->bind(':branch_id', $data['branch_id']);
            $this->db->bind(':supplier_name', $data['supplier_name']);
            $this->db->bind(':supplier_phone', $data['supplier_phone']);
            $this->db->bind(':supplier_email', $data['supplier_email']);
            $this->db->bind(':total_amount', $data['total_amount']);
            $this->db->bind(':created_by', $data['created_by']);
            
            $this->db->execute();
            $orderId = $this->db->lastInsertId();

            // Insert order items
            foreach ($data['items'] as $item) {
                $this->db->query('INSERT INTO purchase_order_items (purchase_order_id, product_id, quantity, unit_price, subtotal) 
                                 VALUES (:purchase_order_id, :product_id, :quantity, :unit_price, :subtotal)');
                
                $this->db->bind(':purchase_order_id', $orderId);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':unit_price', $item['unit_price']);
                $this->db->bind(':subtotal', $item['subtotal']);
                
                $this->db->execute();
            }

            // Commit transaction
            $this->db->query('COMMIT');
            
            return $orderId;
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Receive purchase order (update inventory)
    public function receiveOrder($id, $user_id) {
        try {
            $this->db->query('START TRANSACTION');

            // Get order details
            $order = $this->getOrderById($id);
            if (!$order || $order->status != 'pending') {
                throw new Exception('Invalid order');
            }

            // Get order items
            $items = $this->getOrderItems($id);

            // Update inventory for each item
            foreach ($items as $item) {
                // Update or insert inventory (Atomic Operation)
                $this->db->query('INSERT INTO inventory (product_id, branch_id, quantity) 
                                 VALUES (:product_id, :branch_id, :quantity) 
                                 ON DUPLICATE KEY UPDATE quantity = quantity + :quantity');
                
                $this->db->bind(':product_id', $item->product_id);
                $this->db->bind(':branch_id', $order->branch_id);
                $this->db->bind(':quantity', $item->quantity);
                $this->db->execute();

                // Record transaction
                $this->db->query('INSERT INTO transactions (product_id, branch_id, type, quantity, reference, user_id) 
                                 VALUES (:product_id, :branch_id, "purchase", :quantity, :reference, :user_id)');
                $this->db->bind(':product_id', $item->product_id);
                $this->db->bind(':branch_id', $order->branch_id);
                $this->db->bind(':quantity', $item->quantity);
                $this->db->bind(':reference', $order->order_number);
                $this->db->bind(':user_id', $user_id);
                $this->db->execute();
            }

            // Update order status
            $this->db->query('UPDATE purchase_orders SET status = "received", received_at = NOW() WHERE id = :id');
            $this->db->bind(':id', $id);
            $this->db->execute();

            $this->db->query('COMMIT');
            return true;
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Get all purchase orders
    public function getAllOrders($branch_id = null, $status = null) {
        $sql = 'SELECT po.*, u.full_name as created_by_name, b.name as branch_name 
                FROM purchase_orders po 
                LEFT JOIN users u ON po.created_by = u.id 
                LEFT JOIN branches b ON po.branch_id = b.id 
                WHERE 1=1';
        
        $params = [];

        if ($branch_id) {
            $sql .= ' AND po.branch_id = :branch_id';
            $params[':branch_id'] = $branch_id;
        }

        if ($status) {
            $sql .= ' AND po.status = :status';
            $params[':status'] = $status;
        }

        $sql .= ' ORDER BY po.created_at DESC';

        $this->db->query($sql);
        
        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    // Get order by ID
    public function getOrderById($id) {
        $this->db->query('SELECT po.*, u.full_name as created_by_name, b.name as branch_name,
                         c.name as company_name, c.email as company_email, c.phone as company_phone, c.address as company_address
                         FROM purchase_orders po 
                         LEFT JOIN users u ON po.created_by = u.id 
                         LEFT JOIN branches b ON po.branch_id = b.id 
                         LEFT JOIN companies c ON b.company_id = c.id
                         WHERE po.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get order items
    public function getOrderItems($order_id) {
        $this->db->query('SELECT poi.*, p.name as product_name, p.sku 
                         FROM purchase_order_items poi 
                         JOIN products p ON poi.product_id = p.id 
                         WHERE poi.purchase_order_id = :order_id');
        $this->db->bind(':order_id', $order_id);
        return $this->db->resultSet();
    }

    // Update order status
    public function updateOrderStatus($id, $status) {
        $this->db->query('UPDATE purchase_orders SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}

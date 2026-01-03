<?php
class Sale extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Create new sale
    public function createSale($data, $items) {
        // Start transaction
        $this->db->query('START TRANSACTION');
        
        try {
            // Insert sale
            $this->db->query('INSERT INTO sales (sale_number, customer_id, branch_id, user_id, sale_date, subtotal, tax_amount, total_amount, payment_method, notes) 
                             VALUES (:sale_number, :customer_id, :branch_id, :user_id, :sale_date, :subtotal, :tax_amount, :total_amount, :payment_method, :notes)');
            
            $this->db->bind(':sale_number', $data['sale_number']);
            $this->db->bind(':customer_id', $data['customer_id']);
            $this->db->bind(':branch_id', $data['branch_id']);
            $this->db->bind(':user_id', $data['user_id']);
            $this->db->bind(':sale_date', $data['sale_date']);
            $this->db->bind(':subtotal', $data['subtotal']);
            $this->db->bind(':tax_amount', $data['tax_amount']);
            $this->db->bind(':total_amount', $data['total_amount']);
            $this->db->bind(':payment_method', $data['payment_method']);
            $this->db->bind(':notes', $data['notes']);
            
            $this->db->execute();
            $sale_id = $this->db->lastInsertId();
            
            // Insert sale items and update inventory
            foreach ($items as $item) {
                // Insert sale item
                $this->db->query('INSERT INTO sale_items (sale_id, product_id, quantity, unit_price, total_price) 
                                 VALUES (:sale_id, :product_id, :quantity, :unit_price, :total_price)');
                
                $this->db->bind(':sale_id', $sale_id);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':unit_price', $item['unit_price']);
                $this->db->bind(':total_price', $item['total_price']);
                $this->db->execute();
                
                // Update inventory
                $this->db->query('UPDATE inventory SET quantity = quantity - :quantity 
                                 WHERE product_id = :product_id AND branch_id = :branch_id');
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':branch_id', $data['branch_id']);
                $this->db->execute();
                
                // Record transaction
                $this->db->query('INSERT INTO transactions (product_id, branch_id, user_id, type, quantity, reference, notes) 
                                 VALUES (:product_id, :branch_id, :user_id, :type, :quantity, :reference, :notes)');
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':branch_id', $data['branch_id']);
                $this->db->bind(':user_id', $data['user_id']);
                $this->db->bind(':type', 'sale');
                $this->db->bind(':quantity', -$item['quantity']);
                $this->db->bind(':reference', $data['sale_number']);
                $this->db->bind(':notes', 'Sale transaction');
                $this->db->execute();
            }
            
            // Commit transaction
            $this->db->query('COMMIT');
            return $sale_id;
            
        } catch (Exception $e) {
            // Rollback on error
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Get all sales
    public function getAllSales($branch_id = null, $limit = 50) {
        if ($branch_id) {
            $this->db->query('SELECT s.*, c.name as customer_name, u.full_name as user_name 
                             FROM sales s 
                             LEFT JOIN customers c ON s.customer_id = c.id 
                             LEFT JOIN users u ON s.user_id = u.id 
                             WHERE s.branch_id = :branch_id 
                             ORDER BY s.created_at DESC 
                             LIMIT :limit');
            $this->db->bind(':branch_id', $branch_id);
            $this->db->bind(':limit', $limit);
        } else {
            $this->db->query('SELECT s.*, c.name as customer_name, u.full_name as user_name 
                             FROM sales s 
                             LEFT JOIN customers c ON s.customer_id = c.id 
                             LEFT JOIN users u ON s.user_id = u.id 
                             ORDER BY s.created_at DESC 
                             LIMIT :limit');
            $this->db->bind(':limit', $limit);
        }
        
        return $this->db->resultSet();
    }

    // Get sale by ID
    public function getSaleById($id) {
        $this->db->query('SELECT s.*, c.name as customer_name, c.phone as customer_phone, 
                         u.full_name as user_name, b.name as branch_name 
                         FROM sales s 
                         LEFT JOIN customers c ON s.customer_id = c.id 
                         LEFT JOIN users u ON s.user_id = u.id 
                         LEFT JOIN branches b ON s.branch_id = b.id 
                         WHERE s.id = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->single();
    }

    // Get sale items
    public function getSaleItems($sale_id) {
        $this->db->query('SELECT si.*, p.name as product_name, p.sku 
                         FROM sale_items si 
                         JOIN products p ON si.product_id = p.id 
                         WHERE si.sale_id = :sale_id');
        $this->db->bind(':sale_id', $sale_id);
        
        return $this->db->resultSet();
    }

    // Generate sale number
    public function generateSaleNumber() {
        $prefix = 'SAL';
        $date = date('Ymd');
        
        $this->db->query('SELECT COUNT(*) as count FROM sales WHERE DATE(created_at) = CURDATE()');
        $result = $this->db->single();
        $count = $result->count + 1;
        
        return $prefix . '-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // Get sales statistics
    public function getSalesStats($branch_id = null, $date_from = null, $date_to = null) {
        $where = [];
        if ($branch_id) $where[] = 's.branch_id = :branch_id';
        if ($date_from) $where[] = 's.sale_date >= :date_from';
        if ($date_to) $where[] = 's.sale_date <= :date_to';
        
        $whereClause = count($where) > 0 ? 'WHERE ' . implode(' AND ', $where) : '';
        
        $this->db->query("SELECT COUNT(*) as total_sales, SUM(total_amount) as total_revenue 
                         FROM sales s $whereClause");
        
        if ($branch_id) $this->db->bind(':branch_id', $branch_id);
        if ($date_from) $this->db->bind(':date_from', $date_from);
        if ($date_to) $this->db->bind(':date_to', $date_to);
        
        return $this->db->single();
    }
}

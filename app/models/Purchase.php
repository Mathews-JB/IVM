<?php
class Purchase extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Create new purchase
    public function createPurchase($data, $items) {
        $this->db->query('START TRANSACTION');
        
        try {
            // Insert purchase
            $this->db->query('INSERT INTO purchases (purchase_number, supplier_id, branch_id, user_id, purchase_date, total_amount, status, notes) 
                             VALUES (:purchase_number, :supplier_id, :branch_id, :user_id, :purchase_date, :total_amount, :status, :notes)');
            
            $this->db->bind(':purchase_number', $data['purchase_number']);
            $this->db->bind(':supplier_id', $data['supplier_id']);
            $this->db->bind(':branch_id', $data['branch_id']);
            $this->db->bind(':user_id', $data['user_id']);
            $this->db->bind(':purchase_date', $data['purchase_date']);
            $this->db->bind(':total_amount', $data['total_amount']);
            $this->db->bind(':status', $data['status']);
            $this->db->bind(':notes', $data['notes']);
            
            $this->db->execute();
            $purchase_id = $this->db->lastInsertId();
            
            // Insert purchase items
            foreach ($items as $item) {
                $this->db->query('INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_price, total_price) 
                                 VALUES (:purchase_id, :product_id, :quantity, :unit_price, :total_price)');
                
                $this->db->bind(':purchase_id', $purchase_id);
                $this->db->bind(':product_id', $item['product_id']);
                $this->db->bind(':quantity', $item['quantity']);
                $this->db->bind(':unit_price', $item['unit_price']);
                $this->db->bind(':total_price', $item['total_price']);
                $this->db->execute();
            }
            
            $this->db->query('COMMIT');
            return $purchase_id;
            
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Receive purchase (update inventory)
    public function receivePurchase($purchase_id) {
        // Get purchase details
        $this->db->query('SELECT * FROM purchases WHERE id = :id');
        $this->db->bind(':id', $purchase_id);
        $purchase = $this->db->single();
        
        if (!$purchase || $purchase->status != 'pending') {
            return false;
        }
        
        $this->db->query('START TRANSACTION');
        
        try {
            // Get purchase items
            $this->db->query('SELECT * FROM purchase_items WHERE purchase_id = :purchase_id');
            $this->db->bind(':purchase_id', $purchase_id);
            $items = $this->db->resultSet();
            
            foreach ($items as $item) {
                // Update or insert inventory
                $this->db->query('INSERT INTO inventory (product_id, branch_id, quantity) 
                                 VALUES (:product_id, :branch_id, :quantity) 
                                 ON DUPLICATE KEY UPDATE quantity = quantity + :quantity');
                $this->db->bind(':product_id', $item->product_id);
                $this->db->bind(':branch_id', $purchase->branch_id);
                $this->db->bind(':quantity', $item->quantity);
                $this->db->execute();
                
                // Record transaction
                $this->db->query('INSERT INTO transactions (product_id, branch_id, user_id, type, quantity, reference, notes) 
                                 VALUES (:product_id, :branch_id, :user_id, :type, :quantity, :reference, :notes)');
                $this->db->bind(':product_id', $item->product_id);
                $this->db->bind(':branch_id', $purchase->branch_id);
                $this->db->bind(':user_id', $purchase->user_id);
                $this->db->bind(':type', 'purchase');
                $this->db->bind(':quantity', $item->quantity);
                $this->db->bind(':reference', $purchase->purchase_number);
                $this->db->bind(':notes', 'Purchase received');
                $this->db->execute();
            }
            
            // Update purchase status
            $this->db->query('UPDATE purchases SET status = :status WHERE id = :id');
            $this->db->bind(':status', 'received');
            $this->db->bind(':id', $purchase_id);
            $this->db->execute();
            
            $this->db->query('COMMIT');
            return true;
            
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Get all purchases
    public function getAllPurchases($branch_id = null) {
        if ($branch_id) {
            $this->db->query('SELECT p.*, s.name as supplier_name, u.full_name as user_name 
                             FROM purchases p 
                             LEFT JOIN suppliers s ON p.supplier_id = s.id 
                             LEFT JOIN users u ON p.user_id = u.id 
                             WHERE p.branch_id = :branch_id 
                             ORDER BY p.created_at DESC');
            $this->db->bind(':branch_id', $branch_id);
        } else {
            $this->db->query('SELECT p.*, s.name as supplier_name, u.full_name as user_name 
                             FROM purchases p 
                             LEFT JOIN suppliers s ON p.supplier_id = s.id 
                             LEFT JOIN users u ON p.user_id = u.id 
                             ORDER BY p.created_at DESC');
        }
        
        return $this->db->resultSet();
    }

    // Generate purchase number
    public function generatePurchaseNumber() {
        $prefix = 'PO';
        $date = date('Ymd');
        
        $this->db->query('SELECT COUNT(*) as count FROM purchases WHERE DATE(created_at) = CURDATE()');
        $result = $this->db->single();
        $count = $result->count + 1;
        
        return $prefix . '-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}

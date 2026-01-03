<?php
class Product extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Get all products
    public function getAllProducts($company_id = null, $branch_id = null, $include_inactive = false) {
        if ($branch_id) {
            // LEFT JOIN to show all products (needed for purchase orders)
            $sql = 'SELECT p.*, c.name as category_name, co.name as company_name, COALESCE(i.quantity, 0) as branch_stock 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    LEFT JOIN companies co ON p.company_id = co.id 
                    LEFT JOIN inventory i ON p.id = i.product_id AND i.branch_id = :branch_id 
                    WHERE 1=1';
        } else {
            $sql = 'SELECT p.*, c.name as category_name, co.name as company_name 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    LEFT JOIN companies co ON p.company_id = co.id 
                    WHERE 1=1';
        }

        if ($company_id) {
            $sql .= ' AND p.company_id = :company_id';
        }
        
        // Filter inactive products by default (unless explicitly requested)
        if (!$include_inactive) {
            $sql .= ' AND p.is_active = 1';
        }

        $sql .= ' ORDER BY p.is_active DESC, p.created_at DESC';

        $this->db->query($sql);

        if ($branch_id) {
            $this->db->bind(':branch_id', $branch_id);
        }
        
        if ($company_id) {
            $this->db->bind(':company_id', $company_id);
        }
        
        return $this->db->resultSet();
    }

    // Get product by ID
    public function getProductById($id) {
        $this->db->query('SELECT p.*, c.name as category_name, co.name as company_name 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         LEFT JOIN companies co ON p.company_id = co.id 
                         WHERE p.id = :id');
        $this->db->bind(':id', $id);
        
        return $this->db->single();
    }

    // Add product
    public function addProduct($data) {
        try {
            // Start transaction
            $this->db->query('START TRANSACTION');
            
            $this->db->query('INSERT INTO products (company_id, category_id, name, sku, description, type, unit, price, reorder_level) 
                         VALUES (:company_id, :category_id, :name, :sku, :description, :type, :unit, :price, :reorder_level)');
            
            $this->db->bind(':company_id', $data['company_id']);
            $this->db->bind(':category_id', $data['category_id']);
            $this->db->bind(':name', $data['name']);
            $this->db->bind(':sku', $data['sku']);
            $this->db->bind(':description', $data['description']);
            $this->db->bind(':type', $data['type']);
            $this->db->bind(':unit', $data['unit']);
            $this->db->bind(':price', $data['price'] ?? 0);
            $this->db->bind(':reorder_level', $data['reorder_level']);
            
            if ($this->db->execute()) {
                $productId = $this->db->lastInsertId();
                
                // Auto-create inventory records for all branches OF THIS COMPANY
                // This ensures the product appears in stock listings immediately
                $this->db->query('SELECT id FROM branches WHERE company_id = :company_id');
                $this->db->bind(':company_id', $data['company_id']);
                $branches = $this->db->resultSet();
                
                foreach ($branches as $branch) {
                    $quantity = 0;
                    
                    // Set opening stock for the user's branch
                    if (isset($data['opening_stock']) && $data['opening_stock'] > 0) {
                        if (isset($data['branch_id']) && $branch->id == $data['branch_id']) {
                            $quantity = $data['opening_stock'];
                        }
                    }

                    $this->db->query('INSERT INTO inventory (product_id, branch_id, quantity) 
                                     VALUES (:product_id, :branch_id, :quantity)');
                    $this->db->bind(':product_id', $productId);
                    $this->db->bind(':branch_id', $branch->id);
                    $this->db->bind(':quantity', $quantity);
                    $this->db->execute();
                    
                    // Log transaction if stock added
                    if ($quantity > 0) {
                        $this->db->query('INSERT INTO transactions (product_id, branch_id, type, quantity, reference, user_id) 
                                         VALUES (:product_id, :branch_id, "adjustment", :quantity, "Opening Stock", :user_id)');
                        $this->db->bind(':product_id', $productId);
                        $this->db->bind(':branch_id', $branch->id);
                        $this->db->bind(':quantity', $quantity);
                        $this->db->bind(':user_id', $data['user_id'] ?? 1); // Default to 1 if not set
                        $this->db->execute();
                    }
                }
                
                // Commit transaction
                $this->db->query('COMMIT');
                
                return $productId;
            }
            
            $this->db->query('ROLLBACK');
            return false;
            
        } catch (Exception $e) {
            $this->db->query('ROLLBACK');
            return false;
        }
    }

    // Update product
    public function updateProduct($data) {
        $this->db->query('UPDATE products 
                         SET category_id = :category_id, name = :name, sku = :sku, 
                             description = :description, type = :type, unit = :unit, price = :price, reorder_level = :reorder_level 
                         WHERE id = :id');
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':sku', $data['sku']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':unit', $data['unit']);
        $this->db->bind(':price', $data['price'] ?? 0);
        $this->db->bind(':reorder_level', $data['reorder_level']);
        
        return $this->db->execute();
    }

    // Soft delete product (set is_active to 0)
    public function deleteProduct($id) {
        $this->db->query('UPDATE products SET is_active = 0 WHERE id = :id');
        $this->db->bind(':id', $id);
        
        if ($this->db->execute()) {
            return [
                'success' => true,
                'message' => 'Product deactivated successfully'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to deactivate product'
            ];
        }
    }
    
    // Reactivate product (set is_active to 1)
    public function reactivateProduct($id) {
        $this->db->query('UPDATE products SET is_active = 1 WHERE id = :id');
        $this->db->bind(':id', $id);
        
        if ($this->db->execute()) {
            return [
                'success' => true,
                'message' => 'Product reactivated successfully'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Failed to reactivate product'
            ];
        }
    }

    // Get inventory for product at branch
    public function getInventoryByProductAndBranch($product_id, $branch_id) {
        $this->db->query('SELECT * FROM inventory WHERE product_id = :product_id AND branch_id = :branch_id');
        $this->db->bind(':product_id', $product_id);
        $this->db->bind(':branch_id', $branch_id);
        
        return $this->db->single();
    }

    // Get all inventory for a product
    public function getInventoryByProduct($product_id) {
        $this->db->query('SELECT i.*, b.name as branch_name, b.location 
                         FROM inventory i 
                         JOIN branches b ON i.branch_id = b.id 
                         WHERE i.product_id = :product_id');
        $this->db->bind(':product_id', $product_id);
        
        return $this->db->resultSet();
    }

    // Get low stock items
    public function getLowStockItems($company_id = null, $branch_id = null) {
        $sql = 'SELECT p.*, co.name as company_name, SUM(i.quantity) as total_stock 
                FROM products p 
                LEFT JOIN companies co ON p.company_id = co.id
                LEFT JOIN inventory i ON p.id = i.product_id';
        
        $where = [];
        
        if ($branch_id) {
            // INNER JOIN to only show products with inventory in this branch
            $sql = 'SELECT p.*, co.name as company_name, COALESCE(SUM(i.quantity), 0) as total_stock 
                    FROM products p 
                    LEFT JOIN companies co ON p.company_id = co.id
                    INNER JOIN inventory i ON p.id = i.product_id AND i.branch_id = :branch_id';
        }

        // Always filter out inactive products
        $where[] = 'p.is_active = 1';

        if ($company_id) {
            $where[] = 'p.company_id = :company_id';
        }

        if (!empty($where)) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' GROUP BY p.id HAVING total_stock < p.reorder_level';

        $this->db->query($sql);

        if ($branch_id) {
            $this->db->bind(':branch_id', $branch_id);
        }

        if ($company_id) {
            $this->db->bind(':company_id', $company_id);
        }
        
        return $this->db->resultSet();
    }

    // Find product by barcode or SKU
    public function findByBarcodeOrSku($code) {
        $this->db->query('SELECT p.*, c.name as category_name, co.name as company_name 
                         FROM products p 
                         LEFT JOIN categories c ON p.category_id = c.id 
                         LEFT JOIN companies co ON p.company_id = co.id 
                         WHERE p.barcode = :code OR p.sku = :code');
        $this->db->bind(':code', $code);
        return $this->db->single();
    }
    // Get next SKU sequence
    public function getNextSkuSequence($prefix) {
        $this->db->query('SELECT sku FROM products WHERE sku LIKE :prefix ORDER BY id DESC LIMIT 1');
        $this->db->bind(':prefix', $prefix . '-%');
        $result = $this->db->single();

        if ($result) {
            // Extract the last part (sequence)
            $parts = explode('-', $result->sku);
            $lastPart = end($parts);
            
            if (is_numeric($lastPart)) {
                return (int)$lastPart + 1;
            }
        }
        
        return 1;
    }
}

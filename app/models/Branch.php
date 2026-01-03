<?php
class Branch extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Get all branches
    public function getAllBranches() {
        $this->db->query('SELECT b.*, c.name as company_name 
                         FROM branches b 
                         LEFT JOIN companies c ON b.company_id = c.id 
                         ORDER BY c.name ASC, b.name ASC');
        return $this->db->resultSet();
    }
    
    // Get branches by company ID
    public function getBranchesByCompany($company_id) {
        $this->db->query('SELECT * FROM branches WHERE company_id = :company_id ORDER BY name ASC');
        $this->db->bind(':company_id', $company_id);
        return $this->db->resultSet();
    }

    // Get branch by ID
    public function getBranchById($id) {
        $this->db->query('SELECT b.*, c.name as company_name 
                         FROM branches b 
                         LEFT JOIN companies c ON b.company_id = c.id 
                         WHERE b.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Add branch
    public function addBranch($data) {
        $this->db->query('INSERT INTO branches (company_id, name, location, phone) VALUES (:company_id, :name, :location, :phone)');
        $this->db->bind(':company_id', $data['company_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':phone', $data['phone']);
        return $this->db->execute();
    }

    // Update branch
    public function updateBranch($data) {
        $this->db->query('UPDATE branches SET company_id = :company_id, name = :name, location = :location, phone = :phone WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':company_id', $data['company_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':location', $data['location']);
        $this->db->bind(':phone', $data['phone']);
        return $this->db->execute();
    }

    // Check if branch has dependencies
    public function hasDependencies($id) {
        // Check purchase orders
        $this->db->query('SELECT COUNT(*) as count FROM purchase_orders WHERE branch_id = :id');
        $this->db->bind(':id', $id);
        $poCount = $this->db->single()->count;
        
        // Check sales orders
        $this->db->query('SELECT COUNT(*) as count FROM sales_orders WHERE branch_id = :id');
        $this->db->bind(':id', $id);
        $soCount = $this->db->single()->count;
        
        // Check users
        $this->db->query('SELECT COUNT(*) as count FROM users WHERE branch_id = :id');
        $this->db->bind(':id', $id);
        $userCount = $this->db->single()->count;
        
        return ($poCount > 0 || $soCount > 0 || $userCount > 0);
    }

    // Get detailed dependency counts
    public function getDependencyDetails($id) {
        $details = [];
        
        // Get purchase orders count
        $this->db->query('SELECT COUNT(*) as count FROM purchase_orders WHERE branch_id = :id');
        $this->db->bind(':id', $id);
        $details['purchase_orders'] = $this->db->single()->count;
        
        // Get sales orders count
        $this->db->query('SELECT COUNT(*) as count FROM sales_orders WHERE branch_id = :id');
        $this->db->bind(':id', $id);
        $details['sales_orders'] = $this->db->single()->count;
        
        // Get users count
        $this->db->query('SELECT COUNT(*) as count FROM users WHERE branch_id = :id');
        $this->db->bind(':id', $id);
        $details['users'] = $this->db->single()->count;
        
        return $details;
    }

    // Delete branch
    public function deleteBranch($id) {
        $this->db->query('DELETE FROM branches WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}

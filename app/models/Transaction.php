<?php
class Transaction extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Get transactions with filters
    public function getTransactions($company_id = null, $branch_id = null, $start_date = null, $end_date = null, $type = null) {
        $sql = 'SELECT t.*, p.name as product_name, b.name as branch_name, u.username 
                FROM transactions t 
                JOIN products p ON t.product_id = p.id 
                JOIN branches b ON t.branch_id = b.id 
                JOIN users u ON t.user_id = u.id 
                WHERE 1=1';
        
        $params = [];

        if ($company_id) {
            $sql .= ' AND p.company_id = :company_id';
            $params[':company_id'] = $company_id;
        }

        if ($branch_id) {
            $sql .= ' AND t.branch_id = :branch_id';
            $params[':branch_id'] = $branch_id;
        }

        if ($start_date) {
            $sql .= ' AND DATE(t.created_at) >= :start_date';
            $params[':start_date'] = $start_date;
        }

        if ($end_date) {
            $sql .= ' AND DATE(t.created_at) <= :end_date';
            $params[':end_date'] = $end_date;
        }

        if ($type) {
            $sql .= ' AND t.type = :type';
            $params[':type'] = $type;
        }

        $sql .= ' ORDER BY t.created_at DESC';

        $this->db->query($sql);

        foreach ($params as $key => $value) {
            $this->db->bind($key, $value);
        }

        return $this->db->resultSet();
    }

    // Add transaction
    public function addTransaction($data) {
        $this->db->query('INSERT INTO transactions (product_id, branch_id, user_id, type, quantity, reference, notes) 
                         VALUES (:product_id, :branch_id, :user_id, :type, :quantity, :reference, :notes)');
        
        $this->db->bind(':product_id', $data['product_id']);
        $this->db->bind(':branch_id', $data['branch_id']);
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':quantity', $data['quantity']);
        $this->db->bind(':reference', $data['reference']);
        $this->db->bind(':notes', $data['notes']);
        
        return $this->db->execute();
    }
}

<?php
class Customer extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Get all customers
    public function getAllCustomers() {
        $this->db->query('SELECT * FROM customers ORDER BY name ASC');
        return $this->db->resultSet();
    }

    // Get customer by ID
    public function getCustomerById($id) {
        $this->db->query('SELECT * FROM customers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Add customer
    public function addCustomer($data) {
        $this->db->query('INSERT INTO customers (name, email, phone, address) 
                         VALUES (:name, :email, :phone, :address)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        
        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    // Search customers
    public function searchCustomers($term) {
        $this->db->query('SELECT * FROM customers 
                         WHERE name LIKE :term OR phone LIKE :term OR email LIKE :term 
                         LIMIT 10');
        $this->db->bind(':term', '%' . $term . '%');
        return $this->db->resultSet();
    }
}

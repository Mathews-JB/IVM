<?php
class Supplier extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Get all suppliers
    public function getAllSuppliers() {
        $this->db->query('SELECT * FROM suppliers ORDER BY name ASC');
        return $this->db->resultSet();
    }

    // Get supplier by ID
    public function getSupplierById($id) {
        $this->db->query('SELECT * FROM suppliers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Add supplier
    public function addSupplier($data) {
        $this->db->query('INSERT INTO suppliers (name, contact_person, email, phone, address) 
                         VALUES (:name, :contact_person, :email, :phone, :address)');
        
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':contact_person', $data['contact_person']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        
        return $this->db->execute();
    }

    // Update supplier
    public function updateSupplier($data) {
        $this->db->query('UPDATE suppliers 
                         SET name = :name, contact_person = :contact_person, 
                             email = :email, phone = :phone, address = :address 
                         WHERE id = :id');
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':contact_person', $data['contact_person']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        
        return $this->db->execute();
    }

    // Delete supplier
    public function deleteSupplier($id) {
        $this->db->query('DELETE FROM suppliers WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}

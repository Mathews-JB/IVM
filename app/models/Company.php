<?php
class Company extends Model {
    public function __construct() {
        parent::__construct();
    }

    // Get all companies
    public function getAllCompanies() {
        $this->db->query('SELECT * FROM companies ORDER BY name ASC');
        return $this->db->resultSet();
    }

    // Get company by ID
    public function getCompanyById($id) {
        $this->db->query('SELECT * FROM companies WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get branches for a company
    public function getBranchesByCompany($company_id) {
        $this->db->query('SELECT * FROM branches WHERE company_id = :company_id ORDER BY name ASC');
        $this->db->bind(':company_id', $company_id);
        return $this->db->resultSet();
    }

    // Add company
    public function addCompany($data) {
        $this->db->query('INSERT INTO companies (name, email, phone, address) VALUES (:name, :email, :phone, :address)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    // Update company
    public function updateCompany($data) {
        $this->db->query('UPDATE companies SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':phone', $data['phone']);
        $this->db->bind(':address', $data['address']);
        return $this->db->execute();
    }

    // Delete company
    public function deleteCompany($id) {
        $this->db->query('DELETE FROM companies WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}

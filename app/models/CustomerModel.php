<?php
namespace app\models;

class CustomerModel {
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getAll($search = '') {
        if ($search) {
            $stmt = $this->db->prepare("SELECT * FROM customers WHERE name LIKE ? ORDER BY name ASC");
            $stmt->execute(["%$search%"]);
        } else {
            $stmt = $this->db->query("SELECT * FROM customers ORDER BY name ASC");
        }
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM customers WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($data) {
        $stmt = $this->db->prepare("INSERT INTO customers (name, phone, email) VALUES (?, ?, ?)");
        return $stmt->execute([$data['name'], $data['phone'], $data['email']]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("UPDATE customers SET name = ?, phone = ?, email = ? WHERE id = ?");
        return $stmt->execute([$data['name'], $data['phone'], $data['email'], $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM customers WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
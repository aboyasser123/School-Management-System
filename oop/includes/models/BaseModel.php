<?php
// ملف: models/BaseModel.php

require_once '../includes/db_connect.php';

class BaseModel {
    protected $table;
    protected $conn;
    
    public function __construct($table) {
        global $conn;
        $this->table = $table;
        $this->conn = $conn;
    }
    
    // استعلام عام لجميع السجلات
    public function getAll() {
        $query = "SELECT * FROM " . $this->table;
        $result = $this->conn->query($query);
        return $result;
    }
    
    // استعلام حسب المعرّف
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result();
    }
    
    // إنشاء سجل جديد
    public function create($data) {
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), '?'));
        
        $query = "INSERT INTO " . $this->table . " (" . $columns . ") VALUES (" . $placeholders . ")";
        $stmt = $this->conn->prepare($query);
        
        // ربط القيم
        $types = str_repeat('s', count($data)); // نفترض أن جميع القيم strings
        $values = array_values($data);
        $stmt->bind_param($types, ...$values);
        
        return $stmt->execute();
    }
    
    // تحديث سجل موجود
    public function update($id, $data) {
        $setClause = "";
        foreach ($data as $key => $value) {
            $setClause .= $key . " = ?, ";
        }
        $setClause = rtrim($setClause, ", ");
        
        $query = "UPDATE " . $this->table . " SET " . $setClause . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        // ربط القيم
        $types = str_repeat('s', count($data)) . 'i'; // جميع القيم strings + id integer
        $values = array_values($data);
        $values[] = $id;
        
        $stmt->bind_param($types, ...$values);
        return $stmt->execute();
    }
    
    // حذف سجل
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>
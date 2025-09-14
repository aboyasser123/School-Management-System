<?php
// ملف: models/TeacherModel.php

require_once 'BaseModel.php';

class TeacherModel extends BaseModel {
    public function __construct() {
        parent::__construct("techers"); // استخدام اسم الجدول كما هو في قاعدة البيانات
    }
    
    // يمكن إضافة دوال خاصة بالأساتذة هنا لاحقاً
    public function getBySubject($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result();
    }
}
?>
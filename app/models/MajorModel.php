<?php
// app/models/MajorModel.php
require_once __DIR__ . '/../../config/DataBase.php';
class MajorModel {
    public $major_code;
    public $major_name;
    private $db;
    public function __construct(DataBase $db) {
        $this->db = $db;
    }
    public function all() {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors ORDER BY major_name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    // Tìm ngành theo mã ngành
    public function findById($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT * FROM majors WHERE major_code = :major_code LIMIT 1");
        $stmt->bindValue(':major_code', $major_code, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    }

    // Thêm ngành
    public function create($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("INSERT INTO majors (major_code, major_name) VALUES (:major_code, :major_name)");
        return $stmt->execute([ ':major_code' => $major_code, ':major_name' => $major_name ]);
    }

    // Sửa ngành
    public function update($major_code, $major_name) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("UPDATE majors SET major_name = :major_name WHERE major_code = :major_code");
        return $stmt->execute([':major_code' => $major_code, ':major_name' => $major_name]);
    }

    // Đếm số lớp đang thuộc ngành
    public function countClasses($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM classes WHERE major_code = :major_code");
        $stmt->execute([':major_code' => $major_code]);
        return (int)$stmt->fetchColumn();
    }

    // Xóa ngành
    public function delete($major_code) {
        $pdo = $this->db->getConnection();
        $stmt = $pdo->prepare("DELETE FROM majors WHERE major_code = :major_code");
        return $stmt->execute([ ':major_code' => $major_code]);
    }
}
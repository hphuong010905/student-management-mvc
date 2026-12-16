<?php
// app/controllers/MajorController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/MajorModel.php';
class MajorController {
    private $db;
    private $majorModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {session_start();}
        // Chưa đăng nhập thì quay về login
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?action=login");
            exit();
        }
        $this->db = new DataBase();
        $this->majorModel = new MajorModel($this->db);
    }

    // Kiểm tra quyền admin
    private function requireAdmin() {
        if ($_SESSION['user']['role'] !== 'admin') {
            die("<h3 style='color:red; text-align:center;'> Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
    }

    // Hiển thị danh sách ngành
    public function index() {
        $majors = $this->majorModel->all();
        require_once __DIR__
            . '/../views/majors/index.php';
    }

    // Thêm ngành
    public function create() {
        $this->requireAdmin();
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_code = strtoupper(trim($_POST['major_code']));
            $major_name = trim($_POST['major_name']);
            if ($major_code === '' || $major_name === '') {
                $error = "Vui lòng nhập đầy đủ thông tin!";
            }
            elseif (strlen($major_code) > 5) {
                $error = "Mã ngành tối đa 5 ký tự!";
            }
            elseif ($this->majorModel ->findById($major_code)) {
                $error = "Mã ngành đã tồn tại!";
            }
            elseif ($this->majorModel->create($major_code, $major_name)) {
                header("Location: index.php?action=majors");
                exit();
            }
            else {$error ="Thêm ngành đào tạo thất bại!";}
        }
        require_once __DIR__
            . '/../views/majors/create.php';
    }

    // Sửa ngành
    public function edit($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);

        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $major_name =trim($_POST['major_name']);
            if ($major_name === '') {
                $error ="Tên ngành không được để trống!";
            }
            elseif ($this->majorModel->update($id, $major_name)) {
                header("Location: index.php?action=majors");
                exit();
            }
            else {$error = "Cập nhật ngành đào tạo thất bại!";}
        }
        require_once __DIR__
            . '/../views/majors/edit.php';
    }

    // Xóa ngành
    public function delete($id) {
        $this->requireAdmin();
        $major = $this->majorModel->findById($id);
        if (!$major) {
            header("Location: index.php?action=majors");
            exit();
        }
        /*
         * Không cho xóa ngành đang có lớp.
         * Nếu xóa trực tiếp, do ON DELETE CASCADE
         * có thể làm mất cả lớp và sinh viên.
         */
        if ($this->majorModel ->countClasses($id) > 0) {
            $error = urlencode("Không thể xóa ngành đang có lớp. " . "Hãy chuyển hoặc xóa các lớp thuộc ngành trước.");
            header("Location: index.php?action=majors" . "&error=" . $error);
            exit();
        }
        $this->majorModel->delete($id);
        header("Location: index.php?action=majors");
        exit();
    }
}
<?php
// app/controllers/UserController.php
require_once __DIR__ . '/../../config/DataBase.php';
require_once __DIR__ . '/../models/UserModel.php';
class UserController {
    private $userModel;
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login');
            exit();
        }
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            die("<h3 style='color:red; text-align:center;'>Truy cập bị từ chối: Bạn không có quyền thực hiện chức năng này!</h3>");
        }
        $this->userModel = new UserModel(new DataBase());
    }
    public function index() {
        $users = $this->userModel->all();
        $error = $_SESSION['user_error'] ?? '';
        unset($_SESSION['user_error']);
        require_once __DIR__ . '/../views/users/index.php';
    }
    public function create() {
        $user = null;
        $username = '';
        $role = 'user';
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = trim($_POST['password'] ?? '');
            $role = $_POST['role'] ?? 'user';
            if ($username === '' || $password === '') {
                $error = 'Tên đăng nhập và mật khẩu không được để trống!';
            } elseif (!in_array($role, ['admin', 'user'], true)) {
                $error = 'Vai trò không hợp lệ!';
            } elseif ($this->userModel->findById($username)) {
                $error = 'Tên đăng nhập đã tồn tại!';
            } elseif ($this->userModel->create($username, $password, $role)) {
                header('Location: index.php?action=users');
                exit();
            } else {
                $error = 'Thêm người dùng thất bại!';
            }
        }
        require_once __DIR__ . '/../views/users/form.php';
    }
    public function edit($id = null) {
        $user = $this->userModel->findById($id);
        if (!$user) {
            header('Location: index.php?action=users');
            exit();
        }
        $username = $user['username'];
        $role = $user['role'];
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $role = $_POST['role'] ?? '';
            $password = trim($_POST['password'] ?? '');
            if (!in_array($role, ['admin', 'user'], true)) {
                $error = 'Vai trò không hợp lệ!';
            } elseif ($this->userModel->update($username, $role, $password)) {
                if ($username === $_SESSION['user']['username']) {
                    $_SESSION['user']['role'] = $role;
                }
                header('Location: index.php?action=users');
                exit();
            } else {
                $error = 'Cập nhật người dùng thất bại!';
            }
        }
        require_once __DIR__ . '/../views/users/form.php';
    }
    public function delete($id = null) {
        $user = $this->userModel->findById($id);
        if ($user) {
            if ($user['username'] === $_SESSION['user']['username']) {
                $_SESSION['user_error'] = 'Không thể tự xóa tài khoản đang đăng nhập!';
            } else {
                $this->userModel->delete($user['username']);
            }
        }
        header('Location: index.php?action=users');
        exit();
    }
}

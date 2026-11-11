<?php
// public/index.php
// 1. Khởi tạo Session hệ thống
session_start();// Khởi tạo phiên làm việc để quản lý trạng thái người dùng
// 2. Nạp Lớp Router
require_once __DIR__ . '/../routes/Router.php';
// 3. Khởi tạo và thực thi Router
$router = new Router();// tạo đối tượng định tuyến
$router->dispatch();// thực hiện việc phân phối yêu cầu đến bộ phận xử lý phù hợp
?>
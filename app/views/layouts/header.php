<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?action=students">QLSV MVC</a>
        <?php if (isset($_SESSION['user'])): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Mở menu điều hướng">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item"><a href="index.php?action=majors" class="nav-link text-white">Quản lý ngành</a></li>
                        <li class="nav-item"><a href="index.php?action=classes" class="nav-link text-white">Quản lý lớp</a></li>
                        <li class="nav-item"><a href="index.php?action=users" class="nav-link text-white">Quản lý người dùng</a></li>
                    </ul>
                <?php endif; ?>
                <div class="d-flex flex-wrap align-items-center gap-2 ms-auto text-white">
                    <span>Xin chào, <strong><?= htmlspecialchars($_SESSION['user']['username']) ?></strong> (<?= htmlspecialchars($_SESSION['user']['role']) ?>)</span>
                    <a href="index.php?action=logout" class="btn btn-danger btn-sm">Đăng xuất</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</nav>
<div class="container mb-5">
    <div class="row">

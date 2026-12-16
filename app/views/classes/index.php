<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="col-md-12">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ LỚP</h4>

        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=class-create" class="btn btn-success">
                + Thêm lớp
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover border">

            <thead class="table-dark">
                <tr>
                    <th>Mã lớp</th>
                    <th>Tên lớp</th>
                    <th>Mã ngành</th>
                    <th>Ngành đào tạo</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($classes)): ?>

                <tr>
                    <td colspan="5" class="text-center text-muted">
                        Chưa có lớp nào.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($classes as $class): ?>

                    <tr>
                        <td>
                            <strong>
                                <?= htmlspecialchars($class['class_code']) ?>
                            </strong>
                        </td>

                        <td>
                            <?= htmlspecialchars($class['class_name']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($class['major_code']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($class['major_name']) ?>
                        </td>

                        <td class="text-center">

                            <?php if ($_SESSION['user']['role'] === 'admin'): ?>

                                <a href="index.php?action=class-edit&id=<?= urlencode($class['class_code']) ?>" class="btn btn-warning btn-sm">
                                    Sửa
                                </a>

                                <a href="index.php?action=class-delete&id=<?= urlencode($class['class_code']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa lớp này?')">
                                    Xóa
                                </a>

                            <?php endif; ?>

                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>
    </div>

    <a href="index.php?action=students" class="btn btn-secondary">
        Quay lại danh sách sinh viên
    </a>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
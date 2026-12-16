<?php require_once __DIR__ . '/../layouts/header.php';?>
<div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ NGÀNH ĐÀO TẠO</h4>
        <?php if ($_SESSION['user']['role'] === 'admin'): ?>
            <a href="index.php?action=major-create" class="btn btn-success">+ Thêm ngành</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($_GET['error'])): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($_GET['error']) ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class=" table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Mã ngành</th>
                    <th>Tên ngành đào tạo</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>

            <tbody>
            <?php if (empty($majors)): ?>
                <tr>
                    <td colspan="3" class="text-center text-muted">Chưa có ngành đào tạo.</td>
                </tr>

            <?php else: ?>
                <?php foreach ($majors as $major):?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($major['major_code']) ?></strong>
                        </td>

                        <td>
                            <?= htmlspecialchars($major['major_name']) ?>
                        </td>

                        <td class="text-center">
                            <?php if ($_SESSION['user']['role'] === 'admin'):?>
                                <a href=" index.php?action=major-edit&id= <?= urlencode($major['major_code']) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <a href="index.php?action=major-delete&id= <?= urlencode($major['major_code']) ?>"class="btn btn-danger btn-sm" onclick=" return confirm('Bạn có chắc muốn xóa ngành này?')">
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
    <a href="index.php?action=students" class="btn btn-secondary">← Quay lại danh sách sinh viên</a>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php';?>
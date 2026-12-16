<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>QUẢN LÝ NGƯỜI DÙNG</h4>
        <a href="index.php?action=user-create" class="btn btn-success">+ Thêm người dùng</a>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover border align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Tên đăng nhập</th>
                    <th>Vai trò</th>
                    <th class="text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Chưa có người dùng.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($user['username']) ?></strong></td>
                            <td><?= htmlspecialchars($user['role'] === 'admin' ? 'Quản trị viên' : 'Người dùng') ?></td>
                            <td class="text-center">
                                <a href="index.php?action=user-edit&id=<?= htmlspecialchars(urlencode($user['username'])) ?>" class="btn btn-warning btn-sm">Sửa</a>
                                <?php if ($user['username'] !== $_SESSION['user']['username']): ?>
                                    <a href="index.php?action=user-delete&id=<?= htmlspecialchars(urlencode($user['username'])) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')">Xóa</a>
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
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

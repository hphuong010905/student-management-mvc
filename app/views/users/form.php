<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php $isEdit = $user !== null; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header <?= $isEdit ? 'bg-warning text-dark' : 'bg-success text-white' ?>">
            <h4 class="mb-0"><?= $isEdit ? 'CẬP NHẬT NGƯỜI DÙNG' : 'THÊM NGƯỜI DÙNG' ?></h4>
        </div>

        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=<?= $isEdit ? 'user-edit&id=' . htmlspecialchars(urlencode($username)) : 'user-create' ?>">
                <div class="mb-3">
                    <label class="form-label">Tên đăng nhập<?= $isEdit ? ' (Chỉ xem)' : '' ?></label>
                    <input type="text" name="username" class="form-control" maxlength="50" value="<?= htmlspecialchars($username) ?>" <?= $isEdit ? 'readonly' : 'required' ?>>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mật khẩu</label>
                    <input type="password" name="password" class="form-control" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                    <?php if ($isEdit): ?>
                        <div class="form-text">Để trống nếu không muốn đổi mật khẩu.</div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">Vai trò</label>
                    <select name="role" class="form-select" required>
                        <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>Người dùng</option>
                        <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>Quản trị viên</option>
                    </select>
                </div>

                <button type="submit" class="btn <?= $isEdit ? 'btn-warning' : 'btn-success' ?>"><?= $isEdit ? 'Cập nhật' : 'Thêm' ?></button>
                <a href="index.php?action=users" class="btn btn-secondary">Hủy bỏ</a>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

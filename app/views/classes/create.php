<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">THÊM LỚP</h4>
        </div>

        <div class="card-body">

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=class-create">

                <div class="mb-3">
                    <label class="form-label">Mã lớp</label>
                    <input type="text" name="class_code" class="form-control" maxlength="15" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tên lớp</label>
                    <input type="text" name="class_name" class="form-control" maxlength="100" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ngành đào tạo</label>

                    <select name="major_code" class="form-select" required>

                        <option value="">
                            -- Chọn ngành --
                        </option>

                        <?php foreach ($majors as $major): ?>

                            <option value="<?= htmlspecialchars($major['major_code']) ?>">
                                <?= htmlspecialchars($major['major_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <button type="submit" class="btn btn-success">
                    Lưu lớp
                </button>

                <a href="index.php?action=classes" class="btn btn-secondary">
                    Hủy bỏ
                </a>

            </form>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
<?php require_once __DIR__ . '/../layouts/header.php';?>
<div class="col-md-8 offset-md-2">
    <div class="card shadow">

        <div class="card-header bg-success text-white">
            <h4 class="mb-0">
                THÊM NGÀNH ĐÀO TẠO
            </h4>
        </div>

        <div class="card-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?action=major-create">

                <div class="mb-3">
                    <label class="form-label">Mã ngành</label>
                    <input
                        type="text"
                        name="major_code"
                        class="form-control"
                        maxlength="5"
                        value="<?=isset($_POST['major_code']) ? htmlspecialchars($_POST['major_code']): ''?>"
                        required
                    >
                    <div class="form-text">Tối đa 5 ký tự.Ví dụ: CNTT, QTKD, NNA.</div>

                </div>

                <div class="mb-3">
                    <label class="form-label">Tên ngành đào tạo</label>
                    <input type="text" name="major_name" class="form-control" maxlength="100" value="<?= isset($_POST['major_name'])? htmlspecialchars($_POST['major_name']) : ''?>" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Lưu ngành
                </button>

                <a href="index.php?action=majors" class="btn btn-secondary">
                    Hủy bỏ
                </a>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__  . '/../layouts/footer.php';?>
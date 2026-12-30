<h2 class="mb-3">Thêm danh mục</h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=category&action=store" enctype="multipart/form-data" class="card card-body" style="max-width:640px;">
    <?php require __DIR__ . "/_form.php"; ?>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
        <a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

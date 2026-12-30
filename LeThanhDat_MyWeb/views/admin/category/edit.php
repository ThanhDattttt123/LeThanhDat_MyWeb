<h2 class="mb-3">Sửa danh mục #<?= (int)$category->id ?></h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=category&action=update" enctype="multipart/form-data" class="card card-body" style="max-width:640px;">
    <input type="hidden" name="id" value="<?= (int)$category->id ?>">
    <?php require __DIR__ . "/_form.php"; ?>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

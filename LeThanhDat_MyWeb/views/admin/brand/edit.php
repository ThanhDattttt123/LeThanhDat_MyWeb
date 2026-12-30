<h2 class="mb-3">Sửa thương hiệu #<?= (int)$brand->id ?></h2>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=brand&action=update" enctype="multipart/form-data" class="card card-body" style="max-width:640px;">
    <input type="hidden" name="id" value="<?= (int)$brand->id ?>">
    <?php require __DIR__ . "/_form.php"; ?>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=brand" class="btn btn-secondary">Quay lại</a>
    </div>
</form>

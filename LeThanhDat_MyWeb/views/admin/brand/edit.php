<h2 class="mb-3">Sửa thương hiệu #<?= (int)$brand->id ?></h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?page=brand&action=update" class="card card-body" style="max-width:640px;">
    <input type="hidden" name="id" value="<?= (int)$brand->id ?>">
    <div class="mb-3">
        <label class="form-label">Tên thương hiệu *</label>
        <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($brand->name) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($brand->slug ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($brand->description ?? "") ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= (int)$brand->status === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= (int)$brand->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=brand" class="btn btn-secondary">Hủy</a>
    </div>
</form>
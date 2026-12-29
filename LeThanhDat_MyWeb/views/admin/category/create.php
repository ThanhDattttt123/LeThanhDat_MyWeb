<h2 class="mb-3">Thêm danh mục</h2>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST" action="index.php?page=category&action=store" class="card card-body" style="max-width:640px;">
    <div class="mb-3"><label class="form-label">Tên danh mục *</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($old["name"]) ?>"></div>
    <div class="mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($old["slug"]) ?>"></div>
    <div class="mb-3"><label class="form-label">Mô tả</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($old["description"]) ?></textarea></div>
    <div class="mb-3"><label class="form-label">Trạng thái</label><select name="status" class="form-select"><option value="1" <?= (int)$old["status"]===1?"selected":"" ?>>Hoạt động</option><option value="0" <?= (int)$old["status"]===0?"selected":"" ?>>Ngừng</option></select></div>
    <div class="d-flex gap-2"><button type="submit" class="btn btn-primary">Lưu</button><a href="index.php?page=category" class="btn btn-secondary">Hủy</a></div>
</form>
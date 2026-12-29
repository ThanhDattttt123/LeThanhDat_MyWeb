<h2 class="mb-3">Sửa danh mục #<?= (int)$category->id ?></h2>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<form method="POST" action="index.php?page=category&action=update" class="card card-body" style="max-width:640px;">
    <input type="hidden" name="id" value="<?= (int)$category->id ?>">
    <div class="mb-3"><label class="form-label">Tên danh mục *</label><input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($category->name) ?>"></div>
    <div class="mb-3"><label class="form-label">Slug</label><input type="text" name="slug" class="form-control" value="<?= htmlspecialchars($category->slug ?? "") ?>"></div>
    <div class="mb-3"><label class="form-label">Mô tả</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($category->description ?? "") ?></textarea></div>
    <div class="mb-3"><label class="form-label">Trạng thái</label><select name="status" class="form-select"><option value="1" <?= (int)$category->status===1?"selected":"" ?>>Hoạt động</option><option value="0" <?= (int)$category->status===0?"selected":"" ?>>Ngừng</option></select></div>
    <div class="d-flex gap-2"><button type="submit" class="btn btn-primary">Cập nhật</button><a href="index.php?page=category" class="btn btn-secondary">Hủy</a></div>
</form>
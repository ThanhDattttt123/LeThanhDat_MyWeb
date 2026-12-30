<?php /* Các trường dùng chung cho Form thêm và sửa. Dữ liệu lấy từ đối tượng $category. */ ?>
<div class="mb-3">
    <label class="form-label" for="name">Tên danh mục *</label>
    <input type="text" name="name" id="name" class="form-control" required maxlength="100"
           value="<?= htmlspecialchars($category->name) ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="slug">Slug (để trống sẽ tự tạo từ tên)</label>
    <input type="text" name="slug" id="slug" class="form-control" maxlength="150"
           value="<?= htmlspecialchars($category->slug ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="description">Mô tả</label>
    <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($category->description ?? "") ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="status">Trạng thái</label>
    <select name="status" id="status" class="form-select">
        <option value="1" <?= $category->status === 1 ? "selected" : "" ?>>Hoạt động</option>
        <option value="0" <?= $category->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
    </select>
</div>
<?php
$imageLabel = "Hình ảnh danh mục";
$imageSrc = imageUrl($category->image, "categories");
require PROJECT_ROOT . "/views/admin/partials/image-field.php";
?>

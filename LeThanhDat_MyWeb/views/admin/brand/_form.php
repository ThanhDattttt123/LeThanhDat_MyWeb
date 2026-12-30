<?php /* Các trường dùng chung cho Form thêm và sửa. Dữ liệu lấy từ đối tượng $brand. */ ?>
<div class="mb-3">
    <label class="form-label" for="name">Tên thương hiệu *</label>
    <input type="text" name="name" id="name" class="form-control" required maxlength="100"
           value="<?= htmlspecialchars($brand->name) ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="slug">Slug (để trống sẽ tự tạo từ tên)</label>
    <input type="text" name="slug" id="slug" class="form-control" maxlength="150"
           value="<?= htmlspecialchars($brand->slug ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="description">Mô tả</label>
    <textarea name="description" id="description" class="form-control" rows="3"><?= htmlspecialchars($brand->description ?? "") ?></textarea>
</div>
<div class="mb-3">
    <label class="form-label" for="status">Trạng thái</label>
    <select name="status" id="status" class="form-select">
        <option value="1" <?= $brand->status === 1 ? "selected" : "" ?>>Hoạt động</option>
        <option value="0" <?= $brand->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
    </select>
</div>
<?php
$imageLabel = "Logo thương hiệu";
$imageSrc = imageUrl($brand->image, "brands");
require PROJECT_ROOT . "/views/admin/partials/image-field.php";
?>

<?php /* Các trường dùng chung cho Form thêm và cập nhật. Dữ liệu hiển thị lấy từ mảng $old. */ ?>
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label" for="name">Tên sản phẩm *</label>
        <input type="text" name="name" id="name" class="form-control" required maxlength="200"
               value="<?= htmlspecialchars($old["name"]) ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="sku">Mã sản phẩm (SKU)</label>
        <input type="text" name="sku" id="sku" class="form-control" maxlength="50"
               value="<?= htmlspecialchars($old["sku"]) ?>">
    </div>
    <div class="col-12 mb-3">
        <label class="form-label" for="slug">Slug</label>
        <input type="text" name="slug" id="slug" class="form-control" maxlength="250"
               value="<?= htmlspecialchars($old["slug"]) ?>">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="category_id">Danh mục *</label>
        <select name="category_id" id="category_id" class="form-select" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>" <?= $old["category_id"] === (string)$category->id ? "selected" : "" ?>>
                    <?= htmlspecialchars($category->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="brand_id">Thương hiệu</label>
        <select name="brand_id" id="brand_id" class="form-select">
            <option value="">-- Không chọn --</option>
            <?php foreach ($brands as $brand): ?>
                <option value="<?= $brand->id ?>" <?= $old["brand_id"] === (string)$brand->id ? "selected" : "" ?>>
                    <?= htmlspecialchars($brand->name) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="price">Giá bán *</label>
        <input type="number" name="price" id="price" class="form-control" required min="0" max="9999999999.99" step="0.01"
               value="<?= htmlspecialchars($old["price"]) ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="sale_price">Giá khuyến mãi</label>
        <input type="number" name="sale_price" id="sale_price" class="form-control" min="0" max="9999999999.99" step="0.01"
               value="<?= htmlspecialchars($old["sale_price"]) ?>">
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label" for="quantity">Số lượng tồn kho *</label>
        <input type="number" name="quantity" id="quantity" class="form-control" required min="0" step="1"
               value="<?= htmlspecialchars($old["quantity"]) ?>">
    </div>
    <div class="col-12 mb-3">
        <label class="form-label" for="description">Mô tả</label>
        <textarea name="description" id="description" class="form-control" rows="4"><?= htmlspecialchars($old["description"]) ?></textarea>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label" for="status">Trạng thái</label>
        <select name="status" id="status" class="form-select">
            <option value="1" <?= $old["status"] === "1" ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $old["status"] === "0" ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <div class="col-md-6 mb-3 d-flex align-items-end">
        <div class="form-check">
            <input type="checkbox" name="is_featured" id="is_featured" value="1" class="form-check-input"
                <?= $old["is_featured"] === 1 ? "checked" : "" ?>>
            <label for="is_featured" class="form-check-label">Sản phẩm nổi bật</label>
        </div>
    </div>
</div>
<?php
$imageLabel = "Hình ảnh sản phẩm";
$imageSrc = imageUrl($product->image ?? null, "products");
require PROJECT_ROOT . "/views/admin/partials/image-field.php";
?>

<?php
$messages = [
    "created" => ["success", "Thêm sản phẩm thành công."],
    "updated" => ["success", "Cập nhật sản phẩm thành công."],
    "deleted" => ["success", "Xóa sản phẩm thành công."],
    "not_found" => ["warning", "Sản phẩm không tồn tại."],
    "in_use" => ["danger", "Không thể xóa vì sản phẩm đang được sử dụng ở dữ liệu khác."],
    "delete_failed" => ["danger", "Không thể xóa sản phẩm."],
    "load_failed" => ["danger", "Không thể tải thông tin sản phẩm."],
];
$message = $messages[inputString($_GET, "mess")] ?? null;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Danh sách sản phẩm</h2>
    <a href="index.php?page=product&action=create" class="btn btn-primary">+ Thêm sản phẩm</a>
</div>

<?php if ($message !== null): ?>
    <div class="alert alert-<?= $message[0] ?>"><?= $message[1] ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="GET" action="index.php" class="card card-body bg-light mb-3">
    <input type="hidden" name="page" value="product">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="keyword">Từ khóa</label>
            <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Nhập tên sản phẩm hoặc SKU"
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-4">
            <?php $field = "category_id"; $label = "Danh mục"; $selected = $categoryId;
            $options = [0 => "Tất cả danh mục"] + array_column($categories, "name", "id");
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-4">
            <?php $field = "brand_id"; $label = "Thương hiệu"; $selected = $brandId;
            $options = [0 => "Tất cả thương hiệu"] + array_column($brands, "name", "id");
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-3">
            <?php $field = "status"; $label = "Trạng thái"; $selected = $status;
            $options = ["" => "Tất cả trạng thái", "1" => "Hoạt động", "0" => "Ngừng hoạt động"];
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-3">
            <?php $field = "sort"; $label = "Sắp xếp"; $selected = $sort;
            $options = [
                "newest" => "Mới nhất", "name_asc" => "Tên A-Z", "name_desc" => "Tên Z-A",
                "price_asc" => "Giá tăng dần", "price_desc" => "Giá giảm dần", "stock_desc" => "Tồn kho giảm dần",
            ];
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-2">
            <?php $field = "size"; $label = "Số dòng mỗi trang"; $selected = $pageSize;
            $options = array_combine(PAGE_SIZES, array_map("strval", PAGE_SIZES));
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <a href="index.php?page=product" class="btn btn-secondary">Làm mới</a>
        </div>
    </div>
</form>

<p class="text-muted">Tìm thấy <?= $totalRecords ?> sản phẩm.</p>

<?php if (empty($products) && empty($error)): ?>
    <div class="alert alert-info">Không tìm thấy sản phẩm phù hợp.</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Thương hiệu</th>
                <th>Giá bán</th>
                <th>Tồn kho</th>
                <th>Nổi bật</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $index => $product): ?>
                <tr>
                    <td><?= $offset + $index + 1 ?></td>
                    <td>
                        <img src="<?= htmlspecialchars(imageUrl($product->image, "products")) ?>" width="80"
                             class="img-thumbnail" alt="<?= htmlspecialchars($product->name) ?>">
                    </td>
                    <td><?= htmlspecialchars($product->sku ?? "") ?></td>
                    <td><?= htmlspecialchars($product->name) ?></td>
                    <td><?= htmlspecialchars($product->categoryName ?? "") ?></td>
                    <td><?= htmlspecialchars($product->brandName ?? "") ?></td>
                    <td class="text-nowrap">
                        <?php if ($product->salePrice !== null && $product->salePrice < $product->price): ?>
                            <div class="text-muted text-decoration-line-through"><?= number_format($product->price, 0, ",", ".") ?> đ</div>
                            <div class="text-danger fw-bold"><?= number_format($product->salePrice, 0, ",", ".") ?> đ</div>
                        <?php else: ?>
                            <?= number_format($product->price, 0, ",", ".") ?> đ
                        <?php endif; ?>
                    </td>
                    <td><?= $product->quantity ?></td>
                    <td>
                        <?php if ($product->isFeatured === 1): ?>
                            <span class="badge bg-warning text-dark">Nổi bật</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($product->status === 1): ?>
                            <span class="badge bg-success">Hoạt động</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Ngừng hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="index.php?page=product&action=edit&id=<?= $product->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="index.php?page=product&action=delete" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                            <input type="hidden" name="id" value="<?= $product->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$query = [
    "page" => "product", "keyword" => $keyword, "category_id" => $categoryId, "brand_id" => $brandId,
    "status" => $status, "sort" => $sort, "size" => $pageSize,
];
require PROJECT_ROOT . "/views/admin/partials/pagination.php";
?>

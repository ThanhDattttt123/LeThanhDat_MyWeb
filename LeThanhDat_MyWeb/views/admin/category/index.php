<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý danh mục</h2>
    <a href="index.php?page=category&action=create" class="btn btn-primary">+ Thêm danh mục</a>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash["type"]) ?>"><?= htmlspecialchars($flash["msg"]) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="GET" action="index.php" class="card card-body bg-light mb-3">
    <input type="hidden" name="page" value="category">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="keyword">Từ khóa</label>
            <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Nhập tên danh mục hoặc slug"
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-3">
            <?php $field = "status"; $label = "Trạng thái"; $selected = $status;
            $options = ["" => "Tất cả trạng thái", "1" => "Hoạt động", "0" => "Ngừng hoạt động"];
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-3">
            <?php $field = "sort"; $label = "Sắp xếp"; $selected = $sort;
            $options = ["newest" => "Mới nhất", "name_asc" => "Tên A-Z", "name_desc" => "Tên Z-A"];
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-2">
            <?php $field = "size"; $label = "Số dòng mỗi trang"; $selected = $pageSize;
            $options = array_combine(PAGE_SIZES, array_map("strval", PAGE_SIZES));
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
            <a href="index.php?page=category" class="btn btn-secondary">Làm mới</a>
        </div>
    </div>
</form>

<p class="text-muted">Tìm thấy <?= $totalRecords ?> danh mục.</p>

<?php if (empty($categories) && empty($error)): ?>
    <div class="alert alert-info">Không tìm thấy danh mục phù hợp.</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Hình ảnh</th>
                <th>Tên danh mục</th>
                <th>Slug</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $index => $category): ?>
                <tr>
                    <td><?= $offset + $index + 1 ?></td>
                    <td>
                        <img src="<?= htmlspecialchars(imageUrl($category->image, "categories")) ?>" width="80"
                             class="img-thumbnail" alt="<?= htmlspecialchars($category->name) ?>">
                    </td>
                    <td><?= htmlspecialchars($category->name) ?></td>
                    <td><code><?= htmlspecialchars($category->slug ?? "") ?></code></td>
                    <td>
                        <?php if ($category->status === 1): ?>
                            <span class="badge bg-success">Hoạt động</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Ngừng hoạt động</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="index.php?page=category&action=edit&id=<?= $category->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="index.php?page=category&action=delete" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?');">
                            <input type="hidden" name="id" value="<?= $category->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$query = ["page" => "category", "keyword" => $keyword, "status" => $status, "sort" => $sort, "size" => $pageSize];
require PROJECT_ROOT . "/views/admin/partials/pagination.php";
?>

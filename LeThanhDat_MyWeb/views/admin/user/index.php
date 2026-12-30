<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý người dùng</h2>
    <a href="index.php?page=user&action=create" class="btn btn-primary">+ Thêm người dùng</a>
</div>

<?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash["type"]) ?>"><?= htmlspecialchars($flash["msg"]) ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="GET" action="index.php" class="card card-body bg-light mb-3">
    <input type="hidden" name="page" value="user">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label" for="keyword">Từ khóa</label>
            <input type="text" name="keyword" id="keyword" class="form-control" placeholder="Nhập họ tên, username hoặc email"
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2">
            <?php $field = "role"; $label = "Vai trò"; $selected = $role;
            $options = ["" => "Tất cả vai trò", "admin" => "admin", "staff" => "staff", "customer" => "customer"];
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-2">
            <?php $field = "status"; $label = "Trạng thái"; $selected = $status;
            $options = ["" => "Tất cả trạng thái", "1" => "Hoạt động", "0" => "Khóa"];
            require PROJECT_ROOT . "/views/admin/partials/select-field.php"; ?>
        </div>
        <div class="col-md-2">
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
            <a href="index.php?page=user" class="btn btn-secondary">Làm mới</a>
        </div>
    </div>
</form>

<p class="text-muted">Tìm thấy <?= $totalRecords ?> người dùng.</p>

<?php if (empty($users) && empty($error)): ?>
    <div class="alert alert-info">Không tìm thấy người dùng phù hợp.</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>STT</th>
                <th>Ảnh đại diện</th>
                <th>Họ tên</th>
                <th>Username</th>
                <th>Email</th>
                <th>Vai trò</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $index => $user): ?>
                <tr>
                    <td><?= $offset + $index + 1 ?></td>
                    <td>
                        <img src="<?= htmlspecialchars(imageUrl($user->avatar, "users", "default-avatar.jpg")) ?>" width="60"
                             class="img-thumbnail" alt="<?= htmlspecialchars($user->fullname) ?>">
                    </td>
                    <td><?= htmlspecialchars($user->fullname) ?></td>
                    <td><code><?= htmlspecialchars($user->username) ?></code></td>
                    <td><?= htmlspecialchars($user->email) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($user->role) ?></span></td>
                    <td>
                        <?php if ($user->status === 1): ?>
                            <span class="badge bg-success">Hoạt động</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Khóa</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="index.php?page=user&action=edit&id=<?= $user->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                        <form method="POST" action="index.php?page=user&action=delete" class="d-inline"
                              onsubmit="return confirm('Bạn có chắc muốn xóa người dùng này?');">
                            <input type="hidden" name="id" value="<?= $user->id ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
$query = ["page" => "user", "keyword" => $keyword, "role" => $role, "status" => $status, "sort" => $sort, "size" => $pageSize];
require PROJECT_ROOT . "/views/admin/partials/pagination.php";
?>

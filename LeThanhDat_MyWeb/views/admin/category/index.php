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
<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th style="width:70px;">ID</th>
                <th>Tên danh mục</th>
                <th>Slug</th>
                <th style="width:130px;">Trạng thái</th>
                <th style="width:170px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($categories)): ?>
                <tr><td colspan="5" class="text-center text-muted">Chưa có danh mục nào.</td></tr>
            <?php else: ?>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= (int)$cat->id ?></td>
                        <td><?= htmlspecialchars($cat->name) ?></td>
                        <td><code><?= htmlspecialchars($cat->slug ?? "") ?></code></td>
                        <td><?= $cat->status === 1 ? '<span class="badge bg-success">Hoạt động</span>' : '<span class="badge bg-secondary">Ngừng</span>' ?></td>
                        <td>
                            <a href="index.php?page=category&action=edit&id=<?= (int)$cat->id ?>" class="btn btn-sm btn-warning">Sửa</a>
                            <form method="POST" action="index.php?page=category&action=delete" class="d-inline" onsubmit="return confirm('Xóa danh mục này?');">
                                <input type="hidden" name="id" value="<?= (int)$cat->id ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
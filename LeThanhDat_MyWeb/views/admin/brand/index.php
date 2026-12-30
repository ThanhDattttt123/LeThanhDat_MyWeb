<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý thương hiệu</h2>
    <a href="index.php?page=brand&action=create" class="btn btn-primary">+ Thêm thương hiệu</a>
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
                <th>Tên thương hiệu</th>
                <th>Slug</th>
                <th style="width:130px;">Trạng thái</th>
                <th style="width:170px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($brands)): ?>
                <tr><td colspan="5" class="text-center text-muted">Chưa có thương hiệu nào.</td></tr>
            <?php else: ?>
                <?php foreach ($brands as$brand): ?>
                    <tr>
                        <td><?= (int)$brand->id ?></td>
                        <td><?= htmlspecialchars($brand->name) ?></td>
                        <td><code><?= htmlspecialchars($brand->slug ?? "") ?></code></td>
                        <td>
                            <?php if ($brand->status === 1): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Ngừng</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?page=brand&action=edit&id=<?= (int)$brand->id ?>" class="btn btn-sm btn-warning">Sửa</a>
                            <form method="POST" action="index.php?page=brand&action=delete" class="d-inline" onsubmit="return confirm('Xóa thương hiệu này?');">
                                <input type="hidden" name="id" value="<?= (int)$brand->id ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
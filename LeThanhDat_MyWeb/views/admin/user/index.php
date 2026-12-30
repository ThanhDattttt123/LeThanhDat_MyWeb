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

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th style="width:70px;">ID</th>
                <th>Họ tên</th>
                <th>Username</th>
                <th>Email</th>
                <th style="width:110px;">Vai trò</th>
                <th style="width:120px;">Trạng thái</th>
                <th style="width:170px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($users)): ?>
                <tr><td colspan="7" class="text-center text-muted">Chưa có người dùng nào.</td></tr>
            <?php else: ?>
                <?php foreach ($users as $u): ?>
                    <tr>
                        <td><?= (int)$u->id ?></td>
                        <td><?= htmlspecialchars($u->fullname) ?></td>
                        <td><code><?= htmlspecialchars($u->username) ?></code></td>
                        <td><?= htmlspecialchars($u->email) ?></td>
                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($u->role) ?></span></td>
                        <td>
                            <?php if ($u->status === 1): ?>
                                <span class="badge bg-success">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Khóa</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="index.php?page=user&action=edit&id=<?= (int)$u->id ?>" class="btn btn-sm btn-warning">Sửa</a>
                            <form method="POST" action="index.php?page=user&action=delete" class="d-inline" onsubmit="return confirm('Xóa người dùng này?');">
                                <input type="hidden" name="id" value="<?= (int)$u->id ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
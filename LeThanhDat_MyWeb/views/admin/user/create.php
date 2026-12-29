<h2 class="mb-3">Thêm người dùng</h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?page=user&action=store" class="card card-body" style="max-width:640px;">
    <div class="mb-3">
        <label class="form-label">Họ tên *</label>
        <input type="text" name="fullname" class="form-control" required value="<?= htmlspecialchars($old["fullname"]) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($old["username"]) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($old["email"]) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mật khẩu * (tối thiểu 6 ký tự)</label>
        <input type="password" name="password" class="form-control" required minlength="6">
    </div>
    <div class="mb-3">
        <label class="form-label">Điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($old["phone"]) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($old["address"]) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Vai trò</label>
        <select name="role" class="form-select">
            <option value="customer" <?= ($old["role"] ?? "customer") === "customer" ? "selected" : "" ?>>customer</option>
            <option value="staff" <?= ($user->role ?? $old["role"] ?? "") === "staff" ? "selected" : "" ?>>staff</option>
            <option value="admin" <?= ($old["role"] ?? "") === "admin" ? "selected" : "" ?>>admin</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= (int)$old["status"] === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= (int)$old["status"] === 0 ? "selected" : "" ?>>Khóa</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="index.php?page=user" class="btn btn-secondary">Hủy</a>
    </div>
</form>
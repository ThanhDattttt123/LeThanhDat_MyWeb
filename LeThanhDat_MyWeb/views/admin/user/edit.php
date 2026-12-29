<h2 class="mb-3">Sửa người dùng #<?= (int)$user->id ?></h2>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<form method="POST" action="index.php?page=user&action=update" class="card card-body" style="max-width:640px;">
    <input type="hidden" name="id" value="<?= (int)$user->id ?>">
    <div class="mb-3">
        <label class="form-label">Họ tên *</label>
        <input type="text" name="fullname" class="form-control" required value="<?= htmlspecialchars($user->fullname) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Username *</label>
        <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($user->username) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Email *</label>
        <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($user->email) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mật khẩu mới (để trống nếu giữ nguyên)</label>
        <input type="password" name="password" class="form-control" minlength="6">
    </div>
    <div class="mb-3">
        <label class="form-label">Điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user->phone ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user->address ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Vai trò</label>
        <select name="role" class="form-select">
            <option value="customer" <?= $user->role === "customer" ? "selected" : "" ?>>customer</option>
            <option value="staff" <?= ($user->role ?? $old["role"] ?? "") === "staff" ? "selected" : "" ?>>staff</option>
            <option value="admin" <?= $user->role === "admin" ? "selected" : "" ?>>admin</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= (int)$user->status === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= (int)$user->status === 0 ? "selected" : "" ?>>Khóa</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Cập nhật</button>
        <a href="index.php?page=user" class="btn btn-secondary">Hủy</a>
    </div>
</form>
<?php /* Các trường dùng chung cho Form thêm và sửa. Dữ liệu lấy từ đối tượng $user. */ ?>
<div class="mb-3">
    <label class="form-label" for="fullname">Họ tên *</label>
    <input type="text" name="fullname" id="fullname" class="form-control" maxlength="100" required
           value="<?= htmlspecialchars($user->fullname ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="username">Username *</label>
    <input type="text" name="username" id="username" class="form-control" maxlength="50" required minlength="3"
           value="<?= htmlspecialchars($user->username ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="email">Email *</label>
    <input type="email" name="email" id="email" class="form-control" maxlength="150" required
           value="<?= htmlspecialchars($user->email ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="password">Mật khẩu <?= $user->id === null ? "* (tối thiểu 6 ký tự)" : "mới (để trống nếu giữ nguyên)" ?></label>
    <input type="password" name="password" id="password" class="form-control" maxlength="72" minlength="6" autocomplete="new-password" <?= $user->id === null ? "required" : "" ?>>
</div>
<div class="mb-3">
    <label class="form-label" for="phone">Điện thoại</label>
    <input type="text" name="phone" id="phone" class="form-control" maxlength="20"
           value="<?= htmlspecialchars($user->phone ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="address">Địa chỉ</label>
    <input type="text" name="address" id="address" class="form-control" maxlength="255"
           value="<?= htmlspecialchars($user->address ?? "") ?>">
</div>
<div class="mb-3">
    <label class="form-label" for="role">Vai trò</label>
    <select name="role" id="role" class="form-select">
        <?php foreach (["customer", "staff", "admin"] as $role): ?>
            <option value="<?= $role ?>" <?= $user->role === $role ? "selected" : "" ?>><?= $role ?></option>
        <?php endforeach; ?>
    </select>
</div>
<div class="mb-3">
    <label class="form-label" for="status">Trạng thái</label>
    <select name="status" id="status" class="form-select">
        <option value="1" <?= $user->status === 1 ? "selected" : "" ?>>Hoạt động</option>
        <option value="0" <?= $user->status === 0 ? "selected" : "" ?>>Khóa</option>
    </select>
</div>
<?php
$imageLabel = "Ảnh đại diện (không bắt buộc)";
$imageSrc = imageUrl($user->avatar, "users", "default-avatar.jpg");
require PROJECT_ROOT . "/views/admin/partials/image-field.php";
?>

<?php
/** @var User $user */
/** @var string $error */
?>
<div class="d-flex justify-content-between align-items-center">
    <h2>Cập nhật người dùng</h2>
    <a href="index.php?page=user" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=user&action=update">
    <input type="hidden" name="id" value="<?= $user->id ?>">
    <div class="mb-3">
        <label class="form-label">Họ tên</label>
        <input type="text" name="fullname" class="form-control" value="<?= htmlspecialchars($user->fullname) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user->username) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user->email) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Mật khẩu mới (để trống nếu không đổi)</label>
        <input type="password" name="password" class="form-control" minlength="6" autocomplete="new-password">
    </div>
    <div class="mb-3">
        <label class="form-label">Số điện thoại</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user->phone ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Địa chỉ</label>
        <input type="text" name="address" class="form-control" value="<?= htmlspecialchars($user->address ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Vai trò</label>
        <select name="role" class="form-select">
        <?php foreach (["admin", "staff", "customer"] as $role): ?>
            <option value="<?= $role ?>" <?= $user->role === $role ? "selected" : "" ?>><?= $role ?></option>
        <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= $user->status === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $user->status === 0 ? "selected" : "" ?>>Bị khóa</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=user" class="btn btn-outline-secondary">Hủy</a>
</form>

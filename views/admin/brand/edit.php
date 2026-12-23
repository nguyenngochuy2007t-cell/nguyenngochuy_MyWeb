<?php
/** @var Brand $brand */
/** @var string $error */
?>
<div class="d-flex justify-content-between align-items-center">
    <h2>Cập nhật thương hiệu</h2>
    <a href="index.php?page=brand" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=brand&action=update">
    <input type="hidden" name="id" value="<?= $brand->id ?>">
    <div class="mb-3">
        <label class="form-label">Tên thương hiệu</label>
        <input type="text" name="name" class="form-control" maxlength="100" required
               value="<?= htmlspecialchars($brand->name) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" maxlength="150"
               value="<?= htmlspecialchars($brand->slug ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($brand->description ?? "") ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= $brand->status === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $brand->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=brand" class="btn btn-outline-secondary">Hủy</a>
</form>

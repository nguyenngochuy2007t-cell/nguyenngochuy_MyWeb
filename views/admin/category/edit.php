<?php
/** @var Category $category */
/** @var string $error */
?>
<div class="d-flex justify-content-between align-items-center">
    <h2>Cập nhật danh mục</h2>
    <a href="index.php?page=category" class="btn btn-outline-secondary btn-sm">← Quay lại</a>
</div>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=category&action=update">
    <input type="hidden" name="id" value="<?= $category->id ?>">
    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control" maxlength="100" required
               value="<?= htmlspecialchars($category->name) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control" maxlength="150"
               value="<?= htmlspecialchars($category->slug ?? "") ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($category->description ?? "") ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= $category->status === 1 ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= $category->status === 0 ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=category" class="btn btn-outline-secondary">Hủy</a>
</form>

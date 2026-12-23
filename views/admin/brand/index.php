<?php
/** @var Brand[] $brands */
/** @var string $error */
$messages = [
    "created" => ["success", "Thêm thương hiệu thành công."],
    "updated" => ["success", "Cập nhật thương hiệu thành công."],
    "deleted" => ["success", "Xóa thương hiệu thành công."],
    "delete_failed" => ["danger", "Không thể xóa. Thương hiệu có thể đang chứa sản phẩm."],
    "not_found" => ["danger", "Không tìm thấy thương hiệu."],
];
$mess = $messages[$_GET["mess"] ?? ""] ?? null;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Quản lý thương hiệu</h2>
        <div class="text-muted"><?= count($brands) ?> thương hiệu trong hệ thống</div>
    </div>
    <a href="index.php?page=brand&action=create" class="btn btn-primary">+ Thêm thương hiệu</a>
</div>

<?php if ($mess): ?>
    <div class="alert alert-<?= $mess[0] ?>"><?= $mess[1] ?></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="table-responsive">
<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Tên thương hiệu</th>
            <th>Slug</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($brands as $brand): ?>
        <tr>
            <td><?= $brand->id ?></td>
            <td><?= htmlspecialchars($brand->name) ?></td>
            <td><?= htmlspecialchars($brand->slug ?? "") ?></td>
            <td><?= htmlspecialchars($brand->description ?? "") ?></td>
            <td><span class="badge bg-<?= $brand->status == 1 ? "success" : "secondary" ?>"><?= $brand->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></span></td>
            <td>
                <a href="index.php?page=brand&action=edit&id=<?= $brand->id ?>"
                   class="btn btn-warning btn-sm">Sửa</a>
                <form method="POST" action="index.php?page=brand&action=delete" class="d-inline"
                      onsubmit="return confirm('Bạn có muốn xóa thương hiệu này?')">
                    <input type="hidden" name="id" value="<?= $brand->id ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

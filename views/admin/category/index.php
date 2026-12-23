<?php
/** @var Category[] $categories */
/** @var string $error */
$messages = [
    "created" => ["success", "Thêm danh mục thành công."],
    "updated" => ["success", "Cập nhật danh mục thành công."],
    "deleted" => ["success", "Xóa danh mục thành công."],
    "delete_failed" => ["danger", "Không thể xóa. Danh mục có thể đang chứa sản phẩm."],
    "not_found" => ["danger", "Không tìm thấy danh mục."],
];
$mess = $messages[$_GET["mess"] ?? ""] ?? null;
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2>Quản lý danh mục</h2>
        <div class="text-muted"><?= count($categories) ?> danh mục trong hệ thống</div>
    </div>
    <a href="index.php?page=category&action=create" class="btn btn-primary">+ Thêm danh mục</a>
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
            <th>Tên danh mục</th>
            <th>Slug</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= $category->id ?></td>
            <td><?= htmlspecialchars($category->name) ?></td>
            <td><?= htmlspecialchars($category->slug ?? "") ?></td>
            <td><?= htmlspecialchars($category->description ?? "") ?></td>
            <td><span class="badge bg-<?= $category->status == 1 ? "success" : "secondary" ?>"><?= $category->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></span></td>
            <td>
                <a href="index.php?page=category&action=edit&id=<?= $category->id ?>"
                   class="btn btn-warning btn-sm">Sửa</a>
                <form method="POST" action="index.php?page=category&action=delete" class="d-inline"
                      onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                    <input type="hidden" name="id" value="<?= $category->id ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

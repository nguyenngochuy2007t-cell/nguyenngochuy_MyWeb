<?php
/** @var Category[] $categories */
?>

<h2>Quản lý danh mục</h2>
<p>Số lượng danh mục: <?= count($categories) ?></p>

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
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= $category->id ?></td>
            <td><?= htmlspecialchars($category->name) ?></td>
            <td><?= htmlspecialchars($category->slug ?? "") ?></td>
            <td><?= $category->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

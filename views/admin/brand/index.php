<?php
/** @var Brand[] $brands */
/** @var string $error */
?>
<h2>Quản lý thương hiệu</h2>
<p>Số lượng thương hiệu: <?= count($brands) ?></p>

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
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($brands as $brand): ?>
        <tr>
            <td><?= $brand->id ?></td>
            <td><?= htmlspecialchars($brand->name) ?></td>
            <td><?= htmlspecialchars($brand->slug ?? "") ?></td>
            <td><?= $brand->status == 1 ? "Hoạt động" : "Ngừng hoạt động" ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>

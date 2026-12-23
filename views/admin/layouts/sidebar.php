<?php
$current = $_GET["page"] ?? "dashboard";
$menu = [
    "dashboard" => "Tổng quan",
    "category" => "Danh mục",
    "brand" => "Thương hiệu",
    "product" => "Sản phẩm",
    "user" => "Người dùng",
];
?>
<div class="sidebar-title">QUẢN LÝ CỬA HÀNG</div>
<?php foreach ($menu as $key => $label): ?>
    <a href="index.php?page=<?= $key ?>" class="<?= $current === $key ? "active" : "" ?>"><?= $label ?></a>
<?php endforeach; ?>

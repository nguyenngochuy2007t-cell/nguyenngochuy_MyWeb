<?php
ob_start();
echo "<h2>Trang tổng quan</h2>";
echo "<p>Nội dung trang</p>";
$content = ob_get_clean();

echo "<h1>MyShop Admin</h1>";
echo $content;
echo "<footer>Copyright MyShop</footer>";

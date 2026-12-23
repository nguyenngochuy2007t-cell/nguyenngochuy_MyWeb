<?php
// Đường dẫn URL gốc của Project
$script = str_replace("\\", "/", $_SERVER["SCRIPT_NAME"]);
$basePath = dirname($script);
if (basename($basePath) === "admin") {
    $basePath = dirname($basePath);
}
define("BASE_URL", rtrim($basePath, "/"));

// Đường dẫn tuyệt đối đến thư mục gốc
define("PROJECT_ROOT", dirname(__DIR__));
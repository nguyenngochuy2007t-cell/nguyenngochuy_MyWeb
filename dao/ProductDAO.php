<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY id DESC");
        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $p = new Product($row["name"]);
            $p->id = (int)$row["id"];
            $p->categoryId = (int)$row["category_id"];
            $p->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
            $p->sku = $row["sku"];
            $p->slug = $row["slug"];
            $p->price = (float)$row["price"];
            $p->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
            $p->quantity = (int)$row["quantity"];
            $p->image = $row["image"];
            $p->description = $row["description"];
            $p->isFeatured = (int)$row["is_featured"];
            $p->status = (int)$row["status"];
            $p->createdAt = $row["created_at"];
            $p->updatedAt = $row["updated_at"];
            $products[] = $p;
        }
        return $products;
    }
}
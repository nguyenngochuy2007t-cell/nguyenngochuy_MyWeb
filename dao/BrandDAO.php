<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    // Chuyển 1 dòng trong CSDL thành đối tượng Brand
    private function map(array $row): Brand
    {
        $brand = new Brand($row["name"]);
        $brand->id = (int)$row["id"];
        $brand->slug = $row["slug"];
        $brand->description = $row["description"];
        $brand->image = $row["image"];
        $brand->status = (int)$row["status"];
        $brand->createdAt = $row["created_at"];
        $brand->updatedAt = $row["updated_at"];
        return $brand;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM brands ORDER BY id DESC");
        $brands = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $brands[] = $this->map($row);
        }
        return $brands;
    }

    public function getById(int $id): ?Brand
    {
        $stmt = $this->conn->prepare("SELECT * FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    public function insert(Brand $brand): bool
    {
        $sql = "INSERT INTO brands (name, slug, description, status)
                VALUES (:name, :slug, :description, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status
        ]);
    }

    public function update(Brand $brand): bool
    {
        $sql = "UPDATE brands
                SET name = :name, slug = :slug,
                    description = :description, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            "name" => $brand->name,
            "slug" => $brand->slug,
            "description" => $brand->description,
            "status" => $brand->status,
            "id" => $brand->id
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM brands WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
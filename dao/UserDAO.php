<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    private function map(array $row): User
    {
        $u = new User($row["fullname"], $row["username"], $row["email"]);
        $u->id = (int)$row["id"];
        $u->passwordHash = $row["password_hash"];
        $u->phone = $row["phone"];
        $u->address = $row["address"];
        $u->avatar = $row["avatar"];
        $u->role = $row["role"];
        $u->status = (int)$row["status"];
        $u->createdAt = $row["created_at"];
        $u->updatedAt = $row["updated_at"];
        return $u;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $users = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $users[] = $this->map($row);
        }
        return $users;
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->map($row) : null;
    }

    // $password là mật khẩu gốc, được băm trước khi lưu
    public function insert(User $u, string $password): bool
    {
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :role, :status)";
        return $this->conn->prepare($sql)->execute([
            "fullname" => $u->fullname,
            "username" => $u->username,
            "email" => $u->email,
            "password_hash" => password_hash($password, PASSWORD_DEFAULT),
            "phone" => $u->phone,
            "address" => $u->address,
            "role" => $u->role,
            "status" => $u->status
        ]);
    }

    // Để trống $password nếu không đổi mật khẩu
    public function update(User $u, string $password = ""): bool
    {
        $params = [
            "fullname" => $u->fullname,
            "username" => $u->username,
            "email" => $u->email,
            "phone" => $u->phone,
            "address" => $u->address,
            "role" => $u->role,
            "status" => $u->status,
            "id" => $u->id
        ];
        $setPassword = "";
        if ($password !== "") {
            $setPassword = ", password_hash = :password_hash";
            $params["password_hash"] = password_hash($password, PASSWORD_DEFAULT);
        }
        $sql = "UPDATE users SET fullname = :fullname, username = :username, email = :email,
                phone = :phone, address = :address, role = :role, status = :status
                $setPassword WHERE id = :id";
        return $this->conn->prepare($sql)->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
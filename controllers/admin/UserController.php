<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    public function index(): void
    {
        $users = [];
        $error = "";
        try {
            $users = (new UserDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu người dùng.";
        }
        $this->render("index", "Quản lý người dùng", compact("users", "error"));
    }

    public function create(): void
    {
        $user = new User("", "", "");
        $this->render("create", "Thêm người dùng", ["user" => $user, "error" => ""]);
    }

    public function store(): void
    {
        $this->requirePost();
        $user = $this->readForm();
        $password = $_POST["password"] ?? "";
        $error = $this->validate($user, $password, true);

        if ($error === "") {
            try {
                if ((new UserDAO())->insert($user, $password)) {
                    $this->redirect("created");
                }
                $error = "Thêm người dùng không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm người dùng. Kiểm tra Username hoặc Email có bị trùng không.";
            }
        }
        $this->render("create", "Thêm người dùng", compact("user", "error"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        try {
            $user = (new UserDAO())->getById($id);
        } catch (PDOException $e) {
            $user = null;
        }
        if ($user === null) {
            $this->redirect("not_found");
        }
        $this->render("edit", "Cập nhật người dùng", ["user" => $user, "error" => ""]);
    }

    public function update(): void
    {
        $this->requirePost();
        $user = $this->readForm();
        $user->id = (int)($_POST["id"] ?? 0);
        $password = $_POST["password"] ?? "";
        $error = $this->validate($user, $password, false);

        if ($error === "") {
            try {
                $dao = new UserDAO();
                if ($dao->getById($user->id) === null) {
                    $this->redirect("not_found");
                }
                if ($dao->update($user, $password)) {
                    $this->redirect("updated");
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật. Kiểm tra Username hoặc Email có bị trùng không.";
            }
        }
        $this->render("edit", "Cập nhật người dùng", compact("user", "error"));
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (int)($_POST["id"] ?? 0);
        try {
            $mess = (new UserDAO())->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            $mess = "delete_failed";
        }
        $this->redirect($mess);
    }

    // Đọc dữ liệu từ Form thành đối tượng User
    private function readForm(): User
    {
        $user = new User(
            trim($_POST["fullname"] ?? ""),
            trim($_POST["username"] ?? ""),
            trim($_POST["email"] ?? "")
        );
        $user->phone = trim($_POST["phone"] ?? "");
        $user->address = trim($_POST["address"] ?? "");
        $user->role = $_POST["role"] ?? "customer";
        $user->status = (int)($_POST["status"] ?? 1);
        return $user;
    }

    // $isNew = true khi thêm mới (bắt buộc nhập mật khẩu)
    private function validate(User $user, string $password, bool $isNew): string
    {
        if ($user->fullname === "" || mb_strlen($user->fullname) > 100) {
            return "Họ tên bắt buộc, tối đa 100 ký tự.";
        }
        if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $user->username)) {
            return "Username từ 3-50 ký tự, chỉ gồm chữ không dấu, số và dấu gạch dưới.";
        }
        if (!filter_var($user->email, FILTER_VALIDATE_EMAIL) || strlen($user->email) > 150) {
            return "Email không hợp lệ.";
        }
        if (($isNew || $password !== "") && strlen($password) < 6) {
            return "Mật khẩu phải có ít nhất 6 ký tự.";
        }
        if (mb_strlen($user->phone) > 20 || mb_strlen($user->address) > 255) {
            return "Số điện thoại hoặc địa chỉ quá dài.";
        }
        if (!in_array($user->role, ["admin", "staff", "customer"], true)) {
            return "Vai trò không hợp lệ.";
        }
        if (!in_array($user->status, [0, 1], true)) {
            return "Trạng thái không hợp lệ.";
        }
        return "";
    }

    private function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit("Phương thức không được hỗ trợ.");
        }
    }

    private function redirect(string $mess): void
    {
        header("Location: " . BASE_URL . "/admin/index.php?page=user&mess=" . $mess);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data); // tạo biến $user, $users, $error cho View
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

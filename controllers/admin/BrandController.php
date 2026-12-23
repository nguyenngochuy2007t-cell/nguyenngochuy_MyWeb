<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    public function index(): void
    {
        $brands = [];
        $error = "";
        try {
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu thương hiệu.";
        }
        $this->render("index", "Quản lý thương hiệu", compact("brands", "error"));
    }

    public function create(): void
    {
        $brand = new Brand("");
        $this->render("create", "Thêm thương hiệu", ["brand" => $brand, "error" => ""]);
    }

    public function store(): void
    {
        $this->requirePost();
        $brand = $this->readForm();
        $error = $this->validate($brand);

        if ($error === "") {
            try {
                if ((new BrandDAO())->insert($brand)) {
                    $this->redirect("created");
                }
                $error = "Thêm thương hiệu không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm thương hiệu. Kiểm tra Slug có bị trùng không.";
            }
        }
        $this->render("create", "Thêm thương hiệu", compact("brand", "error"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        try {
            $brand = (new BrandDAO())->getById($id);
        } catch (PDOException $e) {
            $brand = null;
        }
        if ($brand === null) {
            $this->redirect("not_found");
        }
        $this->render("edit", "Cập nhật thương hiệu", ["brand" => $brand, "error" => ""]);
    }

    public function update(): void
    {
        $this->requirePost();
        $brand = $this->readForm();
        $brand->id = (int)($_POST["id"] ?? 0);
        $error = $this->validate($brand);

        if ($error === "") {
            try {
                $dao = new BrandDAO();
                if ($dao->getById($brand->id) === null) {
                    $this->redirect("not_found");
                }
                if ($dao->update($brand)) {
                    $this->redirect("updated");
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật. Kiểm tra Slug có bị trùng không.";
            }
        }
        $this->render("edit", "Cập nhật thương hiệu", compact("brand", "error"));
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (int)($_POST["id"] ?? 0);
        try {
            $mess = (new BrandDAO())->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // Thương hiệu còn sản phẩm sẽ bị khóa ngoại chặn
            $mess = "delete_failed";
        }
        $this->redirect($mess);
    }

    // Đọc dữ liệu từ Form thành đối tượng Brand
    private function readForm(): Brand
    {
        $brand = new Brand(trim($_POST["name"] ?? ""));
        $slug = trim($_POST["slug"] ?? "");
        $brand->slug = $slug !== "" ? $slug : null;
        $brand->description = trim($_POST["description"] ?? "");
        $brand->status = (int)($_POST["status"] ?? 1);
        return $brand;
    }

    // Trả về chuỗi rỗng nếu dữ liệu hợp lệ
    private function validate(Brand $brand): string
    {
        if ($brand->name === "") {
            return "Tên thương hiệu không được để trống.";
        }
        if (mb_strlen($brand->name) > 100 || mb_strlen($brand->slug ?? "") > 150) {
            return "Tên thương hiệu hoặc Slug vượt quá độ dài cho phép.";
        }
        if (!in_array($brand->status, [0, 1], true)) {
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
        header("Location: " . BASE_URL . "/admin/index.php?page=brand&mess=" . $mess);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data); // tạo biến $brand, $brands, $error cho View
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

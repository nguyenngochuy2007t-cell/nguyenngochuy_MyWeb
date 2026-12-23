<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $categories = [];
        $error = "";
        try {
            $categories = (new CategoryDAO())->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }
        $this->render("index", "Quản lý danh mục", compact("categories", "error"));
    }

    public function create(): void
    {
        $category = new Category("");
        $this->render("create", "Thêm danh mục", ["category" => $category, "error" => ""]);
    }

    public function store(): void
    {
        $this->requirePost();
        $category = $this->readForm();
        $error = $this->validate($category);

        if ($error === "") {
            try {
                if ((new CategoryDAO())->insert($category)) {
                    $this->redirect("created");
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục. Kiểm tra Slug có bị trùng không.";
            }
        }
        $this->render("create", "Thêm danh mục", compact("category", "error"));
    }

    public function edit(): void
    {
        $id = (int)($_GET["id"] ?? 0);
        try {
            $category = (new CategoryDAO())->getById($id);
        } catch (PDOException $e) {
            $category = null;
        }
        if ($category === null) {
            $this->redirect("not_found");
        }
        $this->render("edit", "Cập nhật danh mục", ["category" => $category, "error" => ""]);
    }

    public function update(): void
    {
        $this->requirePost();
        $category = $this->readForm();
        $category->id = (int)($_POST["id"] ?? 0);
        $error = $this->validate($category);

        if ($error === "") {
            try {
                $dao = new CategoryDAO();
                if ($dao->getById($category->id) === null) {
                    $this->redirect("not_found");
                }
                if ($dao->update($category)) {
                    $this->redirect("updated");
                }
                $error = "Cập nhật không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật. Kiểm tra Slug có bị trùng không.";
            }
        }
        $this->render("edit", "Cập nhật danh mục", compact("category", "error"));
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (int)($_POST["id"] ?? 0);
        try {
            $mess = (new CategoryDAO())->delete($id) ? "deleted" : "delete_failed";
        } catch (PDOException $e) {
            // Danh mục còn sản phẩm sẽ bị khóa ngoại chặn
            $mess = "delete_failed";
        }
        $this->redirect($mess);
    }

    // Đọc dữ liệu từ Form thành đối tượng Category
    private function readForm(): Category
    {
        $category = new Category(trim($_POST["name"] ?? ""));
        $slug = trim($_POST["slug"] ?? "");
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = trim($_POST["description"] ?? "");
        $category->status = (int)($_POST["status"] ?? 1);
        return $category;
    }

    // Trả về chuỗi rỗng nếu dữ liệu hợp lệ
    private function validate(Category $category): string
    {
        if ($category->name === "") {
            return "Tên danh mục không được để trống.";
        }
        if (mb_strlen($category->name) > 100 || mb_strlen($category->slug ?? "") > 150) {
            return "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        }
        if (!in_array($category->status, [0, 1], true)) {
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
        header("Location: " . BASE_URL . "/admin/index.php?page=category&mess=" . $mess);
        exit;
    }

    private function render(string $view, string $title, array $data): void
    {
        extract($data); // tạo biến $category, $categories, $error cho View
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

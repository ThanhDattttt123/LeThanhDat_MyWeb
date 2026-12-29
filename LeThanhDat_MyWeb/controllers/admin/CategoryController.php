<?php
require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController
{
    private CategoryDAO $dao;

    public function __construct()
    {
        $this->dao = new CategoryDAO();
    }

    private function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = str_replace(["đ", "Đ"], "d", $text);
        $trans = @iconv("UTF-8", "ASCII//TRANSLIT//IGNORE", $text);
        if ($trans !== false && $trans !== "") {
            $text = strtolower($trans);
        }
        $text = preg_replace("/[^a-z0-9]+/", "-", $text);
        return trim((string)$text, "-") ?: "danh-muc";
    }

    public function index(): void
    {
        $title = "Quản lý danh mục - Dento.studio";
        $categories = [];
        $error = "";
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);

        try {
            $categories = $this->dao->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách danh mục.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm danh mục - Dento.studio";
        $error = "";
        $old = ["name" => "", "slug" => "", "description" => "", "status" => 1];

        ob_start();
        require __DIR__ . "/../../views/admin/category/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=category");
            exit;
        }

        $name = trim($_POST["name"] ?? "");
        $slugInput = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

        if ($name === "") {
            $title = "Thêm danh mục - Dento.studio";
            $error = "Vui lòng nhập tên danh mục.";
            $old = ["name" => $name, "slug" => $slugInput, "description" => $description, "status" => $status];
            ob_start();
            require __DIR__ . "/../../views/admin/category/create.php";
            $content = ob_get_clean();
            require __DIR__ . "/../../views/admin/layouts/main.php";
            return;
        }

        $category = new Category($name);
        $category->slug = $this->slugify($slugInput !== "" ? $slugInput : $name);
        $category->description = $description !== "" ? $description : null;
        $category->image = null;
        $category->status = in_array($status, [0, 1], true) ? $status : 1;

        try {
            $ok = $this->dao->insert($category);
            $_SESSION["flash"] = $ok
                ? ["type" => "success", "msg" => "Thêm danh mục thành công."]
                : ["type" => "danger", "msg" => "Không thể thêm danh mục."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Lỗi CSDL khi thêm danh mục."];
        }

        header("Location: index.php?page=category");
        exit;
    }

    public function edit(): void
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=category");
            exit;
        }

        try {
            $category = $this->dao->getById($id);
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Không thể đọc thông tin danh mục."];
            header("Location: index.php?page=category");
            exit;
        }

        if (!$category) {
            $_SESSION["flash"] = ["type" => "warning", "msg" => "Danh mục không tồn tại."];
            header("Location: index.php?page=category");
            exit;
        }

        $title = "Sửa danh mục - Dento.studio";
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/category/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=category");
            exit;
        }

        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $name = trim($_POST["name"] ?? "");
        $slugInput = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

        if ($id <= 0 || $name === "") {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Dữ liệu cập nhật không hợp lệ."];
            header("Location: index.php?page=category");
            exit;
        }

        $category = new Category($name);
        $category->id = $id;
        $category->slug = $this->slugify($slugInput !== "" ? $slugInput : $name);
        $category->description = $description !== "" ? $description : null;
        $category->status = in_array($status, [0, 1], true) ? $status : 1;

        try {
            $ok = $this->dao->update($category);
            $_SESSION["flash"] = $ok
                ? ["type" => "success", "msg" => "Cập nhật danh mục thành công."]
                : ["type" => "danger", "msg" => "Không thể cập nhật danh mục."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Lỗi CSDL khi cập nhật danh mục."];
        }

        header("Location: index.php?page=category");
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=category");
            exit;
        }

        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=category");
            exit;
        }

        try {
            $deleted = $this->dao->delete($id);
            $_SESSION["flash"] = $deleted
                ? ["type" => "success", "msg" => "Đã xóa danh mục."]
                : ["type" => "warning", "msg" => "Không có bản ghi nào bị xóa."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Không thể xóa danh mục (đang được tham chiếu)."];
        }

        header("Location: index.php?page=category");
        exit;
    }
}
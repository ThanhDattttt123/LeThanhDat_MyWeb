<?php
require_once __DIR__ . "/../../dao/BrandDAO.php";

class BrandController
{
    private BrandDAO $dao;

    public function __construct()
    {
        $this->dao = new BrandDAO();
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
        return trim((string)$text, "-") ?: "thuong-hieu";
    }

    public function index(): void
    {
        $title = "Quản lý thương hiệu - Dento.studio";
        $brands = [];
        $error = "";
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);

        try {
            $brands = $this->dao->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách thương hiệu.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/brand/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm thương hiệu - Dento.studio";
        $error = "";
        $old = ["name" => "", "slug" => "", "description" => "", "status" => 1];

        ob_start();
        require __DIR__ . "/../../views/admin/brand/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=brand");
            exit;
        }

        $name = trim($_POST["name"] ?? "");
        $slugInput = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

        if ($name === "") {
            $title = "Thêm thương hiệu - Dento.studio";
            $error = "Vui lòng nhập tên thương hiệu.";
            $old = ["name" => $name, "slug" => $slugInput, "description" => $description, "status" => $status];
            ob_start();
            require __DIR__ . "/../../views/admin/brand/create.php";
            $content = ob_get_clean();
            require __DIR__ . "/../../views/admin/layouts/main.php";
            return;
        }

        $brand = new Brand($name);
        $brand->slug = $this->slugify($slugInput !== "" ? $slugInput : $name);
        $brand->description = $description !== "" ? $description : null;
        $brand->image = null;
        $brand->status = in_array($status, [0, 1], true) ? $status : 1;

        try {
            $ok = $this->dao->insert($brand);
            $_SESSION["flash"] = $ok
                ? ["type" => "success", "msg" => "Thêm thương hiệu thành công."]
                : ["type" => "danger", "msg" => "Không thể thêm thương hiệu."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Lỗi CSDL khi thêm thương hiệu."];
        }

        header("Location: index.php?page=brand");
        exit;
    }

    public function edit(): void
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=brand");
            exit;
        }

        try {
            $brand = $this->dao->getById($id);
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Không thể đọc thông tin thương hiệu."];
            header("Location: index.php?page=brand");
            exit;
        }

        if (!$brand) {
            $_SESSION["flash"] = ["type" => "warning", "msg" => "Thương hiệu không tồn tại."];
            header("Location: index.php?page=brand");
            exit;
        }

        $title = "Sửa thương hiệu - Dento.studio";
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/brand/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=brand");
            exit;
        }

        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $name = trim($_POST["name"] ?? "");
        $slugInput = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

        if ($id <= 0 || $name === "") {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Dữ liệu cập nhật không hợp lệ."];
            header("Location: index.php?page=brand");
            exit;
        }

        $brand = new Brand($name);
        $brand->id = $id;
        $brand->slug = $this->slugify($slugInput !== "" ? $slugInput : $name);
        $brand->description = $description !== "" ? $description : null;
        $brand->status = in_array($status, [0, 1], true) ? $status : 1;

        try {
            $ok = $this->dao->update($brand);
            $_SESSION["flash"] = $ok
                ? ["type" => "success", "msg" => "Cập nhật thương hiệu thành công."]
                : ["type" => "danger", "msg" => "Không thể cập nhật thương hiệu."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Lỗi CSDL khi cập nhật thương hiệu."];
        }

        header("Location: index.php?page=brand");
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=brand");
            exit;
        }

        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=brand");
            exit;
        }

        try {
            $deleted = $this->dao->delete($id);
            $_SESSION["flash"] = $deleted
                ? ["type" => "success", "msg" => "Đã xóa thương hiệu."]
                : ["type" => "warning", "msg" => "Không có bản ghi nào bị xóa."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Không thể xóa thương hiệu (đang được tham chiếu)."];
        }

        header("Location: index.php?page=brand");
        exit;
    }
}
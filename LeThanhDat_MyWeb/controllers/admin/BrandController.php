<?php
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class BrandController
{
    private const IMAGE_FOLDER = PROJECT_ROOT . "/uploads/brands";

    private BrandDAO $dao;

    public function __construct()
    {
        $this->dao = new BrandDAO();
    }

    public function index(): void
    {
        $title = "Quản lý thương hiệu - Dento.Studio";
        $brands = [];
        $error = "";
        $totalRecords = 0;
        $totalPages = 0;
        $currentPage = 1;
        $offset = 0;
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);

        $keyword = inputString($_GET, "keyword");
        $status = inputString($_GET, "status");
        $sort = inputString($_GET, "sort", "newest");
        $pageSize = inputPageSize();

        try {
            $totalRecords = $this->dao->countSearch($keyword, $status);
            [$currentPage, $totalPages, $offset] = paginate($totalRecords, $pageSize);
            $brands = $this->dao->search($keyword, $status, $sort, $pageSize, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách thương hiệu.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $this->showForm("create", new Brand(""));
    }

    public function store(): void
    {
        $this->requirePost();
        $brand = new Brand("");
        $this->save($brand, "create");
    }

    public function edit(): void
    {
        $this->showForm("edit", $this->findOrRedirect((int)inputString($_GET, "id")));
    }

    public function update(): void
    {
        $this->requirePost();
        $brand = $this->findOrRedirect((int)inputString($_POST, "id"));
        $this->save($brand, "edit");
    }

    public function delete(): void
    {
        $this->requirePost();
        $brand = $this->findOrRedirect((int)inputString($_POST, "id"));

        try {
            $this->dao->delete($brand->id);
        } catch (PDOException $e) {
            $this->redirect("danger", $e->getCode() === "23000"
                ? "Không thể xóa thương hiệu vì đang có sản phẩm sử dụng."
                : "Không thể xóa thương hiệu.");
        }

        deleteImage($brand->image, self::IMAGE_FOLDER);
        $this->redirect("success", "Đã xóa thương hiệu.");
    }

    /** Nhận dữ liệu Form, kiểm tra và lưu; dùng chung cho store() và update(). */
    private function save(Brand $brand, string $view): void
    {
        $isNew = $brand->id === null;
        $oldImage = $brand->image;
        $newImage = null;

        $brand->name = inputString($_POST, "name");
        $slug = inputString($_POST, "slug");
        $brand->slug = slugify($slug !== "" ? $slug : $brand->name, "thuong-hieu");
        $brand->description = inputString($_POST, "description") ?: null;
        $brand->status = inputString($_POST, "status", "1") === "0" ? 0 : 1;

        try {
            $error = $this->validate($brand);
            if ($error === "") {
                $newImage = uploadImage($_FILES["image"] ?? null, self::IMAGE_FOLDER);
                $brand->image = $newImage ?? $oldImage;

                $ok = $isNew ? $this->dao->insert($brand) : $this->dao->update($brand);
                if ($ok) {
                    if ($newImage !== null) {
                        deleteImage($oldImage, self::IMAGE_FOLDER);
                    }
                    $this->redirect("success", $isNew ? "Thêm thương hiệu thành công." : "Cập nhật thương hiệu thành công.");
                }
                $error = "Không thể lưu thương hiệu.";
            }
        } catch (PDOException $e) {
            $error = $e->getCode() === "23000" ? "Slug đã được sử dụng." : "Lỗi CSDL khi lưu thương hiệu.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        // Lưu thất bại: xóa ảnh mới, giữ ảnh cũ và hiển thị lại Form
        deleteImage($newImage, self::IMAGE_FOLDER);
        $brand->image = $oldImage;
        $this->showForm($view, $brand, $error);
    }

    private function validate(Brand $brand): string
    {
        if ($brand->name === "") {
            return "Vui lòng nhập tên thương hiệu.";
        }
        if (mb_strlen($brand->name) > 100) {
            return "Tên thương hiệu không vượt quá 100 ký tự.";
        }
        if (strlen($brand->slug) > 150) {
            return "Slug không vượt quá 150 ký tự.";
        }
        if ($this->dao->slugExists($brand->slug, $brand->id ?? 0)) {
            return "Slug \"" . $brand->slug . "\" đã được sử dụng.";
        }
        return "";
    }

    private function findOrRedirect(int $id): Brand
    {
        try {
            $brand = $this->dao->getById($id);
        } catch (PDOException $e) {
            $this->redirect("danger", "Không thể đọc thông tin thương hiệu.");
        }
        return $brand ?? $this->redirect("warning", "Thương hiệu không tồn tại.");
    }

    private function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            header("Allow: POST");
            exit("Phương thức không được hỗ trợ.");
        }
    }

    private function redirect(string $type, string $msg): never
    {
        $_SESSION["flash"] = ["type" => $type, "msg" => $msg];
        header("Location: index.php?page=brand");
        exit;
    }

    private function showForm(string $view, Brand $brand, string $error = ""): void
    {
        $title = ($view === "create" ? "Thêm thương hiệu" : "Sửa thương hiệu") . " - Dento.Studio";
        ob_start();
        require PROJECT_ROOT . "/views/admin/brand/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

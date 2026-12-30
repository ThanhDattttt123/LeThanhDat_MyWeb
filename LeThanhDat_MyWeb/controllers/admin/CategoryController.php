<?php
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";

class CategoryController
{
    private const IMAGE_FOLDER = PROJECT_ROOT . "/uploads/categories";

    private CategoryDAO $dao;

    public function __construct()
    {
        $this->dao = new CategoryDAO();
    }

    public function index(): void
    {
        $title = "Quản lý danh mục - Dento.Studio";
        $categories = [];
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
            $categories = $this->dao->search($keyword, $status, $sort, $pageSize, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách danh mục.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/category/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $this->showForm("create", new Category(""));
    }

    public function store(): void
    {
        $this->requirePost();
        $category = new Category("");
        $this->save($category, "create");
    }

    public function edit(): void
    {
        $this->showForm("edit", $this->findOrRedirect((int)inputString($_GET, "id")));
    }

    public function update(): void
    {
        $this->requirePost();
        $category = $this->findOrRedirect((int)inputString($_POST, "id"));
        $this->save($category, "edit");
    }

    public function delete(): void
    {
        $this->requirePost();
        $category = $this->findOrRedirect((int)inputString($_POST, "id"));

        try {
            $this->dao->delete($category->id);
        } catch (PDOException $e) {
            $this->redirect("danger", $e->getCode() === "23000"
                ? "Không thể xóa danh mục vì đang có sản phẩm sử dụng."
                : "Không thể xóa danh mục.");
        }

        deleteImage($category->image, self::IMAGE_FOLDER);
        $this->redirect("success", "Đã xóa danh mục.");
    }

    /** Nhận dữ liệu Form, kiểm tra và lưu; dùng chung cho store() và update(). */
    private function save(Category $category, string $view): void
    {
        $isNew = $category->id === null;
        $oldImage = $category->image;
        $newImage = null;

        $category->name = inputString($_POST, "name");
        $slug = inputString($_POST, "slug");
        $category->slug = slugify($slug !== "" ? $slug : $category->name, "danh-muc");
        $category->description = inputString($_POST, "description") ?: null;
        $category->status = inputString($_POST, "status", "1") === "0" ? 0 : 1;

        try {
            $error = $this->validate($category);
            if ($error === "") {
                $newImage = uploadImage($_FILES["image"] ?? null, self::IMAGE_FOLDER);
                $category->image = $newImage ?? $oldImage;

                $ok = $isNew ? $this->dao->insert($category) : $this->dao->update($category);
                if ($ok) {
                    if ($newImage !== null) {
                        deleteImage($oldImage, self::IMAGE_FOLDER);
                    }
                    $this->redirect("success", $isNew ? "Thêm danh mục thành công." : "Cập nhật danh mục thành công.");
                }
                $error = "Không thể lưu danh mục.";
            }
        } catch (PDOException $e) {
            $error = $e->getCode() === "23000" ? "Slug đã được sử dụng." : "Lỗi CSDL khi lưu danh mục.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        // Lưu thất bại: xóa ảnh mới, giữ ảnh cũ và hiển thị lại Form
        deleteImage($newImage, self::IMAGE_FOLDER);
        $category->image = $oldImage;
        $this->showForm($view, $category, $error);
    }

    private function validate(Category $category): string
    {
        if ($category->name === "") {
            return "Vui lòng nhập tên danh mục.";
        }
        if (mb_strlen($category->name) > 100) {
            return "Tên danh mục không vượt quá 100 ký tự.";
        }
        if (strlen($category->slug) > 150) {
            return "Slug không vượt quá 150 ký tự.";
        }
        if ($this->dao->slugExists($category->slug, $category->id ?? 0)) {
            return "Slug \"" . $category->slug . "\" đã được sử dụng.";
        }
        return "";
    }

    private function findOrRedirect(int $id): Category
    {
        try {
            $category = $this->dao->getById($id);
        } catch (PDOException $e) {
            $this->redirect("danger", "Không thể đọc thông tin danh mục.");
        }
        return $category ?? $this->redirect("warning", "Danh mục không tồn tại.");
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
        header("Location: index.php?page=category");
        exit;
    }

    private function showForm(string $view, Category $category, string $error = ""): void
    {
        $title = ($view === "create" ? "Thêm danh mục" : "Sửa danh mục") . " - Dento.Studio";
        ob_start();
        require PROJECT_ROOT . "/views/admin/category/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

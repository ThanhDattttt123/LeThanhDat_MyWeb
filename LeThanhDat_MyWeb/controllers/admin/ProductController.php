<?php
require_once PROJECT_ROOT . "/dao/ProductDAO.php";
require_once PROJECT_ROOT . "/dao/CategoryDAO.php";
require_once PROJECT_ROOT . "/dao/BrandDAO.php";

class ProductController
{
    private const IMAGE_FOLDER = PROJECT_ROOT . "/uploads/products";

    public function index(): void
    {
        $title = "Quản lý sản phẩm - Dento.Studio";
        $products = [];
        $categories = [];
        $brands = [];
        $error = "";
        $totalRecords = 0;
        $totalPages = 0;
        $currentPage = 1;
        $offset = 0;

        // 1. Nhận các điều kiện tìm kiếm
        $keyword = inputString($_GET, "keyword");
        $categoryId = (int)inputString($_GET, "category_id");
        $brandId = (int)inputString($_GET, "brand_id");
        $status = inputString($_GET, "status");
        $sort = inputString($_GET, "sort", "newest");
        $pageSize = inputPageSize();

        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();

            // 2. Đếm tổng số sản phẩm và tính phân trang
            $productDAO = new ProductDAO();
            $totalRecords = $productDAO->countProducts($keyword, $categoryId, $brandId, $status);
            [$currentPage, $totalPages, $offset] = paginate($totalRecords, $pageSize);

            // 3. Lấy danh sách sản phẩm của trang hiện tại
            $products = $productDAO->search($keyword, $categoryId, $brandId, $status, $sort, $pageSize, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách sản phẩm.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $this->showForm("create", $this->readForm([]));
    }

    public function store(): void
    {
        $this->requirePost();
        $old = $this->readForm($_POST);
        $error = "";
        $newImage = null;

        try {
            $productDAO = new ProductDAO();
            $error = $this->validate($old, $productDAO);

            if ($error === "") {
                $product = new Product($old["name"]);
                $this->fillProduct($product, $old);
                $newImage = uploadImage($_FILES["image"] ?? null, self::IMAGE_FOLDER);
                $product->image = $newImage;

                if ($productDAO->insert($product)) {
                    $this->redirect("created");
                }
                $error = "Thêm sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = $this->databaseError($e, "Không thể lưu sản phẩm vào CSDL.");
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        // Thêm thất bại: xóa ảnh vừa Upload
        deleteImage($newImage, self::IMAGE_FOLDER);

        $this->showForm("create", $old, $error);
    }

    public function edit(): void
    {
        $id = (int)inputString($_GET, "id");
        try {
            $product = $id > 0 ? (new ProductDAO())->getById($id) : null;
        } catch (PDOException $e) {
            $this->redirect("load_failed");
        }
        if ($product === null) {
            $this->redirect("not_found");
        }

        $this->showForm("edit", [
            "name" => $product->name,
            "sku" => $product->sku ?? "",
            "slug" => $product->slug ?? "",
            "category_id" => (string)$product->categoryId,
            "brand_id" => (string)($product->brandId ?? ""),
            "price" => (string)$product->price,
            "sale_price" => (string)($product->salePrice ?? ""),
            "quantity" => (string)$product->quantity,
            "description" => $product->description ?? "",
            "is_featured" => $product->isFeatured,
            "status" => (string)$product->status,
        ], "", $product);
    }

    public function update(): void
    {
        $this->requirePost();
        $id = (int)inputString($_POST, "id");
        $old = $this->readForm($_POST);
        $error = "";

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
        } catch (PDOException $e) {
            $this->redirect("load_failed");
        }
        if ($product === null) {
            $this->redirect("not_found");
        }

        $oldImage = $product->image; // tên ảnh cũ lấy từ CSDL, không lấy từ Form
        $newImage = null;

        try {
            $error = $this->validate($old, $productDAO, $id);

            if ($error === "") {
                $this->fillProduct($product, $old);
                $newImage = uploadImage($_FILES["image"] ?? null, self::IMAGE_FOLDER);
                $product->image = $newImage ?? $oldImage;

                if ($productDAO->update($product)) {
                    // CSDL đã cập nhật xong mới xóa ảnh cũ
                    if ($newImage !== null) {
                        deleteImage($oldImage, self::IMAGE_FOLDER);
                    }
                    $this->redirect("updated");
                }
                $error = "Cập nhật sản phẩm không thành công.";
            }
        } catch (PDOException $e) {
            $error = $this->databaseError($e, "Không thể cập nhật dữ liệu.");
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        // Cập nhật thất bại: xóa ảnh mới, giữ ảnh cũ
        deleteImage($newImage, self::IMAGE_FOLDER);
        $product->image = $oldImage;

        $this->showForm("edit", $old, $error, $product);
    }

    public function delete(): void
    {
        $this->requirePost();
        $id = (int)inputString($_POST, "id");

        try {
            $productDAO = new ProductDAO();
            $product = $productDAO->getById($id);
            if ($product === null || !$productDAO->delete($id)) {
                $this->redirect("not_found");
            }
        } catch (PDOException $e) {
            // 23000: vi phạm ràng buộc, ví dụ sản phẩm đang được bảng khác tham chiếu
            $this->redirect($e->getCode() === "23000" ? "in_use" : "delete_failed");
        }

        deleteImage($product->image, self::IMAGE_FOLDER);
        $this->redirect("deleted");
    }

    // ----- Các phương thức dùng chung -----

    /** Chỉ chấp nhận Request POST. */
    private function requirePost(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            header("Allow: POST");
            exit("Phương thức không được hỗ trợ.");
        }
    }

    private function redirect(string $mess): never
    {
        header("Location: index.php?page=product&mess=" . $mess);
        exit;
    }

    /** Đọc dữ liệu Form; giữ nguyên dạng chuỗi để hiển thị lại khi có lỗi. */
    private function readForm(array $source): array
    {
        return [
            "name" => inputString($source, "name"),
            "sku" => inputString($source, "sku"),
            "slug" => inputString($source, "slug"),
            "category_id" => inputString($source, "category_id"),
            "brand_id" => inputString($source, "brand_id"),
            "price" => inputString($source, "price"),
            "sale_price" => inputString($source, "sale_price"),
            "quantity" => inputString($source, "quantity", "0"),
            "description" => inputString($source, "description"),
            "is_featured" => isset($source["is_featured"]) ? 1 : 0,
            "status" => inputString($source, "status", "1"),
        ];
    }

    /**
     * Kiểm tra dữ liệu, dùng chung cho store() và update().
     * Trả về thông báo lỗi, hoặc chuỗi rỗng nếu hợp lệ.
     */
    private function validate(array $data, ProductDAO $productDAO, int $excludeId = 0): string
    {
        $maxPrice = 9999999999.99; // DECIMAL(12,2)
        $isPrice = static fn(string $v): bool => is_numeric($v) && $v >= 0 && $v <= $maxPrice;
        $isInt = static fn(string $v, int $min): bool => filter_var(
            $v,
            FILTER_VALIDATE_INT,
            ["options" => ["min_range" => $min, "max_range" => 2147483647]]
        ) !== false;

        if ($data["name"] === "") {
            return "Tên sản phẩm không được để trống.";
        }
        if (mb_strlen($data["name"]) > 200) {
            return "Tên sản phẩm không vượt quá 200 ký tự.";
        }
        if (mb_strlen($data["sku"]) > 50) {
            return "SKU không vượt quá 50 ký tự.";
        }
        if (mb_strlen($data["slug"]) > 250) {
            return "Slug không vượt quá 250 ký tự.";
        }
        if (!$isInt($data["category_id"], 1)) {
            return "Vui lòng chọn danh mục.";
        }
        if ($data["brand_id"] !== "" && !$isInt($data["brand_id"], 1)) {
            return "Thương hiệu không hợp lệ.";
        }
        if (!$isPrice($data["price"])) {
            return "Giá bán không hợp lệ.";
        }
        if ($data["sale_price"] !== ""
            && (!$isPrice($data["sale_price"]) || (float)$data["sale_price"] >= (float)$data["price"])) {
            return "Giá khuyến mãi phải là số không âm và nhỏ hơn giá bán.";
        }
        if (!$isInt($data["quantity"], 0)) {
            return "Tồn kho phải là số nguyên không âm.";
        }
        if (!in_array($data["status"], ["0", "1"], true)) {
            return "Trạng thái không hợp lệ.";
        }

        // Các điều kiện cần truy vấn CSDL
        if ((new CategoryDAO())->getById((int)$data["category_id"]) === null) {
            return "Danh mục không tồn tại.";
        }
        if ($data["brand_id"] !== "" && (new BrandDAO())->getById((int)$data["brand_id"]) === null) {
            return "Thương hiệu không tồn tại.";
        }
        if ($data["sku"] !== "" && $productDAO->skuExists($data["sku"], $excludeId)) {
            return "SKU đã được sử dụng.";
        }
        if ($data["slug"] !== "" && $productDAO->slugExists($data["slug"], $excludeId)) {
            return "Slug đã được sử dụng.";
        }
        return "";
    }

    /** Gán dữ liệu đã hợp lệ vào đối tượng Product. */
    private function fillProduct(Product $product, array $data): void
    {
        $product->name = $data["name"];
        $product->sku = $data["sku"] !== "" ? $data["sku"] : null;
        $product->slug = $data["slug"] !== "" ? $data["slug"] : null;
        $product->categoryId = (int)$data["category_id"];
        $product->brandId = $data["brand_id"] !== "" ? (int)$data["brand_id"] : null;
        $product->price = (float)$data["price"];
        $product->salePrice = $data["sale_price"] !== "" ? (float)$data["sale_price"] : null;
        $product->quantity = (int)$data["quantity"];
        $product->description = $data["description"] !== "" ? $data["description"] : null;
        $product->isFeatured = $data["is_featured"];
        $product->status = (int)$data["status"];
    }

    private function databaseError(PDOException $e, string $default): string
    {
        return $e->getCode() === "23000"
            ? "Dữ liệu bị trùng (SKU, Slug) hoặc danh mục, thương hiệu không còn tồn tại."
            : $default;
    }

    /** Hiển thị Form thêm (create) hoặc cập nhật (edit) trong Layout Admin. */
    private function showForm(string $view, array $old, string $error = "", ?Product $product = null): void
    {
        $title = ($view === "create" ? "Thêm sản phẩm" : "Cập nhật sản phẩm") . " - Dento.Studio";
        $categories = [];
        $brands = [];
        try {
            $categories = (new CategoryDAO())->getAll();
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $e) {
            $error = trim($error . " Không thể tải dữ liệu danh mục, thương hiệu.");
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/product/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

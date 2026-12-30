<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    // Câu SELECT dùng chung: lấy sản phẩm kèm tên danh mục và thương hiệu
    private const SELECT_SQL = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id";

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    /** Ánh xạ một dòng dữ liệu thành đối tượng Product. */
    private function mapRow(array $row): Product
    {
        $p = new Product($row["name"], (int)$row["category_id"]);
        $p->id = (int)$row["id"];
        $p->brandId = $row["brand_id"] !== null ? (int)$row["brand_id"] : null;
        $p->sku = $row["sku"];
        $p->slug = $row["slug"];
        $p->price = (float)$row["price"];
        $p->salePrice = $row["sale_price"] !== null ? (float)$row["sale_price"] : null;
        $p->quantity = (int)$row["quantity"];
        $p->image = $row["image"];
        $p->description = $row["description"];
        $p->isFeatured = (int)$row["is_featured"];
        $p->status = (int)$row["status"];
        $p->createdAt = $row["created_at"];
        $p->updatedAt = $row["updated_at"];
        $p->categoryName = $row["category_name"];
        $p->brandName = $row["brand_name"];
        return $p;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query(self::SELECT_SQL . " ORDER BY p.id DESC");
        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $this->mapRow($row);
        }
        return $products;
    }

    /** Tìm kiếm, lọc, sắp xếp và phân trang sản phẩm. */
    public function search(
        string $keyword = "",
        int $categoryId = 0,
        int $brandId = 0,
        string $status = "",
        string $sort = "newest",
        int $limit = 10,
        int $offset = 0
    ): array {
        [$where, $params] = $this->buildFilter($keyword, $categoryId, $brandId, $status);

        // Chỉ dùng các tiêu chí khai báo sẵn, không ghép trực tiếp dữ liệu từ URL vào SQL
        $sortOptions = [
            "newest" => "p.id DESC",
            "name_asc" => "p.name ASC, p.id DESC",
            "name_desc" => "p.name DESC, p.id DESC",
            "price_asc" => "p.price ASC, p.id DESC",
            "price_desc" => "p.price DESC, p.id DESC",
            "stock_desc" => "p.quantity DESC, p.id DESC",
        ];
        $orderBy = $sortOptions[$sort] ?? $sortOptions["newest"];

        $stmt = $this->conn->prepare(
            self::SELECT_SQL . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = $this->mapRow($row);
        }
        return $products;
    }

    /** Đếm số sản phẩm thỏa điều kiện tìm kiếm. */
    public function countProducts(
        string $keyword = "",
        int $categoryId = 0,
        int $brandId = 0,
        string $status = ""
    ): int {
        [$where, $params] = $this->buildFilter($keyword, $categoryId, $brandId, $status);
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM products p" . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /** Tạo mệnh đề WHERE dùng chung cho search() và countProducts(). */
    private function buildFilter(string $keyword, int $categoryId, int $brandId, string $status): array
    {
        $where = " WHERE 1 = 1";
        $params = [];
        if ($keyword !== "") {
            $where .= " AND (p.name LIKE :name OR p.sku LIKE :sku)";
            $params["name"] = likePattern($keyword);
            $params["sku"] = likePattern($keyword);
        }
        if ($categoryId > 0) {
            $where .= " AND p.category_id = :category_id";
            $params["category_id"] = $categoryId;
        }
        if ($brandId > 0) {
            $where .= " AND p.brand_id = :brand_id";
            $params["brand_id"] = $brandId;
        }
        if (in_array($status, ["0", "1"], true)) {
            $where .= " AND p.status = :status";
            $params["status"] = (int)$status;
        }
        return [$where, $params];
    }

    public function getById(int $id): ?Product
    {
        $stmt = $this->conn->prepare(self::SELECT_SQL . " WHERE p.id = :id LIMIT 1");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    /** Kiểm tra trùng SKU, bỏ qua sản phẩm có ID là $excludeId (dùng khi cập nhật). */
    public function skuExists(string $sku, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM products WHERE sku = :sku AND id <> :id");
        $stmt->execute(["sku" => $sku, "id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Kiểm tra trùng Slug, bỏ qua sản phẩm có ID là $excludeId (dùng khi cập nhật). */
    public function slugExists(string $slug, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM products WHERE slug = :slug AND id <> :id");
        $stmt->execute(["slug" => $slug, "id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function insert(Product $product): bool
    {
        $sql = "INSERT INTO products (name, sku, slug, category_id, brand_id, price, sale_price,
                                      quantity, image, description, is_featured, status)
                VALUES (:name, :sku, :slug, :category_id, :brand_id, :price, :sale_price,
                        :quantity, :image, :description, :is_featured, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($this->toParams($product));
    }

    public function update(Product $product): bool
    {
        $sql = "UPDATE products SET
                    name = :name,
                    sku = :sku,
                    slug = :slug,
                    category_id = :category_id,
                    brand_id = :brand_id,
                    price = :price,
                    sale_price = :sale_price,
                    quantity = :quantity,
                    image = :image,
                    description = :description,
                    is_featured = :is_featured,
                    status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($this->toParams($product) + ["id" => $product->id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    /** Các tham số dùng chung cho insert() và update(). */
    private function toParams(Product $product): array
    {
        return [
            "name" => $product->name,
            "sku" => $product->sku,
            "slug" => $product->slug,
            "category_id" => $product->categoryId,
            "brand_id" => $product->brandId,
            "price" => $product->price,
            "sale_price" => $product->salePrice,
            "quantity" => $product->quantity,
            "image" => $product->image,
            "description" => $product->description,
            "is_featured" => $product->isFeatured,
            "status" => $product->status,
        ];
    }
}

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

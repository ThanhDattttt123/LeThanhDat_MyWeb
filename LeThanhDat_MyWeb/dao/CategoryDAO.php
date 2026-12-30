<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Category.php";

class CategoryDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    /** Ánh xạ một dòng dữ liệu thành đối tượng Category. */
    private function mapRow(array $row): Category
    {
        $category = new Category($row["name"]);
        $category->id = (int)$row["id"];
        $category->slug = $row["slug"];
        $category->description = $row["description"];
        $category->image = $row["image"];
        $category->status = (int)$row["status"];
        $category->createdAt = $row["created_at"];
        $category->updatedAt = $row["updated_at"];
        return $category;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM categories ORDER BY id DESC");
        return array_map([$this, "mapRow"], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getById(int $id): ?Category
    {
        $stmt = $this->conn->prepare("SELECT * FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    /** Tìm kiếm, lọc, sắp xếp và phân trang. */
    public function search(string $keyword, string $status, string $sort, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildFilter($keyword, $status);
        $sortOptions = [
            "newest" => "id DESC",
            "name_asc" => "name ASC, id DESC",
            "name_desc" => "name DESC, id DESC",
        ];
        $orderBy = $sortOptions[$sort] ?? $sortOptions["newest"];

        $stmt = $this->conn->prepare(
            "SELECT * FROM categories" . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([$this, "mapRow"], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function countSearch(string $keyword, string $status): int
    {
        [$where, $params] = $this->buildFilter($keyword, $status);
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM categories" . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /** Tạo mệnh đề WHERE dùng chung cho search() và countSearch(). */
    private function buildFilter(string $keyword, string $status): array
    {
        $where = " WHERE 1 = 1";
        $params = [];
        if ($keyword !== "") {
            $where .= " AND (name LIKE :name OR slug LIKE :slug)";
            $params["name"] = likePattern($keyword);
            $params["slug"] = likePattern($keyword);
        }
        if (in_array($status, ["0", "1"], true)) {
            $where .= " AND status = :status";
            $params["status"] = $status;
        }
        return [$where, $params];
    }

    /** Kiểm tra trùng Slug, bỏ qua bản ghi có ID là $excludeId (dùng khi cập nhật). */
    public function slugExists(string $slug, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM categories WHERE slug = :slug AND id <> :id");
        $stmt->execute(["slug" => $slug, "id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function insert(Category $category): bool
    {
        $sql = "INSERT INTO categories (name, slug, description, image, status)
                VALUES (:name, :slug, :description, :image, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":name" => $category->name,
            ":slug" => $category->slug,
            ":description" => $category->description,
            ":image" => $category->image,
            ":status" => $category->status,
        ]);
    }

    public function update(Category $category): bool
    {
        $sql = "UPDATE categories
                SET name = :name, slug = :slug, description = :description,
                    image = :image, status = :status
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":id" => $category->id,
            ":name" => $category->name,
            ":slug" => $category->slug,
            ":description" => $category->description,
            ":image" => $category->image,
            ":status" => $category->status,
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM categories WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
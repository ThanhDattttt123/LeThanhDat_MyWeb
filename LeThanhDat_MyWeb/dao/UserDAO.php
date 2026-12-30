<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/User.php";

class UserDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    /** Ánh xạ một dòng dữ liệu thành đối tượng User. */
    private function mapRow(array $row): User
    {
        $u = new User($row["fullname"], $row["username"], $row["email"]);
        $u->id = (int)$row["id"];
        $u->passwordHash = $row["password_hash"];
        $u->phone = $row["phone"];
        $u->address = $row["address"];
        $u->avatar = $row["avatar"];
        $u->role = $row["role"];
        $u->status = (int)$row["status"];
        $u->createdAt = $row["created_at"];
        $u->updatedAt = $row["updated_at"];
        return $u;
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        return array_map([$this, "mapRow"], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ? $this->mapRow($row) : null;
    }

    /** Tìm kiếm, lọc, sắp xếp và phân trang. */
    public function search(string $keyword, string $role, string $status, string $sort, int $limit, int $offset): array
    {
        [$where, $params] = $this->buildFilter($keyword, $role, $status);
        $sortOptions = [
            "newest" => "id DESC",
            "name_asc" => "fullname ASC, id DESC",
            "name_desc" => "fullname DESC, id DESC",
        ];
        $orderBy = $sortOptions[$sort] ?? $sortOptions["newest"];

        $stmt = $this->conn->prepare(
            "SELECT * FROM users" . $where . " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset"
        );
        foreach ($params as $key => $value) {
            $stmt->bindValue(":" . $key, $value);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();
        return array_map([$this, "mapRow"], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function countSearch(string $keyword, string $role, string $status): int
    {
        [$where, $params] = $this->buildFilter($keyword, $role, $status);
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users" . $where);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    /** Tạo mệnh đề WHERE dùng chung cho search() và countSearch(). */
    private function buildFilter(string $keyword, string $role, string $status): array
    {
        $where = " WHERE 1 = 1";
        $params = [];
        if ($keyword !== "") {
            $where .= " AND (fullname LIKE :fullname OR username LIKE :username OR email LIKE :email)";
            $params["fullname"] = likePattern($keyword);
            $params["username"] = likePattern($keyword);
            $params["email"] = likePattern($keyword);
        }
        if (in_array($role, ["admin", "staff", "customer"], true)) {
            $where .= " AND role = :role";
            $params["role"] = $role;
        }
        if (in_array($status, ["0", "1"], true)) {
            $where .= " AND status = :status";
            $params["status"] = $status;
        }
        return [$where, $params];
    }

    /** Kiểm tra trùng username, bỏ qua người dùng có ID là $excludeId. */
    public function usernameExists(string $username, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE username = :username AND id <> :id");
        $stmt->execute(["username" => $username, "id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    /** Kiểm tra trùng email, bỏ qua người dùng có ID là $excludeId. */
    public function emailExists(string $email, int $excludeId = 0): bool
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE email = :email AND id <> :id");
        $stmt->execute(["email" => $email, "id" => $excludeId]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public function insert(User $user): bool
    {
        $hash = password_hash($user->passwordHash, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (fullname, username, email, password_hash, phone, address, avatar, role, status)
                VALUES (:fullname, :username, :email, :password_hash, :phone, :address, :avatar, :role, :status)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ":fullname" => $user->fullname,
            ":username" => $user->username,
            ":email" => $user->email,
            ":password_hash" => $hash,
            ":phone" => $user->phone,
            ":address" => $user->address,
            ":avatar" => $user->avatar,
            ":role" => $user->role,
            ":status" => $user->status,
        ]);
    }

    public function update(User $user, bool $changePassword = false): bool
    {
        if ($changePassword) {
            $hash = password_hash($user->passwordHash, PASSWORD_DEFAULT);
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        password_hash = :password_hash, phone = :phone, address = :address,
                        avatar = :avatar, role = :role, status = :status
                    WHERE id = :id";
            $params = [
                ":id" => $user->id,
                ":fullname" => $user->fullname,
                ":username" => $user->username,
                ":email" => $user->email,
                ":password_hash" => $hash,
                ":phone" => $user->phone,
                ":address" => $user->address,
                ":avatar" => $user->avatar,
                ":role" => $user->role,
                ":status" => $user->status,
            ];
        } else {
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        phone = :phone, address = :address, avatar = :avatar, role = :role, status = :status
                    WHERE id = :id";
            $params = [
                ":id" => $user->id,
                ":fullname" => $user->fullname,
                ":username" => $user->username,
                ":email" => $user->email,
                ":phone" => $user->phone,
                ":address" => $user->address,
                ":avatar" => $user->avatar,
                ":role" => $user->role,
                ":status" => $user->status,
            ];
        }
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([":id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
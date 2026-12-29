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

    public function getAll(): array
    {
        $stmt = $this->conn->query("SELECT * FROM users ORDER BY id DESC");
        $users = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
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
            $users[] = $u;
        }
        return $users;
    }

    public function getById(int $id): ?User
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute([":id" => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }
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
                        role = :role, status = :status
                    WHERE id = :id";
            $params = [
                ":id" => $user->id,
                ":fullname" => $user->fullname,
                ":username" => $user->username,
                ":email" => $user->email,
                ":password_hash" => $hash,
                ":phone" => $user->phone,
                ":address" => $user->address,
                ":role" => $user->role,
                ":status" => $user->status,
            ];
        } else {
            $sql = "UPDATE users
                    SET fullname = :fullname, username = :username, email = :email,
                        phone = :phone, address = :address, role = :role, status = :status
                    WHERE id = :id";
            $params = [
                ":id" => $user->id,
                ":fullname" => $user->fullname,
                ":username" => $user->username,
                ":email" => $user->email,
                ":phone" => $user->phone,
                ":address" => $user->address,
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
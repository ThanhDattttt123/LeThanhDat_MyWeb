<?php
require_once __DIR__ . "/../../dao/UserDAO.php";

class UserController
{
    private UserDAO $dao;

    public function __construct()
    {
        $this->dao = new UserDAO();
    }

    public function index(): void
    {
        $title = "Quản lý người dùng - Dento.Studio";
        $users = [];
        $error = "";
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);

        try {
            $users = $this->dao->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách người dùng.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/user/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $title = "Thêm người dùng - Dento.Studio";
        $error = "";
        $old = [
            "fullname" => "",
            "username" => "",
            "email" => "",
            "phone" => "",
            "address" => "",
            "role" => "customer",
            "status" => 1,
        ];

        ob_start();
        require __DIR__ . "/../../views/admin/user/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=user");
            exit;
        }

        $fullname = trim($_POST["fullname"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $role = in_array($_POST["role"] ?? "customer", ["admin", "staff", "customer"], true) ? $_POST["role"] : "customer";
        $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

        if ($fullname === "" || $username === "" || $email === "" || strlen($password) < 6) {
            $title = "Thêm người dùng - Dento.Studio";
            $error = "Vui lòng nhập đủ họ tên, username, email và mật khẩu tối thiểu 6 ký tự.";
            $old = compact("fullname", "username", "email", "phone", "address", "role", "status");
            ob_start();
            require __DIR__ . "/../../views/admin/user/create.php";
            $content = ob_get_clean();
            require __DIR__ . "/../../views/admin/layouts/main.php";
            return;
        }

        $user = new User($fullname, $username, $email);
        $user->passwordHash = $password; // UserDAO::insert() băm bằng password_hash()
        $user->phone = $phone !== "" ? $phone : null;
        $user->address = $address !== "" ? $address : null;
        $user->avatar = null;
        $user->role = $role;
        $user->status = in_array($status, [0, 1], true) ? $status : 1;

        try {
            $ok = $this->dao->insert($user);
            $_SESSION["flash"] = $ok
                ? ["type" => "success", "msg" => "Thêm người dùng thành công."]
                : ["type" => "danger", "msg" => "Không thể thêm người dùng."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Lỗi CSDL (có thể trùng username/email)."];
        }

        header("Location: index.php?page=user");
        exit;
    }

    public function edit(): void
    {
        $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=user");
            exit;
        }

        try {
            $user = $this->dao->getById($id);
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Không thể đọc thông tin người dùng."];
            header("Location: index.php?page=user");
            exit;
        }

        if (!$user) {
            $_SESSION["flash"] = ["type" => "warning", "msg" => "Người dùng không tồn tại."];
            header("Location: index.php?page=user");
            exit;
        }

        $title = "Sửa người dùng - Dento.Studio";
        $error = "";
        ob_start();
        require __DIR__ . "/../../views/admin/user/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=user");
            exit;
        }

        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        $fullname = trim($_POST["fullname"] ?? "");
        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";
        $phone = trim($_POST["phone"] ?? "");
        $address = trim($_POST["address"] ?? "");
        $role = in_array($_POST["role"] ?? "customer", ["admin", "staff", "customer"], true) ? $_POST["role"] : "customer";
        $status = isset($_POST["status"]) ? (int)$_POST["status"] : 1;

        if ($id <= 0 || $fullname === "" || $username === "" || $email === "") {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Dữ liệu cập nhật không hợp lệ."];
            header("Location: index.php?page=user");
            exit;
        }

        $changePassword = $password !== "";
        if ($changePassword && strlen($password) < 6) {
            $_SESSION["flash"] = ["type" => "warning", "msg" => "Mật khẩu mới phải tối thiểu 6 ký tự."];
            header("Location: index.php?page=user&action=edit&id=" . $id);
            exit;
        }

        $user = new User($fullname, $username, $email);
        $user->id = $id;
        $user->passwordHash = $password;
        $user->phone = $phone !== "" ? $phone : null;
        $user->address = $address !== "" ? $address : null;
        $user->role = $role;
        $user->status = in_array($status, [0, 1], true) ? $status : 1;

        try {
            $ok = $this->dao->update($user, $changePassword);
            $_SESSION["flash"] = $ok
                ? ["type" => "success", "msg" => "Cập nhật người dùng thành công."]
                : ["type" => "danger", "msg" => "Không thể cập nhật người dùng."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Lỗi CSDL khi cập nhật người dùng."];
        }

        header("Location: index.php?page=user");
        exit;
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("Location: index.php?page=user");
            exit;
        }

        $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
        if ($id <= 0) {
            header("Location: index.php?page=user");
            exit;
        }

        try {
            $deleted = $this->dao->delete($id);
            $_SESSION["flash"] = $deleted
                ? ["type" => "success", "msg" => "Đã xóa người dùng."]
                : ["type" => "warning", "msg" => "Không có bản ghi nào bị xóa."];
        } catch (PDOException $e) {
            $_SESSION["flash"] = ["type" => "danger", "msg" => "Không thể xóa người dùng."];
        }

        header("Location: index.php?page=user");
        exit;
    }
}
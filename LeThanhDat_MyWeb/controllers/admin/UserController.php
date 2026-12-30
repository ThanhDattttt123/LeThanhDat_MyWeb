<?php
require_once PROJECT_ROOT . "/dao/UserDAO.php";

class UserController
{
    private const IMAGE_FOLDER = PROJECT_ROOT . "/uploads/users";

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
        $totalRecords = 0;
        $totalPages = 0;
        $currentPage = 1;
        $offset = 0;
        $flash = $_SESSION["flash"] ?? null;
        unset($_SESSION["flash"]);

        $keyword = inputString($_GET, "keyword");
        $role = inputString($_GET, "role");
        $status = inputString($_GET, "status");
        $sort = inputString($_GET, "sort", "newest");
        $pageSize = inputPageSize();

        try {
            $totalRecords = $this->dao->countSearch($keyword, $role, $status);
            [$currentPage, $totalPages, $offset] = paginate($totalRecords, $pageSize);
            $users = $this->dao->search($keyword, $role, $status, $sort, $pageSize, $offset);
        } catch (PDOException $e) {
            $error = "Không thể tải danh sách người dùng.";
        }

        ob_start();
        require PROJECT_ROOT . "/views/admin/user/index.php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }

    public function create(): void
    {
        $this->showForm("create", new User());
    }

    public function store(): void
    {
        $this->requirePost();
        $user = new User();
        $this->save($user, "create");
    }

    public function edit(): void
    {
        $this->showForm("edit", $this->findOrRedirect((int)inputString($_GET, "id")));
    }

    public function update(): void
    {
        $this->requirePost();
        $user = $this->findOrRedirect((int)inputString($_POST, "id"));
        $this->save($user, "edit");
    }

    public function delete(): void
    {
        $this->requirePost();
        $user = $this->findOrRedirect((int)inputString($_POST, "id"));

        try {
            $this->dao->delete($user->id);
        } catch (PDOException $e) {
            $this->redirect("danger", "Không thể xóa người dùng.");
        }

        deleteImage($user->avatar, self::IMAGE_FOLDER);
        $this->redirect("success", "Đã xóa người dùng.");
    }

    /** Nhận dữ liệu Form, kiểm tra và lưu; dùng chung cho store() và update(). */
    private function save(User $user, string $view): void
    {
        $isNew = $user->id === null;
        $oldImage = $user->avatar;
        $newImage = null;

        $user->fullname = inputString($_POST, "fullname");
        $user->username = inputString($_POST, "username");
        $user->email = inputString($_POST, "email");
        $user->phone = inputString($_POST, "phone") ?: null;
        $user->address = inputString($_POST, "address") ?: null;
        $user->role = inputString($_POST, "role", "customer");
        // Mật khẩu giữ nguyên khoảng trắng; UserDAO băm bằng password_hash() khi lưu
        $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
        $user->status = inputString($_POST, "status", "1") === "0" ? 0 : 1;

        try {
            $error = $this->validate($user, $password);
            if ($error === "") {
                if ($password !== "") {
                    $user->passwordHash = $password;
                }
                $newImage = uploadImage($_FILES["image"] ?? null, self::IMAGE_FOLDER);
                $user->avatar = $newImage ?? $oldImage;

                $ok = $isNew ? $this->dao->insert($user) : $this->dao->update($user, $password !== "");
                if ($ok) {
                    if ($newImage !== null) {
                        deleteImage($oldImage, self::IMAGE_FOLDER);
                    }
                    $this->redirect("success", $isNew ? "Thêm người dùng thành công." : "Cập nhật người dùng thành công.");
                }
                $error = "Không thể lưu người dùng.";
            }
        } catch (PDOException $e) {
            $error = $e->getCode() === "23000" ? "Username hoặc email đã được sử dụng." : "Lỗi CSDL khi lưu người dùng.";
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }

        // Lưu thất bại: xóa ảnh mới, giữ ảnh cũ và hiển thị lại Form
        deleteImage($newImage, self::IMAGE_FOLDER);
        $user->avatar = $oldImage;
        $this->showForm($view, $user, $error);
    }

    private function validate(User $user, string $password): string
    {
        if ($user->fullname === "" || $user->username === "" || $user->email === "") {
            return "Vui lòng nhập đủ họ tên, username và email.";
        }
        if (mb_strlen($user->fullname) > 100) {
            return "Họ tên không vượt quá 100 ký tự.";
        }
        if (!preg_match('/^[a-zA-Z0-9_.-]{3,50}$/', $user->username)) {
            return "Username dài 3-50 ký tự, chỉ gồm chữ không dấu, số và các ký tự _ . -";
        }
        if (mb_strlen($user->email) > 150 || filter_var($user->email, FILTER_VALIDATE_EMAIL) === false) {
            return "Email không hợp lệ.";
        }
        if ($user->phone !== null && !preg_match('/^[0-9+ ]{8,20}$/', $user->phone)) {
            return "Số điện thoại không hợp lệ.";
        }
        if (mb_strlen($user->address ?? "") > 255) {
            return "Địa chỉ không vượt quá 255 ký tự.";
        }
        if (!in_array($user->role, ["admin", "staff", "customer"], true)) {
            return "Vai trò không hợp lệ.";
        }
        // Thêm mới bắt buộc có mật khẩu; cập nhật thì để trống nếu không đổi
        if ($user->id === null && $password === "") {
            return "Vui lòng nhập mật khẩu.";
        }
        // Bcrypt chỉ sử dụng 72 byte đầu của mật khẩu
        if ($password !== "" && (mb_strlen($password) < 6 || strlen($password) > 72)) {
            return "Mật khẩu tối thiểu 6 ký tự và không vượt quá 72 byte.";
        }
        if ($this->dao->usernameExists($user->username, $user->id ?? 0)) {
            return "Username đã được sử dụng.";
        }
        if ($this->dao->emailExists($user->email, $user->id ?? 0)) {
            return "Email đã được sử dụng.";
        }
        return "";
    }

    private function findOrRedirect(int $id): User
    {
        try {
            $user = $this->dao->getById($id);
        } catch (PDOException $e) {
            $this->redirect("danger", "Không thể đọc thông tin người dùng.");
        }
        return $user ?? $this->redirect("warning", "Người dùng không tồn tại.");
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
        header("Location: index.php?page=user");
        exit;
    }

    private function showForm(string $view, User $user, string $error = ""): void
    {
        $title = ($view === "create" ? "Thêm người dùng" : "Sửa người dùng") . " - Dento.Studio";
        ob_start();
        require PROJECT_ROOT . "/views/admin/user/" . $view . ".php";
        $content = ob_get_clean();
        require PROJECT_ROOT . "/views/admin/layouts/main.php";
    }
}

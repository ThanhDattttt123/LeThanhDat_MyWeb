<?php
session_start();

require_once __DIR__ . "/../config/config.php";
require_once __DIR__ . "/../helpers/functions.php";
require_once __DIR__ . "/../helpers/upload.php";

require_once __DIR__ . "/../controllers/admin/DashboardController.php";
require_once __DIR__ . "/../controllers/admin/CategoryController.php";
require_once __DIR__ . "/../controllers/admin/BrandController.php";
require_once __DIR__ . "/../controllers/admin/ProductController.php";
require_once __DIR__ . "/../controllers/admin/UserController.php";

$page = $_GET["page"] ?? "dashboard";
$action = $_GET["action"] ?? "index";

$notFound = static function (string $msg): void {
    http_response_code(404);
    echo htmlspecialchars($msg, ENT_QUOTES, "UTF-8");
};

try {
    switch ($page) {
        case "dashboard":
            (new DashboardController())->index();
            break;
        case "category":
            $controller = new CategoryController();
            match ($action) {
                "index" => $controller->index(),
                "create" => $controller->create(),
                "store" => $controller->store(),
                "edit" => $controller->edit(),
                "update" => $controller->update(),
                "delete" => $controller->delete(),
                default => $notFound("Action không tồn tại."),
            };
            break;
        case "brand":
            $controller = new BrandController();
            match ($action) {
                "index" => $controller->index(),
                "create" => $controller->create(),
                "store" => $controller->store(),
                "edit" => $controller->edit(),
                "update" => $controller->update(),
                "delete" => $controller->delete(),
                default => $notFound("Action không tồn tại."),
            };
            break;
        case "product":
            $controller = new ProductController();
            match ($action) {
                "index" => $controller->index(),
                "create" => $controller->create(),
                "store" => $controller->store(),
                "edit" => $controller->edit(),
                "update" => $controller->update(),
                "delete" => $controller->delete(),
                default => $notFound("Action không tồn tại."),
            };
            break;
        case "user":
            $controller = new UserController();
            match ($action) {
                "index" => $controller->index(),
                "create" => $controller->create(),
                "store" => $controller->store(),
                "edit" => $controller->edit(),
                "update" => $controller->update(),
                "delete" => $controller->delete(),
                default => $notFound("Action không tồn tại."),
            };
            break;
        default:
            $notFound("Trang không tồn tại.");
            break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo "Không thể kết nối CSDL. Vui lòng kiểm tra MySQL và config/DatabasePDO.php.";
}

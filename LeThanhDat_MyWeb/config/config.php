<?php
// Đường dẫn tuyệt đối đến thư mục gốc của Project (dùng cho require, lưu file)
define("PROJECT_ROOT", str_replace("\\", "/", dirname(__DIR__)));

// Đường dẫn URL gốc của Project (dùng cho link ảnh, js).
// Tự tính từ vị trí admin/index.php nên đổi tên hoặc chuyển thư mục vẫn chạy đúng.
define("BASE_URL", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? "", 2)), "/"));

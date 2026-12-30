<?php

const MAX_IMAGE_SIZE = 2 * 1024 * 1024; // 2 MB

/**
 * Upload hình ảnh, dùng chung cho sản phẩm, danh mục, thương hiệu, người dùng.
 * Trả về tên tập tin mới, hoặc null nếu người dùng không chọn ảnh.
 * Phát sinh RuntimeException nếu có lỗi.
 */
function uploadImage(?array $file, string $folder): ?string
{
    // 1. Người dùng không chọn tập tin
    if ($file === null || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // 2. Kiểm tra lỗi Upload (mảng: gửi nhiều tập tin cho một trường)
    if (is_array($file["error"])) {
        throw new RuntimeException("Chỉ được chọn một hình ảnh.");
    }
    if (in_array($file["error"], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        throw new RuntimeException("Hình ảnh vượt quá dung lượng máy chủ cho phép.");
    }
    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload hình ảnh thất bại.");
    }

    // 3. Kiểm tra dung lượng
    if ($file["size"] > MAX_IMAGE_SIZE) {
        throw new RuntimeException("Hình ảnh không được vượt quá 2 MB.");
    }

    // 4. Kiểm tra kiểu MIME thật của tập tin, không tin $_FILES["..."]["type"]
    $allowedTypes = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp",
    ];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
    if (!isset($allowedTypes[$mime])) {
        throw new RuntimeException("Chỉ chấp nhận hình ảnh JPG, PNG hoặc WEBP.");
    }

    // 5. Kiểm tra thư mục lưu trữ, tạo mới nếu chưa có
    if (!is_dir($folder) && !mkdir($folder, 0755, true)) {
        throw new RuntimeException("Không thể tạo thư mục lưu hình ảnh.");
    }

    // 6. Đặt tên ngẫu nhiên để tránh trùng lặp, rồi di chuyển tập tin
    $fileName = bin2hex(random_bytes(16)) . "." . $allowedTypes[$mime];
    if (!move_uploaded_file($file["tmp_name"], rtrim($folder, "/\\") . "/" . $fileName)) {
        throw new RuntimeException("Không thể lưu hình ảnh.");
    }
    return $fileName;
}

/** Xóa hình ảnh trong thư mục Upload. Chỉ nhận tên tập tin, không nhận đường dẫn. */
function deleteImage(?string $fileName, string $folder): bool
{
    if (empty($fileName) || !preg_match('/^[a-zA-Z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $fileName)) {
        return false;
    }
    $filePath = rtrim($folder, "/\\") . "/" . $fileName;
    return is_file($filePath) && @unlink($filePath);
}

/** URL hiển thị ảnh; dùng ảnh mặc định nếu chưa có ảnh. */
function imageUrl(?string $fileName, string $folder, string $default = "default-product.jpg"): string
{
    return empty($fileName)
        ? BASE_URL . "/assets/images/" . $default
        : BASE_URL . "/uploads/" . $folder . "/" . rawurlencode($fileName);
}

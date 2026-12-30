<?php

/** Lấy một giá trị chuỗi từ $_GET / $_POST, bỏ khoảng trắng hai đầu. */
function inputString(array $source, string $key, string $default = ""): string
{
    $value = $source[$key] ?? $default;
    return is_string($value) ? trim($value) : $default;
}

/** Chuyển tiếng Việt có dấu thành slug: "Điện thoại" => "dien-thoai". */
function slugify(string $text, string $fallback = "muc"): string
{
    $map = [
        "a" => "áàảãạăắằẳẵặâấầẩẫậ",
        "e" => "éèẻẽẹêếềểễệ",
        "i" => "íìỉĩị",
        "o" => "óòỏõọôốồổỗộơớờởỡợ",
        "u" => "úùủũụưứừửữự",
        "y" => "ýỳỷỹỵ",
        "d" => "đ",
    ];
    $text = mb_strtolower(trim($text), "UTF-8");
    foreach ($map as $latin => $chars) {
        $text = preg_replace("/[" . $chars . "]/u", $latin, $text);
    }
    $text = preg_replace("/[^a-z0-9]+/", "-", $text);
    return trim($text, "-") ?: $fallback;
}

/** Các lựa chọn số dòng trên mỗi trang. */
const PAGE_SIZES = [5, 10, 20, 50];

/** Lấy số dòng mỗi trang từ URL, chỉ nhận giá trị có trong PAGE_SIZES. */
function inputPageSize(): int
{
    $size = (int)inputString($_GET, "size", "10");
    return in_array($size, PAGE_SIZES, true) ? $size : 10;
}

/** Tính phân trang. Trả về [trang hiện tại, tổng số trang, offset]. */
function paginate(int $totalRecords, int $pageSize): array
{
    $totalPages = (int)ceil($totalRecords / $pageSize);
    $currentPage = max(1, (int)inputString($_GET, "p", "1"));
    $currentPage = min($currentPage, max(1, $totalPages));
    return [$currentPage, $totalPages, ($currentPage - 1) * $pageSize];
}

/** Tạo chuỗi tìm kiếm LIKE; ký tự % và _ người dùng nhập được hiểu là ký tự thường. */
function likePattern(string $keyword): string
{
    return "%" . addcslashes($keyword, "%_\\") . "%";
}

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

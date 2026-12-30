# Dento.Studio - MyShop (Lab 7 PHP & MySQL MVC)

Sinh viên thực hiện: LeThanhDat

## Cài đặt trên XAMPP

1. Chép thư mục `LeThanhDat_MyWeb` vào `C:\xampp\htdocs\`.
2. Khởi động Apache và MySQL.
3. Nếu chưa có CSDL: mở phpMyAdmin, chọn **Import**, chọn file `database/myshop.sql`. File tự tạo CSDL `myshop`.
   Lưu ý: Import sẽ thay thế các bảng cũ trong `myshop`.
4. Mở `http://localhost/LeThanhDat_MyWeb/admin/index.php`.

## Chức năng Lab 7

- CRUD sản phẩm theo MVC, dùng DAO và PDO Prepared Statement; hiển thị tên danh mục, thương hiệu bằng JOIN.
- Upload, xem trước, thay thế và xóa hình ảnh cho sản phẩm, danh mục, thương hiệu, ảnh đại diện người dùng.
- Tìm kiếm, lọc, sắp xếp và phân trang cho cả bốn chức năng quản lý.

## Cấu trúc bổ sung

| Đường dẫn | Nội dung |
| --- | --- |
| `config/config.php` | Hằng số `PROJECT_ROOT`, `BASE_URL` |
| `helpers/upload.php` | `uploadImage()`, `deleteImage()`, `imageUrl()` |
| `helpers/functions.php` | Đọc dữ liệu đầu vào, tạo slug, tính phân trang |
| `views/admin/partials/` | Ô chọn ảnh, select lọc, thanh phân trang dùng chung |
| `assets/js/image-preview.js` | Xem trước hình ảnh |
| `uploads/` | Hình ảnh người dùng tải lên |

Dung lượng ảnh tối đa là 2 MB theo code mẫu và ghi chú trên Form của đề (đề có chỗ ghi 100 KB, 200 KB).
Muốn đổi, sửa `MAX_IMAGE_SIZE` trong `helpers/upload.php`.

## Băm mật khẩu

- `password_hash()` tự tạo salt ngẫu nhiên, nên hai người dùng cùng mật khẩu vẫn có chuỗi băm khác nhau. Kiểm tra bằng `password_verify()`.
- **Bcrypt** (`PASSWORD_BCRYPT`): điều chỉnh độ chậm bằng `cost`, chỉ dùng 72 byte đầu của mật khẩu.
- **Argon2id** (`PASSWORD_ARGON2ID`): tốn cả bộ nhớ lẫn thời gian nên khó dò bằng GPU hơn; cần PHP được biên dịch kèm hỗ trợ Argon2.
- **`PASSWORD_DEFAULT`**: thuật toán PHP khuyến nghị, hiện là Bcrypt và có thể thay đổi ở phiên bản sau, vì vậy cột `password_hash` để `VARCHAR(255)`.

## Sử dụng AI

Phần code Lab 7 được viết với sự hỗ trợ của AI, phát triển từ mã nguồn Lab 6 của sinh viên.

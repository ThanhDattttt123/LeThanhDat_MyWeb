// Xem trước hình ảnh ngay khi chọn tập tin, chưa gửi lên Server.
const imageInput = document.getElementById("image");
const preview = document.getElementById("preview");

if (imageInput && preview) {
    const originalImage = preview.src;
    let previewUrl = null;

    imageInput.addEventListener("change", function () {
        const file = this.files[0];

        // Giải phóng URL tạm thời trước đó
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
            previewUrl = null;
        }

        if (file) {
            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
        } else {
            // Bỏ chọn tập tin: khôi phục hình ảnh ban đầu
            preview.src = originalImage;
        }
    });
}

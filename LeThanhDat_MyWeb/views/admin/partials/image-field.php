<?php
/*
 * Ô chọn ảnh có xem trước, dùng chung cho các Form. Cần khai báo trước khi require:
 *   $imageLabel: nhãn hiển thị, $imageSrc: URL ảnh hiện tại hoặc ảnh mặc định
 */
?>
<div class="mb-3">
    <label class="form-label" for="image"><?= htmlspecialchars($imageLabel) ?></label>
    <div class="mb-2">
        <img id="preview" src="<?= htmlspecialchars($imageSrc) ?>" width="160" class="img-thumbnail" alt="Xem trước hình ảnh">
    </div>
    <input type="file" name="image" id="image" class="form-control" accept="image/jpeg,image/png,image/webp">
    <small class="text-muted">Định dạng JPG, PNG, WEBP. Tối đa 2 MB. Khi cập nhật, không chọn ảnh mới thì giữ nguyên ảnh hiện tại.</small>
</div>
<script src="<?= BASE_URL ?>/assets/js/image-preview.js" defer></script>

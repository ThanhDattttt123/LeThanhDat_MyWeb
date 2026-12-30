<?php
/* Select dùng cho Form lọc. Cần: $field (name), $label, $options (giá trị => tên), $selected */
?>
<label class="form-label" for="filter_<?= $field ?>"><?= $label ?></label>
<select name="<?= $field ?>" id="filter_<?= $field ?>" class="form-select">
    <?php foreach ($options as $value => $text): ?>
        <option value="<?= htmlspecialchars((string)$value) ?>" <?= (string)$value === (string)$selected ? "selected" : "" ?>>
            <?= htmlspecialchars($text) ?>
        </option>
    <?php endforeach; ?>
</select>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Quản lý sản phẩm</h2>
    <span class="badge bg-secondary fs-6">Tổng: <?= count($products) ?></span>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-bordered table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th style="width:70px;">ID</th>
                <th>Tên sản phẩm</th>
                <th style="width:140px;">SKU</th>
                <th style="width:140px;">Giá</th>
                <th style="width:100px;">Tồn kho</th>
                <th style="width:130px;">Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)): ?>
                <tr><td colspan="6" class="text-center text-muted">Chưa có sản phẩm nào.</td></tr>
            <?php else: ?>
                <?php foreach ($products as $p): ?>
                    <?php
                        $id = (int)($p->id ?? 0);
                        $name = (string)($p->name ?? "");
                        $sku = (string)($p->sku ?? "");
                        $price = (float)($p->price ?? 0);
                        $stock = (int)($p->stock ?? $p->quantity ?? 0);
                        $status = (int)($p->status ?? 1);
                    ?>
                    <tr>
                        <td><?= $id ?></td>
                        <td><?= htmlspecialchars($name) ?></td>
                        <td><code><?= htmlspecialchars($sku) ?></code></td>
                        <td><?= number_format($price, 0, ",", ".") ?> đ</td>
                        <td><?= $stock ?></td>
                        <td><?= $status === 1 ? '<span class="badge bg-success">Hoạt động</span>' : '<span class="badge bg-secondary">Ngừng</span>' ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
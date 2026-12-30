<?php
/*
 * Thanh phân trang dùng chung. Cần khai báo trước khi require:
 *   $query: mảng điều kiện tìm kiếm cần giữ lại trên URL; $currentPage; $totalPages
 */
$pageUrl = static fn(int $p): string => htmlspecialchars("index.php?" . http_build_query($query + ["p" => $p]));
$from = max(1, $currentPage - 2);
$to = min($totalPages, $currentPage + 2);
?>
<?php if ($totalPages > 1): ?>
    <nav aria-label="Phân trang">
        <ul class="pagination justify-content-end flex-wrap">
            <li class="page-item <?= $currentPage === 1 ? "disabled" : "" ?>">
                <a class="page-link" href="<?= $pageUrl(1) ?>">Trang đầu</a>
            </li>
            <li class="page-item <?= $currentPage === 1 ? "disabled" : "" ?>">
                <a class="page-link" href="<?= $pageUrl(max(1, $currentPage - 1)) ?>">Trước</a>
            </li>
            <?php for ($i = $from; $i <= $to; $i++): ?>
                <li class="page-item <?= $i === $currentPage ? "active" : "" ?>">
                    <a class="page-link" href="<?= $pageUrl($i) ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
            <li class="page-item <?= $currentPage === $totalPages ? "disabled" : "" ?>">
                <a class="page-link" href="<?= $pageUrl(min($totalPages, $currentPage + 1)) ?>">Sau</a>
            </li>
            <li class="page-item <?= $currentPage === $totalPages ? "disabled" : "" ?>">
                <a class="page-link" href="<?= $pageUrl($totalPages) ?>">Trang cuối</a>
            </li>
        </ul>
    </nav>
<?php endif; ?>

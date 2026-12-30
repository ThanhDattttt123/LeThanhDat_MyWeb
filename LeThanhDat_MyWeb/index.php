<?php
$storeName = "Dento.Studio";
$tagline   = "Website bán hàng - Khởi tạo Lab 06 (PHP & MySQL PDO)";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 780px;">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="h3 fw-bold mb-2"><?= htmlspecialchars($storeName, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-muted mb-3"><?= htmlspecialchars($tagline, ENT_QUOTES, 'UTF-8') ?></p>
            <div class="alert alert-success mb-0">
                Khởi tạo thành công tại <code>http://localhost/LeThanhDat_MyWeb/</code>
            </div>
        </div>
    </div>
</div>
</body>
</html>
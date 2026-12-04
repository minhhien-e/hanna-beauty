<?php
$layouts = [
    'user' => __DIR__ . '/layouts/user_layout.php',
    'admin' => __DIR__ . '/layouts/admin_layout.php',
];
$layout = $layout ?? 'user';
if (!isset($layouts[$layout])) {
    throw new RuntimeException('Layout không tồn tại');
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($title ?? 'Hanna Hair & Nail', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description"
        content="<?= htmlspecialchars($metaDescription ?? 'Hanna Hair & Nail – Điểm đến làm đẹp chuyên nghiệp với dịch vụ chăm sóc móng, sơn gel, nail nghệ thuật, cắt uốn nhuộm tóc và gội đầu dưỡng sinh.', ENT_QUOTES, 'UTF-8') ?>" />

    <!-- Google Fonts dùng chung -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Ballet:opsz@16..72&family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Pinyon+Script&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600;1,700&display=swap"
        rel="stylesheet" />

    <!-- Bootstrap 5 CSS dùng chung -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <?php if ($layout === 'user'): ?>
        <link rel="stylesheet" href="/public/css/style.css" />
    <?php elseif ($layout === 'admin'): ?>
        <link rel="stylesheet" href="/public/css/admin.css" />
    <?php endif; ?>
</head>

<body id="top"<?= !empty($bodyClass) ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
    <?php require $layouts[$layout]; ?>

    <!-- JS dùng chung -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($layout === 'user'): ?>
        <script src="/public/js/main.js"></script>
    <?php elseif ($layout === 'admin'): ?>
        <script src="/public/js/admin.js"></script>
    <?php endif; ?>
</body>

</html>

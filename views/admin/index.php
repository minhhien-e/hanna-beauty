<?php
$e = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$categoryMap = $categoryMap ?? [];

// 1. Header thống kê nhanh & Tabs chuyển đổi
require __DIR__ . '/sections/stats_header.php';
?>

<div class="tab-content">
    <!-- 2. Tab Quản lý Danh mục -->
    <div class="tab-pane fade show active" id="tab-category" role="tabpanel" aria-labelledby="tab-category-btn">
        <div class="row g-4">
            <?php
            require __DIR__ . '/sections/category_form.php';
            require __DIR__ . '/sections/category_list.php';
            ?>
        </div>
    </div>

    <!-- 3. Tab Quản lý Dịch vụ -->
    <div class="tab-pane fade" id="tab-service" role="tabpanel" aria-labelledby="tab-service-btn">
        <div class="row g-4">
            <?php
            require __DIR__ . '/sections/service_form.php';
            require __DIR__ . '/sections/service_list.php';
            ?>
        </div>
    </div>
</div>

<script>
    window.HANNA_CATEGORY_MAP = <?= json_encode($categoryMap, JSON_UNESCAPED_UNICODE) ?>;
</script>

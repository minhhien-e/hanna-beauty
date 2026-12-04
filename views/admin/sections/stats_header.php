<!-- Header & Quick Stats -->
<div class="row g-3 align-items-center mb-4">
    <div class="col-lg-6">
        <h1 class="h3 fw-bold mb-1" style="font-family: 'Playfair Display', serif; color: var(--hanna-green);">
            Quản lý &amp; Upload Dữ liệu
        </h1>
        <p class="text-muted mb-0">Hiển thị và quản lý danh sách danh mục (Category) và dịch vụ (Service).</p>
    </div>
    <div class="col-lg-6">
        <div class="row g-3">
            <div class="col-6">
                <div class="stat-pill d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Tổng danh mục</div>
                        <div class="stat-pill__num" id="categoryCountStat"><?= count($categories) ?></div>
                    </div>
                    <span class="badge rounded-pill text-bg-light border">Category</span>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-pill d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small">Tổng dịch vụ</div>
                        <div class="stat-pill__num" id="serviceCountStat"><?= count($services) ?></div>
                    </div>
                    <span class="badge rounded-pill text-bg-light border">Service</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs Navigation -->
<ul class="nav nav-pills gap-2 mb-4" id="adminTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="tab-category-btn" data-bs-toggle="pill"
            data-bs-target="#tab-category" type="button" role="tab" aria-controls="tab-category"
            aria-selected="true">
            Danh mục (<span id="categoryTabCount"><?= count($categories) ?></span>)
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="tab-service-btn" data-bs-toggle="pill" data-bs-target="#tab-service"
            type="button" role="tab" aria-controls="tab-service" aria-selected="false">
            Dịch vụ (<span id="serviceTabCount"><?= count($services) ?></span>)
        </button>
    </li>
</ul>

<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Quản trị Danh mục &amp; Dịch vụ – Hanna Hair &amp; Nail</title>

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <style>
        :root {
            --hanna-green: #264935;
            --hanna-green-dark: #1b3626;
            --hanna-gold: #d3b479;
            --hanna-cream: #faf8f3;
            --hanna-border: #e6dfd1;
        }

        body {
            font-family: 'Be Vietnam Pro', sans-serif;
            background-color: var(--hanna-cream);
            color: #243028;
            min-height: 100vh;
        }

        .admin-topbar {
            background: var(--hanna-green);
            color: #fff;
            border-bottom: 3px solid var(--hanna-gold);
        }

        .admin-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.45rem;
            letter-spacing: 0.4px;
            color: #fff;
            text-decoration: none;
        }

        .admin-brand span {
            color: var(--hanna-gold);
            font-style: italic;
        }

        .admin-card {
            background: #fff;
            border: 1px solid var(--hanna-border);
            border-radius: 16px;
            box-shadow: 0 6px 24px rgba(38, 73, 53, 0.06);
        }

        .admin-card__title {
            font-family: 'Playfair Display', serif;
            color: var(--hanna-green);
            font-weight: 700;
            font-size: 1.35rem;
        }

        .stat-pill {
            background: #fff;
            border: 1px solid var(--hanna-border);
            border-radius: 14px;
            padding: 14px 18px;
        }

        .stat-pill__num {
            font-family: 'Playfair Display', serif;
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--hanna-green);
            line-height: 1.1;
        }

        .nav-pills .nav-link {
            color: var(--hanna-green);
            font-weight: 600;
            border-radius: 999px;
            padding: 10px 22px;
            border: 1px solid var(--hanna-border);
            background: #fff;
        }

        .nav-pills .nav-link.active {
            background: var(--hanna-green);
            color: #fff;
            border-color: var(--hanna-green);
        }

        .btn-hanna {
            background: var(--hanna-green);
            color: #fff;
            border: none;
            border-radius: 999px;
            padding: 10px 24px;
            font-weight: 600;
            transition: background 0.2s ease, transform 0.15s ease;
        }

        .btn-hanna:hover {
            background: var(--hanna-green-dark);
            color: #fff;
            transform: translateY(-1px);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #2f3e35;
        }

        .form-control,
        .form-select {
            border-color: #dcd4c6;
            border-radius: 10px;
            padding: 10px 12px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--hanna-green);
            box-shadow: 0 0 0 0.2rem rgba(38, 73, 53, 0.15);
        }

        .preview-box {
            border: 1.5px dashed #cfc5b4;
            border-radius: 12px;
            padding: 12px;
            background: #fcfbf8;
            min-height: 110px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .preview-box img {
            width: 86px;
            height: 86px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--hanna-border);
        }

        .table-thumb {
            width: 58px;
            height: 58px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid var(--hanna-border);
        }

        .badge-category {
            background: rgba(211, 180, 121, 0.22);
            color: #6b5221;
            font-weight: 600;
            border-radius: 999px;
            padding: 5px 11px;
            font-size: 0.78rem;
        }
    </style>
</head>

<body>
    <!-- Topbar -->
    <header class="admin-topbar py-3 mb-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
            <a class="admin-brand" href="/index.php/admin">
                Hanna <span>Admin</span>
            </a>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-sm btn-outline-light rounded-pill px-3" href="/index.php">Xem trang chủ</a>
                <a class="btn btn-sm btn-outline-warning rounded-pill px-3" href="/views/service/services.php">Trang
                    dịch vụ</a>
            </div>
        </div>
    </header>

    <main class="container pb-5">
        <!-- Header & Quick Stats -->
        <div class="row g-3 align-items-center mb-4">
            <div class="col-lg-6">
                <h1 class="h3 fw-bold mb-1" style="font-family: 'Playfair Display', serif; color: var(--hanna-green);">
                    Quản lý &amp; Upload Dữ liệu
                </h1>
                <p class="text-muted mb-0">Hiển thị danh sách danh mục (Category) và dịch vụ (Service) hiện có.</p>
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
                                <div class="stat-pill__num"><?= count($services) ?></div>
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
                    Dịch vụ (<?= count($services) ?>)
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- ==============================================================
                 TAB 1: UPLOAD (TĨNH) & DANH SÁCH CATEGORY
                 ============================================================== -->
            <div class="tab-pane fade show active" id="tab-category" role="tabpanel" aria-labelledby="tab-category-btn">
                <div class="row g-4">
                    <!-- Category Form (Static) -->
                    <div class="col-lg-5">
                        <div class="admin-card p-4">
                            <h2 class="admin-card__title mb-3">Thêm Danh mục mới</h2>
                            <div id="catFormAlert" class="alert d-none py-2 px-3 small mb-3" role="alert"></div>
                            <form onsubmit="uploadCategory(this); return false" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label" for="catName">Tên danh mục <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="catName" name="name"
                                        placeholder="Ví dụ: Hair – Chăm sóc tóc" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="catImage">Ảnh đại diện <span
                                            class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="catImage" name="image"
                                        accept="image/jpeg,image/png,image/webp,image/gif" />
                                    <div class="preview-box mt-2" id="catImagePreview">
                                        <span class="text-muted small">Xem trước ảnh danh mục</span>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label" for="catDesc">Mô tả ngắn</label>
                                    <textarea class="form-control" id="catDesc" name="description" rows="3"
                                        placeholder="Nhập mô tả ngắn cho danh mục..."></textarea>
                                </div>

                                <button type="submit" class="btn btn-hanna w-100">Upload Danh mục</button>
                            </form>
                        </div>
                    </div>

                    <!-- Category List -->
                    <div class="col-lg-7">
                        <div class="admin-card p-4">
                            <h2 class="admin-card__title mb-3">Danh sách Danh mục</h2>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 56px;">ID</th>
                                            <th style="width: 78px;">Ảnh</th>
                                            <th>Thông tin danh mục</th>
                                            <th class="text-end" style="width: 90px;">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="categoryTableBody">
                                        <?php if (empty($categories)): ?>
                                            <tr id="categoryEmptyRow">
                                                <td colspan="4" class="text-center text-muted py-4">Chưa có danh mục nào.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($categories as $cat): ?>
                                                <tr>
                                                    <td class="fw-semibold text-muted">#<?= $cat->getId() ?></td>
                                                    <td>
                                                        <img class="table-thumb"
                                                            src="<?= htmlspecialchars($cat->getImage(), ENT_QUOTES, 'UTF-8') ?>"
                                                            alt="<?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?>" />
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">
                                                            <?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?>
                                                        </div>
                                                        <div class="small text-muted">
                                                            <?= htmlspecialchars($cat->getDescription(), ENT_QUOTES, 'UTF-8') ?>
                                                        </div>
                                                    </td>
                                                    <td class="text-end">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                            onclick="deleteCategory(<?= $cat->getId() ?>, this)">
                                                            Xóa
                                                        </button>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ==============================================================
                 TAB 2: UPLOAD (TĨNH) & DANH SÁCH SERVICE
                 ============================================================== -->
            <div class="tab-pane fade" id="tab-service" role="tabpanel" aria-labelledby="tab-service-btn">
                <div class="row g-4">
                    <!-- Service Form (Static) -->
                    <div class="col-lg-5">
                        <div class="admin-card p-4">
                            <h2 class="admin-card__title mb-3">Thêm Dịch vụ mới</h2>
                            <form onsubmit="return false;">
                                <div class="mb-3">
                                    <label class="form-label" for="srvCategory">Danh mục <span
                                            class="text-danger">*</span></label>
                                    <select class="form-select" id="srvCategory" name="category_id">
                                        <option value="" selected disabled>-- Chọn danh mục --</option>
                                        <?php foreach ($categories as $cat): ?>
                                            <option value="<?= $cat->getId() ?>">
                                                #<?= $cat->getId() ?> –
                                                <?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="srvName">Tên dịch vụ <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="srvName" name="name"
                                        placeholder="Ví dụ: Uốn sóng lơi Hàn Quốc" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="srvPrice">Giá dịch vụ (VNĐ) <span
                                            class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="srvPrice" name="price" min="0"
                                        step="1000" placeholder="Ví dụ: 350000" />
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="srvMainImage">Ảnh chính <span
                                            class="text-danger">*</span></label>
                                    <input type="file" class="form-control" id="srvMainImage" name="main_image"
                                        accept="image/jpeg,image/png,image/webp,image/gif" />
                                    <div class="preview-box mt-2" id="srvMainPreview">
                                        <span class="text-muted small">Xem trước ảnh chính dịch vụ</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="srvGallery">Ảnh góc chụp phụ (chọn nhiều ảnh)</label>
                                    <input type="file" class="form-control" id="srvGallery" name="images[]"
                                        accept="image/jpeg,image/png,image/webp,image/gif" multiple />
                                    <div class="preview-box mt-2" id="srvGalleryPreview">
                                        <span class="text-muted small">Xem trước thư viện ảnh phụ (tùy chọn)</span>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="srvDesc">Mô tả ngắn</label>
                                    <textarea class="form-control" id="srvDesc" name="description" rows="2"
                                        placeholder="Mô tả tổng quan dịch vụ..."></textarea>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label" for="srvContent">Nội dung chi tiết</label>
                                    <textarea class="form-control" id="srvContent" name="content" rows="4"
                                        placeholder="Quy trình thực hiện, lưu ý chăm sóc sau dịch vụ..."></textarea>
                                </div>

                                <button type="button" class="btn btn-hanna w-100">Upload Dịch vụ</button>
                            </form>
                        </div>
                    </div>

                    <!-- Service List -->
                    <div class="col-lg-7">
                        <div class="admin-card p-4">
                            <h2 class="admin-card__title mb-3">Danh sách Dịch vụ</h2>
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 56px;">ID</th>
                                            <th style="width: 78px;">Ảnh</th>
                                            <th>Dịch vụ &amp; Danh mục</th>
                                            <th style="width: 115px;">Giá</th>
                                            <th class="text-end" style="width: 135px;">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($services)): ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">Chưa có dịch vụ nào.
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($services as $srv): ?>
                                                <?php $galleryCount = count($srv->getImages()); ?>
                                                <tr>
                                                    <td class="fw-semibold text-muted">#<?= $srv->getId() ?></td>
                                                    <td>
                                                        <img class="table-thumb"
                                                            src="<?= htmlspecialchars($srv->getMainImage(), ENT_QUOTES, 'UTF-8') ?>"
                                                            alt="<?= htmlspecialchars($srv->getName(), ENT_QUOTES, 'UTF-8') ?>" />
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold mb-1">
                                                            <?= htmlspecialchars($srv->getName(), ENT_QUOTES, 'UTF-8') ?>
                                                        </div>
                                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                                            <span class="badge-category">
                                                                Danh mục #<?= $srv->getCategoryId() ?>
                                                            </span>
                                                            <?php if ($galleryCount > 0): ?>
                                                                <span class="small text-muted">+<?= $galleryCount ?> ảnh phụ</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td class="fw-semibold text-success">
                                                        <?= number_format($srv->getPrice(), 0, ',', '.') ?>đ
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="d-inline-flex gap-1">
                                                            <a class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                                                                href="/index.php/service-detail?name=<?= urlencode($srv->getName()) ?>"
                                                                target="_blank" rel="noopener">
                                                                Xem
                                                            </a>
                                                            <button type="button"
                                                                class="btn btn-sm btn-outline-danger rounded-pill px-2"
                                                                onclick="deleteService(<?= $srv->getId() ?>, this)">
                                                                Xóa
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function bindImagePreview(inputId, previewId, placeholderText) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);
            if (!input || !preview) return;

            input.addEventListener('change', () => {
                preview.innerHTML = '';
                const files = Array.from(input.files || []);
                if (!files.length) {
                    preview.innerHTML = `<span class="text-muted small">${placeholderText}</span>`;
                    return;
                }
                files.forEach((file) => {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.alt = file.name;
                        preview.appendChild(img);
                    };
                    reader.readAsDataURL(file);
                });
            });
        }
        async function deleteService(id, btn) {
            if (!confirm('Bạn có chắc muốn xóa dịch vụ #' + id + ' không?')) {
                return;
            }

            try {
                const res = await fetch(`/index.php/services/${id}`, {
                    method: 'DELETE',
                });

                const resJson = await res.json();

                if (res.ok && resJson.success) {
                    btn.closest('tr').remove();
                    alert(resJson.data?.message || 'Xóa dịch vụ thành công');
                } else {
                    alert(resJson.data?.message || 'Xóa thất bại');
                }
            } catch (err) {
                console.error(err);
                alert('Có lỗi xảy ra khi gọi API xóa');
            }
        }
        bindImagePreview('catImage', 'catImagePreview', 'Xem trước ảnh danh mục');
        bindImagePreview('srvMainImage', 'srvMainPreview', 'Xem trước ảnh chính dịch vụ');
        bindImagePreview('srvGallery', 'srvGalleryPreview', 'Xem trước thư viện ảnh phụ (tùy chọn)');
        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        async function deleteCategory(id, btn) {
            await fetch(`/index.php/categories/${id}`, {
                method: 'DELETE',
            });
            btn.closest('tr').remove();
        }

        function showCatAlert(type, message) {
            const box = document.getElementById('catFormAlert');
            if (!box) return;
            box.className = `alert alert-${type} py-2 px-3 small mb-3`;
            box.textContent = message;
        }

        async function uploadCategory(form) {
            const alertBox = document.getElementById('catFormAlert');
            if (alertBox) alertBox.classList.add('d-none');

            try {
                const formData = new FormData(form);

                const res = await fetch('/index.php/admin/category', {
                    method: 'POST',
                    body: formData,
                });

                const resJson = await res.json();
                if (!res.ok || !resJson.success) {
                    showCatAlert('danger', resJson.error || 'Upload danh mục thất bại');
                    return;
                }
                const data = resJson.data;

                const tbody = document.getElementById('categoryTableBody');
                const emptyRow = document.getElementById('categoryEmptyRow');
                if (emptyRow) emptyRow.remove();

                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td class="fw-semibold text-muted">#${escapeHtml(data.id)}</td>
                    <td>
                        <img class="table-thumb"
                            src="${escapeHtml(data.image)}"
                            alt="${escapeHtml(data.name)}" />
                    </td>
                    <td>
                        <div class="fw-semibold">${escapeHtml(data.name)}</div>
                        <div class="small text-muted">${escapeHtml(data.description)}</div>
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                            onclick="deleteCategory(${escapeHtml(data.id)}, this)">
                            Xóa
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);

                // Cập nhật dropdown chọn danh mục ở tab Dịch vụ
                const srvSelect = document.getElementById('srvCategory');
                if (srvSelect) {
                    const opt = document.createElement('option');
                    opt.value = data.id;
                    opt.textContent = `#${data.id} – ${data.name}`;
                    srvSelect.appendChild(opt);
                }

                // Cập nhật số lượng danh mục
                const newCount = tbody.querySelectorAll('tr').length;
                const statEl = document.getElementById('categoryCountStat');
                const tabEl = document.getElementById('categoryTabCount');
                if (statEl) statEl.textContent = newCount;
                if (tabEl) tabEl.textContent = newCount;

                // Reset form & khung xem trước
                form.reset();
                const preview = document.getElementById('catImagePreview');
                if (preview) {
                    preview.innerHTML = '<span class="text-muted small">Xem trước ảnh danh mục</span>';
                }
                showCatAlert('success', 'Thêm danh mục thành công!');
            } catch (err) {
                console.error(err);
                showCatAlert('danger', 'Có lỗi xảy ra khi upload danh mục');
            }
        }
    </script>
</body>

</html>
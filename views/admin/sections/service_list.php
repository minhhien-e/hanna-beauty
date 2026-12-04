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
                <tbody id="serviceTableBody">
                    <?php if (empty($services)): ?>
                        <tr id="serviceEmptyRow">
                            <td colspan="5" class="text-center text-muted py-4">Chưa có dịch vụ nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($services as $srv): ?>
                            <?php
                            $galleryCount = count($srv['images'] ?? []);
                            $catLabel = $categoryMap[$srv['category_id']] ?? ('Danh mục #' . (int) $srv['category_id']);
                            ?>
                            <tr data-service-id="<?= (int) $srv['id'] ?>">
                                <td class="fw-semibold text-muted">#<?= (int) $srv['id'] ?></td>
                                <td>
                                    <img class="table-thumb"
                                        src="<?= $e($srv['main_image']) ?>"
                                        alt="<?= $e($srv['name']) ?>" />
                                </td>
                                <td>
                                    <div class="fw-semibold mb-1"><?= $e($srv['name']) ?></div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span class="badge-category"><?= $e($catLabel) ?></span>
                                        <?php if ($galleryCount > 0): ?>
                                            <span class="small text-muted">+<?= $galleryCount ?> ảnh phụ</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="fw-semibold text-success">
                                    <?= number_format((int) $srv['price'], 0, ',', '.') ?>đ
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                                            href="/service-detail?name=<?= urlencode((string) $srv['name']) ?>"
                                            target="_blank" rel="noopener">
                                            Xem
                                        </a>
                                        <button type="button"
                                            class="btn btn-sm btn-outline-danger rounded-pill px-2"
                                            onclick="deleteService(<?= (int) $srv['id'] ?>, this)">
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

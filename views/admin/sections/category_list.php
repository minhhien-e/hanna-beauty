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
                            <td colspan="4" class="text-center text-muted py-4">Chưa có danh mục nào.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($categories as $cat): ?>
                            <tr data-category-id="<?= (int) $cat['id'] ?>">
                                <td class="fw-semibold text-muted">#<?= (int) $cat['id'] ?></td>
                                <td>
                                    <img class="table-thumb"
                                        src="<?= $e($cat['image']) ?>"
                                        alt="<?= $e($cat['name']) ?>" />
                                </td>
                                <td>
                                    <div class="fw-semibold"><?= $e($cat['name']) ?></div>
                                    <div class="small text-muted"><?= $e($cat['description']) ?></div>
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                        class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                        onclick="deleteCategory(<?= (int) $cat['id'] ?>, this)">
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

<!-- Service Form -->
<div class="col-lg-5">
    <div class="admin-card p-4">
        <h2 class="admin-card__title mb-3">Thêm Dịch vụ mới</h2>
        <div id="srvFormAlert" class="alert d-none py-2 px-3 small mb-3" role="alert"></div>
        <form onsubmit="uploadService(this); return false" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label" for="srvCategory">Danh mục <span class="text-danger">*</span></label>
                <select class="form-select" id="srvCategory" name="category_id" required>
                    <option value="" selected disabled>-- Chọn danh mục --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>">
                            #<?= (int) $cat['id'] ?> – <?= $e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label" for="srvName">Tên dịch vụ <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="srvName" name="name" required
                    placeholder="Ví dụ: Uốn sóng lơi Hàn Quốc" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="srvPrice">Giá dịch vụ (VNĐ) <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="srvPrice" name="price" min="0"
                    step="1000" required placeholder="Ví dụ: 350000" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="srvMainImage">Ảnh chính <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="srvMainImage" name="main_image" required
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

            <button type="submit" class="btn btn-hanna w-100">Upload Dịch vụ</button>
        </form>
    </div>
</div>

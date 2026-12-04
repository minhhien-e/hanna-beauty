<!-- Category Form -->
<div class="col-lg-5">
    <div class="admin-card p-4">
        <h2 class="admin-card__title mb-3">Thêm Danh mục mới</h2>
        <div id="catFormAlert" class="alert d-none py-2 px-3 small mb-3" role="alert"></div>
        <form onsubmit="uploadCategory(this); return false" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label" for="catName">Tên danh mục <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="catName" name="name" required
                    placeholder="Ví dụ: Hair – Chăm sóc tóc" />
            </div>

            <div class="mb-3">
                <label class="form-label" for="catImage">Ảnh đại diện <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="catImage" name="image" required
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

const categoryNameMap = window.HANNA_CATEGORY_MAP || {};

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

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function formatPrice(price) {
    return Number(price || 0).toLocaleString('vi-VN') + 'đ';
}

function showFormAlert(boxId, type, message) {
    const box = document.getElementById(boxId);
    if (!box) return;
    box.className = `alert alert-${type} py-2 px-3 small mb-3`;
    box.textContent = message;
}

function updateCategoryCounts() {
    const tbody = document.getElementById('categoryTableBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr[data-category-id]');
    const count = rows.length;
    const statEl = document.getElementById('categoryCountStat');
    const tabEl = document.getElementById('categoryTabCount');
    if (statEl) statEl.textContent = count;
    if (tabEl) tabEl.textContent = count;
    if (count === 0 && !document.getElementById('categoryEmptyRow')) {
        tbody.innerHTML = '<tr id="categoryEmptyRow"><td colspan="4" class="text-center text-muted py-4">Chưa có danh mục nào.</td></tr>';
    }
}

function updateServiceCounts() {
    const tbody = document.getElementById('serviceTableBody');
    if (!tbody) return;
    const rows = tbody.querySelectorAll('tr[data-service-id]');
    const count = rows.length;
    const statEl = document.getElementById('serviceCountStat');
    const tabEl = document.getElementById('serviceTabCount');
    if (statEl) statEl.textContent = count;
    if (tabEl) tabEl.textContent = count;
    if (count === 0 && !document.getElementById('serviceEmptyRow')) {
        tbody.innerHTML = '<tr id="serviceEmptyRow"><td colspan="5" class="text-center text-muted py-4">Chưa có dịch vụ nào.</td></tr>';
    }
}

async function deleteCategory(id, btn) {
    if (!confirm('Bạn có chắc muốn xóa danh mục #' + id + ' không?')) {
        return;
    }

    try {
        const res = await fetch(`/admin/categories/${id}`, {
            method: 'DELETE',
        });
        const resJson = await res.json();

        if (!res.ok || !resJson.success) {
            alert(resJson.error || 'Xóa danh mục thất bại');
            return;
        }

        btn.closest('tr').remove();
        delete categoryNameMap[id];

        const srvSelect = document.getElementById('srvCategory');
        if (srvSelect) {
            const opt = srvSelect.querySelector(`option[value="${id}"]`);
            if (opt) opt.remove();
        }

        updateCategoryCounts();
    } catch (err) {
        console.error(err);
        alert('Có lỗi xảy ra khi xóa danh mục');
    }
}

async function deleteService(id, btn) {
    if (!confirm('Bạn có chắc muốn xóa dịch vụ #' + id + ' không?')) {
        return;
    }

    try {
        const res = await fetch(`/admin/services/${id}`, {
            method: 'DELETE',
        });
        const resJson = await res.json();

        if (!res.ok || !resJson.success) {
            alert(resJson.error || 'Xóa dịch vụ thất bại');
            return;
        }

        btn.closest('tr').remove();
        updateServiceCounts();
    } catch (err) {
        console.error(err);
        alert('Có lỗi xảy ra khi gọi API xóa');
    }
}

async function uploadCategory(form) {
    const alertBox = document.getElementById('catFormAlert');
    if (alertBox) alertBox.classList.add('d-none');

    try {
        const formData = new FormData(form);
        const res = await fetch('/admin/categories', {
            method: 'POST',
            body: formData,
        });
        const resJson = await res.json();

        if (!res.ok || !resJson.success) {
            showFormAlert('catFormAlert', 'danger', resJson.error || 'Upload danh mục thất bại');
            return;
        }

        const data = resJson.data;
        const tbody = document.getElementById('categoryTableBody');
        const emptyRow = document.getElementById('categoryEmptyRow');
        if (emptyRow) emptyRow.remove();

        const tr = document.createElement('tr');
        tr.dataset.categoryId = data.id;
        tr.innerHTML = `
            <td class="fw-semibold text-muted">#${escapeHtml(data.id)}</td>
            <td>
                <img class="table-thumb" src="${escapeHtml(data.image)}" alt="${escapeHtml(data.name)}" />
            </td>
            <td>
                <div class="fw-semibold">${escapeHtml(data.name)}</div>
                <div class="small text-muted">${escapeHtml(data.description)}</div>
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                    onclick="deleteCategory(${Number(data.id)}, this)">
                    Xóa
                </button>
            </td>
        `;
        tbody.appendChild(tr);

        categoryNameMap[data.id] = data.name;

        const srvSelect = document.getElementById('srvCategory');
        if (srvSelect) {
            const opt = document.createElement('option');
            opt.value = data.id;
            opt.textContent = `#${data.id} – ${data.name}`;
            srvSelect.appendChild(opt);
        }

        updateCategoryCounts();

        form.reset();
        const preview = document.getElementById('catImagePreview');
        if (preview) {
            preview.innerHTML = '<span class="text-muted small">Xem trước ảnh danh mục</span>';
        }
        showFormAlert('catFormAlert', 'success', 'Thêm danh mục thành công!');
    } catch (err) {
        console.error(err);
        showFormAlert('catFormAlert', 'danger', 'Có lỗi xảy ra khi upload danh mục');
    }
}

async function uploadService(form) {
    const alertBox = document.getElementById('srvFormAlert');
    if (alertBox) alertBox.classList.add('d-none');

    try {
        const formData = new FormData(form);
        const res = await fetch('/admin/services', {
            method: 'POST',
            body: formData,
        });
        const resJson = await res.json();

        if (!res.ok || !resJson.success) {
            showFormAlert('srvFormAlert', 'danger', resJson.error || 'Upload dịch vụ thất bại');
            return;
        }

        const data = resJson.data;
        const tbody = document.getElementById('serviceTableBody');
        const emptyRow = document.getElementById('serviceEmptyRow');
        if (emptyRow) emptyRow.remove();

        const galleryCount = Array.isArray(data.images) ? data.images.length : 0;
        const catLabel = categoryNameMap[data.category_id] || `Danh mục #${data.category_id}`;

        const tr = document.createElement('tr');
        tr.dataset.serviceId = data.id;
        tr.innerHTML = `
            <td class="fw-semibold text-muted">#${escapeHtml(data.id)}</td>
            <td>
                <img class="table-thumb" src="${escapeHtml(data.main_image)}" alt="${escapeHtml(data.name)}" />
            </td>
            <td>
                <div class="fw-semibold mb-1">${escapeHtml(data.name)}</div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge-category">${escapeHtml(catLabel)}</span>
                    ${galleryCount > 0 ? `<span class="small text-muted">+${galleryCount} ảnh phụ</span>` : ''}
                </div>
            </td>
            <td class="fw-semibold text-success">${formatPrice(data.price)}</td>
            <td class="text-end">
                <div class="d-inline-flex gap-1">
                    <a class="btn btn-sm btn-outline-secondary rounded-pill px-2"
                        href="/service-detail?name=${encodeURIComponent(data.name)}"
                        target="_blank" rel="noopener">
                        Xem
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-2"
                        onclick="deleteService(${Number(data.id)}, this)">
                        Xóa
                    </button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);

        updateServiceCounts();

        form.reset();
        const mainPreview = document.getElementById('srvMainPreview');
        if (mainPreview) {
            mainPreview.innerHTML = '<span class="text-muted small">Xem trước ảnh chính dịch vụ</span>';
        }
        const galleryPreview = document.getElementById('srvGalleryPreview');
        if (galleryPreview) {
            galleryPreview.innerHTML = '<span class="text-muted small">Xem trước thư viện ảnh phụ (tùy chọn)</span>';
        }
        showFormAlert('srvFormAlert', 'success', 'Thêm dịch vụ thành công!');
    } catch (err) {
        console.error(err);
        showFormAlert('srvFormAlert', 'danger', 'Có lỗi xảy ra khi upload dịch vụ');
    }
}

bindImagePreview('catImage', 'catImagePreview', 'Xem trước ảnh danh mục');
bindImagePreview('srvMainImage', 'srvMainPreview', 'Xem trước ảnh chính dịch vụ');
bindImagePreview('srvGallery', 'srvGalleryPreview', 'Xem trước thư viện ảnh phụ (tùy chọn)');

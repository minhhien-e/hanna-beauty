<section class="py-5 my-5">
  <div class="container hanna-container text-center py-5">
    <span class="section-eyebrow">Hanna Hair &amp; Nail</span>
    <h1 class="display-3 fw-bold mt-2 mb-3" style="color: #264935;">404</h1>
    <p class="text-muted mb-4">
      <?= htmlspecialchars($errorMessage ?? 'Không tìm thấy trang bạn yêu cầu.', ENT_QUOTES, 'UTF-8') ?>
    </p>
    <a href="/" class="btn-hanna-pill">
      <span class="btn-hanna-pill__inner">
        <span>Quay về trang chủ</span>
        <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
      </span>
    </a>
  </div>
</section>

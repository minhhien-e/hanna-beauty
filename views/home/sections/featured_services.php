<?php
$e = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$featuredServices = $featuredServices ?? [];
?>
<!-- ====================================================================
     3. DỊCH VỤ NỔI BẬT (Featured Services)
     ==================================================================== -->
<section class="featured-section" id="dich-vu-noi-bat">
  <div class="container hanna-container hanna-container--1240">
    <div class="section-heading">
      <span class="section-eyebrow">Hanna</span>
      <h2 class="section-title">Dịch vụ <span class="text-accent-italic">nổi bật</span></h2>
      <p class="section-subtitle">Nâng niu vẻ đẹp, tận hưởng phút giây thư giãn tại Hanna</p>
    </div>

    <?php if (empty($featuredServices)): ?>
      <div class="text-center py-4 text-muted">Hiện chưa có dịch vụ nổi bật nào.</div>
    <?php else: ?>
      <div class="featured-slider-outer" data-card-group="featured">
        <button type="button" class="btn-circle-nav featured-nav-prev" data-action="prev" aria-label="Dịch vụ trước">
          <img src="/public/assets/icons/nav-prev.svg" alt="" width="40" height="40" />
        </button>

        <div class="featured-track-viewport">
          <div class="slider-edge-fade-left" aria-hidden="true"></div>
          <div class="slider-edge-fade-right" aria-hidden="true"></div>

          <div class="row g-4 px-lg-3">
            <?php
            $featuredCount = count($featuredServices);
            $activeIdx = $featuredCount >= 2 ? 1 : 0;
            ?>
            <?php foreach ($featuredServices as $idx => $service): ?>
              <?php $detailUrl = '/service-detail?name=' . urlencode((string) ($service['name'] ?? '')); ?>
              <div class="col-lg-3 col-sm-6">
                <article class="featured-card<?= $idx === $activeIdx ? ' is-active' : '' ?>"
                  data-featured-index="<?= $idx ?>" data-href="<?= $e($detailUrl) ?>">
                  <div class="featured-card__img-wrap">
                    <img src="<?= $e($service['main_image']) ?>" alt="<?= $e($service['name']) ?>" />
                  </div>
                  <div class="featured-card__action" aria-hidden="true">
                    <img class="action-ring" src="/public/assets/images/featured-btn-ring.png" alt="" />
                    <img class="action-bg" src="/public/assets/icons/featured-btn-bg.svg" alt="" />
                    <img class="action-arrow" src="/public/assets/icons/featured-arrow-tr.svg" alt="" />
                  </div>
                  <div class="featured-card__body">
                    <h3 class="featured-card__title"><?= $e($service['name']) ?></h3>
                    <p class="featured-card__price"><?= number_format((int) ($service['price'] ?? 0), 0, ',', '.') ?>đ</p>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <button type="button" class="btn-circle-nav btn-circle-nav--flip featured-nav-next" data-action="next"
          aria-label="Dịch vụ tiếp theo">
          <img src="/public/assets/icons/nav-next.svg" alt="" width="40" height="40" />
        </button>
      </div>
    <?php endif; ?>
  </div>
</section>

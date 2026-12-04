<?php
$e = static fn($value): string => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
$categories = $categories ?? [];
$servicesByCategory = $servicesByCategory ?? [];
?>
<!-- ====================================================================
     5. DANH MỤC DỊCH VỤ (Đổ dữ liệu thật từ Database)
     ==================================================================== -->
<?php foreach ($categories as $bandIdx => $category): ?>
  <?php
  $catId = (int) ($category['id'] ?? 0);
  $catName = (string) ($category['name'] ?? '');
  $catDesc = (string) ($category['description'] ?? '');
  $catServices = $servicesByCategory[$catId] ?? [];
  $isCream = ($bandIdx % 2 === 1);
  $activeSlot = count($catServices) >= 3 ? 1 : 0;
  ?>
  <section class="category-band<?= $isCream ? ' category-band--cream' : '' ?>"
    id="category-<?= $catId ?>" data-service-slider="category-<?= $catId ?>">
    <div class="container hanna-container">
      <div class="row g-4 align-items-start">
        <div class="col-lg-3<?= $isCream ? ' order-lg-2' : '' ?>">
          <div class="category-info">
            <h2 class="category-info__title"><?= $e($catName) ?></h2>
            <p class="category-info__desc"><?= $e($catDesc) ?></p>
            <div class="category-info__controls">
              <button type="button" class="btn-circle-nav" data-action="prev"
                aria-label="Dịch vụ <?= $e($catName) ?> trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>
              <button type="button" class="btn-circle-nav btn-circle-nav--flip" data-action="next"
                aria-label="Dịch vụ <?= $e($catName) ?> tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
            <a class="btn-hanna-pill" href="/service?id=<?= $catId ?>">
              <span class="btn-hanna-pill__inner">
                <span>Xem tất cả</span>
                <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
              </span>
            </a>
          </div>
        </div>

        <div class="col-lg-9<?= $isCream ? ' order-lg-1' : '' ?>">
          <?php if (empty($catServices)): ?>
            <div class="py-5 text-center text-muted">
              Hiện chưa có dịch vụ nào trong danh mục này.
            </div>
          <?php else: ?>
            <div class="category-slider-outer">
              <button type="button" class="btn-circle-nav category-nav-prev" data-action="prev"
                aria-label="Dịch vụ <?= $e($catName) ?> trước">
                <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
              </button>
              <div class="category-cards-wrap">
                <div class="slider-edge-fade-left<?= $isCream ? ' slider-edge-fade-left--cream' : '' ?>"
                  aria-hidden="true"></div>
                <div class="slider-edge-fade-right<?= $isCream ? ' slider-edge-fade-right--cream' : '' ?>"
                  aria-hidden="true"></div>
                <div class="row g-3">
                  <?php foreach ($catServices as $idx => $service): ?>
                    <?php $detailUrl = '/service-detail?name=' . urlencode((string) ($service['name'] ?? '')); ?>
                    <div class="col-md-4">
                      <article class="service-card<?= $idx === $activeSlot ? ' is-active' : '' ?>"
                        data-idx="<?= $idx ?>">
                        <div class="service-card__frame">
                          <div class="service-card__img-box">
                            <img src="<?= $e($service['main_image']) ?>" alt="<?= $e($service['name']) ?>" />
                          </div>
                        </div>
                        <h3 class="service-card__name"><?= $e($service['name']) ?></h3>
                        <p class="service-card__price">
                          <?= number_format((int) ($service['price'] ?? 0), 0, ',', '.') ?>đ
                        </p>
                        <a class="service-card__link" href="<?= $e($detailUrl) ?>">
                          <span>Xem chi tiết</span>
                          <img class="arrow-muted" src="/public/assets/icons/arrow-right-muted.svg" alt="" width="18"
                            height="14" />
                          <img class="arrow-green" src="/public/assets/icons/arrow-right-green.svg" alt="" width="18"
                            height="14" />
                        </a>
                      </article>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <button type="button" class="btn-circle-nav btn-circle-nav--flip category-nav-next" data-action="next"
                aria-label="Dịch vụ <?= $e($catName) ?> tiếp theo">
                <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
              </button>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
<?php endforeach; ?>

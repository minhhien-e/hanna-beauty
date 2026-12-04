<!-- ====================================================================
     9. TIN TỨC (News / Blog)
     ==================================================================== -->
<section class="news-section" id="tin-tuc">
  <div class="container hanna-container">
    <div class="section-heading mb-4">
      <span class="section-eyebrow">Hanna</span>
      <h2 class="section-title">Tin tức</h2>
      <p class="section-subtitle">Cập nhật xu hướng và bí quyết làm đẹp.</p>
    </div>

    <div class="news-slider-outer">
      <div class="position-relative news-slider-viewport">
        <div class="slider-edge-fade-left" aria-hidden="true"></div>
        <div class="slider-edge-fade-right" aria-hidden="true"></div>

        <div class="row g-3" id="newsGrid">
          <div class="col-lg-3 col-sm-6">
            <article class="news-card" data-news-idx="0">
              <div class="news-card__img">
                <img src="/public/assets/images/news-1.png"
                  alt="Những mẫu nail thanh lịch, sang trọng dành cho phái đẹp" />
              </div>
              <div class="news-card__meta">
                <span class="news-card__date">25/11/2026</span>
                <span class="news-card__sep" aria-hidden="true"></span>
                <span class="news-card__tag">Xu hướng Nails</span>
              </div>
              <h3 class="news-card__title">Những mẫu nail thanh lịch, sang trọng dành cho phái đẹp</h3>
              <div class="news-card__divider"></div>
            </article>
          </div>

          <div class="col-lg-3 col-sm-6">
            <article class="news-card is-active" data-news-idx="1">
              <div class="news-card__img">
                <img src="/public/assets/images/news-2.png"
                  alt="Kiểu tóc layer bồng bềnh giúp nàng thăng hạng nhan sắc" />
              </div>
              <div class="news-card__meta">
                <span class="news-card__date">23/11/2026</span>
                <span class="news-card__sep" aria-hidden="true"></span>
                <span class="news-card__tag">Xu hướng Hair</span>
              </div>
              <h3 class="news-card__title">Kiểu tóc layer bồng bềnh giúp nàng thăng hạng nhan sắc</h3>
              <div class="news-card__divider"></div>
            </article>
          </div>

          <div class="col-lg-3 col-sm-6">
            <article class="news-card" data-news-idx="2">
              <div class="news-card__img">
                <img src="/public/assets/images/news-3.png"
                  alt="Bí quyết chăm sóc móng chắc khỏe và giữ màu sơn lâu hơn" />
              </div>
              <div class="news-card__meta">
                <span class="news-card__date">20/11/2026</span>
                <span class="news-card__sep" aria-hidden="true"></span>
                <span class="news-card__tag">Bí quyết làm đẹp</span>
              </div>
              <h3 class="news-card__title">Bí quyết chăm sóc móng chắc khỏe và giữ màu sơn lâu hơn</h3>
              <div class="news-card__divider"></div>
            </article>
          </div>

          <div class="col-lg-3 col-sm-6">
            <article class="news-card" data-news-idx="3">
              <div class="news-card__img">
                <img src="/public/assets/images/news-4.png"
                  alt="Gội đầu dưỡng sinh – Tận hưởng phút giây thư giãn trọn vẹn" />
              </div>
              <div class="news-card__meta">
                <span class="news-card__date">15/11/2026</span>
                <span class="news-card__sep" aria-hidden="true"></span>
                <span class="news-card__tag">Chăm sóc &amp; Thư giãn</span>
              </div>
              <h3 class="news-card__title">Gội đầu dưỡng sinh – Tận hưởng phút giây thư giãn trọn vẹn</h3>
              <div class="news-card__divider"></div>
            </article>
          </div>
        </div>
      </div>

      <!-- Pagination Controls -->
      <div class="news-controls">
        <button type="button" class="btn-circle-nav" id="newsPrevBtn" aria-label="Bài viết trước">
          <img src="/public/assets/icons/slider-prev.svg" alt="" width="40" height="40" />
        </button>
        <div class="news-dots" id="newsDots" role="tablist" aria-label="Chọn bài viết nổi bật">
          <button type="button" class="news-dot" data-dot="0" aria-label="Bài 1"></button>
          <button type="button" class="news-dot is-near" data-dot="1" aria-label="Bài 2"></button>
          <button type="button" class="news-dot is-active" data-dot="2" aria-label="Bài 3"></button>
          <button type="button" class="news-dot is-near" data-dot="3" aria-label="Bài 4"></button>
        </div>
        <button type="button" class="btn-circle-nav btn-circle-nav--flip" id="newsNextBtn"
          aria-label="Bài viết tiếp theo">
          <img src="/public/assets/icons/slider-next.svg" alt="" width="40" height="40" />
        </button>
      </div>
    </div>
  </div>
</section>

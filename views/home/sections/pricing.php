<!-- ====================================================================
     4. BẢNG GIÁ DỊCH VỤ (Pricing Menus)
     ==================================================================== -->
<section class="pricing-section" id="bang-gia">
  <div class="pricing-section__bg" aria-hidden="true">
    <img src="/public/assets/images/pricing-bg.png" alt="" />
  </div>

  <div class="container hanna-container">
    <div class="section-heading mb-4">
      <span class="section-eyebrow">Hanna</span>
      <h2 class="section-title">Bảng giá <span class="text-accent-italic">dịch vụ</span></h2>
      <p class="section-subtitle">Lựa chọn dịch vụ làm đẹp phù hợp với phong cách của bạn</p>
    </div>

    <div class="pricing-slider-outer" id="pricingSlider">
      <button type="button" class="btn-circle-nav pricing-nav-prev" id="pricingPrevBtn" aria-label="Bảng giá trước">
        <img src="/public/assets/icons/nav-prev.svg" alt="" width="40" height="40" />
      </button>

      <div class="pricing-slider-viewport">
        <div class="row g-4" id="pricingGrid">
          <div class="col-md-4">
            <div class="pricing-card" data-pricing-idx="0"
              data-lightbox-src="/public/assets/images/pricing-menu-1.png"
              data-lightbox-title="Bảng giá dịch vụ Tóc" data-lightbox-zoom="true">
              <div class="pricing-card__viewport pricing-card__viewport--left">
                <img src="/public/assets/images/pricing-menu-1.png" alt="Bảng giá dịch vụ Tóc Nữ - Tóc Nam" />
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="pricing-card" data-pricing-idx="1"
              data-lightbox-src="/public/assets/images/pricing-menu-1.png" data-lightbox-title="Hair Services Menu"
              data-lightbox-zoom="true">
              <div class="pricing-card__viewport pricing-card__viewport--right">
                <img src="/public/assets/images/pricing-menu-1.png"
                  alt="Women &amp; Men Hair Services Price List" />
              </div>
            </div>
          </div>

          <div class="col-md-4">
            <div class="pricing-card" data-pricing-idx="2"
              data-lightbox-src="/public/assets/images/pricing-menu-3.png"
              data-lightbox-title="Bảng giá Chăm sóc Móng &amp; Spa" data-lightbox-zoom="true">
              <div class="pricing-card__viewport pricing-card__viewport--center">
                <img src="/public/assets/images/pricing-menu-3.png"
                  alt="Bảng giá Chăm sóc Móng &amp; Gội đầu dưỡng sinh" />
              </div>
            </div>
          </div>
        </div>
      </div>

      <button type="button" class="btn-circle-nav btn-circle-nav--flip pricing-nav-next" id="pricingNextBtn"
        aria-label="Bảng giá tiếp theo">
        <img src="/public/assets/icons/nav-next.svg" alt="" width="40" height="40" />
      </button>
    </div>

    <div class="pricing-progress" aria-hidden="true">
      <div class="pricing-progress__bar" id="pricingProgressBar"></div>
    </div>
  </div>
</section>

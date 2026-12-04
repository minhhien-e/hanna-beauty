<!-- ====================================================================
     10. ĐẶT LỊCH — HẸN LỊCH CÙNG HANNA
     ==================================================================== -->
<?php $bookingSectionClass = trim('booking-section ' . ($bookingSectionClass ?? '')); ?>
<section class="<?= htmlspecialchars($bookingSectionClass, ENT_QUOTES, 'UTF-8') ?>" id="dat-lich">
  <div class="container hanna-container">
    <div class="row g-3 align-items-stretch">
      <!-- Left Visual Card -->
      <div class="col-lg-6">
        <div class="booking-visual-card">
          <img class="booking-visual-card__img" src="/public/assets/images/booking-nail.png"
            alt="Đặt lịch làm đẹp cùng Hanna" />
          <div class="booking-visual-card__caption">
            <h3>Đặt lịch làm đẹp cùng <em>Hanna</em></h3>
            <p>Hãy để Hanna chăm chút vẻ đẹp của bạn bằng sự tinh tế và tận tâm. Đặt lịch ngay để trải nghiệm dịch
              vụ làm đẹp trọn vẹn.</p>
          </div>
        </div>
      </div>

      <!-- Right Booking Form -->
      <div class="col-lg-6">
        <div class="booking-form-card">
          <img class="booking-form-card__pattern" src="/public/assets/images/booking-pattern.png" alt=""
            aria-hidden="true" />
          <div class="booking-form-card__inner">
            <h2 class="booking-form-title">
              Hẹn lịch cùng <span class="text-accent-italic">Hanna</span>
            </h2>
            <p class="booking-form-subtitle">Chạm đến vẻ đẹp, tự tin tỏa sáng.</p>

            <form id="bookingForm" novalidate>
              <div class="row g-3">
                <div class="col-sm-6">
                  <label class="form-label booking-label" for="bkName">Họ và tên</label>
                  <input type="text" class="form-control booking-input" id="bkName" name="fullname"
                    placeholder="Nhập họ và tên" required />
                </div>
                <div class="col-sm-6">
                  <label class="form-label booking-label" for="bkPhone">Số điện thoại</label>
                  <input type="tel" class="form-control booking-input" id="bkPhone" name="phone"
                    placeholder="Nhập số điện thoại" required pattern="(0|\+84)(3|5|7|8|9)[0-9]{8}"
                    maxlength="10" />
                </div>
                <div class="col-sm-6">
                  <label class="form-label booking-label" for="bkEmail">Email</label>
                  <input type="email" class="form-control booking-input" id="bkEmail" name="email"
                    placeholder="Nhập địa chỉ email" required />
                </div>
                <div class="col-sm-6">
                  <label class="form-label booking-label" for="bkService">Dịch vụ quan tâm</label>
                  <select class="form-select booking-select" id="bkService" name="service" required>
                    <button>
                      <selectedcontent></selectedcontent>
                    </button>
                    <option value="" selected disabled>Lựa chọn dịch vụ</option>
                    <?php foreach ($categories ?? [] as $category): ?>
                      <option value="<?= (int) $category['id'] ?>">
                        <?= htmlspecialchars((string) $category['name'], ENT_QUOTES, 'UTF-8') ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div class="col-12">
                  <label class="form-label booking-label" for="bkNote">Nội dung</label>
                  <textarea class="form-control booking-textarea" id="bkNote" name="note" rows="3"
                    placeholder="Chia sẻ mong muốn làm đẹp của bạn..."></textarea>
                </div>
                <div class="col-12 mt-3">
                  <button type="submit" class="btn-booking-submit">
                    <span>Đặt lịch ngay</span>
                    <img src="/public/assets/icons/arrow-right-white.svg" alt="" width="18" height="14" />
                  </button>
                </div>
              </div>
            </form>

            <div id="bookingFeedback" class="alert alert-success rounded-pill py-2 px-4 mt-3 mb-0 d-none small"
              role="alert">
              Cảm ơn bạn đã đặt lịch! Hanna sẽ liên hệ xác nhận trong thời gian sớm nhất.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

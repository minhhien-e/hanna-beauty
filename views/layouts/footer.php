<footer class="hanna-footer" id="site-footer">
  <!-- Background photo + green overlay -->
  <div class="hanna-footer__bg" aria-hidden="true">
    <img src="/public/assets/images/footer-bg.png" alt="" />
  </div>

  <!-- Top center semicircular arch notch (Back to top) -->
  <a class="footer-top-notch" href="#top" aria-label="Lên đầu trang" title="Lên đầu trang">
    <img src="/public/assets/icons/footer-arch-notch.svg" alt="" width="112" height="112" />
  </a>

  <div class="container hanna-container hanna-footer__content">
    <div class="row gy-4 justify-content-between">
      <!-- Col 1: Brand Info & Socials -->
      <div class="col-lg-4 col-md-6">
        <div class="footer-logo-white" role="img" aria-label="HANNA"></div>
        <p class="footer-brand-desc">
          Trên hành trình phát triển, HANNA luôn lấy sự hài lòng của khách hàng làm động lực, lấy chất lượng dịch vụ làm nền tảng và sự tận tâm làm kim chỉ nam.
        </p>
        <div class="footer-socials">
          <a class="footer-social-link" href="#facebook" aria-label="Facebook">
            <img src="/public/assets/icons/social-1.svg" alt="Facebook" width="38" height="39" />
          </a>
          <a class="footer-social-link" href="#instagram" aria-label="Instagram">
            <img src="/public/assets/icons/social-2.svg" alt="Instagram" width="39" height="39" />
          </a>
          <a class="footer-social-link" href="#tiktok" aria-label="TikTok">
            <img src="/public/assets/icons/social-3.svg" alt="TikTok" width="38" height="39" />
          </a>
          <a class="footer-social-link" href="#youtube" aria-label="YouTube">
            <img src="/public/assets/icons/social-4.svg" alt="YouTube" width="38" height="39" />
          </a>
          <a class="footer-social-link" href="#zalo" aria-label="Zalo">
            <img src="/public/assets/icons/social-5.svg" alt="Zalo" width="38" height="38" />
          </a>
          <a class="footer-social-link" href="#messenger" aria-label="Messenger">
            <img src="/public/assets/icons/social-6.svg" alt="Messenger" width="38" height="38" />
          </a>
        </div>
      </div>

      <!-- Col 2: Services -->
      <div class="col-lg-2 col-md-6 col-sm-4">
        <h3 class="footer-col-title">Dịch vụ</h3>
        <ul class="footer-links">
          <?php foreach ($categories ?? [] as $category): ?>
            <li>
              <a href="/service?id=<?= (int) $category['id'] ?>">
                <?= htmlspecialchars((string) $category['name'], ENT_QUOTES, 'UTF-8') ?>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Col 3: Contact Info -->
      <div class="col-lg-3 col-md-7 col-sm-8">
        <h3 class="footer-col-title">Thông tin liên hệ</h3>
        <ul class="footer-contact-list">
          <li>
            <span>Địa chỉ:</span>
            <span>Tòa S7-02 Vinhome Park, Quận 9, Long Bình Thủ Đức</span>
          </li>
          <li>
            <span>Hotline:</span>
            <a href="tel:0333557755">033.355.7755</a>
          </li>
          <li>
            <span>Email:</span>
            <a href="mailto:lthngoc26802@gmail.com">lthngoc26802@gmail.com</a>
          </li>
          <li>
            <span>Website:</span>
            <a href="https://hannanails.com" target="_blank" rel="noopener">hannanails.com</a>
          </li>
        </ul>
      </div>

      <!-- Col 4: Facebook Fanpage -->
      <div class="col-lg-3 col-md-5 d-flex flex-column align-items-lg-end">
        <div style="width: 100%; max-width: 225px;">
          <h3 class="footer-col-title">Fanpage Facebook</h3>
          <a class="footer-fanpage-card" href="#fanpage" aria-label="Fanpage Facebook Hanna Hair &amp; Nail">
            <img src="/public/assets/images/footer-fanpage.png" alt="Fanpage Facebook Hanna Hair &amp; Nail" />
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Subtle Repeating Watermark Pattern -->
  <div class="footer-watermark-strip" aria-hidden="true">
    <div class="footer-watermark-tile"></div>
    <div class="footer-watermark-tile"></div>
    <div class="footer-watermark-tile"></div>
    <div class="footer-watermark-tile"></div>
    <div class="footer-watermark-tile"></div>
  </div>

  <!-- Copyright -->
  <p class="footer-copyright">
    Copyright &copy;2026 <strong>Hanna.</strong> All Right Reserved. Thiết kế web <strong>MIMA</strong>
  </p>
</footer>

<div id="header-include" class="sticky-top"
  data-active-nav="<?= htmlspecialchars($activeNav ?? 'home', ENT_QUOTES, 'UTF-8') ?>">
  <?php require __DIR__ . '/header.php'; ?>
</div>

<main>
  <?php require $content; ?>
</main>

<div id="footer-include">
  <?php require __DIR__ . '/footer.php'; ?>
</div>

<!-- Lightbox Modal (for Pricing Menus, Gallery & Album Photos with Zoom & Pan) -->
<div class="modal fade hanna-lightbox" id="hannaLightbox" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-xl">
    <div class="modal-content">
      <div class="modal-body">
        <div class="lightbox-stage" id="lightboxStage">
          <img id="lightboxImg" src="" alt="" draggable="false" />
        </div>
        <p id="lightboxCaption" class="lightbox-caption"></p>
      </div>
    </div>
  </div>
</div>

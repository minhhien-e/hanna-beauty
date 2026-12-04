/* ==========================================================================
   HANNA HAIR & NAIL - Interactive Behavior, Reusable Infinite Slider & Partials (jQuery)
   ========================================================================== */

(function ($) {
  'use strict';

  const isResponsive = () => window.innerWidth < 992;

  /* ==========================================================================
     1. SHARED PARTIALS LOADER (header.html / about.html / footer.html) & NAVIGATION
     ========================================================================== */

  function normalizeHomeAnchorLinks($container) {
    const onHome =
      /(?:^|\/)(?:home|index)(?:\.(?:php|html?))?$/i.test(window.location.pathname) ||
      window.location.pathname === '/';
    if (!onHome) return;

    $container
      .find('a[href^="/#"], a[href^="/index.php#"], a[href^="/views/home/index.php#"], a[href^="index.php#"]')
      .each(function () {
        const href = $(this).attr('href');
        $(this).attr('href', href.replace(/^(?:(?:\/views\/home)?\/?index\.php|\/)(?=#)/, ''));
      });
  }

  /**
   * Dynamically load shared partials (header.html, about.html, footer.html)
   */
  function loadPartials() {
    const parser = new DOMParser();
    const requests = $('[data-include]')
      .map(function () {
        const $slot = $(this);
        const url = $slot.attr('data-include');
        const selector = $slot.attr('data-selector');
        if (!url || !selector) return null;

        return $.ajax({ url, dataType: 'text' }).done((html) => {
          const doc = parser.parseFromString(html, 'text/html');
          const fragment = doc.querySelector(selector);
          if (!fragment) return;

          const $fragment = $(fragment);
          normalizeHomeAnchorLinks($fragment);
          $slot.empty().append($fragment);
        });
      })
      .get();

    return $.when.apply($, requests);
  }

  /**
   * Highlight active navigation link via data-active-nav or current page URL,
   * update on click & collapse mobile navbar
   */
  function initNavActiveState() {
    const $headerSlot = $('#header-include');
    const $navLinks = $('#site-header .hanna-nav > .nav-item > .nav-link');
    const $navCollapse = $('#hannaNavbar');

    let activeKey = $headerSlot.attr('data-active-nav') || '';
    if (!activeKey) {
      if ($('body').hasClass('page-introduce') || /introduce\.(?:php|html?)/i.test(window.location.pathname)) {
        activeKey = 'introduce';
      } else {
        activeKey = 'home';
      }
    }

    const $matched = $navLinks.filter(`[data-nav="${activeKey}"]`);
    if ($matched.length) {
      $navLinks.removeClass('active').removeAttr('aria-current');
      $matched.addClass('active').attr('aria-current', 'page');
    }

    $navLinks.not('.dropdown-toggle').on('click', function () {
      $navLinks.removeClass('active');
      $(this).addClass('active');

      if ($navCollapse.hasClass('show') && window.bootstrap) {
        window.bootstrap.Collapse.getOrCreateInstance($navCollapse[0]).hide();
      }
    });
  }

  /* ==========================================================================
     2. REUSABLE INFINITE HORIZONTAL SLIDER (jQuery)
     ========================================================================== */

  /**
   * Create a seamless infinite horizontal slider on any flex-nowrap row track.
   * Supports prev/next buttons, fade-out on exit / fade-in on enter, mouse drag,
   * horizontal wheel/trackpad, touch swipe, side-card click-to-center, active slot
   * highlighting, and jumping to any slide.
   */
  function createInfiniteSlider(options) {
    const {
      track,
      viewport,
      prevBtn = null,
      nextBtn = null,
      cardSelector = null,
      activeClass = 'is-active',
      getActiveSlot = () => 0,
      enableDrag = true,
      enableWheel = true,
      enableSwipe = true,
      clickSideToCenter = false,
      duration = 520,
      responsiveDuration = 850,
      onActiveChange = null,
    } = options || {};

    const $track = $(track);
    const $viewport = viewport ? $(viewport) : $track.parent();
    if (!$track.length || !$viewport.length || $track.children().length < 2) return null;

    const trackEl = $track[0];
    const viewportEl = $viewport[0];
    const getDuration = () => (isResponsive() ? responsiveDuration : duration);
    const getTransitions = (dur) => ({
      track: `transform ${dur}ms cubic-bezier(0.32, 0.72, 0, 1)`,
      exit: `opacity ${Math.round(dur * 0.54)}ms ease-out, transform ${Math.round(dur * 0.62)}ms ease-out`,
      enter: `opacity ${Math.round(dur * 0.74)}ms ease-out ${Math.round(dur * 0.18)}ms, transform ${Math.round(dur * 0.92)}ms cubic-bezier(0.22, 1, 0.36, 1) ${Math.round(dur * 0.08)}ms`,
    });

    let isAnimating = false;
    let wheelLock = false;
    let justDragged = false;

    const getVisibleCount = (step) => {
      if (!step) return 1;
      return Math.max(1, Math.round(viewportEl.getBoundingClientRect().width / step));
    };

    const resetSlideFade = ($el) => {
      if (!$el || !$el.length) return;
      $el.css({ transition: '', opacity: '', transform: '' });
    };

    const resolveSlot = () => {
      const slot = getActiveSlot();
      return Math.max(0, Math.min(slot, $track.children().length - 1));
    };

    const applyActiveAt = (slot) => {
      const $cols = $track.children();
      if (cardSelector) {
        $cols.each(function (i) {
          $(this).find(cardSelector).toggleClass(activeClass, i === slot);
        });
      }
      if (onActiveChange && $cols.eq(slot).length) {
        onActiveChange($cols.eq(slot)[0], slot);
      }
    };

    const sync = () => applyActiveAt(resolveSlot());

    const markDragged = () => {
      justDragged = true;
      $viewport.attr('data-just-dragged', '1');
      setTimeout(() => {
        justDragged = false;
        $viewport.removeAttr('data-just-dragged');
      }, 160);
    };

    const next = () => {
      if (isAnimating) return;
      isAnimating = true;

      const $firstCol = $track.children().first();
      const step = $firstCol[0].getBoundingClientRect().width;
      const visibleCount = getVisibleCount(step);
      const $clone = $firstCol.clone().attr('aria-hidden', 'true');
      if (cardSelector) $clone.find(cardSelector).removeClass(activeClass);
      $track.append($clone);

      const $exitingCol = $firstCol;
      const $enteringCol = $track.children().eq(visibleCount).length
        ? $track.children().eq(visibleCount)
        : $clone;

      $exitingCol.css({ transition: 'none', opacity: 1, transform: 'scale(1)' });
      $enteringCol.css({ transition: 'none', opacity: 0, transform: 'scale(0.9)' });
      void $enteringCol[0].offsetWidth;

      applyActiveAt(resolveSlot() + 1);

      let finished = false;
      const finalize = () => {
        if (finished) return;
        finished = true;
        $track.off('transitionend.hannaSlider', onEnd);
        resetSlideFade($exitingCol);
        resetSlideFade($enteringCol);
        $clone.remove();
        $track.append($firstCol);
        $track.css({ transition: 'none', transform: 'translateX(0)' });
        sync();
        isAnimating = false;
      };
      const onEnd = (e) => {
        const orig = e.originalEvent || e;
        if (e.target === trackEl && orig.propertyName === 'transform') finalize();
      };

      const activeDuration = getDuration();
      const transitions = getTransitions(activeDuration);

      $track.on('transitionend.hannaSlider', onEnd);
      requestAnimationFrame(() => {
        $track.css({ transition: transitions.track, transform: `translateX(-${step}px)` });
        $exitingCol.css({ transition: transitions.exit, opacity: 0, transform: 'scale(0.9)' });
        $enteringCol.css({ transition: transitions.enter, opacity: 1, transform: 'scale(1)' });
      });
      setTimeout(finalize, activeDuration + 120);
    };

    const prev = () => {
      if (isAnimating) return;
      isAnimating = true;

      const $lastCol = $track.children().last();
      const step = $lastCol[0].getBoundingClientRect().width;
      const visibleCount = getVisibleCount(step);
      const $clone = $lastCol.clone().attr('aria-hidden', 'true');
      if (cardSelector) $clone.find(cardSelector).removeClass(activeClass);
      $track.prepend($clone);

      const $enteringCol = $clone;
      const $exitingCol = $track.children().eq(visibleCount).length
        ? $track.children().eq(visibleCount)
        : $track.children().last();

      $track.css({ transition: 'none', transform: `translateX(-${step}px)` });
      $enteringCol.css({ transition: 'none', opacity: 0, transform: 'scale(0.9)' });
      $exitingCol.css({ transition: 'none', opacity: 1, transform: 'scale(1)' });
      void trackEl.offsetWidth; // Force reflow before animating back to 0

      applyActiveAt(resolveSlot());

      let finished = false;
      const finalize = () => {
        if (finished) return;
        finished = true;
        $track.off('transitionend.hannaSlider', onEnd);
        resetSlideFade($enteringCol);
        resetSlideFade($exitingCol);
        $clone.remove();
        $track.prepend($lastCol);
        $track.css({ transition: 'none', transform: 'translateX(0)' });
        sync();
        isAnimating = false;
      };
      const onEnd = (e) => {
        const orig = e.originalEvent || e;
        if (e.target === trackEl && orig.propertyName === 'transform') finalize();
      };

      const activeDuration = getDuration();
      const transitions = getTransitions(activeDuration);

      $track.on('transitionend.hannaSlider', onEnd);
      requestAnimationFrame(() => {
        $track.css({ transition: transitions.track, transform: 'translateX(0)' });
        $enteringCol.css({ transition: transitions.enter, opacity: 1, transform: 'scale(1)' });
        $exitingCol.css({ transition: transitions.exit, opacity: 0, transform: 'scale(0.9)' });
      });
      setTimeout(finalize, activeDuration + 120);
    };

    /**
     * Jump directly so the slide matching `predicate(slideEl)` lands in the active slot
     */
    const jumpTo = (predicate) => {
      if (isAnimating) return;
      const cols = $track.children().get();
      const targetSlot = resolveSlot();
      const currentPos = cols.findIndex(predicate);
      if (currentPos === -1 || currentPos === targetSlot) return;

      const shifts = (currentPos - targetSlot + cols.length) % cols.length;
      if (shifts === 1) {
        next();
      } else if (shifts === cols.length - 1) {
        prev();
      } else {
        for (let i = 0; i < shifts; i++) {
          $track.append($track.children().first());
        }
        sync();
      }
    };

    if (prevBtn) $(prevBtn).on('click', prev);
    if (nextBtn) $(nextBtn).on('click', next);

    if (clickSideToCenter) {
      $track.on('click', (e) => {
        if (justDragged || $(e.target).closest('a').length) return;
        const $col = $track.children().filter((_, child) => child.contains(e.target)).first();
        if (!$col.length) return;
        const idx = $col.index();
        const centerIdx = resolveSlot();
        if (idx < centerIdx) prev();
        else if (idx > centerIdx) next();
      });
    }

    if (enableWheel) {
      viewportEl.addEventListener(
        'wheel',
        (e) => {
          const horiz = Math.abs(e.deltaX) > Math.abs(e.deltaY) ? e.deltaX : e.shiftKey ? e.deltaY : 0;
          if (Math.abs(horiz) < 15) return;
          e.preventDefault();
          if (wheelLock) return;
          wheelLock = true;
          if (horiz > 0) next();
          else prev();
          setTimeout(() => {
            wheelLock = false;
          }, getDuration() + 40);
        },
        { passive: false }
      );
    }

    if (enableDrag) {
      let pointerDown = false;
      let startX = 0;

      $viewport.on('mousedown', (e) => {
        if (e.which !== 1) return;
        pointerDown = true;
        startX = e.clientX;
        $viewport.addClass('is-dragging');
      });

      $(window).on('mouseup', (e) => {
        if (!pointerDown) return;
        pointerDown = false;
        $viewport.removeClass('is-dragging');
        const dx = e.clientX - startX;
        if (Math.abs(dx) > 40) {
          markDragged();
          if (dx < 0) next();
          else prev();
        }
      });
    }

    if (enableSwipe) {
      let touchStartX = 0;
      viewportEl.addEventListener(
        'touchstart',
        (e) => {
          touchStartX = e.changedTouches[0].clientX;
        },
        { passive: true }
      );
      viewportEl.addEventListener(
        'touchend',
        (e) => {
          const dx = e.changedTouches[0].clientX - touchStartX;
          if (Math.abs(dx) > 40) {
            if (dx < 0) next();
            else prev();
          }
        },
        { passive: true }
      );
    }

    $(window).on('resize', sync);
    sync();

    return {
      next,
      prev,
      sync,
      jumpTo,
      isJustDragged: () => justDragged,
    };
  }

  // Expose globally & as a jQuery plugin for reuse across additional pages
  window.createInfiniteSlider = createInfiniteSlider;
  $.fn.hannaInfiniteSlider = function (options) {
    return createInfiniteSlider($.extend({}, options, { track: this }));
  };

  /* ==========================================================================
     3. SECTION SLIDERS (Powered by createInfiniteSlider)
     ========================================================================== */

  /**
   * 3A. Featured Services (Dịch vụ nổi bật)
   */
  function initFeaturedSlider() {
    const $group = $('[data-card-group="featured"]');
    const $viewport = $group.find('.featured-track-viewport');
    const $track = $viewport.children('.row');
    if (!$group.length || !$viewport.length || !$track.length) return;

    const slider = createInfiniteSlider({
      track: $track,
      viewport: $viewport,
      prevBtn: $group.find('[data-action="prev"]'),
      nextBtn: $group.find('[data-action="next"]'),
      cardSelector: '.featured-card',
      getActiveSlot: () => (window.innerWidth >= 992 ? 1 : 0),
    });

    $track.on('click', '.featured-card', function (e) {
      if (slider && slider.isJustDragged()) return;
      const href = $(this).attr('data-href');
      if (!href) return;
      if (e.ctrlKey || e.metaKey) {
        window.open(href, '_blank', 'noopener');
      } else {
        window.location.href = href;
      }
    });
  }

  /**
   * 3B. Pricing Menus (Bảng giá dịch vụ)
   */
  function initPricingProgress() {
    const $slider = $('#pricingSlider');
    const $viewport = $slider.find('.pricing-slider-viewport');
    const $track = $('#pricingGrid');
    const $bar = $('#pricingProgressBar');
    if (!$slider.length || !$viewport.length || !$track.length) return;

    const total = $track.children().length;
    const updateBar = (idx) => {
      if (!$bar.length) return;
      const safeIdx = ((idx % total) + total) % total;
      $bar.css('transform', `translateX(${safeIdx * 100}%)`);
    };

    createInfiniteSlider({
      track: $track,
      viewport: $viewport,
      prevBtn: $('#pricingPrevBtn'),
      nextBtn: $('#pricingNextBtn'),
      getActiveSlot: () => 0,
      onActiveChange: (slideEl) => {
        const idx = Number($(slideEl).find('.pricing-card').attr('data-pricing-idx') || 0);
        updateBar(idx);
      },
    });

    $track.on('mouseenter', '.pricing-card', function () {
      updateBar(Number($(this).attr('data-pricing-idx') || 0));
    });
  }

  /**
   * 3C. Hair / Nails / Spa Category Sliders
   */
  function initCategorySliders() {
    $('[data-service-slider]').each(function () {
      const $section = $(this);
      const $viewport = $section.find('.category-cards-wrap');
      const $track = $viewport.children('.row');
      if (!$viewport.length || !$track.length) return;

      const slider = createInfiniteSlider({
        track: $track,
        viewport: $viewport,
        prevBtn: $section.find('[data-action="prev"]'),
        nextBtn: $section.find('[data-action="next"]'),
        cardSelector: '.service-card',
        getActiveSlot: () => (window.innerWidth >= 768 && $track.children().length >= 3 ? 1 : 0),
        clickSideToCenter: true,
      });

      // Clicking the active (centered) service card navigates to its link
      $track.on('click', '.service-card', function (e) {
        if ((slider && slider.isJustDragged()) || $(e.target).closest('a, button').length) return;
        const $card = $(this);
        if (!$card.hasClass('is-active')) return;
        const href = $card.find('.service-card__link').attr('href');
        if (!href) return;
        if (e.ctrlKey || e.metaKey) {
          window.open(href, '_blank', 'noopener');
        } else if (href.startsWith('#')) {
          const $target = $(href);
          if ($target.length) $target[0].scrollIntoView({ behavior: 'smooth' });
        } else {
          window.location.href = href;
        }
      });
    });
  }

  /**
   * 3D. News Slider (Tin tức)
   */
  function initNewsSlider() {
    const $track = $('#newsGrid');
    const $dots = $('#newsDots .news-dot');
    if (!$track.length) return;

    const slider = createInfiniteSlider({
      track: $track,
      viewport: $track.closest('.news-slider-viewport'),
      prevBtn: $('#newsPrevBtn'),
      nextBtn: $('#newsNextBtn'),
      cardSelector: '.news-card',
      getActiveSlot: () => (window.innerWidth >= 992 ? 1 : 0),
      onActiveChange: (slideEl) => {
        const activeIdx = Number($(slideEl).find('.news-card').attr('data-news-idx') || 0);
        $dots.each(function (i) {
          const dist = Math.abs(i - activeIdx);
          $(this)
            .toggleClass('is-active', i === activeIdx)
            .toggleClass('is-near', dist === 1);
        });
      },
    });

    if (!slider) return;

    $dots.on('click', function () {
      const targetIdx = $dots.index(this);
      slider.jumpTo((col) => Number($(col).find('.news-card').attr('data-news-idx')) === targetIdx);
    });
  }

  /* ==========================================================================
     4. TESTIMONIALS, LIGHTBOX, BOOKING FORM & SEO TOGGLE
     ========================================================================== */

  /**
   * Customer Testimonials 3-slot cyclic slider with slide fade-out / fade-in
   */
  function initTestimonials() {
    const reviews = [
      {
        name: 'Nguyễn Minh Anh',
        role: 'Nhân viên văn phòng',
        img: '/public/assets/images/testimonial-prev.png',
        quote:
          '“Lần đầu đến Hanna làm móng sơn gel nhưng mình cực kỳ ấn tượng. Màu sơn lên chuẩn, bền đẹp hơn 3 tuần chưa bong tróc, nhân viên làm rất nhẹ nhàng và tỉ mỉ.”',
      },
      {
        name: 'Trần Ngọc Hân',
        role: 'Kinh doanh tự do',
        img: '/public/assets/images/testimonial-main.png',
        quote:
          '“Mình rất hài lòng với kiểu tóc mới tại Hanna. Nhân viên tư vấn tận tâm, tạo kiểu phù hợp với khuôn mặt, tóc mềm mượt và đẹp tự nhiên. Không gian cũng rất đẹp, mang lại cảm giác thoải mái khi làm đẹp.”',
      },
      {
        name: 'Lê Thảo Vy',
        role: 'Content Creator',
        img: '/public/assets/images/testimonial-next.png',
        quote:
          '“Gội đầu dưỡng sinh tại Hanna thật sự là chân ái sau những ngày làm việc căng thẳng. Tinh dầu thảo mộc thơm dịu, kỹ thuật massage cổ vai gáy cực kỳ thư giãn và dễ chịu.”',
      },
    ];

    const $mainImg = $('#testimonialMainImg');
    const $prevThumb = $('#testimonialPrevThumb img');
    const $nextThumb = $('#testimonialNextThumb img');
    const $quote = $('#testimonialQuote');
    const $name = $('#testimonialName');
    const $role = $('#testimonialRole');
    if (!$mainImg.length || !$quote.length || !$name.length || !$role.length) return;

    const $mainWrap = $mainImg.closest('.col-lg-8');
    let current = 1;
    let isTransitioning = false;

    const render = () => {
      const total = reviews.length;
      const prevIdx = (current - 1 + total) % total;
      const nextIdx = (current + 1) % total;
      const item = reviews[current];

      $mainImg.attr({ src: item.img, alt: `Khách hàng ${item.name}` });
      $quote.text(item.quote);
      $name.text(item.name);
      $role.text(item.role);

      if ($prevThumb.length) $prevThumb.attr('src', reviews[prevIdx].img);
      if ($nextThumb.length) $nextThumb.attr('src', reviews[nextIdx].img);
    };

    const step = (delta) => {
      if (isTransitioning) return;
      current = (current + delta + reviews.length) % reviews.length;

      if (!$mainWrap.length) {
        render();
        return;
      }

      isTransitioning = true;
      const outX = delta > 0 ? -24 : 24;
      const inX = -outX;
      const outMs = isResponsive() ? 360 : 220;
      const inMs = isResponsive() ? 480 : 300;

      $mainWrap.css({
        transition: `opacity ${outMs}ms ease, transform ${outMs}ms ease`,
        opacity: 0,
        transform: `translateX(${outX}px)`,
      });

      setTimeout(() => {
        render();
        $mainWrap.css({ transition: 'none', transform: `translateX(${inX}px)` });
        void $mainWrap[0].offsetWidth;

        requestAnimationFrame(() => {
          $mainWrap.css({
            transition: `opacity ${inMs}ms ease, transform ${inMs}ms cubic-bezier(0.25, 0.8, 0.25, 1)`,
            opacity: 1,
            transform: 'translateX(0)',
          });
        });

        setTimeout(() => {
          $mainWrap.css({ transition: '', transform: '' });
          isTransitioning = false;
        }, inMs + 20);
      }, outMs);
    };

    $('#testimonialPrevBtn, #testimonialPrevThumb').on('click', () => step(-1));
    $('#testimonialNextBtn, #testimonialNextThumb').on('click', () => step(1));
  }

  /**
   * Bootstrap Modal Lightbox for Pricing Menus & Album Photos
   * Supports zoom (wheel / click / double-tap / pinch / keyboard) & drag-to-pan
   */
  function initLightbox() {
    const $modal = $('#hannaLightbox');
    const $stage = $('#lightboxStage');
    const $img = $('#lightboxImg');
    const $caption = $('#lightboxCaption');
    if (!$modal.length || !$stage.length || !$img.length || !window.bootstrap) return;

    const stageEl = $stage[0];
    const imgEl = $img[0];
    const modal = new window.bootstrap.Modal($modal[0]);
    const MIN_SCALE = 1;
    const MAX_SCALE = 3;

    let scale = 1;
    let tx = 0;
    let ty = 0;

    const clampPan = () => {
      if (scale <= 1) {
        tx = 0;
        ty = 0;
        return;
      }
      const baseW = $img.outerWidth() || 400;
      const baseH = $img.outerHeight() || 500;
      const maxX = Math.max(0, (baseW * scale - $stage.innerWidth()) / 2 + 48);
      const maxY = Math.max(0, (baseH * scale - $stage.innerHeight()) / 2 + 48);
      tx = Math.min(maxX, Math.max(-maxX, tx));
      ty = Math.min(maxY, Math.max(-maxY, ty));
    };

    const render = (animate = false) => {
      clampPan();
      $img.css({
        transition: animate ? 'transform 0.22s ease' : 'none',
        transform: `translate(${tx}px, ${ty}px) scale(${scale})`,
      });
      $stage.toggleClass('is-zoomed', scale > 1);
    };

    const setZoom = (nextScale, animate = true) => {
      scale = Math.min(MAX_SCALE, Math.max(MIN_SCALE, Number(nextScale.toFixed(2))));
      if (scale <= 1) {
        tx = 0;
        ty = 0;
      }
      render(animate);
    };

    const resetZoom = (animate = false) => {
      scale = 1;
      tx = 0;
      ty = 0;
      render(animate);
    };

    const toggleZoomAt = (clientX, clientY) => {
      if (scale > 1) {
        resetZoom(true);
        return;
      }
      const rect = imgEl.getBoundingClientRect();
      const offsetX = clientX - (rect.left + rect.width / 2);
      const offsetY = clientY - (rect.top + rect.height / 2);
      scale = 2;
      tx = -offsetX;
      ty = -offsetY;
      render(true);
    };

    // Open lightbox when clicking any pricing menu or album image
    $(document).on('click', '[data-lightbox-src]', function () {
      const $trigger = $(this);
      if ($trigger.closest('[data-just-dragged]').length) return;

      const src = $trigger.attr('data-lightbox-src');
      const title = $trigger.attr('data-lightbox-title') || '';
      $img.attr({ src, alt: title });
      $caption.text(title);
      resetZoom(false);
      modal.show();
    });

    $modal.on('hidden.bs.modal', () => resetZoom(false));

    // Mouse wheel zoom
    stageEl.addEventListener(
      'wheel',
      (e) => {
        e.preventDefault();
        const delta = e.deltaY < 0 ? 0.25 : -0.25;
        setZoom(scale + delta, false);
      },
      { passive: false }
    );

    // Mouse drag-to-pan & click-to-zoom
    let isPointerDown = false;
    let didDrag = false;
    let startX = 0;
    let startY = 0;
    let originTx = 0;
    let originTy = 0;

    $stage.on('mousedown', (e) => {
      if (e.which !== 1) return;
      isPointerDown = true;
      didDrag = false;
      startX = e.clientX;
      startY = e.clientY;
      originTx = tx;
      originTy = ty;
      if (scale > 1) $stage.addClass('is-panning');
    });

    $(window).on('mousemove', (e) => {
      if (!isPointerDown || scale <= 1) return;
      const dx = e.clientX - startX;
      const dy = e.clientY - startY;
      if (Math.abs(dx) > 4 || Math.abs(dy) > 4) didDrag = true;
      tx = originTx + dx;
      ty = originTy + dy;
      render(false);
    });

    $(window).on('mouseup', () => {
      if (!isPointerDown) return;
      isPointerDown = false;
      $stage.removeClass('is-panning');
    });

    $img.on('click', (e) => {
      e.stopPropagation();
      if (didDrag) {
        didDrag = false;
        return;
      }
      toggleZoomAt(e.clientX, e.clientY);
    });

    $stage.on('click', (e) => {
      if (e.target === stageEl && scale === 1) {
        modal.hide();
      }
    });

    // Touch pinch-to-zoom, drag-to-pan, and double-tap zoom
    let pinchStartDist = 0;
    let pinchStartScale = 1;
    let touchPanning = false;
    let lastTapTime = 0;

    const getTouchDist = (t1, t2) =>
      Math.hypot(t2.clientX - t1.clientX, t2.clientY - t1.clientY);

    stageEl.addEventListener(
      'touchstart',
      (e) => {
        if (e.touches.length === 2) {
          touchPanning = false;
          pinchStartDist = getTouchDist(e.touches[0], e.touches[1]);
          pinchStartScale = scale;
        } else if (e.touches.length === 1) {
          const now = Date.now();
          if (now - lastTapTime < 280 && e.target === imgEl) {
            toggleZoomAt(e.touches[0].clientX, e.touches[0].clientY);
            lastTapTime = 0;
            return;
          }
          lastTapTime = now;
          if (scale > 1) {
            touchPanning = true;
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
            originTx = tx;
            originTy = ty;
          }
        }
      },
      { passive: true }
    );

    stageEl.addEventListener(
      'touchmove',
      (e) => {
        if (e.touches.length === 2 && pinchStartDist > 0) {
          e.preventDefault();
          const dist = getTouchDist(e.touches[0], e.touches[1]);
          setZoom(pinchStartScale * (dist / pinchStartDist), false);
        } else if (e.touches.length === 1 && touchPanning && scale > 1) {
          e.preventDefault();
          tx = originTx + (e.touches[0].clientX - startX);
          ty = originTy + (e.touches[0].clientY - startY);
          render(false);
        }
      },
      { passive: false }
    );

    stageEl.addEventListener('touchend', (e) => {
      if (e.touches.length < 2) pinchStartDist = 0;
      if (e.touches.length === 0) touchPanning = false;
    });

    // Keyboard shortcuts while lightbox is open
    $(document).on('keydown', (e) => {
      if (!$modal.hasClass('show')) return;
      if (e.key === '+' || e.key === '=') {
        e.preventDefault();
        setZoom(scale + 0.5, true);
      } else if (e.key === '-') {
        e.preventDefault();
        setZoom(scale - 0.5, true);
      } else if (e.key === '0') {
        e.preventDefault();
        resetZoom(true);
      }
    });
  }

  /**
   * Booking Form validation & feedback
   */
  function initBookingForm() {
    const $form = $('#bookingForm');
    const $feedback = $('#bookingFeedback');
    if (!$form.length) return;

    $form.on('submit', function (e) {
      e.preventDefault();
      $form.addClass('was-validated');
      if (!this.checkValidity()) return;

      $feedback.removeClass('d-none');
      this.reset();
      $form.removeClass('was-validated');

      setTimeout(() => {
        $feedback.addClass('d-none');
      }, 5000);
    });
  }

  /* ==========================================================================
     5. SCROLL & OPACITY REVEAL ANIMATIONS
     ========================================================================== */

  /**
   * Pure Opacity Hero Fade for Về Hanna section
   * Desktop: reveals once; Responsive (< 992px): fades out on leave, fades in on re-entry
   */
  function initAboutOpacityFade() {
    const $aboutSection = $('#gioi-thieu');
    if (!$aboutSection.length) return;

    if (!('IntersectionObserver' in window)) {
      $aboutSection.addClass('is-fade-visible');
      return;
    }

    $aboutSection.addClass('is-fade-ready');

    const observer = new IntersectionObserver(
      (entries) => {
        $.each(entries, (_, entry) => {
          if (entry.isIntersecting) {
            $aboutSection.addClass('is-fade-visible');
          } else if (isResponsive()) {
            $aboutSection.removeClass('is-fade-visible');
          }
        });
      },
      { threshold: 0.08, rootMargin: '-20px 0px -20px 0px' }
    );

    observer.observe($aboutSection[0]);

    $(window).on('resize', () => {
      if (!isResponsive() && $aboutSection[0].getBoundingClientRect().top < window.innerHeight) {
        $aboutSection.addClass('is-fade-visible');
      }
    });
  }

  /**
   * Scroll Reveal Animation for all content sections (reusable via data-reveal)
   * Desktop: one-shot reveal; Responsive (< 992px): smooth fade-out when leaving & fade-in when entering
   */
  function initScrollReveal() {
    const revealConfig = [
      { selector: '#hero .hero-stage', type: 'up', delay: 0 },
      { selector: '#dich-vu-noi-bat .section-heading', type: 'up', delay: 0 },
      { selector: '#dich-vu-noi-bat .featured-slider-outer', type: 'up', delay: 120 },
      { selector: '#bang-gia .section-heading', type: 'up', delay: 0 },
      { selector: '#bang-gia .pricing-slider-outer', type: 'up', delay: 120 },
      { selector: '#bang-gia .pricing-progress', type: 'up', delay: 200 },
      { selector: '#hair .category-info', type: 'left', delay: 0 },
      { selector: '#hair .category-slider-outer', type: 'right', delay: 120 },
      { selector: '#nails .category-info', type: 'right', delay: 0 },
      { selector: '#nails .category-slider-outer', type: 'left', delay: 120 },
      { selector: '#spa .category-info', type: 'left', delay: 0 },
      { selector: '#spa .category-slider-outer', type: 'right', delay: 120 },
      { selector: '.quote-banner__content', type: 'zoom', delay: 0 },
      { selector: '#album .section-heading', type: 'up', delay: 0 },
      { selector: '#album .album-photo', type: 'zoom', stagger: 60, baseDelay: 60 },
      { selector: '#cam-nhan .section-heading', type: 'up', delay: 0 },
      { selector: '#cam-nhan .testimonial-stage', type: 'up', delay: 120 },
      { selector: '#tin-tuc .section-heading', type: 'up', delay: 0 },
      { selector: '#tin-tuc .news-slider-outer', type: 'up', delay: 120 },
      { selector: '#dat-lich .booking-visual-card', type: 'left', delay: 0 },
      { selector: '#dat-lich .booking-form-card', type: 'right', delay: 120 },
      { selector: '.page-service .section-heading', type: 'up', delay: 0 },
      { selector: '.page-service [data-load-more-grid] > [class*="col-"]', type: 'up', stagger: 70, rowWrap: isResponsive() ? 2 : 4 },
      { selector: '.page-service [data-load-more-wrap]', type: 'up', delay: 80 },
      { selector: '.page-service-detail .sd-related-grid .service-card', type: 'up', stagger: 70, rowWrap: isResponsive() ? 2 : 4 },
      { selector: '.seo-intro-section .seo-intro-box', type: 'up', delay: 0 },
    ];

    $.each(revealConfig, (_, cfg) => {
      const { selector, type, delay = 0, stagger = 0, baseDelay = 0, rowWrap = 0 } = cfg;
      $(selector).each(function (idx) {
        const $el = $(this);
        if (!$el.attr('data-reveal')) {
          $el.attr('data-reveal', type);
        }
        const staggerIdx = rowWrap ? idx % rowWrap : idx;
        const computedDelay = stagger ? baseDelay + staggerIdx * stagger : delay;
        if (computedDelay > 0 && !this.style.getPropertyValue('--reveal-delay')) {
          this.style.setProperty('--reveal-delay', `${computedDelay}ms`);
        }
      });
    });

    const $targets = $('[data-reveal]');
    if (!$targets.length) return;

    if (!('IntersectionObserver' in window)) {
      $targets.addClass('is-revealed');
      return;
    }

    $(document.documentElement).addClass('has-scroll-reveal');

    const observer = new IntersectionObserver(
      (entries) => {
        $.each(entries, (_, entry) => {
          const $el = $(entry.target);
          if (entry.isIntersecting) {
            $el.addClass('is-revealed').removeClass('is-exited-top');
          } else if (isResponsive()) {
            $el
              .removeClass('is-revealed')
              .toggleClass('is-exited-top', entry.boundingClientRect.top < 0);
          }
        });
      },
      { threshold: 0.06, rootMargin: '-24px 0px -24px 0px' }
    );

    const initialVisible = [];
    $targets.each(function () {
      const $el = $(this);
      if (!$el.hasClass('is-load-hidden')) {
        const rect = this.getBoundingClientRect();
        if (rect.top < window.innerHeight * 0.96 && rect.bottom > 0) {
          initialVisible.push($el);
        }
      }
      observer.observe(this);
    });

    if (initialVisible.length) {
      window.requestAnimationFrame(() => {
        window.requestAnimationFrame(() => {
          $.each(initialVisible, (_, $el) => {
            if (!$el.hasClass('is-load-hidden')) {
              $el.addClass('is-revealed').removeClass('is-exited-top');
            }
          });
        });
      });
    }

    $(window).on('resize', () => {
      if (isResponsive()) return;
      $targets.each(function () {
        const $el = $(this).removeClass('is-exited-top');
        if (this.getBoundingClientRect().top < window.innerHeight) {
          $el.addClass('is-revealed');
        }
      });
    });
  }

  window.initScrollReveal = initScrollReveal;

  /**
   * Introduce Page: Impressive Numbers count-up animation on scroll
   */
  function initStatsCounter() {
    const $strip = $('.stats-strip');
    const $nums = $strip.find('.stat-item__num[data-count]');
    if (!$strip.length || !$nums.length) return;

    const formatNum = (val, pad, suffix) => {
      const str = pad ? String(val).padStart(pad, '0') : String(val);
      return `${str}${suffix || ''}`;
    };

    const runCount = () => {
      $nums.each(function () {
        const $el = $(this);
        const target = Number($el.attr('data-count')) || 0;
        const pad = Number($el.attr('data-pad')) || 0;
        const suffix = $el.attr('data-suffix') || '';
        const dur = 1200;
        const startTime = performance.now();

        const tick = (now) => {
          const progress = Math.min(1, (now - startTime) / dur);
          const eased = 1 - Math.pow(1 - progress, 3);
          const val = Math.round(eased * target);
          $el.text(formatNum(val, pad, suffix));
          if (progress < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
      });
    };

    if (!('IntersectionObserver' in window)) {
      runCount();
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        $.each(entries, (_, entry) => {
          if (!entry.isIntersecting) return;
          runCount();
          observer.unobserve($strip[0]);
        });
      },
      { threshold: 0.3 }
    );
    observer.observe($strip[0]);
  }

  /**
   * Introduce Page: Interactive Milestones Timeline (2026 / 2025 / 2024 / 2023)
   */
  function initMilestones() {
    const $nodes = $('.milestone-node[data-year]');
    const $detail = $('#milestoneActiveDetail');
    const $year = $('#milestoneYear');
    const $desc = $('#milestoneDesc');
    const $img = $('#milestoneImg');
    if (!$nodes.length || !$year.length || !$desc.length) return;

    const milestoneData = {
      '2026': {
        text: 'Tiếp tục mở rộng hệ sinh thái chăm sóc sắc đẹp toàn diện với quy trình chuẩn hóa, không gian thư giãn nâng cấp và các dòng sản phẩm lành tính cao cấp dành riêng cho khách hàng Hanna.',
        img: '/public/assets/images/intro-milestone-2025.png',
        alt: 'Không gian Hanna Hair & Nail năm 2026',
      },
      '2025': {
        text: 'Trên hành trình phát triển, HANNA luôn lấy sự hài lòng của khách hàng làm động lực, lấy chất lượng dịch vụ làm nền tảng và sự tận tâm làm kim chỉ nam. Mỗi ngày là một cơ hội để HANNA hoàn thiện mình, lan tỏa những giá trị tích cực và đồng hành cùng khách hàng trên hành trình khám phá vẻ đẹp riêng biệt của bản thân.',
        img: '/public/assets/images/intro-milestone-2025.png',
        alt: 'Không gian salon Hanna Hair & Nail năm 2025',
      },
      '2024': {
        text: 'Đánh dấu cột mốc vượt hơn 1.000 khách hàng thân thiết cùng việc hoàn thiện bộ ba dịch vụ chủ lực Hair – Nails – Spa gội đầu dưỡng sinh thảo mộc với đội ngũ kỹ thuật viên tay nghề cao.',
        img: '/public/assets/images/intro-milestone-2025.png',
        alt: 'Hành trình phát triển Hanna Hair & Nail năm 2024',
      },
      '2023': {
        text: 'Khởi đầu từ niềm đam mê cái đẹp và mong muốn kiến tạo một không gian nhẹ nhàng, thanh lịch — nơi mỗi vị khách đều được lắng nghe, nâng niu và chăm chút tỉ mỉ trong từng chi tiết nhỏ nhất.',
        img: '/public/assets/images/intro-milestone-2025.png',
        alt: 'Những ngày đầu thành lập Hanna Hair & Nail năm 2023',
      },
    };

    $nodes.on('click', function () {
      const $btn = $(this);
      const yr = $btn.attr('data-year');
      const data = milestoneData[yr];
      if (!data || $btn.hasClass('is-active')) return;

      $nodes.removeClass('is-active').attr('aria-selected', 'false');
      $btn.addClass('is-active').attr('aria-selected', 'true');

      $detail.addClass('is-switching');
      setTimeout(() => {
        $year.text(yr);
        $desc.text(data.text);
        if ($img.length) $img.attr({ src: data.img, alt: data.alt });
        $detail.removeClass('is-switching');
      }, 180);
    });
  }

  /**
   * Introduce Page: Team Pill Carousel (Powered by createInfiniteSlider)
   */
  function initTeamSlider() {
    const $section = $('#doi-ngu');
    const $viewport = $section.find('.team-slider-viewport');
    const $track = $('#teamGrid');
    if (!$section.length || !$viewport.length || !$track.length) return;

    createInfiniteSlider({
      track: $track,
      viewport: $viewport,
      prevBtn: $section.find('[data-action="prev"]'),
      nextBtn: $section.find('[data-action="next"]'),
      cardSelector: '.team-pill-card',
      getActiveSlot: () => (window.innerWidth >= 768 ? 1 : 0),
      clickSideToCenter: true,
    });
  }

  /**
   * Reusable Load More Grid (supports separate desktop & responsive initial/step counts)
   */
  function initLoadMoreGrid() {
    $('[data-load-more-container]').each(function () {
      const $wrap = $(this);
      const $grid = $wrap.find('[data-load-more-grid]');
      const $btnWrap = $wrap.find('[data-load-more-wrap]');
      const $btn = $wrap.find('[data-load-more-btn]');
      const $items = $grid.children();
      if (!$grid.length || !$btn.length || !$items.length) return;

      const desktopInitial = Number($grid.attr('data-initial')) || 4;
      const desktopStep = Number($grid.attr('data-step')) || desktopInitial;
      const respInitial = Number($grid.attr('data-initial-responsive')) || desktopInitial;
      const respStep = Number($grid.attr('data-step-responsive')) || respInitial;
      const loadMode = $grid.attr('data-load-mode') || 'step';

      const getInitial = () => (isResponsive() ? respInitial : desktopInitial);
      const getStep = (currentVisible) => {
        if (loadMode === 'double') return currentVisible;
        return isResponsive() ? respStep : desktopStep;
      };

      let lastMode = isResponsive();
      let visibleCount = Math.min($items.length, getInitial());

      const syncVisibility = (animateFrom = -1) => {
        const newlyShown = [];
        const colsPerRow = isResponsive() ? 2 : 4;
        $items.each(function (i) {
          const $item = $(this);
          if (i < visibleCount) {
            $item.removeClass('is-load-hidden is-load-entering');
            if (animateFrom >= 0 && i >= animateFrom) {
              const colIdx = (i - animateFrom) % colsPerRow;
              this.style.setProperty('--reveal-delay', `${colIdx * 70}ms`);
              $item.removeClass('is-revealed is-exited-top');
              newlyShown.push($item);
            }
          } else {
            $item.addClass('is-load-hidden').removeClass('is-load-entering is-revealed is-exited-top');
          }
        });

        if (newlyShown.length) {
          window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
              $.each(newlyShown, (_, $item) => {
                $item.addClass('is-revealed');
              });
            });
          });
        }

        const hasMore = visibleCount < $items.length;
        ($btnWrap.length ? $btnWrap : $btn).toggle(hasMore);
      };

      syncVisibility(-1);

      $btn.on('click', () => {
        const prevCount = visibleCount;
        visibleCount = Math.min($items.length, visibleCount + getStep(prevCount));
        syncVisibility(prevCount);
      });

      $(window).on('resize', () => {
        const currentMode = isResponsive();
        if (currentMode === lastMode) return;
        lastMode = currentMode;
        visibleCount = Math.min($items.length, getInitial());
        syncVisibility(-1);
      });
    });
  }

  /**
   * Wire full-card click & keyboard navigation for .service-card items
   * and click-to-scroll on .intro-hero__logo-wrap
   */
  function initServiceCardLinks() {
    // Clicking .intro-hero__logo-wrap scrolls smoothly to the linked hero scroll target
    $('.intro-hero').each(function () {
      const $hero = $(this);
      const $logoWrap = $hero.find('.intro-hero__logo-wrap');
      const $scrollBtn = $hero.find('.intro-hero__scroll-btn');
      if (!$logoWrap.length || !$scrollBtn.length) return;

      $logoWrap.on('click', () => {
        const href = $scrollBtn.attr('href');
        if (href && href.startsWith('#')) {
          const $target = $(href);
          if ($target.length) $target[0].scrollIntoView({ behavior: 'smooth' });
        }
      });
    });

    const navigateCard = ($card, openNewTab = false) => {
      const href = $card.find('.service-card__link').attr('href');
      if (!href) return;
      if (openNewTab) {
        window.open(href, '_blank', 'noopener');
      } else if (href.startsWith('#')) {
        const $target = $(href);
        if ($target.length) $target[0].scrollIntoView({ behavior: 'smooth' });
      } else {
        window.location.href = href;
      }
    };

    $('.service-card').each(function () {
      const $card = $(this);
      if ($card.closest('[data-service-slider]').length) return;
      if (!$card.find('.service-card__link[href]').length) return;
      if (!$card.attr('tabindex')) {
        $card.attr({ tabindex: '0', role: 'link' });
      }
    });

    $(document).on('click', '.service-card', function (e) {
      const $card = $(this);
      if ($card.closest('[data-service-slider]').length) return;
      if ($(e.target).closest('a, button').length) return;
      if (window.getSelection && window.getSelection().toString().length) return;
      navigateCard($card, e.ctrlKey || e.metaKey);
    });

    $(document).on('keydown', '.service-card', function (e) {
      if (e.key !== 'Enter' && e.key !== ' ') return;
      const $card = $(this);
      if ($card.closest('[data-service-slider]').length) return;
      if ($(e.target).closest('a, button').length) return;
      e.preventDefault();
      navigateCard($card, e.ctrlKey || e.metaKey);
    });
  }

  /**
   * Service Detail Page: Gallery thumbnail switcher, TOC accordion & Article expand toggle
   */
  function initServiceDetail() {
    // 1. Gallery thumbnails -> swap main photo & sync lightbox source
    const $gallery = $('[data-sd-gallery]');
    if ($gallery.length) {
      const $mainImg = $gallery.find('#sdMainPhoto');
      const $thumbs = $gallery.find('[data-sd-thumb]');
      const defaultSrc = $mainImg.attr('data-default-src') || $mainImg.attr('src');
      const defaultAlt = $mainImg.attr('data-default-alt') || $mainImg.attr('alt');

      const swapMainPhoto = (nextSrc, nextAlt) => {
        if (!$mainImg.length || !nextSrc || $mainImg.attr('src') === nextSrc) return;
        $mainImg.addClass('is-swapping');
        window.setTimeout(() => {
          $mainImg
            .attr('src', nextSrc)
            .attr('alt', nextAlt)
            .attr('data-lightbox', nextSrc)
            .attr('data-caption', `${nextAlt} – Hanna Hair & Nail`);
          $mainImg.removeClass('is-swapping');
        }, 140);
      };

      $thumbs.on('click', function () {
        const $btn = $(this);
        if ($btn.hasClass('is-active')) {
          $btn.removeClass('is-active');
          swapMainPhoto(defaultSrc, defaultAlt);
          return;
        }
        $thumbs.removeClass('is-active');
        $btn.addClass('is-active');
        swapMainPhoto($btn.attr('data-src'), $btn.attr('data-alt') || defaultAlt);
      });
    }

    // 2. Article expand / collapse toggle ("Xem thêm bài viết")
    const $articleCard = $('#chi-tiet-dich-vu');
    const $articleBody = $('#sdArticleBody');
    const $articleToggle = $('#sdArticleToggle');
    const $articleLabel = $('#sdArticleToggleLabel');
    const defaultToggleLabel = $articleLabel.length ? $articleLabel.text().trim() : 'Xem thêm bài viết';

    const setArticleExpanded = (expanded) => {
      if (!$articleCard.length || !$articleBody.length || !$articleToggle.length) return;
      $articleCard.toggleClass('is-expanded', expanded);
      $articleBody.toggleClass('is-expanded', expanded);
      $articleToggle.attr('aria-expanded', String(expanded));
      if ($articleLabel.length) {
        $articleLabel.text(expanded ? 'Thu gọn bài viết' : defaultToggleLabel);
      }
    };

    if ($articleToggle.length) {
      $articleToggle.on('click', () => {
        setArticleExpanded(!$articleBody.hasClass('is-expanded'));
      });
    }

    // 3. Table of Contents ("Mục lục") accordion & jump links
    const $toc = $('[data-sd-toc]');
    if ($toc.length) {
      const $tocBtn = $toc.find('#sdTocToggle');
      const $tocBody = $toc.find('#sdTocList');

      $tocBtn.on('click', () => {
        const willOpen = !$toc.hasClass('is-open');
        $toc.toggleClass('is-open', willOpen);
        $tocBtn.attr('aria-expanded', String(willOpen));
        if (willOpen) {
          $tocBody.removeAttr('hidden').hide().slideDown(220);
        } else {
          $tocBody.slideUp(200, function () {
            $(this).attr('hidden', true);
          });
        }
      });

      $toc.find('a[href^="#"]').on('click', function (e) {
        const targetId = $(this).attr('href');
        const $target = $(targetId);
        if (!$target.length) return;
        e.preventDefault();
        if (!$articleBody.hasClass('is-expanded')) {
          setArticleExpanded(true);
        }
        window.setTimeout(() => {
          $target[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 120);
      });
    }
  }

  /**
   * SEO Intro text expand / collapse toggle
   */
  function initSeoToggle() {
    const $text = $('#seoIntroText');
    const $btn = $('#seoToggleBtn');
    const $label = $('#seoToggleLabel');
    if (!$text.length || !$btn.length || !$label.length) return;

    const collapsedLabel = $label.text().trim() || 'Xem thêm bài viết';

    $btn.on('click', () => {
      $text.toggleClass('is-expanded');
      const expanded = $text.hasClass('is-expanded');
      $btn.attr('aria-expanded', String(expanded));
      $label.text(expanded ? 'Thu gọn nội dung' : collapsedLabel);
    });
  }

  /* ==========================================================================
     INIT ON DOM READY
     ========================================================================== */
  $(function () {
    loadPartials().always(() => {
      normalizeHomeAnchorLinks($(document));
      initNavActiveState();
      initAboutOpacityFade();
    });

    initLoadMoreGrid();
    initServiceCardLinks();
    initServiceDetail();
    initScrollReveal();
    initFeaturedSlider();
    initPricingProgress();
    initCategorySliders();
    initTestimonials();
    initNewsSlider();
    initStatsCounter();
    initMilestones();
    initTeamSlider();
    initLightbox();
    initBookingForm();
    initSeoToggle();
  });
})(jQuery);

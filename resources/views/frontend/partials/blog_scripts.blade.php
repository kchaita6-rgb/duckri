{{-- Partial สคริปต์และ Modal Lightbox สำหรับขยายดูรูปภาพประกอบในหน้าบทความ (รองรับคีย์บอร์ดและคำบรรยายภาพ) --}}
<!-- Lightbox Modal -->
<div id="drdLightbox" class="drd-lightbox" role="dialog" aria-modal="true" aria-label="{{ __('blog_ui.article.lightbox_aria') }}">
  <div class="drd-lightbox-inner">
    <button type="button" class="drd-lightbox-close" id="drdLightboxClose" aria-label="{{ __('blog_ui.article.lightbox_close') }}">&times;</button>
    <img id="drdLightboxImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="{{ __('blog_ui.article.lightbox_alt') }}">
    <div id="drdLightboxCaption" class="drd-lightbox-caption"></div>
  </div>
</div>

<script>
  (function () {
    // Gallery filter tabs
    var tabButtons = document.querySelectorAll('.drd-tab-btn');
    var galleryItems = document.querySelectorAll('.drd-gallery-item');

    tabButtons.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var filter = btn.getAttribute('data-filter');
        tabButtons.forEach(function (b) { b.classList.remove('active'); });
        btn.classList.add('active');

        galleryItems.forEach(function (item) {
          var cat = item.getAttribute('data-category');
          item.style.display = (filter === 'all' || cat === filter) ? '' : 'none';
        });
      });
    });

    // Auto-build TOC for generic articles if empty
    var autoToc = document.getElementById('drdAutoToc');
    var richBody = document.querySelector('.drd-article-rich');
    if (autoToc && richBody) {
      var headings = richBody.querySelectorAll('h2, h3');
      if (headings.length > 0) {
        headings.forEach(function (h, idx) {
          var id = h.id || ('sec-auto-' + (idx + 1));
          h.id = id;
          var li = document.createElement('li');
          li.innerHTML =
            '<a href="#' + id + '" class="drd-toc-link">' +
              '<span class="drd-toc-num">' + (idx + 1) + '</span>' +
              '<span>' + h.textContent.trim() + '</span>' +
            '</a>';
          autoToc.appendChild(li);
        });
      } else {
        var tocCard = autoToc.closest('.drd-toc-card');
        if (tocCard) tocCard.style.display = 'none';
      }
    }

    // Lightbox modal
    var lightbox = document.getElementById('drdLightbox');
    var lbImg = document.getElementById('drdLightboxImg');
    var lbCap = document.getElementById('drdLightboxCaption');
    var lbClose = document.getElementById('drdLightboxClose');

    document.querySelectorAll('.drd-lightbox-trigger').forEach(function (trigger) {
      trigger.addEventListener('click', function () {
        lbImg.src = trigger.getAttribute('data-src');
        lbCap.textContent = trigger.getAttribute('data-caption') || '';
        lightbox.classList.add('open');
      });
    });

    function closeLightbox() {
      lightbox.classList.remove('open');
      lbImg.src = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==';
    }

    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lightbox) {
      lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) closeLightbox();
      });
    }
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightbox && lightbox.classList.contains('open')) closeLightbox();
    });

    // Six-slat top-down screen turn-in showcase
    document.querySelectorAll('.drd-slat-stage').forEach(function (stage) {
      var overviewScreen = stage.querySelector('[data-slat-screen="overview"]');
      var detailScreen = stage.querySelector('[data-slat-screen="detail"]');
      if (!overviewScreen || !detailScreen) return;

      var cards = Array.prototype.slice.call(overviewScreen.querySelectorAll('.drd-slat-card'));
      var backBtn = detailScreen.querySelector('.drd-slat-back');
      var prevBtn = detailScreen.querySelector('[data-slat-nav="prev"]');
      var nextBtn = detailScreen.querySelector('[data-slat-nav="next"]');

      var detailImg = detailScreen.querySelector('[data-slat-field="img"]');
      var detailBadge = detailScreen.querySelector('[data-slat-field="badge"]');
      var detailTitle = detailScreen.querySelector('[data-slat-field="title"]');
      var detailCounter = detailScreen.querySelector('[data-slat-field="counter"]');
      var detailDesc = detailScreen.querySelector('[data-slat-field="desc"]');

      var SLAT_COUNT = 6;
      var SLAT_DURATION = 420;
      var SLAT_STAGGER = 55;
      var TOTAL_MS = SLAT_DURATION + (SLAT_COUNT - 1) * SLAT_STAGGER + 40;

      var activeIndex = 0;
      var isDetailOpen = false;
      var activeTimer = null;
      var activeOverlay = null;
      var activeUnderlay = null;
      var reducedMotionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : null;

      function getVisibleCardIndices() {
        var list = [];
        cards.forEach(function (c, i) {
          if (c.style.display !== 'none') list.push(i);
        });
        return list.length ? list : cards.map(function (_, i) { return i; });
      }

      function populateDetail(idx) {
        var card = cards[idx];
        if (!card) return;
        activeIndex = idx;
        if (detailImg) {
          detailImg.src = card.getAttribute('data-src') || '';
          detailImg.alt = card.getAttribute('data-title') || '';
        }
        if (detailBadge) detailBadge.textContent = card.getAttribute('data-badge') || '';
        if (detailTitle) detailTitle.textContent = card.getAttribute('data-title') || '';
        if (detailDesc) detailDesc.textContent = card.getAttribute('data-desc') || '';
        if (detailCounter) {
          var visible = getVisibleCardIndices();
          var pos = visible.indexOf(idx);
          detailCounter.textContent = (pos >= 0 ? pos + 1 : idx + 1) + ' / ' + visible.length;
        }
      }

      function cleanupTransition() {
        if (activeTimer) {
          clearTimeout(activeTimer);
          activeTimer = null;
        }
        if (activeOverlay && activeOverlay.parentNode) {
          activeOverlay.parentNode.removeChild(activeOverlay);
        }
        activeOverlay = null;
        if (activeUnderlay && activeUnderlay.parentNode === stage) {
          if (activeUnderlay.getAttribute('data-temp-underlay') === '1') {
            stage.removeChild(activeUnderlay);
          } else {
            activeUnderlay.classList.remove('is-underlay');
          }
        }
        activeUnderlay = null;
        stage.style.minHeight = '';
      }

      function setScreenState(showDetail) {
        isDetailOpen = showDetail;
        if (showDetail) {
          overviewScreen.classList.remove('is-active');
          overviewScreen.classList.add('is-hidden');
          overviewScreen.setAttribute('aria-hidden', 'true');

          detailScreen.classList.remove('is-hidden');
          detailScreen.classList.add('is-active');
          detailScreen.setAttribute('aria-hidden', 'false');
        } else {
          detailScreen.classList.remove('is-active');
          detailScreen.classList.add('is-hidden');
          detailScreen.setAttribute('aria-hidden', 'true');

          overviewScreen.classList.remove('is-hidden');
          overviewScreen.classList.add('is-active');
          overviewScreen.setAttribute('aria-hidden', 'false');
        }
      }

      function buildSlatOverlay(toScreenCloneSource, targetHeight) {
        var overlay = document.createElement('div');
        overlay.className = 'drd-slat-overlay';
        overlay.style.height = targetHeight + 'px';
        overlay.style.bottom = 'auto';
        overlay.setAttribute('aria-hidden', 'true');

        for (var i = 0; i < SLAT_COUNT; i++) {
          var band = document.createElement('div');
          band.className = 'drd-slat-band';
          band.style.top = (i * 100 / SLAT_COUNT) + '%';

          var flipper = document.createElement('div');
          flipper.className = 'drd-slat-flipper';
          flipper.style.setProperty('--slat-index', String(i));

          var slice = toScreenCloneSource.cloneNode(true);
          slice.removeAttribute('id');
          slice.classList.remove('is-hidden', 'is-underlay');
          slice.classList.add('is-active', 'drd-slat-slice');
          slice.style.height = targetHeight + 'px';
          slice.style.top = (-i * 100) + '%';
          slice.querySelectorAll('[id]').forEach(function (el) {
            el.removeAttribute('id');
          });

          flipper.appendChild(slice);
          band.appendChild(flipper);
          overlay.appendChild(band);
        }

        return overlay;
      }

      function runSlatTransition(fromEl, toEl, showDetailAfter, beforeToMeasure) {
        cleanupTransition();

        if (reducedMotionQuery && reducedMotionQuery.matches) {
          if (beforeToMeasure) beforeToMeasure();
          setScreenState(showDetailAfter);
          return;
        }

        var fromClone = fromEl.cloneNode(true);
        fromClone.removeAttribute('id');
        fromClone.classList.remove('is-hidden', 'is-active');
        fromClone.classList.add('is-underlay');
        fromClone.setAttribute('data-temp-underlay', '1');
        fromClone.querySelectorAll('[id]').forEach(function (el) {
          el.removeAttribute('id');
        });

        if (beforeToMeasure) beforeToMeasure();

        setScreenState(showDetailAfter);
        var targetHeight = toEl.offsetHeight || stage.offsetHeight;
        var stageHeight = Math.max(targetHeight, fromEl.offsetHeight || 0);
        stage.style.minHeight = stageHeight + 'px';

        toEl.classList.remove('is-active');
        toEl.classList.add('is-hidden');
        stage.appendChild(fromClone);
        activeUnderlay = fromClone;

        var overlay = buildSlatOverlay(toEl, targetHeight);
        stage.appendChild(overlay);
        activeOverlay = overlay;

        activeTimer = setTimeout(function () {
          cleanupTransition();
          setScreenState(showDetailAfter);
        }, TOTAL_MS);
      }

      cards.forEach(function (card, idx) {
        card.addEventListener('click', function () {
          runSlatTransition(overviewScreen, detailScreen, true, function () {
            populateDetail(idx);
          });
        });

        card.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            runSlatTransition(overviewScreen, detailScreen, true, function () {
              populateDetail(idx);
            });
          }
        });
      });

      if (backBtn) {
        backBtn.addEventListener('click', function () {
          runSlatTransition(detailScreen, overviewScreen, false);
        });
      }

      function stepDetail(delta) {
        var visible = getVisibleCardIndices();
        var pos = visible.indexOf(activeIndex);
        var nextPos = pos >= 0 ? (pos + delta + visible.length) % visible.length : 0;
        runSlatTransition(detailScreen, detailScreen, true, function () {
          populateDetail(visible[nextPos]);
        });
      }

      if (prevBtn) {
        prevBtn.addEventListener('click', function () { stepDetail(-1); });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', function () { stepDetail(1); });
      }

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isDetailOpen) {
          runSlatTransition(detailScreen, overviewScreen, false);
        }
      });
    });

    // Proportional scaler for Canvas-authored articles (.drd-canvas-render)
    var canvasContainers = Array.prototype.slice.call(document.querySelectorAll('.drd-canvas-render'));
    if (canvasContainers.length) {
      var updateCanvasScale = function () {
        var isMobile = window.innerWidth < 768;
        canvasContainers.forEach(function (box) {
          if (isMobile) {
            box.style.removeProperty('--drd-canvas-scale');
            return;
          }
          var logicalW = parseFloat(box.getAttribute('data-canvas-width')) || 960;
          var actualW = box.clientWidth || logicalW;
          var scale = Math.min(1.25, Math.max(0.4, actualW / logicalW));
          box.style.setProperty('--drd-canvas-scale', scale.toFixed(5));
        });
      };
      updateCanvasScale();
      window.addEventListener('resize', updateCanvasScale);
      if (typeof ResizeObserver === 'function') {
        var ro = new ResizeObserver(updateCanvasScale);
        canvasContainers.forEach(function (box) { ro.observe(box); });
      }
    }
  })();
</script>

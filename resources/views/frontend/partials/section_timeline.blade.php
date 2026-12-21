{{-- Partial เส้นไทม์ไลน์นำทางแนวตั้งด้านซ้าย (Scroll-Spy) แสดงความคืบหน้าของหัวข้อเมื่อเลื่อนหน้าเว็บ (แสดงเฉพาะจอ >= 1100px) --}}
{{-- Vertical Section Timeline (Left-Gutter Scroll-Spy with Motion Rail) --}}
@if(!empty($sections))
<style>
  .drd-vtimeline {
    position: fixed;
    left: 16px;
    top: 54%;
    transform: translateY(-50%) translateX(-10px);
    z-index: 980;
    display: none;
    user-select: none;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition:
      opacity 0.28s cubic-bezier(0.22, 1, 0.36, 1),
      transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
      visibility 0.28s ease;
  }

  .drd-vtimeline.is-visible {
    opacity: 1;
    visibility: visible;
    pointer-events: auto;
    transform: translateY(-50%) translateX(0);
  }

  @media (min-width: 1100px) {
    .drd-vtimeline {
      display: block;
    }
  }

  .drd-vtimeline-track {
    position: relative;
    list-style: none;
    margin: 0;
    padding: 4px 0;
  }

  /* Precision steel base rail */
  .drd-vtimeline-track::before {
    content: "";
    position: absolute;
    left: 7px;
    top: 12px;
    bottom: 12px;
    width: 2px;
    background: #dbe3ea;
    border-radius: 2px;
  }

  /* Animated green progress rail */
  .drd-vtimeline-progress {
    position: absolute;
    left: 7px;
    top: 12px;
    width: 2px;
    height: 0px;
    max-height: calc(100% - 24px);
    background: linear-gradient(180deg, #00a651 0%, #f7941d 100%);
    border-radius: 2px;
    transition: height 0.22s cubic-bezier(0.22, 1, 0.36, 1);
    pointer-events: none;
  }

  .drd-vtimeline-item {
    position: relative;
    margin: 0;
    padding: 7px 0;
  }

  .drd-vtimeline-link {
    display: flex;
    align-items: center;
    gap: 11px;
    text-decoration: none !important;
    cursor: pointer;
    padding: 2px 6px 2px 0;
    border-radius: 6px;
    outline: none;
  }

  .drd-vtimeline-dot {
    position: relative;
    z-index: 2;
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid #cbd5e1;
    transition:
      transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
      border-color 0.25s ease,
      background-color 0.25s ease,
      box-shadow 0.28s ease;
  }

  .drd-vtimeline-dot::after {
    content: "";
    position: absolute;
    inset: 3px;
    border-radius: 50%;
    background: #00a651;
    transform: scale(0);
    transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
  }

  .drd-vtimeline-label {
    font-size: 11.5px;
    line-height: 1.25;
    font-weight: 500;
    color: #64748b;
    white-space: nowrap;
    max-width: 112px;
    overflow: hidden;
    text-overflow: ellipsis;
    transition:
      color 0.22s ease,
      transform 0.26s cubic-bezier(0.22, 1, 0.36, 1),
      opacity 0.22s ease,
      visibility 0.22s ease;
  }

  /* Compact dot-only rail on 1100px-1479px so it never touches .container */
  @media (min-width: 1100px) and (max-width: 1479px) {
    .drd-vtimeline-label {
      position: absolute;
      left: 26px;
      top: 50%;
      transform: translateY(-50%) translateX(-6px);
      max-width: none;
      opacity: 0;
      visibility: hidden;
      background: rgba(255, 255, 255, 0.97);
      padding: 4px 10px;
      border-radius: 6px;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.1);
      border: 1px solid #e2e8f0;
      pointer-events: none;
    }
    .drd-vtimeline:hover .drd-vtimeline-label,
    .drd-vtimeline:focus-within .drd-vtimeline-label {
      opacity: 1;
      visibility: visible;
      transform: translateY(-50%) translateX(0);
    }
    .drd-vtimeline-link:hover .drd-vtimeline-label,
    .drd-vtimeline-link:focus-visible .drd-vtimeline-label,
    .drd-vtimeline-item.is-active .drd-vtimeline-label {
      transform: translateY(-50%) translateX(2px);
    }
  }

  /* Hover state */
  .drd-vtimeline-link:hover .drd-vtimeline-dot,
  .drd-vtimeline-link:focus-visible .drd-vtimeline-dot {
    border-color: #00a651;
    transform: scale(1.15);
  }
  .drd-vtimeline-link:hover .drd-vtimeline-label,
  .drd-vtimeline-link:focus-visible .drd-vtimeline-label {
    color: #0b8744;
    transform: translateX(3px);
  }

  /* Passed (completed) section state */
  .drd-vtimeline-item.is-passed .drd-vtimeline-dot {
    border-color: #00a651;
    background: #e6f7ee;
  }
  .drd-vtimeline-item.is-passed .drd-vtimeline-dot::after {
    transform: scale(0.75);
    background: #00a651;
  }

  /* Active section state */
  .drd-vtimeline-item.is-active .drd-vtimeline-dot {
    border-color: #00a651;
    background: #ffffff;
    transform: scale(1.22);
    box-shadow: 0 0 0 5px rgba(0, 166, 81, 0.16);
  }
  .drd-vtimeline-item.is-active .drd-vtimeline-dot::after {
    transform: scale(1);
    background: #f7941d;
  }
  .drd-vtimeline-item.is-active .drd-vtimeline-label {
    color: #0b8744;
    font-weight: 700;
    transform: translateX(4px);
  }

  @media (prefers-reduced-motion: reduce) {
    .drd-vtimeline,
    .drd-vtimeline-progress,
    .drd-vtimeline-dot,
    .drd-vtimeline-dot::after,
    .drd-vtimeline-label {
      transition: none !important;
    }
  }
</style>

<nav class="drd-vtimeline" id="drd-vtimeline" aria-label="{{ __('solutions_service.timeline.nav_aria') }}">
  <ul class="drd-vtimeline-track">
    <div class="drd-vtimeline-progress" id="drd-vtimeline-progress" aria-hidden="true"></div>
    @foreach($sections as $sec)
      <li class="drd-vtimeline-item" data-vt-target="{{ $sec['id'] }}">
        <a href="#{{ $sec['id'] }}" class="drd-vtimeline-link" data-vt-link="{{ $sec['id'] }}" aria-label="{{ $sec['label'] }}" title="{{ $sec['label'] }}">
          <span class="drd-vtimeline-dot" aria-hidden="true"></span>
          <span class="drd-vtimeline-label">{{ $sec['label'] }}</span>
        </a>
      </li>
    @endforeach
  </ul>
</nav>

<script>
  (function () {
    var nav = document.getElementById('drd-vtimeline');
    if (!nav) return;

    var items = Array.prototype.slice.call(nav.querySelectorAll('.drd-vtimeline-item'));
    var progressBar = document.getElementById('drd-vtimeline-progress');
    var entries = items.map(function (item) {
      var id = item.getAttribute('data-vt-target');
      return {
        id: id,
        item: item,
        el: document.getElementById(id)
      };
    }).filter(function (e) { return !!e.el; });

    if (!entries.length) return;

    var navOffset = 110;
    var ticking = false;

    function updateTimeline() {
      ticking = false;
      var scrollY = window.pageYOffset || document.documentElement.scrollTop;
      var docBottom = scrollY + window.innerHeight >= document.documentElement.scrollHeight - 40;

      var activeIndex = 0;
      if (docBottom) {
        activeIndex = entries.length - 1;
      } else {
        for (var i = 0; i < entries.length; i++) {
          var rect = entries[i].el.getBoundingClientRect();
          if (rect.top <= navOffset + 120) {
            activeIndex = i;
          }
        }
      }

      nav.classList.toggle('is-visible', activeIndex >= 1);

      entries.forEach(function (entry, idx) {
        entry.item.classList.toggle('is-active', idx === activeIndex);
        entry.item.classList.toggle('is-passed', idx < activeIndex);
        var link = entry.item.querySelector('a');
        if (link) {
          if (idx === activeIndex) {
            link.setAttribute('aria-current', 'location');
          } else {
            link.removeAttribute('aria-current');
          }
        }
      });

      if (progressBar && entries[activeIndex]) {
        var activeDot = entries[activeIndex].item.querySelector('.drd-vtimeline-dot');
        var track = nav.querySelector('.drd-vtimeline-track');
        if (activeDot && track) {
          var trackRect = track.getBoundingClientRect();
          var dotRect = activeDot.getBoundingClientRect();
          var targetHeight = Math.max(0, (dotRect.top - trackRect.top) + (dotRect.height / 2) - 12);
          progressBar.style.height = targetHeight + 'px';
        }
      }
    }

    function onScroll() {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(updateTimeline);
      }
    }

    nav.querySelectorAll('[data-vt-link]').forEach(function (link) {
      link.addEventListener('click', function (e) {
        var targetId = link.getAttribute('data-vt-link');
        var targetEl = document.getElementById(targetId);
        if (!targetEl) return;
        e.preventDefault();
        var top = targetEl.getBoundingClientRect().top + (window.pageYOffset || document.documentElement.scrollTop) - 85;
        window.scrollTo({
          top: Math.max(0, top),
          behavior: 'smooth'
        });
      });
    });

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    updateTimeline();
  })();
</script>
@endif

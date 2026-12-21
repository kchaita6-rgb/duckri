{{--
  ไฟล์: resources/views/backend/layouts/dashboard.blade.php
  หน้าที่: Master Layout หลักของระบบหลังบ้าน (Industrial Console Shell) รวม Sidebar, Navbar, พื้นที่เนื้อหา, Footer และ Typhoon AI Drawer
  Section/Stack ที่รองรับ: @yield('title'), @yield('content'), @stack('styles'), @stack('scripts')
  Partial ที่โหลด: industrial_theme, sidebar, navbar, footer, typhoon_drawer
--}}
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'DuckRiders Industrial Console — /backend')</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
  <link rel="shortcut icon" href="/favicon.ico?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Google Fonts & Material Symbols -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Source+Code+Pro:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap">

  <!-- Legacy Plugin CSS preserved for DataTables / Dropzone / Forms -->
  <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/fontawesome.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/brands.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/solid.css') }}">

  {{-- โหลด CSS ธีมหลัก Industrial Console และ styles เฉพาะหน้า --}}
  @include('backend.layouts._global.industrial_theme')
  @stack('styles')
</head>
<body>
  {{-- โครงสร้างหลักแบบ Shell: Sidebar ด้านซ้าย + พื้นที่หลักด้านขวา (Navbar, Content, Footer) --}}
  <div class="dr-shell">
    @include('backend.layouts._global.sidebar')

    <div class="dr-main">
      @include('backend.layouts._global.navbar')

      <div class="dr-content-area">
        <div class="content-wrapper">
          @yield('content')
        </div>
      </div>

      @include('backend.layouts._global.footer')
    </div>
  </div>

  <!-- Ensure jQuery is available if a child view didn't load it first -->
  <script>
    if (!window.jQuery) {
      document.write('<script src="{{ asset('backend/plugins/jquery/jquery.min.js') }}"><\/script>');
    }
  </script>
  <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('backend/dist/js/adminlte.js') }}"></script>
  <script src="{{ asset('backend/plugins/chart.js/Chart.min.js') }}"></script>

  {{-- สคริปต์จัดการเมนูมือถือ, ปรับแต่ง select และระบบค้นหาด่วน Ctrl+K (เรียก /backend/global-search) --}}
  <script>
    (function () {
      document.querySelectorAll('.dr-main select.custom-select').forEach(function (el) {
        el.classList.remove('custom-select', 'rounded-0');
        el.classList.add('dr-native-select');
      });

      var menuBtn = document.getElementById('drMobileMenuBtn');
      var sidebar = document.getElementById('drSidebar');
      var backdrop = document.getElementById('drSidebarBackdrop');
      if (menuBtn && sidebar && backdrop) {
        menuBtn.addEventListener('click', function () {
          sidebar.classList.toggle('open');
          backdrop.classList.toggle('open');
        });
        backdrop.addEventListener('click', function () {
          sidebar.classList.remove('open');
          backdrop.classList.remove('open');
        });
      }

      // Global Ctrl+K quick search across /backend (skipped if DRD SPA manages #globalSearchInput)
      if (!window.__DRD_SPA_SEARCH__) {
        var input = document.getElementById('globalSearchInput');
        var resultsEl = document.getElementById('globalSearchResults');
        if (input && resultsEl) {
          var timer = null;
          document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
              e.preventDefault();
              input.focus();
              input.select();
            }
            if (e.key === 'Escape') {
              resultsEl.classList.remove('open');
            }
          });
          document.addEventListener('click', function (e) {
            if (!e.target.closest('.global-search-wrap')) {
              resultsEl.classList.remove('open');
            }
          });
          input.addEventListener('input', function () {
            clearTimeout(timer);
            var q = input.value.trim();
            if (!q) {
              resultsEl.classList.remove('open');
              return;
            }
            timer = setTimeout(function () {
              fetch('/backend/global-search?q=' + encodeURIComponent(q), {
                headers: { 'Accept': 'application/json' },
                credentials: 'same-origin'
              })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                  var items = (data && data.results) || [];
                  if (!items.length) {
                    resultsEl.innerHTML = '<div style="padding:14px;text-align:center;color:var(--dr-ink-muted);font-size:13px;">ไม่พบข้อมูลที่ค้นหา</div>';
                  } else {
                    resultsEl.innerHTML = items.map(function (it) {
                      var esc = function (s) {
                        return String(s || '').replace(/[&<>'"]/g, function (c) {
                          return { '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[c];
                        });
                      };
                      return '<a class="dr-gs-item" href="' + esc(it.url) + '"><div><strong>' + esc(it.title) + '</strong><small>' + esc(it.sub) + '</small></div><span class="dr-gs-type">' + esc(it.type) + '</span></a>';
                    }).join('');
                  }
                  resultsEl.classList.add('open');
                })
                .catch(function () {
                  resultsEl.classList.remove('open');
                });
            }, 180);
          });
        }
      }
    })();
  </script>
  {{-- โหลดหน้าต่างเลื่อน (Drawer) ผู้ช่วย Typhoon AI ที่ใช้งานได้ทุกหน้าหลังบ้าน --}}
  @include('backend.layouts._global.typhoon_drawer')
  @stack('scripts')
</body>
</html>

{{-- Partial สคริปต์ติดตาม Conversion และเก็บค่า UTM / gclid / fbclid ลง localStorage สำหรับวิเคราะห์แคมเปญ --}}
<script>
  (function() {
    var UTM_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term', 'gclid', 'fbclid'];
    var STORAGE_KEY = 'drd_utm_attribution_v1';

    function readUtmFromUrl() {
      var sp = new URLSearchParams(window.location.search);
      var found = {};
      var hasAny = false;
      UTM_KEYS.forEach(function(k) {
        var v = sp.get(k);
        if (v) {
          found[k] = v;
          hasAny = true;
        }
      });
      return hasAny ? found : null;
    }

    function saveUtm(obj) {
      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(obj));
      } catch (_) {}
    }

    function loadUtm() {
      try {
        var raw = sessionStorage.getItem(STORAGE_KEY);
        return raw ? JSON.parse(raw) : {};
      } catch (_) {
        return {};
      }
    }

    var urlUtm = readUtmFromUrl();
    if (urlUtm) {
      saveUtm(urlUtm);
    }

    window.drdGetUtmParams = function() {
      var stored = loadUtm();
      if (stored && Object.keys(stored).length > 0) {
        return stored;
      }
      // Fallback internal attribution so destination links always carry UTM parameters
      var path = window.location.pathname || '/';
      if (path.indexOf('/blog/') === 0) {
        return {
          utm_source: 'duckriders_blog',
          utm_medium: 'internal_cta',
          utm_campaign: path.replace(/^\/+/, '').replace(/\//g, '_')
        };
      }
      return {
        utm_source: 'duckriders_web',
        utm_medium: 'internal_cta',
        utm_campaign: 'organic_navigation'
      };
    };

    function applyUtmToLink(anchor) {
      var href = anchor.getAttribute('href');
      if (!href || href.indexOf('#') === 0 || href.indexOf('javascript:') === 0 || href.indexOf('tel:') === 0 || href.indexOf('mailto:') === 0) {
        return;
      }
      try {
        var url = new URL(href, window.location.origin);
        var isInternalDest = url.origin === window.location.origin &&
          (/^\/(products?|request-quote|contact)/.test(url.pathname));
        var isMarkedUtm = anchor.hasAttribute('data-drd-utm');

        if (!isInternalDest && !isMarkedUtm) return;

        var utm = window.drdGetUtmParams();
        ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'gclid', 'fbclid'].forEach(function(k) {
          if (utm[k] && !url.searchParams.has(k)) {
            url.searchParams.set(k, utm[k]);
          }
        });
        var contentTag = anchor.getAttribute('data-drd-utm-content') || utm.utm_content;
        if (contentTag && !url.searchParams.has('utm_content')) {
          url.searchParams.set('utm_content', contentTag);
        }

        if (url.origin === window.location.origin) {
          anchor.setAttribute('href', url.pathname + url.search + url.hash);
        } else {
          anchor.setAttribute('href', url.toString());
        }
      } catch (_) {}
    }

    function decorateLinks() {
      var links = document.querySelectorAll('a[href]');
      for (var i = 0; i < links.length; i++) {
        applyUtmToLink(links[i]);
      }
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', decorateLinks);
    } else {
      decorateLinks();
    }

    // Delegated click tracking for CTAs, PDFs, phone, LINE, email, and product links
    document.addEventListener('click', function(e) {
      var el = e.target && e.target.closest ? e.target.closest('a, button') : null;
      if (!el) return;

      var trackType = el.getAttribute('data-drd-track');
      var channel = el.getAttribute('data-drd-track-channel') || '';
      var label = el.getAttribute('data-drd-track-label') || (el.textContent || '').trim().slice(0, 80);
      var href = el.getAttribute('href') || '';

      // Auto-detect sticky bar & contact links if not explicitly tagged
      if (!trackType) {
        if (href.indexOf('tel:') === 0) {
          trackType = 'lead_cta';
          channel = channel || 'phone';
        } else if (href.indexOf('lin.ee') !== -1 || href.indexOf('line.me') !== -1) {
          trackType = 'lead_cta';
          channel = channel || 'line';
        } else if (href.indexOf('mailto:') === 0) {
          trackType = 'lead_cta';
          channel = channel || 'email';
        } else if (/\.pdf($|\?)/i.test(href)) {
          trackType = 'file_download';
          channel = 'pdf_datasheet';
        }
      }

      if (!trackType) return;

      if (trackType === 'lead_cta') {
        window.drdTrackEvent('generate_lead', {
          cta_channel: channel || 'cta_link',
          cta_label: label,
          cta_location: el.getAttribute('data-drd-utm-content') || 'page_cta',
          link_url: href
        });
      } else if (trackType === 'file_download') {
        window.drdTrackEvent('file_download', {
          file_name: href.split('/').pop(),
          link_url: href
        });
      } else if (trackType === 'select_content') {
        window.drdTrackEvent('select_content', {
          content_type: 'product',
          item_id: label,
          link_url: href
        });
      }
    }, true);

    // Floating Test Event Inspector when ?tracking_test=1
    if (window.__drdTrackingConfig && window.__drdTrackingConfig.testMode) {
      window.__drdRenderTrackingDebug = function() {
        var box = document.getElementById('drd-tracking-test-panel');
        if (!box) {
          box = document.createElement('div');
          box.id = 'drd-tracking-test-panel';
          box.style.cssText = 'position:fixed;bottom:16px;right:16px;z-index:99999;width:340px;max-width:92vw;max-height:260px;overflow:auto;background:#0f172a;color:#e2e8f0;border:2px solid #22c55e;border-radius:10px;padding:10px 12px;font-family:monospace;font-size:12px;box-shadow:0 10px 30px rgba(0,0,0,0.35);';
          document.body.appendChild(box);
        }
        var evs = window.__drdTrackingEvents || [];
        var html = '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;border-bottom:1px solid #334155;padding-bottom:4px;">' +
          '<strong style="color:#4ade80;">DRD Tracking Test (' + evs.length + ')</strong>' +
          '<button type="button" onclick="this.parentNode.parentNode.remove()" style="background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;">&times;</button>' +
          '</div>';
        evs.slice().reverse().forEach(function(item) {
          html += '<div style="margin-bottom:6px;padding:4px 6px;background:#1e293b;border-radius:6px;">' +
            '<div style="color:#38bdf8;font-weight:bold;">' + item.event + (item.metaEvent ? ' <span style="color:#a78bfa;">[Meta: ' + item.metaEvent + ']</span>' : '') + '</div>' +
            '<div style="color:#cbd5e1;word-break:break-all;">' + JSON.stringify(item.payload) + '</div>' +
            '</div>';
        });
        box.innerHTML = html;
      };
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.__drdRenderTrackingDebug);
      } else {
        window.__drdRenderTrackingDebug();
      }
    }
  })();
</script>

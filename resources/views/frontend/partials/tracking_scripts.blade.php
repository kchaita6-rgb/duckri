{{-- Partial สคริปต์ติดตาม Conversion และเก็บค่า External UTM / gclid / fbclid ลง sessionStorage โดยไม่เติม UTM ลงลิงก์ภายในเว็บ --}}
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

    // คืนเฉพาะ External UTM ที่มาจาก URL ขาเข้าจริงเท่านั้น (ไม่สร้าง internal UTM เพื่อป้องกัน GA4 Unassigned)
    window.drdGetUtmParams = function() {
      var stored = loadUtm();
      return (stored && typeof stored === 'object') ? stored : {};
    };

    // Delegated click tracking for internal CTAs, contact links, game CTAs, PDFs, and product cards
    document.addEventListener('click', function(e) {
      var el = e.target && e.target.closest ? e.target.closest('a, button') : null;
      if (!el) return;

      var trackType = el.getAttribute('data-drd-track');
      var channel = el.getAttribute('data-drd-track-channel') || '';
      var label = el.getAttribute('data-drd-track-label') || (el.textContent || '').trim().slice(0, 80);
      var locationTag = el.getAttribute('data-drd-track-location') || 'page_cta';
      var href = el.getAttribute('href') || '';

      // Auto-detect contact & PDF links if not explicitly tagged
      if (!trackType) {
        if (href.indexOf('tel:') === 0) {
          trackType = 'contact_click';
          channel = channel || 'phone';
        } else if (href.indexOf('lin.ee') !== -1 || href.indexOf('line.me') !== -1) {
          trackType = 'contact_click';
          channel = channel || 'line';
        } else if (href.indexOf('mailto:') === 0) {
          trackType = 'contact_click';
          channel = channel || 'email';
        } else if (/\.pdf($|\?)/i.test(href)) {
          trackType = 'file_download';
          channel = 'pdf_datasheet';
        }
      }

      if (!trackType) return;

      // Backward compatibility for legacy data-drd-track="lead_cta"
      if (trackType === 'lead_cta') {
        var isContactChannel = channel === 'phone' || channel === 'line' || channel === 'email' || channel === 'facebook' ||
          href.indexOf('tel:') === 0 || href.indexOf('lin.ee') !== -1 || href.indexOf('line.me') !== -1 ||
          href.indexOf('mailto:') === 0 || href.indexOf('facebook.com') !== -1;
        trackType = isContactChannel ? 'contact_click' : 'internal_cta';
      }

      if (trackType === 'internal_cta') {
        window.drdTrackEvent('internal_cta_click', {
          cta_channel: channel || 'cta_link',
          cta_label: label,
          cta_location: locationTag,
          link_url: href
        });
      } else if (trackType === 'contact_click') {
        window.drdTrackEvent('contact_click', {
          contact_channel: channel || 'contact_link',
          cta_label: label,
          cta_location: locationTag,
          link_url: href
        });
      } else if (trackType === 'game_cta') {
        window.drdTrackEvent('game_cta_click', {
          game_channel: channel || 'game_link',
          cta_label: label,
          cta_location: locationTag,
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

    // Floating Test Event Inspector when ?tracking_test=1 (safe DOM construction, no innerHTML)
    if (window.__drdTrackingConfig && window.__drdTrackingConfig.testMode) {
      window.__drdRenderTrackingDebug = function() {
        var box = document.getElementById('drd-tracking-test-panel');
        if (!box) {
          box = document.createElement('div');
          box.id = 'drd-tracking-test-panel';
          box.style.cssText = 'position:fixed;bottom:16px;right:16px;z-index:99999;width:340px;max-width:92vw;max-height:260px;overflow:auto;background:#0f172a;color:#e2e8f0;border:2px solid #22c55e;border-radius:10px;padding:10px 12px;font-family:monospace;font-size:12px;box-shadow:0 10px 30px rgba(0,0,0,0.35);';
          document.body.appendChild(box);
        }
        while (box.firstChild) {
          box.removeChild(box.firstChild);
        }
        var evs = window.__drdTrackingEvents || [];
        var header = document.createElement('div');
        header.style.cssText = 'display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;border-bottom:1px solid #334155;padding-bottom:4px;';
        var title = document.createElement('strong');
        title.style.color = '#4ade80';
        title.textContent = 'DRD Tracking Test (' + evs.length + ')';
        var closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.textContent = '\u00d7';
        closeBtn.style.cssText = 'background:none;border:none;color:#94a3b8;cursor:pointer;font-size:14px;';
        closeBtn.addEventListener('click', function() {
          if (box.parentNode) box.parentNode.removeChild(box);
        });
        header.appendChild(title);
        header.appendChild(closeBtn);
        box.appendChild(header);

        evs.slice().reverse().forEach(function(item) {
          var row = document.createElement('div');
          row.style.cssText = 'margin-bottom:6px;padding:4px 6px;background:#1e293b;border-radius:6px;';
          var evTitle = document.createElement('div');
          evTitle.style.cssText = 'color:#38bdf8;font-weight:bold;';
          evTitle.textContent = String(item.event || '');
          if (item.metaEvent) {
            var metaSpan = document.createElement('span');
            metaSpan.style.color = '#a78bfa';
            metaSpan.textContent = ' [Meta: ' + String(item.metaEvent) + ']';
            evTitle.appendChild(metaSpan);
          }
          var payloadEl = document.createElement('div');
          payloadEl.style.cssText = 'color:#cbd5e1;word-break:break-all;';
          payloadEl.textContent = JSON.stringify(item.payload || {});
          row.appendChild(evTitle);
          row.appendChild(payloadEl);
          box.appendChild(row);
        });
      };
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', window.__drdRenderTrackingDebug);
      } else {
        window.__drdRenderTrackingDebug();
      }
    }
  })();
</script>

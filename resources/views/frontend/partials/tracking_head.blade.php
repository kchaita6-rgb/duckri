{{-- Partial สคริปต์ Tracking ใน <head> — โหลด GTM, GA4, Google Ads และ Meta Pixel ตามค่าตั้งใน config('services.tracking') --}}
@php
  $tracking = config('services.tracking', []);
  $gtmId = trim((string) ($tracking['gtm_id'] ?? ''));
  $ga4Id = trim((string) ($tracking['ga4_id'] ?? ''));
  $googleAdsId = trim((string) ($tracking['google_ads_id'] ?? ''));
  $googleAdsLabel = trim((string) ($tracking['google_ads_conversion_label'] ?? ''));
  $metaPixelId = trim((string) ($tracking['meta_pixel_id'] ?? ''));
  $trackingDebug = !empty($tracking['debug']);
  $primaryGtagId = $ga4Id !== '' ? $ga4Id : $googleAdsId;
@endphp

@if($gtmId !== '')
  <!-- Google Tag Manager -->
  <script async src="https://www.googletagmanager.com/gtm.js?id={{ urlencode($gtmId) }}"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
  </script>
  <!-- End Google Tag Manager -->
@endif

<script>
  window.dataLayer = window.dataLayer || [];
  window.__drdTrackingConfig = {
    gtmId: @json($gtmId),
    ga4Id: @json($ga4Id),
    googleAdsId: @json($googleAdsId),
    googleAdsConversionLabel: @json($googleAdsLabel),
    metaPixelId: @json($metaPixelId),
    debug: @json($trackingDebug) || (new URLSearchParams(window.location.search)).get('tracking_test') === '1',
    testMode: (new URLSearchParams(window.location.search)).get('tracking_test') === '1'
  };
  window.__drdTrackingEvents = window.__drdTrackingEvents || [];
</script>

@if($primaryGtagId !== '')
  <!-- Google tag (gtag.js) for GA4 / Google Ads -->
  <script async src="https://www.googletagmanager.com/gtag/js?id={{ urlencode($primaryGtagId) }}"></script>
  <script>
    window.gtag = window.gtag || function(){ window.dataLayer.push(arguments); };
    @if($gtmId === '')
      gtag('js', new Date());
    @endif
    @if($ga4Id !== '')
      gtag('config', @json($ga4Id), { send_page_view: true });
    @endif
    @if($googleAdsId !== '')
      gtag('config', @json($googleAdsId));
    @endif
  </script>
@elseif($gtmId === '')
  <script>
    window.gtag = window.gtag || function(){ window.dataLayer.push(arguments); };
  </script>
@endif

@if($metaPixelId !== '')
  <!-- Meta Pixel Code -->
  <script>
    !function(f,b,e,v,n,t,s)
    {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
    n.callMethod.apply(n,arguments):n.queue.push(arguments)};
    if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
    n.queue=[];t=b.createElement(e);t.async=!0;
    t.src=v;s=b.getElementsByTagName(e)[0];
    s.parentNode.insertBefore(t,s)}(window, document,'script',
    'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', @json($metaPixelId));
    fbq('track', 'PageView');
  </script>
  <noscript><img height="1" width="1" style="display:none"
    src="https://www.facebook.com/tr?id={{ urlencode($metaPixelId) }}&ev=PageView&noscript=1"
  /></noscript>
  <!-- End Meta Pixel Code -->
@endif

<script>
  /**
   * Unified DRD event dispatcher for GTM dataLayer, GA4/Google Ads gtag, and Meta Pixel fbq.
   */
  window.drdTrackEvent = function(eventName, params) {
    var payload = Object.assign({
      page_path: window.location.pathname,
      page_url: window.location.href
    }, params || {});

    var utm = window.drdGetUtmParams ? window.drdGetUtmParams() : {};
    Object.keys(utm).forEach(function(k) {
      if (utm[k] && !payload[k]) payload[k] = utm[k];
    });

    // 1. GTM dataLayer
    window.dataLayer.push(Object.assign({ event: eventName }, payload));

    // 2. GA4 / Google Ads gtag
    if (typeof window.gtag === 'function') {
      window.gtag('event', eventName, payload);
      if (eventName === 'generate_lead' && window.__drdTrackingConfig.googleAdsConversionLabel) {
        window.gtag('event', 'conversion', {
          send_to: window.__drdTrackingConfig.googleAdsConversionLabel,
          event_callback: function() {}
        });
      }
    }

    // 3. Meta Pixel fbq (map standard events)
    var metaMap = {
      view_content: 'ViewContent',
      generate_lead: 'Lead',
      contact: 'Contact',
      file_download: 'Lead',
      select_content: 'ViewContent'
    };
    var metaEvent = metaMap[eventName] || null;
    if (typeof window.fbq === 'function' && metaEvent) {
      window.fbq('track', metaEvent, payload);
    }

    // 4. Local test log & inspector
    var record = {
      ts: new Date().toISOString(),
      event: eventName,
      metaEvent: metaEvent,
      payload: payload
    };
    window.__drdTrackingEvents.push(record);
    if (window.__drdTrackingConfig.debug) {
      console.info('[DRD Tracking]', eventName, record);
      if (typeof window.__drdRenderTrackingDebug === 'function') {
        window.__drdRenderTrackingDebug();
      }
    }
  };
</script>

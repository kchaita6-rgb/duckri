{{-- บทความ #15: คู่มือเลือก Electric Actuator แบรนด์ TOYO Robotics (GTH vs ETH vs Rod Type vs ETB) — เปรียบเทียบความแตกต่างและแนวทางเลือกใช้งาน --}}
<style>
  .drd-blog15-page .drd-hero-media {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
    border-radius: 0;
  }
  .drd-blog15-page .drd-hero-media img {
    border-radius: 0;
    object-fit: contain;
    max-height: 310px;
    width: 100%;
    height: auto;
  }
</style>

<div class="drd-article-page drd-blog15-page">
  <!-- Hero Banner -->
  <header class="drd-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7 mb-4 mb-lg-0">
          <nav class="drd-breadcrumb" aria-label="breadcrumb">
            <a href="/"><i class="fa fa-home mr-1"></i>{{ __('blog_ui.article.breadcrumb_home') }}</a>
            <span>&gt;</span>
            <a href="/blogs">{{ __('blog_ui.article.breadcrumb_blog') }}</a>
            <span>&gt;</span>
            <span class="drd-breadcrumb-tag">TOYO ROBOTICS GUIDE</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_15.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_15.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_15.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media">
            <picture>
              <source srcset="/backend/img/blogs/blog_15/01_toyo_gth8-rbg.webp" type="image/webp">
              <img src="/backend/img/blogs/blog_15/01_toyo_gth8-rbg.png"
                   width="900" height="643"
                   fetchpriority="high"
                   decoding="async"
                   alt="{{ __('blog_15.hero_alt') }}">
            </picture>
            <span class="drd-hero-badge"><i class="fa fa-cogs mr-1"></i> TOYO Robotics</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_15.lead') !!}
      </p>

      <!-- Section 1 -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_15.sec1_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        <ul class="mb-0">
          @foreach(__('blog_15.sec1_items') as $li)
            <li>{!! $li !!}</li>
          @endforeach
        </ul>
      </div>

      <!-- Section 2: Comparison Table -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_15.sec2_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {{ __('blog_15.sec2_desc') }}
      </p>

      @php
        $toyoCompare = __('blog_15.compare');
      @endphp

      <div class="table-responsive shadow-sm rounded border bg-white mb-4">
        <table class="table table-hover table-bordered mb-0" style="font-size: 0.92rem;">
          <thead class="thead-light">
            <tr>
              <th>{{ __('blog_15.th_series') }}</th>
              <th>{{ __('blog_15.th_drive') }}</th>
              <th>{{ __('blog_15.th_acc') }}</th>
              <th>{{ __('blog_15.th_feat') }}</th>
              <th>{{ __('blog_15.th_use') }}</th>
              <th class="text-center">{{ __('blog_15.th_view') }}</th>
            </tr>
          </thead>
          <tbody>
            @foreach($toyoCompare as $row)
              <tr>
                <td>
                  <a href="/product/{{ $row['id'] }}" style="font-weight: 600; color: #fd7e14;">
                    {{ $row['series'] }}
                  </a>
                </td>
                <td>{{ $row['drive'] }}</td>
                <td>{{ $row['acc'] }}</td>
                <td>{{ $row['feature'] }}</td>
                <td>{{ $row['use'] }}</td>
                <td class="text-center">
                  <a href="/product/{{ $row['id'] }}" class="btn btn-sm btn-outline-warning text-dark">{{ __('blog_15.btn_spec') }}</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Section 3 -->
      <div id="sec-3" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_15.sec3_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        <ol class="mb-0">
          @foreach(__('blog_15.sec3_items') as $li)
            <li>{!! $li !!}</li>
          @endforeach
        </ol>
      </div>

      <!-- Section 4: DRD Service -->
      <div id="sec-4" class="drd-service-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="drd-sec-heading mb-2">
              <span class="drd-sec-bar"></span>
              <h2>{!! __('blog_15.sec4_title') !!}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {!! __('blog_15.sec4_sub') !!}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_15.sec4_items') as $li)
                <li class="col-md-6">{!! $li !!}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_15.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-calculator"></i></div>
                <div class="drd-flow-label">SIZING &amp;<br>SELECT</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-cogs"></i></div>
                <div class="drd-flow-label">INTEGRATE<br>&amp; BUILD</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-check-circle"></i></div>
                <div class="drd-flow-label">SUPPORT &amp;<br>WARRANTY</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 5: FAQ + FAQPage JSON-LD -->
      @php
        $toyoFaqs15 = __('blog_15.faqs');
        $toyoFaqSchema15 = [
          '@context' => 'https://schema.org',
          '@type' => 'FAQPage',
          'mainEntity' => array_map(function ($item) {
            return [
              '@type' => 'Question',
              'name' => $item['q'],
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
              ],
            ];
          }, $toyoFaqs15),
        ];
      @endphp

      <div id="sec-faq" class="mt-4 pt-3 border-top">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_15.faq_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {{ __('blog_15.faq_sub') }}
        </p>

        <div class="accordion mb-4" id="blog15FaqAccordion">
          @foreach($toyoFaqs15 as $fIdx => $faq)
            <div class="card mb-2 border rounded">
              <div class="card-header bg-light p-0" id="blog15FaqHead{{ $fIdx }}">
                <h3 class="mb-0" style="font-size: 0.96rem;">
                  <button class="btn btn-link btn-block text-left text-dark font-weight-bold py-2 px-3 {{ $fIdx > 0 ? 'collapsed' : '' }}"
                          type="button"
                          data-toggle="collapse"
                          data-target="#blog15FaqCollapse{{ $fIdx }}"
                          aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}"
                          aria-controls="blog15FaqCollapse{{ $fIdx }}"
                          style="text-decoration: none; font-size: 0.95rem; white-space: normal;">
                    <i class="fa fa-question-circle text-warning mr-2" aria-hidden="true"></i>{{ $faq['q'] }}
                  </button>
                </h3>
              </div>
              <div id="blog15FaqCollapse{{ $fIdx }}"
                   class="collapse {{ $fIdx === 0 ? 'show' : '' }}"
                   aria-labelledby="blog15FaqHead{{ $fIdx }}"
                   data-parent="#blog15FaqAccordion">
                <div class="card-body py-2 px-3 text-muted" style="font-size: 0.9rem; line-height: 1.65;">
                  {{ $faq['a'] }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <script type="application/ld+json">{!! json_encode($toyoFaqSchema15, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>

      @include('frontend.partials.blog_cta', ['ctaUrl' => '/products?type=toyo_robotics', 'ctaLabel' => __('blog_15.cta_label')])
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_15.timeline')
])

<script>
  (function() {
    function fireBlog15View() {
      if (typeof window.drdTrackEvent === 'function') {
        window.drdTrackEvent('view_content', {
          content_type: 'blog',
          content_id: 'ElectricActuator',
          content_name: 'TOYO Robotics Electric Actuator Selection Guide'
        });
      }
    }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fireBlog15View);
    } else {
      fireBlog15View();
    }
  })();
</script>

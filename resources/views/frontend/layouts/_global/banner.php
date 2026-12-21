<?php

/* แบนเนอร์สไลด์หลักหน้าแรก (Hero Carousel) — กำหนดรายการสไลด์ทั้ง 4 ภาพจากไฟล์ภาษา home.banner_slides พร้อมสไตล์และ JS เริ่มต้นสไลด์ */

$trSlides = __('home.banner_slides');
$slides = [
    [
        'img' => '/frontend/img/banner_main2.webp',
        'fallback' => '/frontend/img/banner_main2.png',
        'link' => 'https://web.facebook.com/DuckRiders',
        'target' => '_blank',
        'alt' => $trSlides[0]['alt'],
        'badge' => $trSlides[0]['badge'],
        'heading_tag' => 'h1',
        'heading' => $trSlides[0]['heading'],
        'subhead' => $trSlides[0]['subhead'],
        'primary_cta' => ['label' => $trSlides[0]['primary_cta'], 'url' => '/request-quote', 'target' => '_self'],
        'secondary_cta' => ['label' => $trSlides[0]['secondary_cta'], 'url' => '/products', 'target' => '_self'],
        'tertiary_link' => ['label' => $trSlides[0]['tertiary_link'], 'url' => 'https://web.facebook.com/DuckRiders', 'target' => '_blank'],
    ],
    [
        'img' => '/frontend/img/banner_toyo_robotics.webp?v=4',
        'fallback' => '/frontend/img/banner_toyo_robotics.jpg?v=4',
        'img_pos' => 'center bottom',
        'link' => '/products?type=toyo_robotics',
        'target' => '_self',
        'alt' => $trSlides[1]['alt'],
        'badge' => $trSlides[1]['badge'],
        'heading_tag' => 'h2',
        'heading' => $trSlides[1]['heading'],
        'subhead' => $trSlides[1]['subhead'],
        'primary_cta' => ['label' => $trSlides[1]['primary_cta'], 'url' => '/products?type=toyo_robotics', 'target' => '_self'],
        'secondary_cta' => ['label' => $trSlides[1]['secondary_cta'], 'url' => '/request-quote', 'target' => '_self'],
    ],
    [
        'img' => '/frontend/img/banner_fujimac.webp?v=2',
        'fallback' => '/frontend/img/banner_fujimac.jpg?v=2',
        'link' => '/products?type=fujimac',
        'target' => '_self',
        'alt' => $trSlides[2]['alt'],
        'badge' => $trSlides[2]['badge'],
        'heading_tag' => 'h2',
        'heading' => $trSlides[2]['heading'],
        'subhead' => $trSlides[2]['subhead'],
        'primary_cta' => ['label' => $trSlides[2]['primary_cta'], 'url' => '/products?type=fujimac', 'target' => '_self'],
        'secondary_cta' => ['label' => $trSlides[2]['secondary_cta'], 'url' => '/request-quote', 'target' => '_self'],
    ],
    [
        'img' => '/frontend/img/banner_facebook_promo.webp?v=2',
        'fallback' => '/frontend/img/banner_facebook_promo.jpg?v=2',
        'link' => 'https://web.facebook.com/DuckRiders',
        'target' => '_blank',
        'alt' => $trSlides[3]['alt'],
        'badge' => $trSlides[3]['badge'],
        'heading_tag' => 'h2',
        'heading' => $trSlides[3]['heading'],
        'subhead' => $trSlides[3]['subhead'],
        'primary_cta' => ['label' => $trSlides[3]['primary_cta'], 'url' => 'https://web.facebook.com/DuckRiders', 'target' => '_blank'],
        'secondary_cta' => ['label' => $trSlides[3]['secondary_cta'], 'url' => '/request-quote', 'target' => '_self'],
    ],
];
?>
<style>
    .dr-hero-carousel .carousel-item {
        position: relative;
        overflow: hidden;
        background-color: #0f172a;
    }

    .dr-hero-slide {
        position: relative;
        width: 100%;
        height: 520.38px;
        min-height: 520.38px;
        max-height: 520.38px;
        display: flex;
        align-items: center;
    }

    .dr-hero-bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
    }

    .dr-hero-bg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
    }

    .dr-hero-scrim {
        position: absolute;
        inset: 0;
        z-index: 2;
        background: linear-gradient(95deg, rgba(15, 23, 42, 0.92) 0%, rgba(15, 23, 42, 0.78) 48%, rgba(15, 23, 42, 0.25) 100%);
        pointer-events: none;
    }

    .dr-hero-content {
        position: relative;
        z-index: 3;
        width: 100%;
        padding: 48px 0 56px;
    }

    .dr-hero-box {
        max-width: 640px;
    }

    .dr-hero-badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 999px;
        background: rgba(13, 148, 68, 0.24);
        border: 1px solid rgba(74, 222, 128, 0.45);
        color: #86efac;
        font-size: 0.78rem;
        font-weight: 600;
        letter-spacing: 0.04em;
        margin-bottom: 14px;
    }

    .dr-hero-title {
        color: #ffffff !important;
        font-size: clamp(1.55rem, 3.2vw, 2.55rem);
        font-weight: 700;
        line-height: 1.24;
        margin-bottom: 12px;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.45);
    }

    .dr-hero-subhead {
        color: #e2e8f0 !important;
        font-size: clamp(0.95rem, 1.3vw, 1.1rem);
        line-height: 1.6;
        margin-bottom: 22px;
        max-width: 560px;
    }

    .dr-hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 12px;
    }

    .dr-hero-actions .btn {
        padding: 11px 24px;
        font-size: 0.96rem;
    }

    .dr-hero-tertiary {
        display: inline-block;
        margin-top: 14px;
        color: #cbd5e1 !important;
        font-size: 0.88rem;
        text-decoration: underline;
    }

    .dr-hero-tertiary:hover {
        color: #ffffff !important;
    }

    .dr-hero-carousel .carousel-control-prev,
    .dr-hero-carousel .carousel-control-next {
        width: 44px;
        z-index: 4;
    }

    @media (max-width: 767.98px) {
        .dr-hero-slide {
            height: auto;
            min-height: 360px;
            max-height: none;
        }

        .dr-hero-scrim {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.84) 0%, rgba(15, 23, 42, 0.88) 100%);
        }

        .dr-hero-content {
            padding: 32px 34px 44px;
        }

        .dr-hero-actions .btn {
            width: 100%;
            text-align: center;
            padding: 10px 18px;
            font-size: 0.92rem;
        }

        .dr-hero-carousel .carousel-control-prev,
        .dr-hero-carousel .carousel-control-next {
            width: 32px;
        }
    }
</style>

<div id="carouselExampleIndicators" class="carousel slide dr-hero-carousel" data-ride="carousel" data-interval="5000">
    <ol class="carousel-indicators">
        <?php foreach ($slides as $idx => $s): ?>
            <li data-target="#carouselExampleIndicators" data-slide-to="<?php echo $idx; ?>"
                class="<?php echo $idx === 0 ? 'active' : ''; ?>"></li>
        <?php endforeach; ?>
    </ol>
    <div class="carousel-inner">
        <?php foreach ($slides as $idx => $s): ?>
            <?php $tag = $s['heading_tag'] ?? 'h2'; ?>
            <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>">
                <div class="dr-hero-slide">
                    <a href="<?php echo htmlspecialchars($s['link']); ?>" <?php echo ($s['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="dr-hero-bg"
                        aria-label="<?php echo htmlspecialchars($s['alt']); ?>">
                        <picture>
                            <source srcset="<?php echo $s['img']; ?>" type="image/webp">
                            <img src="<?php echo $s['fallback']; ?>" alt="<?php echo htmlspecialchars($s['alt']); ?>" <?php echo $idx === 0 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"'; ?>
                                decoding="async"
                                style="object-position: <?php echo htmlspecialchars($s['img_pos'] ?? 'center'); ?>;">
                        </picture>
                    </a>
                    <div class="dr-hero-scrim"></div>
                    <div class="dr-hero-content">
                        <div class="container">
                            <div class="dr-hero-box">
                                <span class="dr-hero-badge"><?php echo htmlspecialchars($s['badge']); ?></span>
                                <<?php echo $tag; ?>
                                    class="dr-hero-title"><?php echo htmlspecialchars($s['heading']); ?></<?php echo $tag; ?>>
                                <p class="dr-hero-subhead"><?php echo htmlspecialchars($s['subhead']); ?></p>
                                <div class="dr-hero-actions">
                                    <a href="<?php echo htmlspecialchars($s['primary_cta']['url']); ?>" <?php echo ($s['primary_cta']['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="btn btn-dr-primary">
                                        <?php echo htmlspecialchars($s['primary_cta']['label']); ?>
                                    </a>
                                    <?php if (!empty($s['secondary_cta'])): ?>
                                        <a href="<?php echo htmlspecialchars($s['secondary_cta']['url']); ?>" <?php echo ($s['secondary_cta']['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="btn btn-dr-outline-light">
                                            <?php echo htmlspecialchars($s['secondary_cta']['label']); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($s['tertiary_link'])): ?>
                                    <a href="<?php echo htmlspecialchars($s['tertiary_link']['url']); ?>" <?php echo ($s['tertiary_link']['target'] ?? '_self') === '_blank' ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="dr-hero-tertiary">
                                        <?php echo htmlspecialchars($s['tertiary_link']['label']); ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="sr-only">Previous</span>
    </a>
    <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="sr-only">Next</span>
    </a>
</div>

<script>
    window.addEventListener('load', function () {
        if (window.jQuery && jQuery.fn.carousel) {
            jQuery('.carousel').carousel({
                interval: 5000
            });
        }
    });
</script>
<?php
$slides = [
    [
        'img' => '/frontend/img/banner_main2.webp',
        'fallback' => '/frontend/img/banner_main2.png',
        'link' => '/solutions',
        'alt' => 'DUCK RIDERS บริการออกแบบและสร้างเครื่องจักรอัตโนมัติ Automation Solutions',
        'title' => 'DUCK RIDERS - We Are The Automation Machine and Control System Maker'
    ],
    [
        'img' => '/frontend/img/banner_main.webp',
        'fallback' => '/frontend/img/banner_main.jpg',
        'link' => '/solutions',
        'alt' => 'บริการออกแบบและสร้างเครื่องจักรอัตโนมัติและระบบคอนโทรลครบวงจร',
        'title' => 'DUCK RIDERS - Automation Machine & Control System Maker'
    ],
    [
        'img' => '/frontend/img/Banner-02.webp',
        'fallback' => '/frontend/img/Banner-02.jpg',
        'link' => '/solutions',
        'alt' => 'รับออกแบบและผลิตเครื่องจักรอัตโนมัติสำหรับโรงงานอุตสาหกรรม',
        'title' => 'DUCK RIDERS - Custom Machine Manufacturing'
    ],
    [
        'img' => '/frontend/img/Banner-03.webp',
        'fallback' => '/frontend/img/Banner-03.jpg',
        'link' => '/solutions',
        'alt' => 'ระบบควบคุมอัตโนมัติ ตู้คอนโทรล และการไวร์ริ่งมาตรฐานอุตสาหกรรม',
        'title' => 'DUCK RIDERS - Control System & Wiring'
    ],
    [
        'img' => '/frontend/img/Banner-04.webp',
        'fallback' => '/frontend/img/Banner-04.jpg',
        'link' => '/solutions',
        'alt' => 'นวัตกรรมและเทคโนโลยีเครื่องจักรอัตโนมัติเพื่อเพิ่มประสิทธิภาพการผลิต',
        'title' => 'DUCK RIDERS - Smart Automation Innovation'
    ],
    [
        'img' => '/frontend/img/Banner-05.webp',
        'fallback' => '/frontend/img/Banner-05.jpg',
        'link' => '/contact',
        'alt' => 'ปรึกษาทีมวิศวกรผู้เชี่ยวชาญ ติดต่อ บริษัท ดั๊ค ไรเดอร์ส ดีเวลลอปเม้นท์ จำกัด',
        'title' => 'DUCK RIDERS - Contact Our Engineering Team'
    ],
];
?>
<div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel" data-interval="4000">
    <ol class="carousel-indicators">
        <?php foreach ($slides as $idx => $s): ?>
            <li data-target="#carouselExampleIndicators" data-slide-to="<?php echo $idx; ?>" class="<?php echo $idx === 0 ? 'active' : ''; ?>"></li>
        <?php endforeach; ?>
    </ol>
    <div class="carousel-inner">
        <?php foreach ($slides as $idx => $s): ?>
            <div class="carousel-item <?php echo $idx === 0 ? 'active' : ''; ?>">
                <a href="<?php echo $s['link']; ?>" title="<?php echo htmlspecialchars($s['title']); ?>" style="display: block;">
                    <picture>
                        <source srcset="<?php echo $s['img']; ?>" type="image/webp">
                        <img class="d-block w-100" src="<?php echo $s['fallback']; ?>" alt="<?php echo htmlspecialchars($s['alt']); ?>" style="aspect-ratio: 1375 / 617; object-fit: cover;">
                    </picture>
                </a>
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
window.addEventListener('load', function() {
    if (window.jQuery && jQuery.fn.carousel) {
        jQuery('.carousel').carousel({
            interval: 4000
        });
    }
});
</script>

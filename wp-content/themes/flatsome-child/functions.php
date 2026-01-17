<?php
add_action('wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'hq-custom-ui',
        get_stylesheet_directory_uri() . '/assets/css/custom-ui.css',
        ['flatsome-styles'],
        '1.0'
    );

    wp_enqueue_script(
        'hq-custom-ui',
        get_stylesheet_directory_uri() . '/assets/js/custom-ui.js',
        ['jquery'],
        '1.0',
        true
    );
});

/* SHORTCODE */
add_shortcode('hq_solutions', function () {
    ob_start(); ?>
    <div class="hq-solutions">
        <div class="hq-box"><h3>Hội trường</h3><p>Âm thanh phủ đều – chuẩn kỹ thuật</p></div>
        <div class="hq-box"><h3>Quán bar</h3><p>Âm mạnh – ánh sáng động</p></div>
        <div class="hq-box"><h3>Nhà xưởng</h3><p>Thông báo rõ – bền bỉ</p></div>
        <div class="hq-box"><h3>Trường học</h3><p>Dễ vận hành – tiết kiệm</p></div>
    </div>
<?php return ob_get_clean();
});

/* CTA STICKY */
add_action('wp_footer', function () { ?>
<div class="hq-sticky-cta">
  <a href="tel:0868182332" class="hq-call">📞 Gọi ngay</a>
  <a href="https://zalo.me/0868182332" target="_blank" class="hq-zalo">Zalo</a>
  <a href="/lien-he" class="hq-quote">Báo giá</a>
</div>
<?php });

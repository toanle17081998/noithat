<?php
// Add custom Theme Functions here

/**
 * ============================================================
 * BEPXINHONLINE.COM CLONE - Custom Functions
 * ============================================================
 */

/**
 * Floating Zalo + Phone buttons
 */
function bepxinh_floating_buttons() {
    ?>
    <div class="floating-buttons">
        <a href="tel:0906820897" class="floating-btn floating-btn-phone" title="Gọi ngay">
            <span class="floating-btn-icon">📞</span>
            <span>0906820897</span>
        </a>
        <a href="https://zalo.me/0906820897" target="_blank" class="floating-btn floating-btn-zalo" title="Chat Zalo">
            <span class="floating-btn-icon">💬</span>
            <span>Zalo</span>
        </a>
    </div>
    <?php
}
add_action('wp_footer', 'bepxinh_floating_buttons');

/**
 * Custom header elements: Hotline numbers + Showroom button
 * Displayed in Flatsome header via shortcode [bepxinh_header_contact]
 */
function bepxinh_header_contact_shortcode() {
    ob_start();
    ?>
    <div class="header-contact-wrapper">
        <div class="hotline-item">
            <span class="hotline-label">Hotline kỹ thuật</span>
            <a href="tel:0389922897" class="hotline-number">0389.922.897</a>
        </div>
        <div class="hotline-item">
            <span class="hotline-label">Hotline hỗ trợ</span>
            <a href="tel:0906820897" class="hotline-number">0906.820.897</a>
        </div>
        <a href="/lien-he/" class="btn-showroom">
            📍 SHOWROOM
        </a>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('bepxinh_header_contact', 'bepxinh_header_contact_shortcode');

/**
 * Register footer widget areas (4 columns matching bepxinhonline.com)
 */
function bepxinh_register_widgets() {
    // Footer Column 1: Thông tin liên hệ
    register_sidebar([
        'name'          => 'Footer 1 - Thông tin liên hệ',
        'id'            => 'footer-1-lien-he',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    // Footer Column 2: Hỗ trợ khách hàng
    register_sidebar([
        'name'          => 'Footer 2 - Hỗ trợ khách hàng',
        'id'            => 'footer-2-ho-tro',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    // Footer Column 3: Map
    register_sidebar([
        'name'          => 'Footer 3 - Map Showroom',
        'id'            => 'footer-3-map',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    // Footer Column 4: Fanpage
    register_sidebar([
        'name'          => 'Footer 4 - Fanpage',
        'id'            => 'footer-4-fanpage',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'bepxinh_register_widgets');

/**
 * Add custom footer content via Flatsome footer hook
 */
function bepxinh_custom_footer() {
    ?>
    <div class="bx-footer-content container">
        <div class="row">
            <!-- Cột 1: Thông tin liên hệ -->
            <div class="col large-3 medium-6 small-12">
                <h4 class="widget-title">THÔNG TIN LIÊN HỆ</h4>
                <p>- <strong>Showroom:</strong> 266a Nguyễn Ảnh Thủ, Tân Thới Hiệp, Tp HCM (Quận 12)</p>
                <p>- <strong>Xưởng sản xuất:</strong> 1486/3 Đường Đặng Thúc Vịnh, Ấp 16, Xã Đông Thạnh, Tp.HCM (Hóc Môn)</p>
                <p>- <strong>Điện thoại:</strong> 0906.820.897</p>
                <p>- <strong>Hỗ trợ kỹ thuật:</strong> 0389.922.897</p>
            </div>

            <!-- Cột 2: Hỗ trợ khách hàng -->
            <div class="col large-3 medium-6 small-12">
                <h4 class="widget-title">HỖ TRỢ KHÁCH HÀNG</h4>
                <ul style="list-style:none; padding:0;">
                    <li><a href="/van-chuyen-giao-nhan/">Vận chuyển - giao nhận</a></li>
                    <li><a href="/doi-tra-bao-hanh/">Đổi trả - bảo hành</a></li>
                </ul>
            </div>

            <!-- Cột 3: Map -->
            <div class="col large-3 medium-6 small-12">
                <h4 class="widget-title">MAP SHOWROOM</h4>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.6013714215397!2d106.62693661531856!3d10.841527892273778!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDUwJzI5LjUiTiAxMDbCsDM3JzQ1LjEiRQ!5e0!3m2!1svi!2s!4v1620000000000" width="100%" height="200" style="border:0; border-radius:6px;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <!-- Cột 4: Fanpage -->
            <div class="col large-3 medium-6 small-12">
                <h4 class="widget-title">FANPAGE</h4>
                <p>Theo dõi chúng tôi trên Facebook</p>
                <!-- Replace with actual Facebook Page Plugin -->
                <div class="fb-page-placeholder" style="background:#333; border-radius:6px; padding:20px; text-align:center;">
                    <p style="color:#999;">Facebook Fanpage</p>
                    <p style="color:#666; font-size:12px;">Thêm Facebook Page Plugin tại đây</p>
                </div>
            </div>
        </div>
    </div>
    <?php
}
add_action('flatsome_footer_primary_flex', 'bepxinh_custom_footer');

/**
 * Enqueue Google Font: Roboto (matching bepxinhonline)
 */
function bepxinh_enqueue_fonts() {
    wp_enqueue_style(
        'google-font-roboto',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'bepxinh_enqueue_fonts');

/**
 * Set body font family
 */
function bepxinh_body_font() {
    echo '<style>body, .nav > li > a { font-family: "Roboto", sans-serif; }</style>';
}
add_action('wp_head', 'bepxinh_body_font');
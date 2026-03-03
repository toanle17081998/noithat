<?php
// Add custom Theme Functions here

/**
 * ============================================================
 * BEPXINHONLINE.COM CLONE - Custom Functions
 * ============================================================
 */

/**
 * Enqueue child theme style.css + Google Font Roboto
 */
function bepxinh_enqueue_styles() {
    wp_enqueue_style(
        'flatsome-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        ['flatsome-main'],
        filemtime(get_stylesheet_directory() . '/style.css')
    );
    wp_enqueue_style(
        'google-font-roboto',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap',
        [],
        null
    );
}
add_action('wp_enqueue_scripts', 'bepxinh_enqueue_styles', 20);

/**
 * Floating Zalo + Phone buttons (with pulsating animation)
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
 * Header contact: 2 Hotlines + Showroom button
 * Use shortcode [bepxinh_header_contact] in Flatsome Header Builder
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
 * Custom footer (4 columns matching bepxinhonline.com)
 */
function bepxinh_custom_footer() {
    ?>
    <div class="bx-footer-content">
        <div class="container">
            <div class="row">
                <!-- Cột 1: Thông tin liên hệ -->
                <div class="col large-3 medium-6 small-12">
                    <h4 class="widget-title">THÔNG TIN LIÊN HỆ</h4>
                    <p>- <strong>Showroom:</strong> 266a Nguyễn Ảnh Thủ, Tân Thới Hiệp, Tp HCM (Quận 12)</p>
                    <p>- <strong>Xưởng sản xuất:</strong> 1486/3 Đường Đặng Thúc Vịnh, Ấp 16, Xã Đông Thạnh, Tp.HCM (Hóc Môn)</p>
                    <p>- <strong>Điện thoại:</strong> <a href="tel:0906820897">0906.820.897</a></p>
                    <p>- <strong>Hỗ trợ kỹ thuật:</strong> <a href="tel:0389922897">0389.922.897</a></p>
                </div>

                <!-- Cột 2: Hỗ trợ khách hàng -->
                <div class="col large-3 medium-6 small-12">
                    <h4 class="widget-title">HỖ TRỢ KHÁCH HÀNG</h4>
                    <ul>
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
                    <div class="fb-page" data-href="https://www.facebook.com/bepxinhonline" data-tabs="timeline" data-width="300" data-height="200" data-small-header="true" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true">
                        <blockquote cite="https://www.facebook.com/bepxinhonline" class="fb-xfbml-parse-ignore">
                            <a href="https://www.facebook.com/bepxinhonline">Bếp Xinh Online</a>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}
// Remove default Flatsome footer widgets and add custom footer
add_action('flatsome_footer', 'bepxinh_custom_footer', 5);

/**
 * Add Facebook SDK for Fanpage widget
 */
function bepxinh_facebook_sdk() {
    ?>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v18.0" nonce="bepxinh"></script>
    <?php
}
add_action('wp_footer', 'bepxinh_facebook_sdk');

/**
 * Remove default Flatsome footer widget areas output
 */
function bepxinh_remove_default_footer() {
    // Remove default footer widgets if they exist
    remove_action('flatsome_footer', 'flatsome_footer_widgets');
}
add_action('after_setup_theme', 'bepxinh_remove_default_footer', 20);
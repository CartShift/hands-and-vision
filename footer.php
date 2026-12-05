<?php
/**
 * Custom Footer Template
 * Premium footer with navigation and info
 *
 * @package HandAndVision
 */

if ( function_exists( 'astra_content_bottom' ) ) {
	astra_content_bottom();
}
?>
	</div><!-- .site-content wrapper (ast-container or hv-full-width-wrapper) -->
	</div><!-- #content -->

<?php
if ( ! defined( 'HV_FOOTER_RENDERING' ) ) {
	define( 'HV_FOOTER_RENDERING', true );
}
// Removed recursive astra_footer() call used in legacy versions
$footer_tagline = handandvision_is_hebrew()
	? 'כאשר אמנות פוגשת כוונה. אנחנו מחברים בין אמנים לאספנים, בין יצירה לחלל, בין חזון למציאות.'
	: 'When art meets intention. We connect artists with collectors, creation with space, vision with reality.';
$current_year = wp_date( 'Y' );
?>

<footer class="hv-footer" id="hv-footer">
    <div class="hv-container">
        <div class="hv-footer__grid">

            <!-- Brand Column -->
            <div class="hv-footer__brand">
                <?php
                $footer_wordmark_svg = handandvision_get_brand_svg_markup( 'wordmark' );
                $footer_logo_alt     = get_bloginfo( 'name' ) ?: 'Hands and Vision Collective';
                ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hv-footer__logo hv-brand-mark hv-brand-mark--wordmark">
                    <?php if ( $footer_wordmark_svg ) : ?>
                        <span class="screen-reader-text"><?php echo esc_html( $footer_logo_alt ); ?></span>
                        <?php echo $footer_wordmark_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG asset. ?>
                    <?php else : ?>
                        HAND &amp; VISION
                    <?php endif; ?>
                </a>
                <p class="hv-footer__tagline"><?php echo esc_html( $footer_tagline ); ?></p>
                <div class="hv-social-links">
                    <a href="https://www.instagram.com/handsvision_collective?igsh=MXBnaGpvcXZxeDhkbg==" class="hv-social-link hv-social-link--dark" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="https://www.facebook.com/share/1KcTbs4JUR/" class="hv-social-link hv-social-link--dark" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Navigation Column -->
            <div class="hv-footer__column">
                <h4 class="hv-footer__heading"><?php echo esc_html( handandvision_is_hebrew() ? 'ניווט' : 'Navigation' ); ?></h4>
                <ul class="hv-footer__links">
                    <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'דף הבית' : 'Home' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'שירותים' : 'Services' ); ?></a></li>
                    <li><a href="<?php echo esc_url( get_post_type_archive_link( 'artist' ) ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'אמנים' : 'Artists' ); ?></a></li>
                    <li><a href="<?php echo esc_url( handandvision_get_gallery_navigation_url() ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'גלריית אמנות' : 'Art Gallery' ); ?></a></li>
                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <li><a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'חנות' : 'Shop' ); ?></a></li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- Services Column -->
            <div class="hv-footer__column">
                <h4 class="hv-footer__heading"><?php echo esc_html( handandvision_is_hebrew() ? 'שירותים' : 'Services' ); ?></h4>
                <ul class="hv-footer__links">
                    <?php
                    $services = get_posts( [
                        'post_type'              => 'service',
                        'posts_per_page'         => 5,
                        'orderby'                => 'menu_order',
                        'order'                  => 'ASC',
                        'no_found_rows'          => true,
                        'update_post_meta_cache' => false,
                        'update_post_term_cache' => false,
                    ] );
                    foreach ( $services as $service ) :
                        ?>
                        <li><a href="<?php echo esc_url( get_permalink( $service->ID ) ); ?>"><?php echo esc_html( handandvision_get_service_display_title( $service->ID, handandvision_is_hebrew() ) ); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        </div>

        <div class="hv-footer__bottom">
            <p>© <?php echo esc_html( $current_year ); ?> Hands &amp; Vision. <?php echo esc_html( handandvision_is_hebrew() ? 'כל הזכויות שמורות.' : 'All rights reserved.' ); ?></p>
            <nav class="hv-footer__legal">
                <?php
                $privacy_url = get_privacy_policy_url();
                if ( $privacy_url ) :
                    ?>
                    <a href="<?php echo esc_url( $privacy_url ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'מדיניות פרטיות' : 'Privacy Policy' ); ?></a>
                    <span>·</span>
                <?php endif; ?>
                <a href="<?php echo esc_url( handandvision_get_contact_url() ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'צרו קשר' : 'Contact' ); ?></a>
                <?php
                $terms_page = get_page_by_path( 'terms' );
                if ( $terms_page && 'publish' === $terms_page->post_status ) :
                    ?>
                    <span>·</span>
                    <a href="<?php echo esc_url( get_permalink( $terms_page ) ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'תנאי שימוש' : 'Terms' ); ?></a>
                <?php endif; ?>
                <?php
                $accessibility_page = get_page_by_path( 'accessibility' );
                if ( $accessibility_page && 'publish' === $accessibility_page->post_status ) :
                    ?>
                    <span>·</span>
                    <a href="<?php echo esc_url( get_permalink( $accessibility_page ) ); ?>"><?php echo esc_html( handandvision_is_hebrew() ? 'נגישות' : 'Accessibility' ); ?></a>
                <?php endif; ?>
            </nav>
        </div>
    </div>
</footer>


<?php wp_footer(); ?>

</body>
</html>

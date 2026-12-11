<?php
/**
 * Astra functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Astra
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Define Constants
 */
define( 'ASTRA_THEME_VERSION', '4.12.1' );
define( 'ASTRA_THEME_SETTINGS', 'astra-settings' );
define( 'ASTRA_THEME_DIR', trailingslashit( get_template_directory() ) );
define( 'ASTRA_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );
define( 'ASTRA_THEME_ORG_VERSION', file_exists( ASTRA_THEME_DIR . 'inc/w-org-version.php' ) );

/**
 * Hand and Vision Custom Theme Version
 */
define( 'HV_THEME_VERSION', '3.3.25' );

/**
 * Minimum Version requirement of the Astra Pro addon.
 * This constant will be used to display the notice asking user to update the Astra addon to the version defined below.
 */
define( 'ASTRA_EXT_MIN_VER', '4.12.0' );

/**
 * Load in-house compatibility.
 */
if ( ASTRA_THEME_ORG_VERSION ) {
	require_once ASTRA_THEME_DIR . 'inc/w-org-version.php';
}

/**
 * Setup helper functions of Astra.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-theme-options.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-theme-strings.php';
require_once ASTRA_THEME_DIR . 'inc/core/common-functions.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-icons.php';

define( 'ASTRA_WEBSITE_BASE_URL', 'https://wpastra.com' );

/**
 * Update theme
 */
require_once ASTRA_THEME_DIR . 'inc/theme-update/astra-update-functions.php';
require_once ASTRA_THEME_DIR . 'inc/theme-update/class-astra-theme-background-updater.php';

/**
 * Fonts Files
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-font-families.php';
if ( is_admin() ) {
	require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts-data.php';
}

require_once ASTRA_THEME_DIR . 'inc/lib/webfont/class-astra-webfont-loader.php';
require_once ASTRA_THEME_DIR . 'inc/lib/docs/class-astra-docs-loader.php';
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-fonts.php';

require_once ASTRA_THEME_DIR . 'inc/dynamic-css/custom-menu-old-header.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/container-layouts.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/astra-icons.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-walker-page.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-enqueue-scripts.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-gutenberg-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-wp-editor-css.php';
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-command-palette.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/block-editor-compatibility.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/inline-on-mobile.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/content-background.php';
require_once ASTRA_THEME_DIR . 'inc/dynamic-css/dark-mode.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-dynamic-css.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-global-palette.php';

// Enable NPS Survey only if the starter templates version is < 4.3.7 or > 4.4.4 to prevent fatal error.
if ( ! defined( 'ASTRA_SITES_VER' ) || version_compare( ASTRA_SITES_VER, '4.3.7', '<' ) || version_compare( ASTRA_SITES_VER, '4.4.4', '>' ) ) {
	// NPS Survey Integration
	require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-notice.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/class-astra-nps-survey.php';
}

/**
 * Custom template tags for this theme.
 */
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-attr.php';
require_once ASTRA_THEME_DIR . 'inc/template-tags.php';

require_once ASTRA_THEME_DIR . 'inc/widgets.php';
require_once ASTRA_THEME_DIR . 'inc/core/theme-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/admin-functions.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-memory-limit-notice.php';
require_once ASTRA_THEME_DIR . 'inc/core/sidebar-manager.php';

/**
 * Markup Functions
 */
require_once ASTRA_THEME_DIR . 'inc/markup-extras.php';
require_once ASTRA_THEME_DIR . 'inc/extras.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog-config.php';
require_once ASTRA_THEME_DIR . 'inc/blog/blog.php';
require_once ASTRA_THEME_DIR . 'inc/blog/single-blog.php';

/**
 * Markup Files
 */
require_once ASTRA_THEME_DIR . 'inc/template-parts.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-loop.php';
require_once ASTRA_THEME_DIR . 'inc/class-astra-mobile-header.php';

/**
 * Functions and definitions.
 */
require_once ASTRA_THEME_DIR . 'inc/class-astra-after-setup-theme.php';

// Required files.
require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-helper.php';

require_once ASTRA_THEME_DIR . 'inc/schema/class-astra-schema.php';

/* Setup API */
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-learn.php';
require_once ASTRA_THEME_DIR . 'admin/includes/class-astra-api-init.php';

if ( is_admin() ) {
	/**
	 * Admin Menu Settings
	 */
	require_once ASTRA_THEME_DIR . 'inc/core/class-astra-admin-settings.php';
	require_once ASTRA_THEME_DIR . 'admin/class-astra-admin-loader.php';
	require_once ASTRA_THEME_DIR . 'inc/lib/astra-notices/class-astra-notices.php';
}

/**
 * Metabox additions.
 */
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-boxes.php';
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-meta-box-operations.php';
require_once ASTRA_THEME_DIR . 'inc/metabox/class-astra-elementor-editor-settings.php';

/**
 * Customizer additions.
 */
require_once ASTRA_THEME_DIR . 'inc/customizer/class-astra-customizer.php';

/**
 * Astra Modules.
 */
require_once ASTRA_THEME_DIR . 'inc/modules/posts-structures/class-astra-post-structures.php';
require_once ASTRA_THEME_DIR . 'inc/modules/related-posts/class-astra-related-posts.php';

/**
 * Compatibility
 */
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gutenberg.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-jetpack.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/woocommerce/class-astra-woocommerce.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/edd/class-astra-edd.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/lifterlms/class-astra-lifterlms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/learndash/class-astra-learndash.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bb-ultimate-addon.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-contact-form-7.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-visual-composer.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-site-origin.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-gravity-forms.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-bne-flyout.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-ubermeu.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-divi-builder.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-amp.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-yoast-seo.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/surecart/class-astra-surecart.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-starter-content.php';
require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-buddypress.php';
require_once ASTRA_THEME_DIR . 'inc/addons/transparent-header/class-astra-ext-transparent-header.php';
require_once ASTRA_THEME_DIR . 'inc/addons/breadcrumbs/class-astra-breadcrumbs.php';
require_once ASTRA_THEME_DIR . 'inc/addons/scroll-to-top/class-astra-scroll-to-top.php';
require_once ASTRA_THEME_DIR . 'inc/addons/heading-colors/class-astra-heading-colors.php';
require_once ASTRA_THEME_DIR . 'inc/builder/class-astra-builder-loader.php';

/**
 * Hand and Vision Custom Breadcrumbs
 * Smart breadcrumb system for all page types
 */
require_once ASTRA_THEME_DIR . 'inc/breadcrumb-helpers.php';

// Elementor Compatibility requires PHP 5.4 for namespaces.
if ( version_compare( PHP_VERSION, '5.4', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-elementor-pro.php';
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-web-stories.php';
}

// Beaver Themer compatibility requires PHP 5.3 for anonymous functions.
if ( version_compare( PHP_VERSION, '5.3', '>=' ) ) {
	require_once ASTRA_THEME_DIR . 'inc/compatibility/class-astra-beaver-themer.php';
}

require_once ASTRA_THEME_DIR . 'inc/core/markup/class-astra-markup.php';

/**
 * Load deprecated functions
 */
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-filters.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-hooks.php';
require_once ASTRA_THEME_DIR . 'inc/core/deprecated/deprecated-functions.php';

/**
 * ==========================================================================
 * HAND AND VISION - Custom Theme Additions
 * ==========================================================================
 * Organized modular structure for maintainability
 */

/**
 * ACF Dependency Check - Throws error if ACF is not installed
 * No fallbacks or mock data per SSOT strategy
 */
if ( ! function_exists( 'get_field' ) ) {
	function handandvision_acf_missing_notice() {
		echo '<div class="notice notice-error"><p>' . esc_html__( 'Hand and Vision theme requires the Advanced Custom Fields (ACF) plugin. Please install and activate ACF.', 'astra' ) . '</p></div>';
	}
	add_action( 'admin_notices', 'handandvision_acf_missing_notice' );

	if (
		is_admin()
		&& ! wp_doing_ajax()
		&& ! ( defined( 'DOING_CRON' ) && DOING_CRON )
		&& ! ( defined( 'REST_REQUEST' ) && REST_REQUEST )
	) {
		wp_die(
			esc_html__( 'This theme requires Advanced Custom Fields (ACF) plugin. Please install and activate ACF to continue.', 'astra' ),
			esc_html__( 'Plugin Required', 'astra' ),
			array( 'back_link' => true )
		);
	}
}

/**
 * Include ACF field configurations only if ACF is active
 */
function handandvision_load_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    $acf_files = [
        'acf-homepage-fields.php',
        'acf-artist-fields.php',
        'acf-service-fields.php',
        'acf-gallery-fields.php',
        'acf-product-fields.php',
        'acf-contact-fields.php',
    ];

    foreach ( $acf_files as $file ) {
        $file_path = ASTRA_THEME_DIR . 'inc/' . $file;
        if ( file_exists( $file_path ) ) {
            require_once $file_path;
        }
    }
}
add_action( 'acf/init', 'handandvision_load_acf_fields', 5 );

/**
 * ==========================================================================
 * MODULAR ARCHITECTURE - Organized by Feature
 * ==========================================================================
 */

// Maintenance Mode - Gatekeeper
require_once ASTRA_THEME_DIR . 'inc/maintenance-mode.php';

// IMPORTANT: Load accessibility first - other modules depend on handandvision_is_hebrew()
require_once ASTRA_THEME_DIR . 'inc/accessibility/language-rtl.php';
require_once ASTRA_THEME_DIR . 'inc/accessibility/polylang-integration.php';

// SEO Module - Lightweight Open Graph & Meta Tags
require_once ASTRA_THEME_DIR . 'inc/seo/class-hv-seo.php';

// Custom Post Types
require_once ASTRA_THEME_DIR . 'inc/post-types/register-cpts.php';

// Client-friendly Admin Experience (login screen, dashboard, menu, list-table columns)
require_once ASTRA_THEME_DIR . 'inc/admin/class-hv-admin.php';

// Theme Support (before WooCommerce - provides helper functions)
require_once ASTRA_THEME_DIR . 'inc/theme-support/setup.php';
require_once ASTRA_THEME_DIR . 'inc/theme-support/image-optimization.php';

// WooCommerce Integration (depends on language functions)
if ( class_exists( 'WooCommerce' ) ) {
    require_once ASTRA_THEME_DIR . 'inc/woocommerce/theme-support.php';
    require_once ASTRA_THEME_DIR . 'inc/woocommerce/artist-products.php';
    require_once ASTRA_THEME_DIR . 'inc/woocommerce/product-helpers.php';
    require_once ASTRA_THEME_DIR . 'inc/woocommerce/cart-customization.php';
}

// AJAX Handlers (depends on language functions)
require_once ASTRA_THEME_DIR . 'inc/ajax-handlers/contact-form.php';
require_once ASTRA_THEME_DIR . 'inc/community-signup.php';

// Gallery Helpers
require_once ASTRA_THEME_DIR . 'inc/gallery-helpers.php';
require_once ASTRA_THEME_DIR . 'inc/content-order.php';
require_once ASTRA_THEME_DIR . 'inc/acf-display-helper.php';
// Service Helpers (icon SVGs)
require_once ASTRA_THEME_DIR . 'inc/service-helpers.php';
require_once ASTRA_THEME_DIR . 'inc/service-artist-sections-admin.php';
require_once ASTRA_THEME_DIR . 'inc/fix-site-url.php';


/**
 * ==========================================================================
 * HAND AND VISION - Custom Theme Functions
 * ==========================================================================
 * Asset enqueuing, header/footer, and menu customizations
 */

function handandvision_enqueue_custom_assets() {
    $theme_uri = get_stylesheet_directory_uri();
    $theme_dir = get_stylesheet_directory();
    $unified_css_path = $theme_dir . '/assets/css/hv-unified.css';
    $refinements_css_path = $theme_dir . '/assets/css/hv-design-refinements.css';
    $main_js_path = $theme_dir . '/assets/js/hv-main.js';
    $refinements_js_path = $theme_dir . '/assets/js/hv-refinements.js';
    $unified_css_version = file_exists( $unified_css_path ) ? (string) filemtime( $unified_css_path ) : HV_THEME_VERSION;
    $refinements_css_version = file_exists( $refinements_css_path ) ? (string) filemtime( $refinements_css_path ) : HV_THEME_VERSION;
    $main_js_version = file_exists( $main_js_path ) ? (string) filemtime( $main_js_path ) : HV_THEME_VERSION;
    $refinements_js_version = file_exists( $refinements_js_path ) ? (string) filemtime( $refinements_js_path ) : HV_THEME_VERSION;

    wp_enqueue_style(
        'handandvision-fonts',
        'https://fonts.googleapis.com/css2?family=Heebo:wght@200;300;400;500;600;700&family=Inter:wght@300;400;500&display=swap',
        array(),
        null
    );

    // Unified Main CSS - everything in one file
    wp_enqueue_style(
        'hv-unified',
        $theme_uri . '/assets/css/hv-unified.css',
        array(),
        $unified_css_version
    );

    wp_enqueue_style(
        'hv-design-refinements',
        $theme_uri . '/assets/css/hv-design-refinements.css',
        array( 'hv-unified' ),
        $refinements_css_version
    );

    wp_add_inline_style(
        'hv-design-refinements',
        '@media (max-width: 768px) {' .
        '.hv-single-service-editorial .hv-service-sketch-section .hv-container{padding-inline:10px!important;}' .
        '.hv-single-service-editorial .hv-service-sketch-artist{display:block!important;}' .
        '.hv-single-service-editorial .hv-service-sketch-artist__header{margin-bottom:18px;text-align:center;}' .
        '.hv-single-service-editorial .hv-service-sketch-artist__identity{display:flex!important;flex-direction:column!important;align-items:center!important;justify-content:center!important;gap:10px!important;text-align:center!important;width:100%;}' .
        '.hv-single-service-editorial .hv-service-sketch-artist__portrait{order:1;width:66px!important;}' .
        '.hv-single-service-editorial .hv-service-sketch-artist__name{order:2;display:block;font-size:1.08rem!important;text-align:center!important;width:100%;}' .
        '.hv-single-service-editorial .hv-service-sketch-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:6px!important;margin-inline:-2px!important;}' .
        '.hv-single-service-editorial .hv-service-sketch-tile{aspect-ratio:4/5.35!important;}' .
        '}'
    );

    // Tell WordPress that hv-unified.css already includes RTL support
    // This prevents 404 errors when WordPress tries to find hv-unified-rtl.css
    wp_style_add_data( 'hv-unified', 'rtl', false );

    if ( class_exists( 'WooCommerce' ) && handandvision_is_woocommerce_page() ) {
        wp_enqueue_style(
            'hv-store-premium',
            $theme_uri . '/assets/css/hv-store-premium.css',
            array( 'hv-unified', 'hv-design-refinements' ),
            HV_THEME_VERSION
        );
        wp_style_add_data( 'hv-store-premium', 'rtl', false );
    }

    wp_enqueue_script(
        'handandvision-main',
        $theme_uri . '/assets/js/hv-main.js',
        array(),
        $main_js_version,
        true
    );

    wp_enqueue_script(
        'handandvision-refinements',
        $theme_uri . '/assets/js/hv-refinements.js',
        array( 'handandvision-main' ),
        $refinements_js_version,
        true
    );

    if ( handandvision_needs_swiper_assets() ) {
        wp_enqueue_style( 'swiper', $theme_uri . '/assets/css/swiper-bundle.min.css', array(), '12.0.0' );
        wp_enqueue_script( 'swiper', $theme_uri . '/assets/js/swiper-bundle.min.js', array(), '12.0.0', true );
        wp_enqueue_script( 'hv-swiper-init', $theme_uri . '/assets/js/hv-swiper-init.js', array( 'swiper' ), (string) filemtime( $theme_dir . '/assets/js/hv-swiper-init.js' ), true );
    }

    if ( handandvision_needs_parallax_assets() ) {
        wp_enqueue_script( 'hv-parallax', $theme_uri . '/assets/js/hv-parallax.js', array(), HV_THEME_VERSION, true );
    }

    // View transitions are now sitewide: any page may originate or be a target of a
    // shared-element transition (cards → singles, plus header continuity).
    wp_enqueue_script( 'hv-view-transitions', $theme_uri . '/assets/js/hv-view-transitions.js', array(), HV_THEME_VERSION, true );

    if ( handandvision_is_woocommerce_page() ) {
        wp_enqueue_script( 'hv-cart-animation', $theme_uri . '/assets/js/hv-cart-animation.js', array(), HV_THEME_VERSION, true );
    }

    wp_localize_script( 'handandvision-main', 'hv_ajax', array(
        'ajaxurl'          => admin_url( 'admin-ajax.php' ),
        'nonce'            => wp_create_nonce( 'hv_contact_action' ),
        'quick_view_nonce' => wp_create_nonce( 'hv_quick_view' ),
    ) );

    $is_hebrew = handandvision_is_hebrew();
    wp_localize_script( 'handandvision-main', 'hv_i18n', array(
        'offline_message' => $is_hebrew ? 'אין חיבור לאינטרנט. ייתכן שחלק מהתוכן לא יהיה זמין.' : 'You are offline. Some content may not be available.',
        'lightbox_label'  => $is_hebrew ? 'תצוגת תמונה' : 'Image lightbox',
        'close_label'     => $is_hebrew ? 'סגור' : 'Close',
        'prev_label'      => $is_hebrew ? 'תמונה קודמת' : 'Previous image',
        'next_label'      => $is_hebrew ? 'תמונה הבאה' : 'Next image',
        'menu_label'      => $is_hebrew ? 'תפריט' : 'Menu',
        'cart_label'      => $is_hebrew ? 'עגלת קניות' : 'Shopping Cart',
        'form_errors'     => array(
            'required' => $is_hebrew ? 'אנא מלאו את כל שדות החובה.' : 'Please fill in all required fields.',
            'email'    => $is_hebrew ? 'כתובת האימייל אינה תקינה.' : 'Invalid email address.',
        ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'handandvision_enqueue_custom_assets' );

/**
 * Dequeue Astra theme CSS — hv-unified.css is enqueued separately.
 */
function handandvision_dequeue_astra_styles() {
    wp_dequeue_style( 'astra-theme-css' );
    wp_deregister_style( 'astra-theme-css' );
    wp_dequeue_style( 'astra-woocommerce' );
    wp_deregister_style( 'astra-woocommerce' );
}
add_action( 'wp_enqueue_scripts', 'handandvision_dequeue_astra_styles', 99 );

/**
 * Scroll-to-top is handled by hv-main.js + hv-unified.css (Astra dynamic CSS is dequeued).
 */
add_filter( 'astra_theme_js_localize', function( $localize ) {
    $localize['is_scroll_to_top'] = false;
    return $localize;
} );

add_action( 'wp_enqueue_scripts', function() {
    global $wp_styles;
    if ( ! is_a( $wp_styles, 'WP_Styles' ) ) return;

    foreach ( $wp_styles->queue as $handle ) {
        if ( strpos( $handle, 'astra' ) !== false || $handle === 'hv-unified' ) {
            wp_style_add_data( $handle, 'rtl', false );
        }
    }
}, 999 );
/**
 * Generate custom site header with language switcher, logo, navigation, and cart
 *
 * Uses output buffering for clean output and better testability.
 *
 * @since 3.3.0
 * @return void
 */
function handandvision_custom_header() {
    $sign_svg        = handandvision_get_brand_svg_markup( 'sign' );
    $wordmark_svg    = handandvision_get_brand_svg_markup( 'wordmark' );
    $header_logo_alt = get_bloginfo( 'name' ) ?: 'Hands and Vision Collective';

    ob_start();
    ?>
    <header class="hv-header" id="hv-masthead">
        <div class="hv-header__container">
            <div class="hv-header__actions">
                <div class="hv-header__lang">
                    <?php
                    if ( function_exists( 'icl_get_languages' ) ) {
                        $languages = icl_get_languages( 'skip_missing=0' );
                        if ( ! empty( $languages ) ) {
                            foreach ( $languages as $l ) {
                                echo '<a href="' . esc_url( $l['url'] ) . '" class="hv-lang-link ' . ( ! empty( $l['active'] ) ? 'active' : '' ) . '">' . esc_html( strtoupper( $l['language_code'] ) ) . '</a>';
                                if ( end( $languages ) !== $l ) {
                                    echo '<span class="hv-lang-sep">|</span>';
                                }
                            }
                        }
                    } elseif ( function_exists( 'pll_the_languages' ) ) {
                        $languages = pll_the_languages( array( 'raw' => 1 ) );
                        if ( ! empty( $languages ) ) {
                            foreach ( $languages as $l ) {
                                echo '<a href="' . esc_url( $l['url'] ) . '" class="hv-lang-link ' . ( ! empty( $l['current_lang'] ) ? 'active' : '' ) . '">' . esc_html( strtoupper( $l['slug'] ) ) . '</a>';
                                if ( end( $languages ) !== $l ) {
                                    echo '<span class="hv-lang-sep">|</span>';
                                }
                            }
                        }
                    } else {
                        $current_url = ( isset( $GLOBALS['wp'] ) && is_object( $GLOBALS['wp'] ) && isset( $GLOBALS['wp']->request ) )
                            ? home_url( '/' . $GLOBALS['wp']->request )
                            : home_url( '/' );
                        $he_url = add_query_arg( 'lang', 'he', $current_url );
                        $en_url = add_query_arg( 'lang', 'en', $current_url );
                        $current_lang = handandvision_get_current_language();
                        ?>
                        <a href="<?php echo esc_url( $he_url ); ?>" class="hv-lang-link <?php echo ( $current_lang === 'he' ) ? 'active' : ''; ?>">HE</a>
                        <span class="hv-lang-sep">|</span>
                        <a href="<?php echo esc_url( $en_url ); ?>" class="hv-lang-link <?php echo ( $current_lang === 'en' ) ? 'active' : ''; ?>">EN</a>
                        <?php
                    }
                    ?>
                </div>

                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <div id="hv-header-cart-wrap"><?php
                    $cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
                    handandvision_header_cart_markup( $cart_count );
                    ?></div>
                <?php endif; ?>
            </div>

            <!-- Centered Wrapper for Logo + Nav -->
            <div class="hv-header__center">
                <div class="hv-header__logo">
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hv-logo-link hv-header-logo-lockup">
                        <?php if ( $sign_svg || $wordmark_svg ) : ?>
                            <span class="screen-reader-text"><?php echo esc_html( $header_logo_alt ); ?></span>
                            <?php if ( $sign_svg ) : ?>
                                <span class="hv-brand-mark hv-brand-mark--sign hv-brand-mark--header">
                                    <?php echo $sign_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG asset. ?>
                                </span>
                            <?php endif; ?>
                            <?php if ( $wordmark_svg ) : ?>
                                <span class="hv-brand-mark hv-brand-mark--wordmark hv-brand-mark--header">
                                    <?php echo $wordmark_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme SVG asset. ?>
                                </span>
                            <?php endif; ?>
                        <?php else : ?>
                            <span class="hv-logo-text">HAND & VISION</span>
                        <?php endif; ?>
                    </a>
                </div>

                <!-- Navigation -->
                <nav class="hv-header__nav" id="hv-navigation">
                    <?php
                    wp_nav_menu( handandvision_get_header_menu_args() );
                    ?>
                </nav>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="hv-header__menu-toggle" id="hv-menu-toggle" aria-label="<?php echo esc_attr( handandvision_is_hebrew() ? 'תפריט' : 'Menu' ); ?>">
                <span class="hv-hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </span>
            </button>
        </div>
    </header>

    <?php
    echo ob_get_clean();
}

/**
 * Get language-aware header menu arguments.
 *
 * @return array
 */
function handandvision_get_header_menu_args() {
    $args = array(
        'theme_location' => 'primary',
        'menu_class'     => 'hv-nav-menu',
        'container'      => false,
        'fallback_cb'    => 'handandvision_default_menu',
        'hv_header_menu' => true,
    );

    $menu_name = handandvision_is_hebrew() ? 'Main he Menu' : 'EN main menu';
    $menu      = wp_get_nav_menu_object( $menu_name );

    if ( $menu ) {
        unset( $args['theme_location'] );
        $args['menu'] = $menu->term_id;
    }

    return $args;
}

/**
 * Default menu fallback
 */
function handandvision_default_menu() {
    $is_hebrew = handandvision_is_hebrew();
    ?>
    <ul class="hv-nav-menu">
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( $is_hebrew ? 'חזון' : 'HAND AND VISION' ); ?></a></li>
        <?php if ( class_exists( 'WooCommerce' ) ) : ?>
            <li><a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>"><?php echo esc_html( $is_hebrew ? 'אוסף' : 'COLLECTION' ); ?></a></li>
        <?php else : ?>
            <li><a href="<?php echo esc_url( home_url( '/shop' ) ); ?>"><?php echo esc_html( $is_hebrew ? 'אוסף' : 'COLLECTION' ); ?></a></li>
        <?php endif; ?>
        <li class="menu-item-has-children hv-service-menu"><?php echo handandvision_service_menu_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></li>
        <li><a href="<?php echo esc_url( get_post_type_archive_link( 'artist' ) ); ?>"><?php echo esc_html( $is_hebrew ? 'אמנים' : 'ARTISTS' ); ?></a></li>
        <li><a href="<?php echo esc_url( handandvision_get_gallery_navigation_url() ); ?>"><?php echo esc_html( $is_hebrew ? 'גלריית אמנות' : 'ART GALLERY' ); ?></a></li>
        <li><a href="<?php echo esc_url( handandvision_get_contact_url() ); ?>"><?php echo esc_html( $is_hebrew ? 'צור קשר' : 'CONTACT' ); ?></a></li>
    </ul>
    <?php
}

/**
 * Replace Astra header with custom header on ALL pages
 */
function handandvision_replace_header() {
    // Replace on all pages
    remove_action( 'astra_header', 'astra_header_markup' );
    add_action( 'astra_header', 'handandvision_custom_header' );
}
add_action( 'wp', 'handandvision_replace_header', 1 );

/**
 * Hide default Astra header via CSS (backup method)
 */
function handandvision_hide_astra_header() {
    ?>
    <style>
        .ast-primary-header-bar,
        .ast-desktop-header-wrap,
        .ast-mobile-header-wrap,
        #ast-desktop-header,
        #ast-mobile-header,
        .site-header-primary-section-left,
        .site-header-primary-section-right {
            display: none !important;
        }

        .hv-header {
            display: block !important;
        }
        .hv-logo-text {
            font-family: var(--hv-font-heading, inherit);
            font-weight: 300;
            font-size: 1rem;
            letter-spacing: 0.12em;
            text-decoration: none;
            color: var(--hv-text, #1a1a1a);
        }
    </style>
    <?php
}
add_action( 'wp_head', 'handandvision_hide_astra_header', 100 );


/**
 * Replace Astra footer with custom footer
 */
function handandvision_replace_footer() {
    remove_action( 'astra_footer', 'astra_footer_markup' );
    if ( class_exists( 'Astra_Builder_Footer' ) ) {
        remove_action( 'astra_footer', array( Astra_Builder_Footer::get_instance(), 'footer_markup' ), 10 );
    }
    add_action( 'astra_footer', 'handandvision_custom_footer' );
}
add_action( 'wp', 'handandvision_replace_footer', 1 );
/**
 * Rename "Home" menu item to language-aware brand title
 */
function handandvision_rename_home_menu_item( $items, $args ) {
    if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) {
        $is_hebrew = handandvision_is_hebrew();
        $home_title = $is_hebrew ? 'חזון' : 'HAND AND VISION';
        foreach ( $items as $item ) {
            if ( $item->url === home_url( '/' ) || $item->url === home_url() ) {
                $item->title = $home_title;
            } elseif ( ! $is_hebrew && 'post_type' === $item->type && 'service' === $item->object ) {
                $item->title = handandvision_get_service_display_title( (int) $item->object_id, false );
            }
        }
    }
    return $items;
}
add_filter( 'wp_nav_menu_objects', 'handandvision_rename_home_menu_item', 10, 2 );

/** Replace the archive link in the site's configured language menus. */
function handandvision_replace_gallery_menu_item( $items ) {
    $service_id = handandvision_get_art_gallery_service_id();
    $archive_path = untrailingslashit( (string) wp_parse_url( get_post_type_archive_link( 'gallery_item' ), PHP_URL_PATH ) );
    if ( ! $service_id || ! $archive_path ) {
        return $items;
    }

    $site_host = wp_parse_url( home_url(), PHP_URL_HOST );
    $url = get_permalink( $service_id );
    $title = handandvision_get_service_display_title( $service_id, handandvision_is_hebrew() );
    foreach ( $items as $item ) {
        $host = wp_parse_url( $item->url, PHP_URL_HOST );
        $path = untrailingslashit( (string) wp_parse_url( $item->url, PHP_URL_PATH ) );
        if ( $archive_path === $path && ( ! $host || $site_host === $host ) ) {
            $item->url = $url;
            $item->title = $title;
        }
    }
    return $items;
}
add_filter( 'wp_nav_menu_objects', 'handandvision_replace_gallery_menu_item' );

/** Use the existing Services position with current service permalinks. */
function handandvision_update_header_service_menu( $items, $args ) {
    if ( empty( $args->hv_header_menu ) ) {
        return $items;
    }

    $archive_path = untrailingslashit( (string) wp_parse_url( get_post_type_archive_link( 'service' ), PHP_URL_PATH ) );
    $site_host = wp_parse_url( home_url(), PHP_URL_HOST );
    $service_menu_id = 0;
    foreach ( $items as $item ) {
        $item_host = wp_parse_url( $item->url, PHP_URL_HOST );
        $item_path = untrailingslashit( (string) wp_parse_url( $item->url, PHP_URL_PATH ) );
        if ( ! $item->menu_item_parent && $archive_path && $archive_path === $item_path && ( ! $item_host || $item_host === $site_host ) ) {
            $service_menu_id = (int) $item->ID;
            $item->classes[] = 'hv-service-menu';
            $item->classes[] = 'menu-item-has-children';
            break;
        }
    }
    if ( ! $service_menu_id ) {
        return $items;
    }

    $items_by_id = array_column( $items, null, 'ID' );
    return array_filter(
        $items,
        static function ( $item ) use ( $items_by_id, $service_menu_id ) {
            $parent = (int) $item->menu_item_parent;
            while ( $parent && isset( $items_by_id[ $parent ] ) ) {
                if ( $service_menu_id === $parent ) {
                    return false;
                }
                $parent = (int) $items_by_id[ $parent ]->menu_item_parent;
            }
            return true;
        }
    );
}
add_filter( 'wp_nav_menu_objects', 'handandvision_update_header_service_menu', 20, 2 );

function handandvision_render_header_service_menu( $output, $item, $depth, $args ) {
    if ( ! empty( $args->hv_header_menu ) && in_array( 'hv-service-menu', $item->classes, true ) ) {
        return handandvision_service_menu_markup();
    }
    return $output;
}
add_filter( 'walker_nav_menu_start_el', 'handandvision_render_header_service_menu', 10, 4 );

function handandvision_service_menu_markup() {
    $is_hebrew = handandvision_is_hebrew();
    $lang = $is_hebrew ? 'he' : 'en';
    $gallery_id = handandvision_get_art_gallery_service_id();
    $services = handandvision_get_published_services();
    ob_start();
    ?>
    <a href="<?php echo esc_url( handandvision_get_home_services_url() ); ?>" data-hv-service-menu-toggle aria-controls="hv-service-menu-links"><?php echo esc_html( $is_hebrew ? 'שירותים' : 'SERVICES' ); ?></a>
    <ul class="sub-menu" id="hv-service-menu-links">
        <?php foreach ( $services as $service ) : ?>
            <?php if ( (int) $service->ID === (int) $gallery_id ) { continue; } ?>
            <li><a href="<?php echo esc_url( add_query_arg( 'lang', $lang, get_permalink( $service ) ) ); ?>"><?php echo esc_html( handandvision_get_service_display_title( $service->ID, $is_hebrew ) ); ?></a></li>
        <?php endforeach; ?>
    </ul>
    <?php
    return ob_get_clean();
}

/** Send bookmarks to the existing service cards on the homepage. */
function handandvision_redirect_legacy_services() {
    if ( ( is_post_type_archive( 'service' ) || is_page( 'services' ) ) && wp_safe_redirect( handandvision_get_home_services_url(), 301 ) ) {
        exit;
    }
}
add_action( 'template_redirect', 'handandvision_redirect_legacy_services' );

/** Keep old gallery links working after the gallery moves to a service. */
function handandvision_redirect_legacy_gallery() {
    if ( ! is_post_type_archive( 'gallery_item' ) && ! is_singular( 'gallery_item' ) && ! is_page( 'gallery' ) ) {
        return;
    }

    $service_id = handandvision_get_art_gallery_service_id();
    if ( ! $service_id ) {
        return;
    }

    $url = get_permalink( $service_id );
    if ( isset( $_GET['lang'] ) ) {
        $url = add_query_arg( 'lang', handandvision_get_current_language(), $url );
    }
    if ( wp_safe_redirect( $url, 301 ) ) {
        exit;
    }
}
add_action( 'template_redirect', 'handandvision_redirect_legacy_gallery' );

/**
 * Generate custom footer
 */
function handandvision_custom_footer() {
	if ( defined( 'HV_FOOTER_RENDERING' ) && HV_FOOTER_RENDERING ) {
		return;
	}
	get_template_part( 'footer' );
}
/**
 * One-time URL fix: replace old site URL in DB. Run as admin: ?hv_fix_url=1
 */
function handandvision_maybe_run_fix_site_url() {
	if ( ! ( defined( 'WP_DEBUG' ) && WP_DEBUG ) ) {
		return;
	}
	if ( ! isset( $_GET['hv_fix_url'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$result = handandvision_fix_site_url_in_db();
	if ( ! empty( $result['skipped'] ) ) {
		wp_die( esc_html( $result['message'] ), '', array( 'response' => 200 ) );
	}
	wp_die(
		esc_html( 'URL fix done. Replaced: ' . wp_json_encode( $result['replaced'] ) . ' New URL: ' . $result['new_url'] ),
		'',
		array( 'response' => 200 )
	);
}
add_action( 'init', 'handandvision_maybe_run_fix_site_url', 1 );

require_once get_template_directory() . '/inc/ajax-handlers/quick-view.php';

/**
 * Get placeholder image URL
 *
 * @return string URL to placeholder image
 */
function handandvision_get_placeholder_image() {
    return get_stylesheet_directory_uri() . '/assets/images/placeholder.jpg';
}

/**
 * Inject `view-transition-name` for single post-type destinations so shared
 * elements from archive/index cards morph into the hero image.
 *
 * Naming convention (must match assets/js/hv-view-transitions.js + archive markup):
 *   product-image-{id} | artist-portrait-{id} | service-image-{id} | post-image-{id}
 */
function handandvision_single_view_transition_css() {
    $id = absint( get_the_ID() );
    if ( ! $id ) {
        return;
    }

    $css = '';

    if ( function_exists( 'is_product' ) && is_product() ) {
        $css = sprintf(
            '.woocommerce-product-gallery__image:first-child img,
.woocommerce-product-gallery__wrapper .woocommerce-product-gallery__image:first-child,
.hv-product-gallery { view-transition-name: product-image-%1$d; }',
            $id
        );
    } elseif ( is_singular( 'artist' ) ) {
        $css = sprintf(
            '.hv-artist-cinema-hero__visual,
.hv-artist-cinema-hero__media img { view-transition-name: artist-portrait-%1$d; }',
            $id
        );
    } elseif ( is_singular( 'service' ) ) {
        $css = sprintf(
            '.hv-service-single-hero__bg img { view-transition-name: service-image-%1$d; }',
            $id
        );
    } elseif ( is_singular( 'post' ) ) {
        $css = sprintf(
            '.hv-single-blog__hero img, .post-thumbnail img { view-transition-name: post-image-%1$d; }',
            $id
        );
    }

    if ( $css ) {
        wp_add_inline_style( 'hv-unified', $css );
    }
}
add_action( 'wp_enqueue_scripts', 'handandvision_single_view_transition_css', 20 );

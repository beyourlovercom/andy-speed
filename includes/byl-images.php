<?php
/**
 * BYL Mobile V1.0 local candidate.
 * Optional, site- and rendering-entry-point scoped image changes only.
 */
defined( 'ABSPATH' ) || exit;

final class Andy_Speed_Byl_Images {
    const OFFSCREEN = 'byl_home_offscreen_images';
    const PRELOAD = 'byl_home_first_image_preload';
    const LOGO = 'byl_responsive_logo';
    private static $hero = null;

    public static function feature_on( $feature ) {
        $settings = Andy_Speed::settings();
        return in_array( $feature, array( self::OFFSCREEN, self::PRELOAD, self::LOGO ), true )
            && 'safe' === $settings['mode'] && ! $settings['emergency_off'] && ! empty( $settings[ $feature ] );
    }

    /**
     * This candidate is deliberately LOCAL-only. An independently accepted adapter and
     * explicit production approval are required before this hostname boundary is changed.
     * No optimization on authenticated, cart/session, dynamic, or unknown requests.
     */
    public static function page_scope( $home_only = false ) {
        if ( ! function_exists( 'home_url' ) || 'https://local.beyourlover.com/' !== home_url( '/' )
            || ! function_exists( 'get_stylesheet' ) || 'shoptimizer-child-theme' !== get_stylesheet()
            || ! function_exists( 'is_user_logged_in' ) || is_user_logged_in()
            || is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST )
            || ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST )
            || ( defined( 'DOING_AJAX' ) && DOING_AJAX )
            || ( defined( 'DOING_CRON' ) && DOING_CRON )
            || ( defined( 'WC_API_REQUEST' ) && WC_API_REQUEST )
            || ( function_exists( 'wp_doing_ajax' ) && wp_doing_ajax() )
            || ( function_exists( 'wp_doing_cron' ) && wp_doing_cron() )
            || ( function_exists( 'is_customize_preview' ) && is_customize_preview() )
            || ( function_exists( 'is_preview' ) && is_preview() )
            || ( function_exists( 'is_feed' ) && is_feed() )
            || ( function_exists( 'is_embed' ) && is_embed() )
            || ( function_exists( 'is_404' ) && is_404() )
            || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' )
            || ! empty( $_GET ) || ! empty( $_POST )
            || ! isset( $_SERVER['REQUEST_URI'] ) || ! is_string( $_SERVER['REQUEST_URI'] )
            || strpos( $_SERVER['REQUEST_URI'], '?' ) !== false
            || ( isset( $_SERVER['HTTP_HOST'] ) && 'local.beyourlover.com' !== strtolower( (string) $_SERVER['HTTP_HOST'] ) )
            || preg_match( '~(?:^|/)(?:cart|checkout|my-account|order-pay|order-received|wc-api|wp-json|wp-admin|wp-login\.php)(?:/|$)~i', $_SERVER['REQUEST_URI'] )
            || ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() )
            || ! function_exists( 'is_cart' ) || ! function_exists( 'is_checkout' ) || ! function_exists( 'is_account_page' )
            || is_cart() || is_checkout() || is_account_page() ) {
            return false;
        }
        foreach ( array_keys( $_COOKIE ?? array() ) as $cookie ) {
            if ( preg_match( '/^(woocommerce_(items_in_cart|cart_hash)|wp_woocommerce_session_|wordpress_logged_in_|wordpress_sec_)/i', (string) $cookie ) ) {
                return false;
            }
        }
        if ( function_exists( 'WC' ) ) {
            $woo = WC();
            if ( is_object( $woo ) && isset( $woo->session ) && is_object( $woo->session )
                && method_exists( $woo->session, 'has_session' ) && $woo->session->has_session() ) {
                return false;
            }
            if ( is_object( $woo ) && isset( $woo->cart ) && is_object( $woo->cart )
                && method_exists( $woo->cart, 'is_empty' ) && ! $woo->cart->is_empty() ) {
                return false;
            }
        }
        if ( function_exists( 'is_front_page' ) && is_front_page() ) {
            return '/' === $_SERVER['REQUEST_URI'];
        }
        if ( $home_only ) { return false; }
        return ( function_exists( 'is_product' ) && is_product() )
            || ( function_exists( 'is_product_category' ) && is_product_category() )
            || ( function_exists( 'is_shop' ) && is_shop() );
    }

    private static function verified_cdn_path( $url ) {
        if ( ! is_string( $url ) || '' === $url || preg_match( '/[\x00-\x20<>"\x27]/', $url ) ) { return false; }
        $parts = parse_url( $url );
        if ( ! is_array( $parts ) || ( $parts['scheme'] ?? '' ) !== 'https'
            || ( $parts['host'] ?? '' ) !== 'img.beyourlover.com'
            || isset( $parts['query'] ) || isset( $parts['fragment'] ) || isset( $parts['user'] ) || isset( $parts['pass'] ) || isset( $parts['port'] ) ) {
            return false;
        }
        return ! empty( $parts['path'] ) ? $parts['path'] : false;
    }

    /**
     * Called only by named image slots in the existing home template.
     * Native loading preserves actual URL, dimensions and no-JS fallback.
     */
    public static function offscreen( $attributes, $slot, $src ) {
        if ( ! self::feature_on( self::OFFSCREEN ) || ! self::page_scope( true )
            || ! is_array( $attributes ) || ( $attributes['loading'] ?? null ) !== 'eager'
            || ( $attributes['fetchpriority'] ?? null ) !== 'high' ) {
            return $attributes;
        }
        $path = self::verified_cdn_path( $src );
        $allowed = array(
            'minaka' => '/2026/06/16065328/minaka-main-pictures.png',
            'creator' => '/2026/09/14054606/creator-signed-edtions-scaled.png',
            // Verified in WWW public output; LOCAL adapter has no such slot.
            'rugos' => '/2026/11/28093759/rugos.jpg',
        );
        if ( ! isset( $allowed[ $slot ] ) || $allowed[ $slot ] !== $path ) {
            return $attributes;
        }
        $attributes['loading'] = 'lazy';
        $attributes['fetchpriority'] = 'low';
        return $attributes;
    }

    /**
     * Add preloads only via the explicit same-source template handoff.
     * The verified LOCAL shape is a single picture; WWW carousel and Rocket are not accepted here.
     */
    public static function register_hero( $hero ) {
        if ( ! self::feature_on( self::PRELOAD ) || ! self::page_scope( true ) || ! is_array( $hero )
            || array_keys( $hero ) !== array( 'mobile', 'desktop', 'mobile_media', 'desktop_media' )
            || '(max-width: 768px)' !== $hero['mobile_media'] || '(min-width: 769px)' !== $hero['desktop_media']
            || ! self::verified_cdn_path( $hero['mobile'] ) || ! self::verified_cdn_path( $hero['desktop'] )
            || $hero['mobile'] === $hero['desktop']
            || defined( 'WP_ROCKET_VERSION' ) || self::other_preload_owner() ) {
            return;
        }
        if ( null !== self::$hero ) {
            // Multiple handoffs imply an unexpected template shape. Fail closed.
            self::$hero = false;
            return;
        }
        self::$hero = $hero;
        add_filter( 'wp_preload_resources', array( __CLASS__, 'hero_preloads' ), PHP_INT_MAX, 1 );
    }

    private static function other_preload_owner() {
        $plugins = (array) get_option( 'active_plugins', array() );
        $network = function_exists( 'get_site_option' ) ? (array) get_site_option( 'active_sitewide_plugins', array() ) : array();
        foreach ( array_merge( $plugins, array_keys( $network ) ) as $path ) {
            if ( preg_match( '/^(wp-rocket|litespeed-cache|perfmatters|autoptimize|flying-press|nitropack)\//', (string) $path ) ) { return true; }
        }
        return false;
    }

    public static function hero_preloads( $preloads ) {
        if ( ! is_array( self::$hero ) || ! is_array( $preloads ) || ! self::feature_on( self::PRELOAD )
            || ! self::page_scope( true ) ) {
            return $preloads;
        }
        // Never replace another owner's preloads or add a second image preload strategy.
        foreach ( $preloads as $item ) {
            if ( ! is_array( $item ) || ( $item['as'] ?? null ) === 'image' ) { return $preloads; }
        }
        foreach ( array( 'mobile', 'desktop' ) as $slot ) {
            $preloads[] = array( 'href' => self::$hero[ $slot ], 'as' => 'image', 'media' => self::$hero[ $slot . '_media' ], 'fetchpriority' => 'high' );
        }
        return $preloads;
    }

    /**
     * Narrow WordPress custom-logo output only. Retain the original src, width, height,
     * link, alt, classes and other attributes. Do not affect product or review media.
     */
    public static function responsive_logo( $html ) {
        if ( ! self::feature_on( self::LOGO ) || ! self::page_scope() || ! is_string( $html )
            || ! class_exists( 'WP_HTML_Tag_Processor' ) || ! function_exists( 'wp_get_attachment_image_src' ) ) {
            return $html;
        }
        $logo_id = (int) get_theme_mod( 'custom_logo' );
        if ( $logo_id <= 0 ) { return $html; }
        $full = wp_get_attachment_image_src( $logo_id, 'full' );
        $small = wp_get_attachment_image_src( $logo_id, 'medium' );
        $mid = wp_get_attachment_image_src( $logo_id, array( 441, 75 ) );
        if ( ! is_array( $full ) || ! is_array( $small ) || ! is_array( $mid ) ) { return $html; }
        // Confirm the real asset family and dimensions; changed logos must be re-verified.
        if ( self::verified_cdn_path( $full[0] ?? null ) !== '/2025/01/08090426/logo-slogan-red-1-scaled.webp'
            || self::verified_cdn_path( $small[0] ?? null ) !== '/2025/01/08090426/logo-slogan-red-1-300x51.webp'
            || self::verified_cdn_path( $mid[0] ?? null ) !== '/2025/01/08090426/logo-slogan-red-1-441x75.webp'
            || array_slice( $full, 1, 2 ) !== array( 2560, 433 ) || array_slice( $small, 1, 2 ) !== array( 300, 51 )
            || array_slice( $mid, 1, 2 ) !== array( 441, 75 ) ) { return $html; }
        $processor = new WP_HTML_Tag_Processor( $html );
        if ( ! $processor->next_tag( array( 'tag_name' => 'IMG', 'class_name' => 'custom-logo' ) )
            || $processor->get_attribute( 'src' ) !== $full[0] || $processor->get_attribute( 'srcset' )
            || $processor->get_attribute( 'sizes' ) || $processor->get_attribute( 'width' ) !== '2560'
            || $processor->get_attribute( 'height' ) !== '433' ) { return $html; }
        $processor->set_attribute( 'srcset', $small[0] . ' 300w, ' . $mid[0] . ' 441w, ' . $full[0] . ' 2560w' );
        $processor->set_attribute( 'sizes', '(max-width: 768px) 130px, 220px' );
        $processor->remove_attribute( 'fetchpriority' );
        return $processor->get_updated_html();
    }

    public static function boot() {
        if ( self::feature_on( self::OFFSCREEN ) ) {
            add_filter( 'andy_speed_byl_home_image_attributes', array( __CLASS__, 'offscreen' ), 10, 3 );
        }
        if ( self::feature_on( self::PRELOAD ) ) {
            add_action( 'andy_speed_byl_home_hero', array( __CLASS__, 'register_hero' ), 10, 1 );
        }
        if ( self::feature_on( self::LOGO ) ) {
            add_filter( 'get_custom_logo', array( __CLASS__, 'responsive_logo' ), 20, 1 );
        }
    }
}

<?php
/**
 *
 * @package WC_VIP_Discount
 */

declare( strict_types=1 );

namespace WC_VIP_Discount;

defined( 'ABSPATH' ) || exit;

/**
 * Class Plugin
 */
final class Plugin {

    /** @var Plugin|null Singleton instance */
    private static ?Plugin $instance = null;

    /** @var Cart\Discount */
    private Cart\Discount $cart_discount;

    /** @var Admin\Settings_Page */
    private Admin\Settings_Page $settings_page;

    /**
     * Private constructor – use ::instance().
     */
    private function __construct() {}

    /**
     * Return (and boot on first call) the singleton.
     *
     * @return Plugin
     */
    public static function instance(): Plugin {
        if ( null === self::$instance ) {
            self::$instance = new self();
            self::$instance->init();
        }

        return self::$instance;
    }

    /**
     * Run all set-up tasks.
     */
    private function init(): void {
        // Guard: WooCommerce must be active
        if ( ! class_exists( 'WooCommerce' ) ) {
            add_action( 'admin_notices', [ $this, 'notice_missing_woocommerce' ] );
            return;
        }

        $this->declare_hpos_compat();
        $this->load_textdomain();
        $this->register_hooks();
    }

    /**
     * Declare compatibility with WooCommerce HPOS.
     */
    private function declare_hpos_compat(): void {
        add_action( 'before_woocommerce_init', static function (): void {
            if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
                \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
                    'custom_order_tables',
                    WC_VIP_DISCOUNT_FILE,
                    true
                );
            }
        } );
    }

    /**
     * Load plugin translations.
     */
    private function load_textdomain(): void {
        load_plugin_textdomain(
            'wc-vip-discount',
            false,
            dirname( WC_VIP_DISCOUNT_BASENAME ) . '/languages'
        );
    }

    /**
     * Instantiate subsystems and register their hooks.
     */
    private function register_hooks(): void {
        $settings = new Admin\Settings();

        $this->cart_discount = new Cart\Discount( $settings );
        $this->cart_discount->register();

        if ( is_admin() ) {
            $this->settings_page = new Admin\Settings_Page( $settings );
            $this->settings_page->register();
        }
    }

    /**
     * Admin notice when WooCommerce is missing.
     */
    public function notice_missing_woocommerce(): void {
        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html__(
                'WooCommerce VIP Discount requires WooCommerce to be installed and active.',
                'wc-vip-discount'
            )
        );
    }
}

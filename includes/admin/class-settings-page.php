<?php
/**
 * Admin settings page under WooCommerce > VIP Settings.
 *
 * @package WC_VIP_Discount
 */

declare( strict_types=1 );

namespace WC_VIP_Discount\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class Settings_Page
 *
 * Registers the WooCommerce submenu page and all its settings fields.
 */
class Settings_Page {

    /** Settings group used by settings_fields() */
    private const OPTION_GROUP = 'wc_vip_discount_group';

    /** Page/menu slug */
    public const MENU_SLUG = 'wc-vip-discount-settings';

    /** @var Settings */
    private Settings $settings;

    /**
     * @param Settings $settings
     */
    public function __construct( Settings $settings ) {
        $this->settings = $settings;
    }

    /**
     * Wire up WordPress hooks.
     */
    public function register(): void {
        add_action( 'admin_menu',   [ $this, 'add_submenu_page' ] );
        add_action( 'admin_init',   [ $this, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_assets' ] );
        add_filter( 'plugin_action_links_' . WC_VIP_DISCOUNT_BASENAME, [ $this, 'add_settings_link' ] );
    }

    // 
    // Menu
    // 

    public function add_submenu_page(): void {
        add_submenu_page(
            'woocommerce',
            __( 'VIP Discount Settings', 'wc-vip-discount' ),
            __( 'VIP Settings', 'wc-vip-discount' ),
            'manage_woocommerce',
            self::MENU_SLUG,
            [ $this, 'render_page' ]
        );
    }

    // 
    // Assets
    // 

    public function enqueue_assets( string $hook ): void {
        // Only load on our own page
        if ( strpos( $hook, self::MENU_SLUG ) === false ) {
            return;
        }

        wp_enqueue_style(
            'wc-vip-discount-admin',
            WC_VIP_DISCOUNT_URL . 'assets/css/admin.css',
            [],
            WC_VIP_DISCOUNT_VERSION
        );
    }

    // 
    // Settings API
    // 

    public function register_settings(): void {
        // --- Register options ---
        register_setting( self::OPTION_GROUP, Settings::KEY_THRESHOLD, [
            'type'              => 'number',
            'sanitize_callback' => [ Settings::class, 'sanitize_positive_float' ],
            'default'           => Settings::DEFAULT_THRESHOLD,
        ] );

        register_setting( self::OPTION_GROUP, Settings::KEY_DISCOUNT_PCT, [
            'type'              => 'number',
            'sanitize_callback' => [ Settings::class, 'sanitize_percentage' ],
            'default'           => Settings::DEFAULT_DISCOUNT_PCT,
        ] );

        register_setting( self::OPTION_GROUP, Settings::KEY_LABEL, [
            'type'              => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default'           => Settings::DEFAULT_LABEL,
        ] );

        register_setting( self::OPTION_GROUP, Settings::KEY_TAXABLE, [
            'type'              => 'boolean',
            'sanitize_callback' => static function( $value ) {
                return rest_sanitize_boolean( $value ) ? 1 : 0;
            },
            'default'           => Settings::DEFAULT_TAXABLE,
        ] );

        // --- Section ---
        add_settings_section(
            'wc_vip_main',
            __( 'VIP Discount Rules', 'wc-vip-discount' ),
            [ $this, 'render_section_intro' ],
            self::MENU_SLUG
        );

        // --- Fields ---
        add_settings_field(
            Settings::KEY_THRESHOLD,
            __( 'Spend Threshold', 'wc-vip-discount' ),
            [ $this, 'field_threshold' ],
            self::MENU_SLUG,
            'wc_vip_main',
            [ 'label_for' => Settings::KEY_THRESHOLD ]
        );

        add_settings_field(
            Settings::KEY_DISCOUNT_PCT,
            __( 'Discount Percentage', 'wc-vip-discount' ),
            [ $this, 'field_discount_pct' ],
            self::MENU_SLUG,
            'wc_vip_main',
            [ 'label_for' => Settings::KEY_DISCOUNT_PCT ]
        );

        add_settings_field(
            Settings::KEY_LABEL,
            __( 'Cart Line-Item Label', 'wc-vip-discount' ),
            [ $this, 'field_label' ],
            self::MENU_SLUG,
            'wc_vip_main',
            [ 'label_for' => Settings::KEY_LABEL ]
        );
    }

    // 
    // Page & section render
    // 

    public function render_page(): void {
        if ( ! current_user_can( 'manage_woocommerce' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'wc-vip-discount' ) );
        }
        ?>
        <div class="wrap wc-vip-discount-wrap">

            <div class="wc-vip-discount-header">
                <h1 class="wc-vip-discount-header__title">
                    <?php esc_html_e( 'VIP Discount Settings', 'wc-vip-discount' ); ?>
                </h1>
                <span class="wc-vip-discount-header__version">
                    <?php echo 'v' . esc_html( WC_VIP_DISCOUNT_VERSION ); ?>
                </span>
            </div>

            <?php settings_errors(); ?>

            <div class="wc-vip-discount-body">

                <div class="wc-vip-discount-card">
                    <form method="post" action="options.php">
                        <?php
                        settings_fields( self::OPTION_GROUP );
                        do_settings_sections( self::MENU_SLUG );
                        submit_button( __( 'Save Settings', 'wc-vip-discount' ) );
                        ?>
                    </form>
                </div>

            </div>
        </div>
        <?php
    }

    public function render_section_intro(): void {
        echo '<p class="wc-vip-discount-section-intro">'
            . esc_html__(
                'Customers whose cumulative order spend exceeds the threshold below will automatically receive a discount in their cart. Only applies to logged-in users.',
                'wc-vip-discount'
            )
            . '</p>';
    }

    // 
    // Field renderers
    // 

    public function field_threshold(): void {
        $value = $this->settings->get_threshold();
        ?>
        <div class="wc-vip-discount-field-wrap">
            <span class="wc-vip-discount-input-prefix"><?php echo esc_html( get_woocommerce_currency_symbol() ); ?></span>
            <input
                type="number"
                id="<?php echo esc_attr( Settings::KEY_THRESHOLD ); ?>"
                name="<?php echo esc_attr( Settings::KEY_THRESHOLD ); ?>"
                value="<?php echo esc_attr( $value ); ?>"
                min="0"
                step="0.01"
                class="wc-vip-discount-input"
            />
            <p class="description">
                <?php esc_html_e( 'Minimum lifetime spend for a customer to qualify for the VIP discount.', 'wc-vip-discount' ); ?>
            </p>
        </div>
        <?php
    }

    public function field_discount_pct(): void {
        $value = $this->settings->get_discount_pct();
        ?>
        <div class="wc-vip-discount-field-wrap">
            <input
                type="number"
                id="<?php echo esc_attr( Settings::KEY_DISCOUNT_PCT ); ?>"
                name="<?php echo esc_attr( Settings::KEY_DISCOUNT_PCT ); ?>"
                value="<?php echo esc_attr( $value ); ?>"
                min="0"
                max="100"
                step="0.01"
                class="wc-vip-discount-input"
            />
            <span class="wc-vip-discount-input-suffix">%</span>
            <p class="description">
                <?php esc_html_e( 'Percentage of the cart subtotal to deduct for VIP customers.', 'wc-vip-discount' ); ?>
            </p>
        </div>
        <?php
    }

    public function field_label(): void {
        $value = $this->settings->get_label();
        ?>
        <div class="wc-vip-discount-field-wrap">
            <input
                type="text"
                id="<?php echo esc_attr( Settings::KEY_LABEL ); ?>"
                name="<?php echo esc_attr( Settings::KEY_LABEL ); ?>"
                value="<?php echo esc_attr( $value ); ?>"
                class="wc-vip-discount-input wc-vip-discount-input--text"
            />
            <p class="description">
                <?php esc_html_e( 'Text shown on the discount line item in the cart, checkout, and order emails.', 'wc-vip-discount' ); ?>
            </p>
        </div>
        <?php
    }

    // 
    // Plugin action links
    // 

    public function add_settings_link( array $links ): array {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            esc_url( admin_url( 'admin.php?page=' . self::MENU_SLUG ) ),
            esc_html__( 'Settings', 'wc-vip-discount' )
        );

        array_unshift( $links, $settings_link );
        return $links;
    }
}

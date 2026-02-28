<?php
/**
 * Cart discount logic.
 *
 * @package WC_VIP_Discount
 */

declare( strict_types=1 );

namespace WC_VIP_Discount\Cart;

use WC_VIP_Discount\Admin\Settings;

defined( 'ABSPATH' ) || exit;

/**
 * Class Discount
 */
class Discount {

    /** @var Settings */
    private Settings $settings;

    /**
     * @param Settings $settings
     */
    public function __construct( Settings $settings ) {
        $this->settings = $settings;
    }

    /**
     * Register WooCommerce hooks.
     */
    public function register(): void {
        add_action( 'woocommerce_cart_calculate_fees', [ $this, 'apply_vip_discount' ] );
    }

    /**
     * @param \WC_Cart $cart Current cart instance.
     */
    public function apply_vip_discount( $cart = null ): void {
        // Get cart object - handle parameter not being passed in some WC versions
        if ( null === $cart || ! is_a( $cart, 'WC_Cart' ) ) {
            $cart = WC()->cart;
            if ( null === $cart || ! is_a( $cart, 'WC_Cart' ) ) {
                return;
            }
        }

        // Edge-case
        if ( ! is_user_logged_in() ) {
            return;
        }

        if ( is_admin() ) {
            return;
        }

        $user_id     = get_current_user_id();
        $threshold   = $this->settings->get_threshold();
        $total_spent = (float) wc_get_customer_total_spent( $user_id );

        if ( $total_spent <= $threshold ) {
            return;
        }

        $discount_pct    = $this->settings->get_discount_pct();
        $label           = $this->settings->get_label();
        $is_taxable      = $this->settings->is_taxable();
        $cart_subtotal   = (float) $cart->get_subtotal();
        $discount_amount = -1 * ( $cart_subtotal * ( $discount_pct / 100 ) );

        if ( 0.0 === $discount_amount ) {
            return;
        }

        $cart->add_fee(
            esc_html( $label ),
            $discount_amount,
            $is_taxable,
            '' 
        );
    }


    /**
     * Check whether a given user qualifies for the VIP discount.
     *
     * @param int $user_id WP user ID.
     * @return bool
     */
    public function user_qualifies( int $user_id ): bool {
        if ( ! $user_id ) {
            return false;
        }

        $total_spent = (float) wc_get_customer_total_spent( $user_id );
        return $total_spent > $this->settings->get_threshold();
    }
}

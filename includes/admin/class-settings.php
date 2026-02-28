<?php
/**
 *
 * @package WC_VIP_Discount
 */

declare( strict_types=1 );

namespace WC_VIP_Discount\Admin;

defined( 'ABSPATH' ) || exit;

/**
 * Class Settings
 */
class Settings {

    // Option keys
    public const KEY_THRESHOLD    = 'wc_vip_discount_threshold';
    public const KEY_DISCOUNT_PCT = 'wc_vip_discount_percentage';
    public const KEY_LABEL        = 'wc_vip_discount_label';
    public const KEY_TAXABLE      = 'wc_vip_discount_taxable';

    // Defaults
    public const DEFAULT_THRESHOLD    = 5000.0;
    public const DEFAULT_DISCOUNT_PCT = 10.0;
    public const DEFAULT_LABEL        = 'VIP Discount';
    public const DEFAULT_TAXABLE      = true;

    // 
    // Getters
    // 

    public function get_threshold(): float {
        return (float) get_option( self::KEY_THRESHOLD, self::DEFAULT_THRESHOLD );
    }

    public function get_discount_pct(): float {
        return (float) get_option( self::KEY_DISCOUNT_PCT, self::DEFAULT_DISCOUNT_PCT );
    }

    public function get_label(): string {
        return (string) get_option( self::KEY_LABEL, self::DEFAULT_LABEL );
    }

    public function is_taxable(): bool {
        return (bool) get_option( self::KEY_TAXABLE, self::DEFAULT_TAXABLE );
    }

    // 
    // Sanitisation helpers (reused by Settings_Page)
    // 

    public static function sanitize_positive_float( $value ): float {
        return max( 0.0, (float) $value );
    }

    public static function sanitize_percentage( $value ): float {
        return min( 100.0, max( 0.0, (float) $value ) );
    }
}

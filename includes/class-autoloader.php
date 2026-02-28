<?php
/**
 * PSR-4 inspired autoloader for the WC_VIP_Discount namespace.
 *
 * @package WC_VIP_Discount
 */

declare( strict_types=1 );

namespace WC_VIP_Discount;

defined( 'ABSPATH' ) || exit;

/**
 * Class Autoloader
 *
 * Maps the WC_VIP_Discount\ namespace to the /includes directory.
 */
final class Autoloader {

    /**
     * Register the autoloader with SPL.
     */
    public static function register(): void {
        spl_autoload_register( [ static::class, 'load' ] );
    }

    /**
     * Attempt to load a class file for the given fully-qualified class name.
     *
     * @param string $class Fully-qualified class name.
     */
    public static function load( string $class ): void {
        // Only handle our own namespace
        $prefix = 'WC_VIP_Discount\\';
        $len    = strlen( $prefix );

        if ( strncmp( $prefix, $class, $len ) !== 0 ) {
            return;
        }

        $relative = substr( $class, $len );

        // Convert namespace separators to directory separators,
        $parts     = explode( '\\', $relative );
        $class_name = array_pop( $parts );

        // Build file name: Class_Name → class-class-name.php
        $file_name = 'class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';

        // Build sub-directory path
        $sub_path = ! empty( $parts )
            ? implode( DIRECTORY_SEPARATOR, array_map( 'strtolower', $parts ) ) . DIRECTORY_SEPARATOR
            : '';

        $file = WC_VIP_DISCOUNT_PATH . 'includes/' . $sub_path . $file_name;

        if ( file_exists( $file ) ) {
            require_once $file;
        }
    }
}

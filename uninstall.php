<?php
/**
 * Runs on plugin uninstall – removes all stored options from the database.
 *
 * @package WC_VIP_Discount
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'wc_vip_discount_threshold' );
delete_option( 'wc_vip_discount_percentage' );
delete_option( 'wc_vip_discount_label' );
delete_option( 'wc_vip_discount_taxable' );

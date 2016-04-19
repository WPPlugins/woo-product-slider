<?php
/*
Plugin Name: WooCommerce Product Slider
Description: This plugin will enable WooCommerce Product Slider in your WordPress site.
Plugin URI: http://shapedplugin.com/plugin/woo-product-slider-pro
Author: ShapedPlugin
Author URI: http://shapedplugin.com
Version: 1.1
*/


/* Define */
define( 'SP_WPS_URL', WP_PLUGIN_URL . '/' . plugin_basename( dirname( __FILE__ ) ) . '/' );
define( 'SP_WPS_PATH', plugin_dir_path( __FILE__ ) );


/* Including files */
require_once("inc/scripts.php");
require_once("inc/shortcodes.php");

/* Plugin Action Links */
function woo_product_slider_action_links( $links ) {
	$links[] = '<a href="http://goo.gl/Q2Uznp" style="color: red; font-weight: bold;">Go Pro!</a>';
	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename(__FILE__), 'woo_product_slider_action_links' );
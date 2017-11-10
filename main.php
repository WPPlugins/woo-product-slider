<?php
/*
Plugin Name: WooCommerce Product Slider
Description: WooCommerce Product Slider allows you to display responsive product sliders on your website.
Plugin URI: http://shapedplugin.com/plugin/woocommerce-product-slider-pro
Author: ShapedPlugin
Author URI: http://shapedplugin.com
Version: 1.4
*/


/* Define */
define( 'SP_WPS_URL', plugins_url('/') . plugin_basename( dirname( __FILE__ ) ) . '/' );
define( 'SP_WPS_PATH', plugin_dir_path( __FILE__ ) );


/* Including files */
require_once( "inc/scripts.php" );
require_once( "inc/shortcodes.php" );
require_once( "inc/widget.php" );

/* Plugin Action Links */
function woo_product_slider_action_links( $links ) {
	$links[] = '<a href="https://shapedplugin.com/plugin/woocommerce-product-slider-pro/" style="color: red; font-weight: bold;">Go Pro!</a>';

	return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'woo_product_slider_action_links' );


// Redirect after active
function shaped_plugin_wpsf_active_redirect( $plugin ) {
	if ( $plugin == plugin_basename( __FILE__ ) ) {
		exit( wp_redirect( admin_url( 'options-general.php' ) ) );
	}
}
add_action( 'activated_plugin', 'shaped_plugin_wpsf_active_redirect' );


// admin menu
function add_shaped_plugin_wpsf_options_framwrork() {
	add_options_page( esc_html__('WooCommerce Product Slider Pro', 'woo-product-slider'), 'WPS Pro', 'manage_options', 'wpsf-settings', 'wpsf_options_framwrork' );
}
add_action( 'admin_menu', 'add_shaped_plugin_wpsf_options_framwrork' );


if ( is_admin() ) : // Load only if we are viewing an admin page

	function shaped_plugin_wpsf_register_settings() {
		// Register settings and call sanitation functions
		register_setting( 'wpsf_p_options', 'wpsf_options', 'wpsf_validate_options' );
	}
	add_action( 'admin_init', 'shaped_plugin_wpsf_register_settings' );


// Function to generate options page
	function wpsf_options_framwrork() {

		if ( ! isset( $_REQUEST['updated'] ) ) {
			$_REQUEST['updated'] = false;
		} // This checks whether the form has just been submitted. ?>


		<div class="wrap about-wrap">
			<style type="text/css">
				.wpsf-badge {
					position: absolute;
					top: 0;
					right: 0;
					background: url(<?php echo SP_WPS_URL ?>assets/images/icon.png) no-repeat #7C438A;
					-webkit-background-size: 120px 120px;
					background-size: 120px 120px;
					color: #fff;
					font-size: 14px;
					text-indent: -99999px;
					text-align: center;
					font-weight: 600;
					padding-top: 120px;
					height: 0px;
					display: inline-block;
					width: 120px;
					text-rendering: optimizeLegibility;
					-webkit-box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
					box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
				}
			</style>
			<h1>Welcome to WooCommerce Product Slider</h1>

			<div class="about-text">Thank you for installing WooCommerce Product Slider!</div>
            <p>Simply insert the following shortcode into the post/page to display the slider:</p>
            <pre><code>[woo-product-slider id="01" title="Latest Product"]</code></pre>

			<div class="wpsf-badge"></div>

			<hr>

			<h3>Want some cool features of this plugin?</h3>

			<p>We've added many extra features in our <a href="https://shapedplugin.com/plugin/woocommerce-product-slider-pro/">premium version</a> of this
				plugin. Let see some amazing features. <a href="https://shapedplugin.com/plugin/woocommerce-product-slider-pro/">Buy Premium Version Now.</a></p>

			<div class="feature-section two-col">
				<div class="col">
					<img src="<?php echo SP_WPS_URL ?>assets/images/01.png" alt="">

					<h3>Advanced Shortcode Generator Settings</h3>

					<p>With the Advanced Shortcode Generator, you can create amazing product slider easily with lots of option fields. This wonderful Shortcode Generator helps you to handle the shortcode attributes with many dynamic fields.</p>
				</div>
				<div class="col">
					<img src="<?php echo SP_WPS_URL ?>assets/images/02.png" alt="">

					<h3>Visual Composer add-ons supported</h3>

					<p>If you are user of Visual Composer page builder, this Addon will extend your visual composer
						usability. With this powerful Addon you can create a slider by drag and drop and handle all the
						options of the slider smoothly.</p>
				</div>
			</div>

			<hr>

			<div class="feature-section two-col">
				<h2>Pro Version Advanced Features & Benefits</h2>
				<div class="col">
					<ul>
						<li><span class="dashicons dashicons-yes"></span> Advanced Shortcode Generator.</li>
						<li><span class="dashicons dashicons-yes"></span> 30+ Pre-defined modern theme styles.</li>
						<li><span class="dashicons dashicons-yes"></span> Filter by different product types
                            (Featured, Categories, Tags, On sale, Latest or Recent, Best selling or Popular, Top
                            rated, Most viewed, Recently viewed, Free products, By product ID or SKU, Attribute,
                            Exclude categories & tags, Specific products etc.)</li>
						<li><span class="dashicons dashicons-yes"></span> Product slider from selected products.</li>
						<li><span class="dashicons dashicons-yes"></span> Special product category slider or carousel.</li>
						<li><span class="dashicons dashicons-yes"></span> Hide Out of Stock Products.</li>
						<li><span class="dashicons dashicons-yes"></span> Hide free Products.</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide product image.</li>
						<li><span class="dashicons dashicons-yes"></span> Set a default or custom placeholder image.</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide product image border.</li>
						<li><span class="dashicons dashicons-yes"></span> Change product image border, size(width) & hover color.</li>
						<li><span class="dashicons dashicons-yes"></span> Whole product border, size (width) & hover color.</li>
						<li><span class="dashicons dashicons-yes"></span> Modern highlighted box-shadow and material style for the product.</li>
						<li><span class="dashicons dashicons-yes"></span> Product image hover effects (Mouse overlay).</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide product category.</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide product title.</li>
						<li><span class="dashicons dashicons-yes"></span> Product title & hover color change option.</li>
						<li><span class="dashicons dashicons-yes"></span> Product title upper-case and normal or lower-case option.</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide price for products in the slider.</li>
						<li><span class="dashicons dashicons-yes"></span> Change product title and price font size.</li>
						<li><span class="dashicons dashicons-yes"></span> Product regular price & discount price color change.</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide “Add to Cart” button for products in the slider.</li>
						<li><span class="dashicons dashicons-yes"></span> Change “Add to Cart” button border, background & hover color.</li>
						<li><span class="dashicons dashicons-yes"></span> Change “Add to Cart” button border size.</li>
						<li><span class="dashicons dashicons-yes"></span> Show/hide product rating or review in the slider.</li>
						<li><span class="dashicons dashicons-yes"></span> Change rating star color with the picker.</li>
						<li><span class="dashicons dashicons-yes"></span> Sale ribbon text change option.</li>
						<li><span class="dashicons dashicons-yes"></span> Show the product excerpt & read more button.</li>
                        <li><span class="dashicons dashicons-yes"></span> Change “Read More” button text and color.</li>
                        <li><span class="dashicons dashicons-yes"></span> Unique settings for each slider.</li>
                        <li><span class="dashicons dashicons-yes"></span> Control number of columns you want to show in the slider.</li>
					</ul>
				</div>

				<div class="col">
					<ul>
                        <li><span class="dashicons dashicons-yes"></span> Set custom margin between the products.</li>
                        <li><span class="dashicons dashicons-yes"></span> Ticker Mode Slider.</li>
                        <li><span class="dashicons dashicons-yes"></span> AutoPlay on/off.</li>
                        <li><span class="dashicons dashicons-yes"></span> Slide speed control.</li>
                        <li><span class="dashicons dashicons-yes"></span> Stop on hover option.</li>
                        <li><span class="dashicons dashicons-yes"></span> Product order by (ID, date, random, title, modified).</li>
                        <li><span class="dashicons dashicons-yes"></span> Product order (Descending, Ascending).</li>
                        <li><span class="dashicons dashicons-yes"></span> Mouse drag enable/disable.</li>
                        <li><span class="dashicons dashicons-yes"></span> Endless loop for products in the slider.</li>
                        <li><span class="dashicons dashicons-yes"></span> 8+ different navigation position.</li>
                        <li><span class="dashicons dashicons-yes"></span> 7 different style navigation arrows.</li>
                        <li><span class="dashicons dashicons-yes"></span> Set number of products slide to scroll.</li>
                        <li><span class="dashicons dashicons-yes"></span> Product pagination with dots and number.</li>
                        <li><span class="dashicons dashicons-yes"></span> Control pagination dots speed.</li>
                        <li><span class="dashicons dashicons-yes"></span> Pagination text, background, and active color change option.</li>
                        <li><span class="dashicons dashicons-yes"></span> Set the number of column in mobile, tablet & desktop.</li>
                        <li><span class="dashicons dashicons-yes"></span> Product image hard crop on the fly.</li>
                        <li><span class="dashicons dashicons-yes"></span> Adaptive Height on/off.</li>
                        <li><span class="dashicons dashicons-yes"></span> Set the product image dimension: (width or height) from settings.</li>
                        <li><span class="dashicons dashicons-yes"></span> Unlimited colors with the picker for most of the elements.</li>
                        <li><span class="dashicons dashicons-yes"></span> Product info or total content/text alignment (left, center, right).</li>
                        <li><span class="dashicons dashicons-yes"></span> Product QuickView, Wishlist, and Compare options.</li>
                        <li><span class="dashicons dashicons-yes"></span> Visual Composer add-ons supported.</li>
                        <li><span class="dashicons dashicons-yes"></span> YITH WooCommerce QuickView plugin supported.</li>
                        <li><span class="dashicons dashicons-yes"></span> YITH WooCommerce Wishlist plugin supported.</li>
                        <li><span class="dashicons dashicons-yes"></span> YITH WooCommerce Compare plugin supported.</li>
                        <li><span class="dashicons dashicons-yes"></span> Widget Ready.</li>
                        <li><span class="dashicons dashicons-yes"></span> RTL (Right to Left) Ready.</li>
                        <li><span class="dashicons dashicons-yes"></span> Simple and easy to use powerful back-end interface.</li>
                        <li><span class="dashicons dashicons-yes"></span> No more pain writing any shortcode.</li>
                        <li><span class="dashicons dashicons-yes"></span> SEO friendly and optimized for improving the website ranking.</li>
                        <li><span class="dashicons dashicons-yes"></span> All features of the free version.</li>
                        <li><span class="dashicons dashicons-yes"></span> And much more options.</li>
					</ul>
				</div>
			</div>

			<h2><a href="https://shapedplugin.com/plugin/woocommerce-product-slider-pro/" class="button button-primary button-hero">Buy Premium Version Now.</a>
			</h2>
			<br>
			<br>
			<br>
			<br>

		</div>

		<?php
	}

endif;  // EndIf is_admin()


register_activation_hook( __FILE__, 'shaped_plugin_wpsf_activate' );
add_action( 'admin_init', 'shaped_plugin_wpsf_redirect' );

function shaped_plugin_wpsf_activate() {
	add_option( 'shaped_plugin_wpsf_activation_redirect', true );
}

function shaped_plugin_wpsf_redirect() {
	if ( get_option( 'shaped_plugin_wpsf_activation_redirect', false ) ) {
		delete_option( 'shaped_plugin_wpsf_activation_redirect' );
		if ( ! isset( $_GET['activate-multi'] ) ) {
			wp_redirect( "options-general.php?page=wpsf-settings" );
		}
	}
}
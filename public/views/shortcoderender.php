<?php
/**
 * Dynamic Style.
 *
 * @package    Woo_Product_Slider
 * @subpackage Woo_Product_Slider/public/views
 * @author     ShapedPlugin <support@shapedplugin.com>
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly.

/**
 * Shortcode class.
 */
class SP_WPS_ShortCode {
	/**
	 * SP_WPS_ShortCode instance.
	 *
	 * @var SP_WPS_ShortCode single instance of the class
	 * @since 2.0
	 */
	protected static $_instance = null;

	/**
	 * Main SP Instance
	 *
	 * @since 2.0
	 * @static
	 * @return self Main instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}

		return self::$_instance;
	}

	/**
	 * SP_WPS_ShortCode constructor.
	 */
	public function __construct() {
		add_shortcode( 'woo_product_slider', array( $this, 'wps_shortcode' ) );
	}

	/**
	 * Shortcode
	 *
	 * @param $attributes
	 * @return string
	 */
	public function wps_shortcode( $attributes ) {

		shortcode_atts(
			array(
				'id' => '',
			), $attributes, 'woo_product_slider'
		);

		$post_id = $attributes['id'];

		$wps_number_of_total_products = intval( get_post_meta( $post_id, 'wps_number_of_total_products', true ) );
		$wps_number_of_column         = intval( get_post_meta( $post_id, 'wps_number_of_column', true ) );
		$wps_number_of_column_desktop = intval( get_post_meta( $post_id, 'wps_number_of_column_desktop', true ) );
		$wps_number_of_column_tablet  = intval( get_post_meta( $post_id, 'wps_number_of_column_tablet', true ) );
		$wps_number_of_column_mobile  = intval( get_post_meta( $post_id, 'wps_number_of_column_mobile', true ) );
		$wps_auto_play_speed          = intval( get_post_meta( $post_id, 'wps_auto_play_speed', true ) );
		$wps_scroll_speed             = intval( get_post_meta( $post_id, 'wps_scroll_speed', true ) );
		$wps_product_name_font_size   = intval( get_post_meta( $post_id, 'wps_product_name_font_size', true ) );
		$wps_slider_title_font_size   = intval( get_post_meta( $post_id, 'wps_slider_title_font_size', true ) );

		$wps_slider_title_color             = get_post_meta( $post_id, 'wps_slider_title_color', true );
		$wps_themes                         = get_post_meta( $post_id, 'wps_themes', true );
		$wps_nav_arrow_color                = get_post_meta( $post_id, 'wps_nav_arrow_color', true );
		$wps_nav_arrow_bg                   = get_post_meta( $post_id, 'wps_nav_arrow_bg', true );
		$wps_pagination_color               = get_post_meta( $post_id, 'wps_pagination_color', true );
		$wps_pagination_active_color        = get_post_meta( $post_id, 'wps_pagination_active_color', true );
		$wps_product_name_color             = get_post_meta( $post_id, 'wps_product_name_color', true );
		$wps_product_name_hover_color       = get_post_meta( $post_id, 'wps_product_name_hover_color', true );
		$wps_price_color                    = get_post_meta( $post_id, 'wps_price_color', true );
		$wps_discount_price_color           = get_post_meta( $post_id, 'wps_discount_price_color', true );
		$wps_add_to_cart_color              = get_post_meta( $post_id, 'wps_add_to_cart_color', true );
		$wps_add_to_cart_bg                 = get_post_meta( $post_id, 'wps_add_to_cart_bg', true );
		$wps_add_to_cart_border_color       = get_post_meta( $post_id, 'wps_add_to_cart_border_color', true );
		$wps_add_to_cart_hover_color        = get_post_meta( $post_id, 'wps_add_to_cart_hover_color', true );
		$wps_add_to_cart_hover_bg           = get_post_meta( $post_id, 'wps_add_to_cart_hover_bg', true );
		$wps_add_to_cart_border_hover_color = get_post_meta( $post_id, 'wps_add_to_cart_border_hover_color', true );

		$wps_slider_title    = $this->get_meta( $post_id, 'wps_slider_title', 'true' );
		$wps_add_to_cart     = $this->get_meta( $post_id, 'wps_add_to_cart', 'true' );
		$wps_product_rating  = $this->get_meta( $post_id, 'wps_product_rating', 'true' );
		$wps_product_price   = $this->get_meta( $post_id, 'wps_product_price', 'true' );
		$wps_product_name    = $this->get_meta( $post_id, 'wps_product_name', 'true' );
		$wps_auto_play       = $this->get_meta( $post_id, 'wps_auto_play', 'true' );
		$wps_pause_on_hover  = $this->get_meta( $post_id, 'wps_pause_on_hover', 'true' );
		$wps_show_navigation = $this->get_meta( $post_id, 'wps_show_navigation', 'true' );
		$wps_show_pagination = $this->get_meta( $post_id, 'wps_show_pagination', 'true' );
		$wps_touch_swipe     = $this->get_meta( $post_id, 'wps_touch_swipe', 'true' );
		$wps_mouse_draggable = $this->get_meta( $post_id, 'wps_mouse_draggable', 'true' );
		$wps_rtl             = $this->get_meta( $post_id, 'wps_rtl', 'true' );

		$args = array(
			'post_type'      => 'product',
			'orderby'        => get_post_meta( $post_id, 'wps_order_by', true ),
			'order'          => get_post_meta( $post_id, 'wps_order', true ),
			'posts_per_page' => $wps_number_of_total_products,
		);

		$que = new WP_Query( $args );

		/**
		 * Enqueue style and scripts.
		 */
		wp_enqueue_style( 'sp-wps-slick' );
		wp_enqueue_style( 'sp-wps-font-awesome' );
		wp_enqueue_style( 'sp-wps-style' );
		wp_enqueue_script( 'sp-wps-slick-min-js' );
		wp_enqueue_script( 'sp-wps-slick-config-js' );

		/**
		 * Dynamic style.
		 */
		require SP_WPS_PATH . 'public/views/dynamic-style.php';

		$slider_data = 'data-slick=\'{"dots": ' . $wps_show_pagination . ', "pauseOnHover": ' . $wps_pause_on_hover . ', "slidesToShow": ' . $wps_number_of_column . ', "speed": ' . $wps_scroll_speed . ', "arrows": ' . $wps_show_navigation . ', "autoplay": ' . $wps_auto_play . ', "autoplaySpeed": ' . $wps_auto_play_speed . ', "swipe": ' . $wps_touch_swipe . ', "draggable": ' . $wps_mouse_draggable . ', "rtl": ' . $wps_rtl . ',  "responsive": [ {"breakpoint": 1100, "settings": { "slidesToShow": ' . $wps_number_of_column_desktop . ' } }, {"breakpoint": 990, "settings": { "slidesToShow": ' . $wps_number_of_column_tablet . ' } }, {"breakpoint": 650, "settings": { "slidesToShow": ' . $wps_number_of_column_mobile . ' } } ] }\'';
		?>

		<div id="wps-slider-section" class="wps-slider-section wps-slider-section-<?php echo esc_attr( $post_id ); ?>">
			<?php if ( 'true' == $wps_slider_title ) { ?>
				<h2 class="sp-woo-product-slider-section-title"><?php echo esc_html( get_the_title( $post_id ) ); ?></h2>
			<?php }; ?>
			<div id="sp-woo-product-slider-<?php echo esc_attr( $post_id ); ?>" class="wps-product-section sp-wps-<?php echo esc_html( $wps_themes ); ?>" <?php echo $slider_data; ?>>
				<?php
				if ( $que->have_posts() ) {
					while ( $que->have_posts() ) :
						$que->the_post();
						global $product;
						?>
						<div class="wpsf-product">
							<div class="sp-wps-product-image-area">
								<a href="<?php echo esc_url( get_the_permalink() ); ?>">
									<?php
									if ( has_post_thumbnail( $que->post->ID ) ) {
										$product_thumb          = 'shop_catalog_image_size';
										$wps_product_image_size = apply_filters( 'sp_wps_product_image_size', $product_thumb );
										echo get_the_post_thumbnail( $que->post->ID, $wps_product_image_size, array( 'class' => 'wpsf-product-img' ) );
									} else {
										echo '<img id="place_holder_thm" src="' . wc_placeholder_img_src() . '" alt="Placeholder" />';
									}
									?>
								</a>
								<div class="sp-wps-product-details">
									<div class="sp-wps-product-details-inner">
										<?php if ( 'true' == $wps_product_name ) { ?>
											<div class="wpsf-product-title"><a href="<?php echo esc_url( get_the_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a></div>
											<?php
										}
										if ( 'true' == $wps_product_price && class_exists( 'WooCommerce' ) && $price_html = $product->get_price_html() ) {
											?>
											<div class="wpsf-product-price"><?php echo $price_html; ?></div>
											<?php
										}
										if ( class_exists( 'WooCommerce' ) && 'true' == $wps_product_rating ) {
											$average = $product->get_average_rating();
											if ( $average > 0 ) {
												echo '<div class="star-rating" title="' . esc_html__( 'Rated', 'woo-product-slider' ) . ' ' . $average . '' . esc_html__( ' out of 5', 'woo-product-slider' ) . '"><span style="width:' . ( ( $average / 5 ) * 100 ) . '%"><strong itemprop="ratingValue" class="rating">' . $average . '</strong> ' . esc_html__( 'out of 5', 'woo-product-slider' ) . '</span></div>';
											}
										}
										if ( 'true' == $wps_add_to_cart ) {
											?>
											<div class="wpsf-cart-button"><?php echo do_shortcode( '[add_to_cart id="' . get_the_ID() . '" show_price="false"]' ); ?></div>
											<?php
										}
										?>
									</div>
								</div>
							</div>
						</div>

						<?php
					endwhile;
				} else {
					?>
					<h2 class="sp-not-found-any-product-f"><?php esc_html_e( 'No products found', 'woo-product-slider' ); ?></h2>
					<?php
				}
				?>
			</div>
		</div>

		<?php
		wp_reset_query();

	}

	/**
	 * Get post meta by id and key
	 */
	public function get_meta( $post_id, $key, $default = null ) {
		$meta = get_post_meta( $post_id, $key, true );
		if ( empty( $meta ) && $default ) {
			$meta = $default;
		}

		switch ( $meta ) {
			case 'zero':
				$meta = '0';
				break;
			case 'on':
				$meta = 'true';
				break;
			case 'off':
				$meta = 'false';
				break;
		}

		return esc_attr( $meta );
	}

}

new SP_WPS_ShortCode();

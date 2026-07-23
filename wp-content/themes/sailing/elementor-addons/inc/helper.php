<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit();
}

class Thim_Elementor_Extend_Icons {
	private static $instance = null;

	public function __construct() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_categories' ), 1 );

		add_action( 'elementor/editor/before_enqueue_styles', array( $this, 'font_setup' ) );

		// add action for thim-elemntor-kit
		add_action( 'thim_ekit/header_footer/template/before_header', 'thim_preloading', 5 );
		add_action(
			'thim_ekit/header_footer/template/after_footer',
			function () {
				echo '</div>';
			},
			1
		);

		add_action(
			'thim_ekit/header_footer/template/after_footer',
			function () {
				echo '</div></div>';
			},
			10
		);
		add_action(
			'thim_ekit/header_footer/template/before_header',
			function () {
				echo '<div id="wrapper-container" class="wrapper-container"><div class="content-pusher">';
			},
			10
		);
		add_action(
			'thim_ekit/header_footer/template/after_header',
			function () {
				echo '<div id="main-content">';
			},
			5
		);

		add_action( 'elementor/widgets/register', array( $this, 'thim_add_new_elements' ) );
	}

	public function register_categories( \Elementor\Elements_Manager $elements_manager ) {
		$elements_manager->add_category(
			'thim-elements',
			[
				'title' => esc_html__( 'Sailing Elementor', 'sailing' ),
				'icon'  => 'font',
			]
		);
	}

	public function thim_add_new_elements() {
		//Load elements
		require_once THIM_EL_ADDONS_PATH . 'box/box.php';
		require_once THIM_EL_ADDONS_PATH . 'button/button.php';
		require_once THIM_EL_ADDONS_PATH . 'column-post/column-post.php';
		require_once THIM_EL_ADDONS_PATH . 'copyright/copyright.php';
		require_once THIM_EL_ADDONS_PATH . 'counters-box/counters-box.php';
		//require_once THIM_EL_ADDONS_PATH . 'feature/feature.php';
		require_once THIM_EL_ADDONS_PATH . 'gallery/gallery.php';
		require_once THIM_EL_ADDONS_PATH . 'gallery-images/gallery-images.php';
		require_once THIM_EL_ADDONS_PATH . 'google-map/google-map.php';
		require_once THIM_EL_ADDONS_PATH . 'heading/heading.php';
		require_once THIM_EL_ADDONS_PATH . 'list-html/list-html.php';
		require_once THIM_EL_ADDONS_PATH . 'list-post/list-post.php';
		require_once THIM_EL_ADDONS_PATH . 'single-images/single-images.php';
		require_once THIM_EL_ADDONS_PATH . 'testimonials/testimonials.php';
		require_once THIM_EL_ADDONS_PATH . 'tour/tour.php';
		require_once THIM_EL_ADDONS_PATH . 'video/video.php';
		require_once THIM_EL_ADDONS_PATH . 'icon-box/icon-box.php';
		require_once THIM_EL_ADDONS_PATH . 'social/social.php';
		require_once THIM_EL_ADDONS_PATH . 'shortcode/shortcode.php';
		require_once THIM_EL_ADDONS_PATH . 'main-slider/main-slider.php';
		require_once THIM_EL_ADDONS_PATH . 'info-sale/info-sale.php';
		require_once THIM_EL_ADDONS_PATH . 'list-video/list-video.php';
		require_once THIM_EL_ADDONS_PATH . 'single-post/single-post.php';
		if ( class_exists( 'WP_Hotel_Booking' ) ) {
			require_once THIM_EL_ADDONS_PATH . 'hotel-room/hotel-room.php';
			require_once THIM_EL_ADDONS_PATH . 'mini-cart-room/mini-cart-room.php';
			require_once THIM_EL_ADDONS_PATH . 'search-room/search-room.php';
		}
	}

	public function font_setup() {
		wp_enqueue_style( 'thim-font-icon', TP_THEME_URI . 'assets/css/thim-icons.css' );
		wp_enqueue_style( 'font-pe-icon-7', TP_THEME_URI . 'assets/css/font-pe-icon-7.css' );
	}

	public static function get_font_7_stroke() {
		$strokeicons = apply_filters(
			'thim_list_stroke_icon',
			array(
				'pe-7s-album' => 'album',
				'pe-7s-arc'   => 'arc',
			)
		);

		return $strokeicons;
	}

	public static function get_instance() {
		if ( self::$instance == null ) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}

Thim_Elementor_Extend_Icons::get_instance();

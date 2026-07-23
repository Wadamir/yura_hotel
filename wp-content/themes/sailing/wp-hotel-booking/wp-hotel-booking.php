<?php

use Thim_EL_Kit\Functions;
use Thim_EL_Kit\Utilities\Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hotel Booking Theme Integration Class
 *
 * Handles all hotel booking functionality for the Sailing theme
 */
class Thim_Hotel_Booking {

	/**
	 * Instance of this class
	 */
	private static $instance = null;

	/**
	 * Get singleton instance
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor - Initialize hooks and actions
	 */
	private function __construct() {
		$this->init_hooks();
	}

	/**
	 * Initialize WordPress hooks
	 */
	private function init_hooks() {
		// Only apply hooks on hb_room archive pages
		add_action( 'wp', [ $this, 'conditional_hooks' ] );

		// Run update check on both init and admin_init to ensure it runs
		add_action( 'init', [ $this, 'thim_update_hotel_booking_option' ] );
		add_action( 'admin_init', [ $this, 'thim_update_hotel_booking_option' ] );

		// AJAX handler for dismissing admin notice
		add_action( 'wp_ajax_thim_dismiss_hb_admin_notice', [ $this, 'handle_dismiss_admin_notice' ] );

		// Add admin notice for plugin update notification on all admin pages
		add_action( 'admin_notices', [ $this, 'show_hotel_booking_admin_notice' ] );

		// Add metabox filter on init
		add_filter( 'thim_metabox_display_settings', [ $this, 'add_room_layout_metabox' ], 100, 2 );
	}

	/**
	 * Initialize hooks conditionally for hb_room archive only
	 */
	public function conditional_hooks() {
		// Check if we're on hb_room archive or related pages
		if ( $this->is_hb_room_context( 'archive' ) ) {
			// Main content hooks
			add_action( 'hotel_booking_archive_description', [ $this, 'heading_top' ], 6 );
			add_action( 'hotel_booking_archive_description', [ $this, 'wrapper_loop_start' ], 10 );
			add_action( 'hotel_booking_after_main_content', [ $this, 'wrapper_loop_end' ], 50 );
			add_action( 'hotel_booking_archive_description', [ $this, 'thim_enqueue_script_cookie' ], 3 );
			add_filter( 'wphb/list-rooms/layout/wrapper', [ $this, 'thim_wrapper_room_container' ], 10, 1 );
			add_filter(
				'wbhb/layout/list-rooms/section/check-availability-form',
				[ $this, 'thim_check_availability_form' ],
				10,
				2
			);
		}

		// Room display hooks
		add_action( 'hotel_booking_rooms_guests', [ $this, 'style_rooms_guests' ] );
		add_action( 'hotel_booking_price_single_room', [ $this, 'price_single_room' ] );
		add_action( 'hotel_booking_single_shortcode_book_email', [ $this, 'shortcode_book_email' ] );
		add_action( 'thim_sidebar_before', [ $this, 'thim_single_form_booking' ], 8 );

		// Filters
		add_filter( 'hb_pagination_args', [ $this, 'pagination_args' ] );

		// Cart hooks
		add_action( 'sailing_cart_similar_rooms', [ $this, 'render_similar_rooms' ], 10, 1 );
		// Layout specific hooks
		$this->init_layout_hooks();
	}

	/**
	 * Check if we're in hb_room context (archive, single, search)
	 */
	private function is_hb_room_context( $page ) {
		global $post;
		if ( $page === 'archive' && $post && $post->post_type === 'hb_room' && ( is_post_type_archive(
			'hb_room'
		) || is_tax( get_object_taxonomies( 'hb_room' ) ) )
		) {
			return true;
		}

		return false;
	}

	public function thim_enqueue_script_cookie() {
		wp_enqueue_script( 'cookie' );
	}

	public function thim_wrapper_room_container( $layout ) {
		$layout = [
			'<div class="room-container">' => '</div>',
		];

		return $layout;
	}

	/**
	 * Initialize layout-specific hooks
	 */
	private function init_layout_hooks() {
		if ( get_theme_mod( 'thim_hb_cate_style_layout', 'base' ) === 'layout-1' ) {
			add_filter( 'wphb/filter/room-meta', [ $this, 'filter_room_meta' ] );
			add_action( 'wphb/loop-v2/room-meta', [ $this, 'loop_room_meta' ], 3, 1 );
		}
	}

	/**
	 * Heading top callback
	 */
	public function heading_top() {
		if ( function_exists( 'thim_heading_top' ) ) {
			thim_heading_top();
		}
	}

	/**
	 * Wrapper loop start callback
	 */
	public function wrapper_loop_start() {
		if ( function_exists( 'thim_wrapper_loop_start' ) ) {
			thim_wrapper_loop_start();
		}
	}

	/**
	 * Wrapper loop end callback
	 */
	public function wrapper_loop_end() {
		if ( function_exists( 'thim_wrapper_loop_end' ) ) {
			thim_wrapper_loop_end();
		}
	}

	/**
	 * Display room guests information with icons
	 */
	public function style_rooms_guests() {
		?>
		<div class="meta-data-guests">
			<?php
			if ( get_theme_mod( 'thim_adults_show' ) == true ) {
				$this->render_adults_data();
			}

			if ( get_theme_mod( 'thim_children_show' ) == true ) {
				$this->render_children_data();
			}

			/**
			 * hotel_booking_loop_room_price hook
			 */
			do_action( 'hotel_booking_loop_room_price' );
			?>
		</div>
		<?php
	}

	/**
	 * Render adults data with SVG icon
	 */
	private function render_adults_data() {
		$adult_capacity = get_post_meta( get_the_ID(), '_hb_room_capacity_adult', true );
		?>
		<div class="adults-data">
			<?php echo $this->get_adult_icon(); ?>
			<span>
				<?php
				printf(
					esc_html( _n( '%s Adult', '%s Adults', $adult_capacity, 'sailing' ) ),
					$adult_capacity
				);
				?>
			</span>
		</div>
		<?php
	}

	/**
	 * Render children data with SVG icon
	 */
	private function render_children_data() {
		$child_capacity = get_post_meta( get_the_ID(), '_hb_max_child_per_room', true );
		?>
		<div class="children-data">
			<?php echo $this->get_child_icon(); ?>
			<span>
				<?php
				printf(
					esc_html( _n( '%s Child', '%s Children', $child_capacity, 'sailing' ) ),
					$child_capacity
				);
				?>
			</span>
		</div>
		<?php
	}

	/**
	 * Get adult SVG icon
	 */
	private function get_adult_icon() {
		return '<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M8 8C9.06087 8 10.0783 7.57857 10.8284 6.82843C11.5786 6.07828 12 5.06087 12 4C12 2.93913 11.5786 1.92172 10.8284 1.17157C10.0783 0.421427 9.06087 0 8 0C6.93913 0 5.92172 0.421427 5.17157 1.17157C4.42143 1.92172 4 2.93913 4 4C4 5.06087 4.42143 6.07828 5.17157 6.82843C5.92172 7.57857 6.93913 8 8 8ZM10.6667 4C10.6667 4.70724 10.3857 5.38552 9.88562 5.88562C9.38552 6.38572 8.70724 6.66667 8 6.66667C7.29276 6.66667 6.61448 6.38572 6.11438 5.88562C5.61428 5.38552 5.33333 4.70724 5.33333 4C5.33333 3.29276 5.61428 2.61448 6.11438 2.11438C6.61448 1.61428 7.29276 1.33333 8 1.33333C8.70724 1.33333 9.38552 1.61428 9.88562 2.11438C10.3857 2.61448 10.6667 3.29276 10.6667 4ZM16 14.6667C16 16 14.6667 16 14.6667 16H1.33333C1.33333 16 0 16 0 14.6667C0 13.3333 1.33333 9.33333 8 9.33333C14.6667 9.33333 16 13.3333 16 14.6667ZM14.6667 14.6613C14.6653 14.3333 14.4613 13.3467 13.5573 12.4427C12.688 11.5733 11.052 10.6667 8 10.6667C4.94667 10.6667 3.312 11.5733 2.44267 12.4427C1.53867 13.3467 1.336 14.3333 1.33333 14.6613H14.6667Z" fill="#7E7E7E"/>
		</svg>';
	}

	/**
	 * Get child SVG icon
	 */
	private function get_child_icon() {
		return '<svg width="18" height="18" viewBox="0 0 24 24" fill="#656565">
			<path d="M9.88,2.87C9.9,3,9.92,3.13,9.95,3.26c0.19,0.79,0.86,1.31,1.71,1.31c0.01,0,0.01,0,0.02,0c0.04,0,0.08,0,0.12,0
					c0.93,0,1.85,0.1,2.75,0.4c2.57,0.88,4.33,2.6,5.28,5.15c0.04,0.12,0.09,0.18,0.22,0.23c1.06,0.31,1.7,1.01,1.92,2.09
					c0.01,0.04,0.02,0.07,0.03,0.12v0.62c-0.01,0.03-0.03,0.06-0.03,0.08c-0.21,1.1-0.85,1.8-1.92,2.11
					c-0.13,0.04-0.18,0.12-0.23,0.23c-1.16,3.33-4.29,5.54-7.74,5.54c-0.39,0-0.78-0.03-1.17-0.08c-3.29-0.48-5.53-2.35-6.73-5.46
					c-0.05-0.13-0.11-0.2-0.25-0.23C3,15.1,2.39,14.49,2.1,13.57C2.06,13.43,2.03,13.3,2,13.18v-0.62c0.03-0.13,0.06-0.27,0.1-0.4
					c0.29-0.94,0.92-1.54,1.87-1.83c0.07-0.02,0.16-0.08,0.18-0.15c0.7-1.97,1.95-3.47,3.74-4.52c0.02-0.01,0.04-0.03,0.07-0.04
					c0-0.01,0-0.02,0.01-0.03C6.77,5.09,6.11,4.2,6.03,2.88H7.2c0.03,0.57,0.27,1.05,0.76,1.39c0.32,0.22,0.68,0.3,1.08,0.3
					c0.08,0,0.16,0,0.24-0.01C8.93,4.04,8.73,3.49,8.73,2.87H9.88 M9.88,1.37H8.73c-0.28,0-0.54,0.08-0.77,0.21
					c-0.22-0.13-0.48-0.2-0.76-0.2H6.03c-0.41,0-0.81,0.17-1.09,0.47c-0.28,0.3-0.43,0.71-0.4,1.12c0.06,1.01,0.39,1.89,0.95,2.59
					C4.38,6.53,3.54,7.72,2.96,9.1c-1.13,0.5-1.91,1.39-2.29,2.61c-0.04,0.12-0.07,0.25-0.1,0.38l-0.02,0.1
					c-0.03,0.12-0.04,0.24-0.04,0.36v0.62c0,0.13,0.02,0.26,0.05,0.39l0.03,0.1c0.03,0.11,0.06,0.23,0.09,0.35
					c0.39,1.24,1.18,2.13,2.31,2.6c1.45,3.35,4.11,5.39,7.71,5.92c0.46,0.07,0.92,0.1,1.39,0.1c3.93,0,7.47-2.41,8.96-6.04
					c1.23-0.53,2.07-1.54,2.37-2.92c0-0.01,0.01-0.03,0.01-0.04c0.05-0.15,0.08-0.31,0.08-0.47v-0.62c0-0.1-0.01-0.2-0.03-0.29
					c-0.01-0.07-0.03-0.13-0.05-0.19c-0.3-1.39-1.14-2.42-2.39-2.96c-1.16-2.72-3.17-4.58-6.01-5.56c-0.97-0.33-2-0.48-3.24-0.48
					l-0.13,0c0,0,0,0,0,0c-0.22,0-0.24-0.11-0.25-0.16c-0.02-0.07-0.02-0.12-0.03-0.16l-0.03-0.15C11.22,1.88,10.6,1.37,9.88,1.37
					L9.88,1.37z"/>
			<path  d="M9.5,15.3c1.23,1.89,3.79,1.85,5,0" fill="none" stroke="#656565" stroke-width="1.5" stroke-linecap="round"/>
			<path  d="M10.14,12.43c-0.3-1.01-0.76-1.44-1.51-1.44C7.87,11,7.42,11.43,7.14,12.42" fill="none" stroke="#656565" stroke-width="1.5" stroke-linecap="round"/>
			<path  d="M16.86,12.42c-0.05-0.51-0.26-1-0.76-1.24c-0.27-0.13-0.61-0.2-0.91-0.18c-0.72,0.04-1.17,0.55-1.33,1.44" fill="none" stroke="#656565" stroke-width="1.5" stroke-linecap="round"/>
		</svg>';
	}

	/**
	 * Customize pagination arguments
	 */
	public function pagination_args( $array ) {
		if ( get_theme_mod( 'thim_hb_cate_style_layout', 'base' ) === 'layout-1' ) {
			$array['prev_text'] = '<i class="tk tk-arrow-left"></i>' . esc_html__( 'Prev', 'sailing' );
			$array['next_text'] = esc_html__( 'Next', 'sailing' ) . '<i class="tk tk-arrow-right"></i>';
		}

		return $array;
	}

	/**
	 * Display single room price
	 */
	public function price_single_room() {
		if ( ! function_exists( 'hb_room_get_selected_plan' ) ) {
			return;
		}

		global $hb_settings;
		$price_display = apply_filters(
			'hotel_booking_loop_room_price_display_style',
			$hb_settings->get( 'price_display' )
		);
		$prices        = hb_room_get_selected_plan( get_the_ID() );
		$prices        = isset( $prices->prices ) ? $prices->prices : [];

		?>
		<div class="footer-content-room price-single">
			<?php
			if ( $prices ) {
				$this->render_price_section( $prices, $price_display );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Render price section
	 */
	private function render_price_section( $prices, $price_display ) {
		$min_price = is_numeric( min( $prices ) ) ? min( $prices ) : 0;
		$max_price = is_numeric( max( $prices ) ) ? max( $prices ) : 0;

		if ( function_exists( 'hb_price_including_tax' ) && function_exists( 'hb_get_tax_settings' ) ) {
			$min = $min_price + ( hb_price_including_tax() ? ( $min_price * hb_get_tax_settings() ) : 0 );
			$max = $max_price + ( hb_price_including_tax() ? ( $max_price * hb_get_tax_settings() ) : 0 );
		} else {
			$min = $min_price;
			$max = $max_price;
		}

		// Register button
		if ( get_theme_mod( 'thim_hb_single_show_book_email' ) == true ) {
			wp_enqueue_script( 'thim-daterangepicker' );
			?>
			<div class="thim-button-register-room">
				<a class="thim-enroll-room-button hb_button hb_primary" href="#">
					<?php
					esc_html_e( 'Register', 'sailing' );
					?>
				</a>
			</div>
			<?php
		}

		// Price display
		?>
		<div class="price">
			<span class="title-price">
			<?php
				_e( 'Price:', 'sailing' );
			?>
			</span>
			<?php
			$this->render_price_value( $price_display, $min, $max );
			?>
		</div>
		<?php
	}

	/**
	 * Render price value based on display type
	 */
	private function render_price_value( $price_display, $min, $max ) {
		if ( ! function_exists( 'hb_format_price' ) ) {
			return;
		}

		if ( $price_display === 'max' ) {
			?>
			<span class="price_value price_max">
				<?php
				echo hb_format_price( $max );
				?>
				<span class="unit">
				<?php
					_e( 'night', 'sailing' );
				?>
				</span>
			</span>
			<?php
		} elseif ( $price_display === 'min_to_max' && $min !== $max ) {
			?>
			<span class="price_value price_min_to_max">
				<?php
				echo hb_format_price( $min ) . ' - ' . hb_format_price( $max );
				?>
				<span class="unit">
				<?php
					_e( 'night', 'sailing' );
				?>
				</span>
			</span>
			<?php
		} else {
			?>
			<span class="price_value price_min">
				<?php
				echo hb_format_price( $min );
				?>
				<span class="unit">
				<?php
					_e( 'night', 'sailing' );
				?>
				</span>
			</span>
			<?php
		}
	}

	/**
	 * Display booking email shortcode
	 */
	public function shortcode_book_email() {
		?>
		<div id="contact-form-registration">
			<?php
			$short_code = get_theme_mod( 'thim_hb_single_shortcode_book_email' );
			if ( ! empty( $short_code ) && function_exists( 'do_shortcode' ) ) {
				echo do_shortcode( '[contact-form-7 id="' . $short_code . '" title="Book Online"]' );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Filter room meta sections for layout-1
	 */
	public function filter_room_meta( $sections ) {
		return [
			'search/v2/loop-v2/room-info/room-meta/price.php',
			'search/v2/loop-v2/room-info/room-meta/quanity.php',
			'search/v2/loop-v2/room-info/room-meta/add-to-cart.php',
		];
	}

	/**
	 * Display room meta for layout-1
	 */
	public function loop_room_meta( $room ) {
		?>
		<li class="hb_search_capacity">
			<?php echo $this->get_adult_icon(); ?>
			<span>
				<?php
				printf(
					esc_html( _n( '%s Adult', '%s Adults', $room->capacity, 'sailing' ) ),
					$room->capacity
				);
				?>
			</span>
		</li>

		<li class="hb_search_max_child">
			<?php echo $this->get_child_icon(); ?>
			<span>
				<?php
				printf(
					esc_html( _n( '%s Child', '%s Children', $room->max_child, 'sailing' ) ),
					$room->max_child
				);
				?>
			</span>
		</li>
		<?php
	}

	public function thim_single_form_booking() {
		$minium_booking_night = WPHB_Settings::instance()->get( 'minimum_booking_day', 1 );
		// $minium_checkout_date = 1 + $minium_booking_night;

		$check_in_date  = hb_get_request( 'check_in_date', date( 'Y/m/d' ) );
		$check_out_date = hb_get_request( 'check_out_date', date( 'Y/m/d', strtotime( "+{$minium_booking_night} day" ) ) );
		$adults         = hb_get_request( 'adults', 1 );
		$children       = hb_get_request( 'max_child', 0 );
		$room_qty       = hb_get_request( 'room_qty', 1 );

		$room = WPHB_Room::instance(
			get_the_ID(),
			[
				'check_in_date'  => $check_in_date,
				'check_out_date' => $check_out_date,
				'quantity'       => $room_qty,
			]
		);
		?>
		<div class="wphb-single-room-booking-container">
		<?php
		wp_enqueue_script( 'wphb-single-room-js' );
		wphb_get_template_no_override( 'single-room/booking-form.php', compact( 'room' ) );
		?>
		</div>
		<?php
	}

	public function thim_check_availability_form( $section, $atts ) {
		$sections = [
			'wrapper'         => '<div class="hotel-booking-rooms-search">',
			'title'           => $section['title'],
			'form_start'      => '<form name="hb-search-form" class="hb-form-table" >',
			'check_in_date'   => $section['check_in_date'],
			'check_out_date'  => $section['check_out_date'],
			'adults_capacity' => $this->thim_field_adults_capacity(),
			'child_capacity'  => $this->thim_field_child_capacity(),
			'quantity'        => $this->thim_field_quantity(),
			'button_search'   => $section['button_search'],
			'form_end'        => '</form>',
			'wrapper_end'     => '</div>',
		];

		return $sections;
	}

	public function thim_field_adults_capacity() {
		$adults = hb_get_request( 'adults', 1 );
		ob_start();
		?>
		<div class="hb-form-field hb-form-number">
			<label>
			<?php
				echo esc_html__( 'Adults', 'wp-hotel-booking' );
			?>
			</label>
			<div id="adults" class="hb-form-field-input hb_input_field">
				<input type="text" class="adults-input" value="
				<?php
				echo esc_attr( $adults )
				?>
				" readonly/>
				<span>
				<?php
					echo esc_html__( 'Adults', 'wp-hotel-booking' );
				?>
				</span>
			</div>
			<div class="hb-form-field-list nav-guest">
				<span class="name">
				<?php
					echo esc_html__( 'Adults', 'wp-hotel-booking' );
				?>
				</span>
				<div class="number-box">
					<span class="number-icons goDown"><i class="fa fa-minus"></i></span>
					<span class="hb-form-field-input hb-guest-field guests-number">
						<?php
						hb_dropdown_numbers(
							[
								'name'              => 'adults_capacity',
								'min'               => 1,
								'max'               => hb_get_max_capacity_of_rooms(),
								'selected'          => $adults,
								'option_none_value' => '',
								'options'           => hb_get_capacity_of_rooms(),
							]
						);
						?>
					</span>
					<span class="number-icons goUp"><i class="fa fa-plus"></i></span>
				</div>
			</div>
		</div>
		<?php
		$html = ob_get_clean();

		return $html;
	}

	public function thim_field_child_capacity() {
		$max_child = hb_get_request( 'max_child', 0 );
		ob_start();
		?>
		<div class="hb-form-field hb-form-number">
			<label>
			<?php
				echo esc_html__( 'Children', 'wp-hotel-booking' );
			?>
			</label>
			<div id="child" class="hb-form-field-input hb_input_field">
				<input type="text" class="child-input" value="
				<?php
				echo esc_attr( $max_child );
				?>
				" readonly/>
				<span>
				<?php
					echo esc_html__( 'Children', 'wp-hotel-booking' );
				?>
				</span>
			</div>
			<div class="hb-form-field-list nav-child">
				<span class="name">
				<?php
					echo esc_html__( 'Children', 'wp-hotel-booking' );
				?>
				</span>
				<div class="number-box">
					<span class="number-icons goDown"><i class="fa fa-minus"></i></span>
					<span class="hb-form-field-input hb-guest-field child-number">
						<?php
						hb_dropdown_numbers(
							[
								'name'              => 'max_child',
								'min'               => 0,
								'max'               => hb_get_max_child_of_rooms(),
								'option_none_value' => '',
								'selected'          => $max_child,
							]
						);
						?>
					</span>
					<span class="number-icons goUp"><i class="fa fa-plus"></i></span>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function thim_field_quantity() {
		$room_qty = hb_get_request( 'room_qty', 1 );
		ob_start();
		?>
		<div class="hb-form-field hb-form-number">
			<label>
			<?php
				echo esc_html__( 'Rooms', 'wp-hotel-booking' );
			?>
			</label>
			<div id="number-of-rooms" class="hb-form-field-input hb_input_field">
				<input type="text" class="room-input" value="
				<?php
				echo esc_attr( $room_qty );
				?>
				" readonly/>
				<span>
				<?php
					echo esc_html__( 'Rooms', 'wp-hotel-booking' );
				?>
				</span>
			</div>
			<div class="hb-form-field-list nav-room">
				<span class="name">
				<?php
					echo esc_html__( 'Qty', 'wp-hotel-booking' );
				?>
				</span>
				<div class="number-box">
					<span class="number-icons goDown"><i class="fa fa-minus"></i></span>
					<span class="hb-form-field-input hb-guest-field room-number">
						<?php
						hb_dropdown_numbers(
							[
								'name'              => 'number-of-rooms',
								'min'               => 1,
								'max'               => 20,
								'option_none_value' => '',
								'selected'          => $room_qty,
							]
						);
						?>
					</span>
					<span class="number-icons goUp"><i class="fa fa-plus"></i></span>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}

	public function thim_update_hotel_booking_option() {
		if ( ! is_admin() ) {
			return;
		}
		$current_version = defined( 'TP_THEME_VERSION' ) ? TP_THEME_VERSION : '0.0.0';
		$updated_flag    = get_option( 'thim_hotel_booking_updated_version', false );
		if ( ! $updated_flag || version_compare( $current_version, $updated_flag, '<' ) ) {
			update_option( 'tp_hotel_booking_catalog_number_column', 3 );
			update_option( 'thim_hotel_booking_updated_version', $current_version );
		}
	}

	/**
	 * Show admin notice for WP Hotel Booking plugin update to version 2.2.4
	 */
	public function show_hotel_booking_admin_notice() {
		// Only show to administrators
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Check if notice was dismissed
		if ( get_option( 'thim_hb_admin_notice_dismissed', false ) ) {
			return;
		}

		$current_version  = $this->get_hotel_booking_plugin_version();
		$required_version = '2.2.4';

		// Only show notice if version is less than 2.2.4
		if ( ! $current_version || version_compare( $current_version, $required_version, '<' ) ) :
			?>
			<div class="notice notice-warning is-dismissible" id="thim-hotel-booking-admin-notice">
				<div style="display: flex; align-items: center; padding: 10px 0;">
					<div style="margin-right: 15px; font-size: 24px;">⚠️</div>
					<div style="flex: 1;">
						<h3 style="margin: 0 0 5px 0;">
							<?php
							_e( 'WP Hotel Booking Update Required', 'sailing' );
							?>
						</h3>
						<p style="margin: 5px 0;">
							<strong>
							<?php
								_e( 'Please update WP Hotel Booking plugin to version 2.2.4', 'sailing' );
							?>
							</strong>
							<?php
							if ( $current_version ) :
								?>
								<?php
								printf(
									__( ' (Current version: %s)', 'sailing' ),
									$current_version
								);
								?>
							<?php endif; ?>
						</p>
						<p style="margin: 10px 0 0 0;">
							<a href="
							<?php
							echo admin_url( 'update-core.php' );
							?>
							" class="button button-primary">
								<?php
								_e( 'Update Now', 'sailing' );
								?>
							</a>
							<a href="
							<?php
							echo admin_url( 'plugins.php' );
							?>
							" class="button">
								<?php
								_e( 'Manage Plugins', 'sailing' );
								?>
							</a>
						</p>
					</div>
					<div>
						<button type="button" class="button-link" onclick="thimDismissAdminNotice()"
								style="text-decoration: none;">
							<?php
							_e( 'Dismiss', 'sailing' );
							?>
						</button>
					</div>
				</div>
			</div>

			<script type="text/javascript">
				function thimDismissAdminNotice() {
					jQuery.post(ajaxurl, {
						action: 'thim_dismiss_hb_admin_notice',
						nonce : '<?php echo wp_create_nonce( 'thim_dismiss_hb_admin_notice' ); ?>'
					});
					jQuery('#thim-hotel-booking-admin-notice').fadeOut();
				}
			</script>
			<?php
		endif;
	}

	/**
	 * Get WP Hotel Booking plugin version
	 */
	private function get_hotel_booking_plugin_version() {
		// Method 1: Check defined constants
		if ( defined( 'WPHB_VERSION' ) ) {
			return WPHB_VERSION;
		}

		if ( defined( 'HB_VERSION' ) ) {
			return HB_VERSION;
		}

		// Method 2: Check plugin data
		if ( ! function_exists( 'get_plugin_data' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugin_file = WP_PLUGIN_DIR . '/wp-hotel-booking/wp-hotel-booking.php';
		if ( file_exists( $plugin_file ) ) {
			$plugin_data = get_plugin_data( $plugin_file );

			return $plugin_data['Version'];
		}

		return false;
	}

	/**
	 * Handle AJAX request to dismiss admin notice
	 */
	public function handle_dismiss_admin_notice() {
		if ( ! wp_verify_nonce( $_POST['nonce'], 'thim_dismiss_hb_admin_notice' ) ) {
			wp_die( 'Security check failed' );
		}

		update_option( 'thim_hb_admin_notice_dismissed', true );
		wp_die();
	}

	/**
	 * Render similar rooms section in cart page
	 *
	 * @param array $cart_rooms Rooms currently in cart
	 */
	public function render_similar_rooms( $cart_rooms ) {
		if ( empty( $cart_rooms ) ) {
			return;
		}

		// Get room IDs and categories from cart
		$exclude_ids     = [];
		$cart_categories = [];

		foreach ( $cart_rooms as $room ) {
			$exclude_ids[] = $room->ID;

			// Get room categories (taxonomy: hb_room_type)
			$terms = wp_get_post_terms( $room->ID, 'hb_room_type', [ 'fields' => 'ids' ] );
			if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
				$cart_categories = array_merge( $cart_categories, $terms );
			}
		}

		// Remove duplicate category IDs
		$cart_categories = array_unique( $cart_categories );

		// Query similar rooms based on categories
		$args = [
			'post_type'      => 'hb_room',
			'posts_per_page' => 3,
			'post__not_in'   => $exclude_ids,
		];

		// If we have categories from cart, query by them
		if ( ! empty( $cart_categories ) ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'hb_room_type',
					'field'    => 'term_id',
					'terms'    => $cart_categories,
					'operator' => 'IN',
				],
			];
			// Order by relevance (rooms with more matching categories first)
			$args['orderby'] = 'rand';
		} else {
			// Fallback to random if no categories found
			$args['orderby'] = 'rand';
		}

		$similar_rooms = new WP_Query( $args );

		// If no rooms found with same categories, try without category filter
		if ( ! $similar_rooms->have_posts() && ! empty( $cart_categories ) ) {
			$args          = [
				'post_type'      => 'hb_room',
				'posts_per_page' => 3,
				'post__not_in'   => $exclude_ids,
				'orderby'        => 'rand',
			];
			$similar_rooms = new WP_Query( $args );
		}

		if ( ! $similar_rooms->have_posts() ) {
			return;
		}
		$loop_item_template = get_post_meta( get_the_ID(), 'thim_loop_item_template', true );
		?>
		<div class="hb-similar-rooms-section ">
			<h2 class="hb-similar-rooms-title">
			<?php
				_e( 'Similar rooms', 'sailing' );
			?>
			</h2>

			<ul class="rooms tp-hotel-booking hb-catalog-column-3">
				<?php
				while ( $similar_rooms->have_posts() ) :
					$similar_rooms->the_post();
					$classes   = [];
					$classes[] = 'col-md-4 col-sm-12 col-xs-12';
					// Check if custom loop item template is set
					if ( ! empty( $loop_item_template ) && class_exists( 'Thim_EL_Kit' ) ) {
						?>
						<li 
						<?php
						post_class( $classes );
						?>
						>
							<?php
							// Render custom Elementor template
							Elementor::instance()->render_loop_item_content( $loop_item_template );
							?>
						</li>
						<?php
					} else {
						// Use default template
						hb_get_template_part( 'content', 'room' );
					}
					?>
					<?php
				endwhile;
				?>
			</ul>
		</div>
		<?php

		wp_reset_postdata();
	}

	/**
	 * Add Room Layout metabox tab
	 *
	 * @param array $meta_box
	 * @param string $prefix
	 *
	 * @return array
	 */
	public function add_room_layout_metabox( $meta_box, $prefix ) {
		global $post;

        // Add hb_room to post_types if not already there
        if ( ! isset( $meta_box['post_types'] ) || ! is_array( $meta_box['post_types'] ) ) {
			$meta_box['post_types'] = array();
		}

		if ( ! in_array( 'hb_room', $meta_box['post_types'] ) ) {
			$meta_box['post_types'][] = 'hb_room';
		}

        // Check if Thim Elementor Kit is active
        if ( ! class_exists( 'Thim_EL_Kit\Functions' ) ) {
            return $meta_box;
        }

		// Get loop item pages for hb_room
		$loop_items = Functions::instance()->get_pages_loop_item( 'hb_room' );
		// If no loop items, don't add the field
		if ( empty( $loop_items ) ) {
			return $meta_box;
		}

		// Add default option
		$loop_items = [ '' => __( 'Default', 'sailing' ) ] + $loop_items;

		// Create new tab for Room Template
		if ( ! isset( $meta_box['tabs'] ) ) {
			$meta_box['tabs'] = [];
		}

		// Add Room Template tab
		$meta_box['tabs']['room_template'] = [
			'label' => __( 'Room Template', 'sailing' ),
			'icon'  => 'dashicons-admin-appearance',
		];

		// Add loop item field to the new tab
		$meta_box['fields'][] = [
			'name'    => __( 'Loop Item Template', 'sailing' ),
			'id'      => $prefix . 'loop_item_template',
			'type'    => 'select',
			'options' => $loop_items,
			'std'     => '',
			'desc'    => __(
				'Select a custom loop item template for this room. Leave as "Default" to use the theme default template.',
				'sailing'
			),
			'tab'     => 'room_template',
		];

		return $meta_box;
	}
}

// Initialize the class
Thim_Hotel_Booking::get_instance();

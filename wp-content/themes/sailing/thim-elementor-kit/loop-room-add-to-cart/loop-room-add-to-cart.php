<?php

namespace Elementor;

use DateTime;
use Thim_EL_Kit\GroupControlTrait;
use Thim_EL_Kit\Utilities\Widget_Loop_Trait;
use WPHB_Room;
use WPHB_Settings;

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Thim_Ekit_Widget_Loop_Room_Add_To_Cart extends Widget_Base {
	use GroupControlTrait;
	use Widget_Loop_Trait;

	public function get_name() {
		return 'loop-room-add-to-cart';
	}

	public function get_title() {
		return esc_html__( 'Room Add To Cart', 'wp-hotel-booking' );
	}

	public function get_icon() {
		return 'thim-eicon eicon-product-add-to-cart';
	}

	public function get_keywords() {
		return array( 'room', 'cart' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_tabs',
			[
				'label' => __( 'General', 'wp-hotel-booking' ),
			]
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'wp-hotel-booking' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Select this room', 'wp-hotel-booking' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'show_price_in_button',
			[
				'label'        => esc_html__( 'Show Price In Button', 'wp-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'wp-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'wp-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'show_icon_in_button',
			[
				'label'        => esc_html__( 'Show Icon In Button', 'wp-hotel-booking' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'wp-hotel-booking' ),
				'label_off'    => esc_html__( 'No', 'wp-hotel-booking' ),
				'return_value' => 'yes',
				'default'      => 'no',
			]
		);

		$this->add_control(
			'icon_in_button',
			[
				'label'     => esc_html__( 'Icon', 'wp-hotel-booking' ),
				'type'      => Controls_Manager::ICONS,
				'default'   => [
					'value'   => 'fas fa-info-circle',
					'library' => 'fa-solid',
				],
				'condition' => [
					'show_icon_in_button' => 'yes',
				],
			]
		);
		$this->end_controls_section();
		$this->_register_section_style();
	}

	protected function _register_section_style() {
		$this->start_controls_section(
			'style_add_to_cart',
			[
				'label' => esc_html__( 'Add to cart', 'wp-hotel-booking' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->register_button_style( 'button_add_to_cart', '.hb_add_to_cart' );

		$this->end_controls_section();
	}

	protected function render() {
		// $room = \WPHB_Room::instance(get_the_ID());
		$hb_settings    = WPHB_Settings::instance();
		$datetime       = new DateTime( 'NOW' );
		$tomorrow       = new DateTime( 'tomorrow' );
		$format         = get_option( 'date_format' );
		$check_in_date  = hb_get_request( 'check_in_date', $datetime->format( $format ) );
		$check_out_date = hb_get_request( 'check_out_date', $tomorrow->format( $format ) );

		$room = WPHB_Room::instance(
			get_the_ID(),
			array(
				'check_in_date'  => $check_in_date,
				'check_out_date' => $check_out_date,
			)
		);

		if ( ! isset( $room ) ) {
			return;
		}

		$settings         = $this->get_settings_for_display();
		$single_purchase  = get_option( 'tp_hotel_booking_single_purchase' );
		$text_add_to_cart = isset( $settings['text'] ) ? $settings['text'] : '';
		$show_price       = isset( $settings['show_price_in_button'] ) && $settings['show_price_in_button'] === 'yes';
		$show_icon        = isset( $settings['show_icon_in_button'] ) && $settings['show_icon_in_button'] === 'yes';
		$icon             = ! empty( $settings['icon_in_button']['value'] ) ? $settings['icon_in_button'] : false;
		$price_text       = '';
		if ( $show_price ) {
			$price_text .= ' ' . hb_format_price( $room->amount_singular );
		}
		?>

		<?php do_action( 'hotel_booking_loop_before_btn_select_room', $room->post->ID ); ?>
		<div class="hb_search_add_to_cart">
			<button class="hb_add_to_cart">
				<?php echo wp_kses_post( $text_add_to_cart . $price_text ); ?>
				<?php
				if ( $show_icon && $icon ) {
					echo '<span class="hb-hover-view-booking-room-details">';
					Icons_Manager::render_icon( $icon, [ 'aria-hidden' => 'true' ] );
					echo '</span>';
				}
				?>
			</button>
			<?php if ( ! $single_purchase ) { ?>
				<div class="hb_search_quantity">
					<?php
					hb_dropdown_numbers(
						array(
							'name'             => 'hb-num-of-rooms',
							'min'              => 1,
							'show_option_none' => __( 'Select Quantity', 'wp-hotel-booking' ),
							'max'              => $room->post->available_rooms,
							'class'            => 'number_room_select',
						)
					);
					?>
				</div>
			<?php } else { ?>
				<select name="hb-num-of-rooms" class="number_room_select" style="display: none;">
					<option value="1">1</option>
				</select>
			<?php } ?>
			<?php hb_get_template( 'search/booking-room-details.php', array( 'room' => $room ) ); ?>
		</div>

		<?php
	}
}

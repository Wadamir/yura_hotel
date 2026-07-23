<?php

namespace Elementor;

// Exit if accessed directly
use Thim_EL_Kit\Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Thim_Ekit_Widget_Login_Popup extends Widget_Base {

	public function get_name() {
		return 'thim-ekits-login-icon';
	}

	public function get_title() {
		return esc_html__( 'Login Icon', 'thim-elementor-kit' );
	}

	public function get_icon() {
		return 'thim-eicon eicon-lock-user';
	}

	public function get_categories() {
		return array( Elementor::CATEGORY );
	}

	public function get_keywords() {
		return [
			'thim',
			'login',
			'icon login',
		];
	}

	public function get_base() {
		return basename( __FILE__, '.php' );
	}

	protected function register_controls() {
		$this->start_controls_section(
			'content',
			[
				'label' => esc_html__( 'General', 'thim-elementor-kit' ),
			]
		);

		$this->add_control(
			'layout',
			[
				'label'   => esc_html__( 'Layout', 'thim-elementor-kit' ),
				'type'    => Controls_Manager::SELECT,
				'options' => [
					'base'  => esc_html__( 'Redirect Page', 'thim-elementor-kit' ),
					'popup' => esc_html__( 'Popup From', 'thim-elementor-kit' ),
				],
				'default' => 'base',
			]
		);

		if ( get_option( 'users_can_register' ) ) {
			$this->add_control(
				'text_register',
				[
					'label'       => esc_html__( 'Register Label', 'thim-elementor-kit' ),
					'type'        => Controls_Manager::TEXT,
					'default'     => esc_html__( 'Register', 'thim-elementor-kit' ),
					'placeholder' => esc_html__( 'Register', 'thim-elementor-kit' ),
					'separator'   => 'before',
				]
			);
			$this->add_control(
				'url_register',
				[
					'label' => esc_html__( 'Register Url', 'thim-elementor-kit' ),
					'type'  => Controls_Manager::TEXT,
				]
			);
			$this->add_control(
				'register_icons',
				[
					'label'       => esc_html__( 'Register Icon', 'thim-elementor-kit' ),
					'type'        => Controls_Manager::ICONS,
					'skin'        => 'inline',
					'label_block' => false,
					'default'     => [
						'value'   => 'far fa-user',
						'library' => 'Font Awesome 5 Free',
					],
				]
			);
		}

		$this->add_control(
			'text_login',
			[
				'label'       => esc_html__( 'Login Label', 'thim-elementor-kit' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Login', 'thim-elementor-kit' ),
				'placeholder' => esc_html__( 'Login', 'thim-elementor-kit' ),
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'login_url',
			[
				'label' => esc_html__( 'Login Url', 'thim-elementor-kit' ),
				'type'  => Controls_Manager::TEXT,
			]
		);
		$this->add_control(
			'login_icons',
			[
				'label'       => esc_html__( 'Login Icon', 'thim-elementor-kit' ),
				'type'        => Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'default'     => [
					'value'   => 'far fa-user',
					'library' => 'Font Awesome 5 Free',
				],
			]
		);

		$this->add_control(
			'text_logout',
			[
				'label'       => esc_html__( 'Logout Label', 'thim-elementor-kit' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Logout', 'thim-elementor-kit' ),
				'placeholder' => esc_html__( 'Logout', 'thim-elementor-kit' ),
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'logout_icons',
			[
				'label'       => esc_html__( 'Logout Icon', 'thim-elementor-kit' ),
				'type'        => Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'default'     => [
					'value'   => 'fas fa-share',
					'library' => 'Font Awesome 5 Free',
				],
			]
		);
		$this->add_control(
			'text_profile',
			[
				'label'       => esc_html__( 'Profile Label', 'thim-elementor-kit' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Profile', 'thim-elementor-kit' ),
				'placeholder' => esc_html__( 'Profile', 'thim-elementor-kit' ),
				'separator'   => 'before',
			]
		);
		$this->add_control(
			'profile_url',
			[
				'label' => esc_html__( 'Profile Url', 'thim-elementor-kit' ),
				'type'  => Controls_Manager::TEXT,
			]
		);
		$this->add_control(
			'profile_icons',
			[
				'label'       => esc_html__( 'Profile Icon', 'thim-elementor-kit' ),
				'type'        => Controls_Manager::ICONS,
				'skin'        => 'inline',
				'label_block' => false,
				'default'     => [
					'value'   => 'far fa-user',
					'library' => 'Font Awesome 5 Free',
				],
			]
		);

		$this->end_controls_section();

		$this->register_style_setting_label();

		if ( get_option( 'users_can_register' ) ) {
			$this->register_style_setting_label_register(
				esc_html__( 'Register Label', 'thim-elementor-kit' ),
				'register'
			);
		}

		$this->register_style_setting_label_register( esc_html__( 'Login Label', 'thim-elementor-kit' ), 'login' );
		$this->register_style_setting_label_register( esc_html__( 'Logout Label', 'thim-elementor-kit' ), 'logout' );
		$this->register_style_setting_label_register( esc_html__( 'Profile Label', 'thim-elementor-kit' ), 'profile' );
	}

	protected function register_style_setting_label() {
		$this->start_controls_section(
			'settings_style_tabs',
			[
				'label' => esc_html__( 'Settings ', 'thim-elementor-kit' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			'text_padding',
			[
				'label'      => esc_html__( 'Padding', 'thim-elementor-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .thim-login-icon a' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'text_margin',
			[
				'label'      => esc_html__( 'Margin', 'thim-elementor-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', 'em', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .thim-login-icon a' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
					'{{WRAPPER}} .thim-login-icon a:last-child' => 'margin-right: 0;',
					'{{WRAPPER}} .thim-login-icon a:first-child' => 'margin-left: 0;',
				],
			]
		);
		$this->add_responsive_control(
			'icon_space',
			[
				'label'      => esc_html__( 'Space icon', 'thim-elementor-kit' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'default'    => [
					'unit' => 'px',
					'size' => 10,
				],
				'selectors'  => [
					'{{WRAPPER}} .thim-login-icon' => '--login-icon-space: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'icon_size',
			[
				'label'      => esc_html__( 'Icon Size', 'thim-elementor-kit' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em' ],
				'range'      => [
					'px' => [
						'min'  => 0,
						'max'  => 100,
						'step' => 1,
					],
				],
				'selectors'  => [
					'{{WRAPPER}} .thim-login-icon a i'   => 'font-size: {{SIZE}}{{UNIT}};',
					'{{WRAPPER}} .thim-login-icon a svg' => 'max-width: {{SIZE}}{{UNIT}}; height: auto',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name'     => 'settings_typography',
				'label'    => esc_html__( 'Typography', 'thim-elementor-kit' ),
				'selector' => '{{WRAPPER}}  .thim-login-icon a',
			]
		);

		$this->end_controls_section();
	}

	protected function register_style_setting_label_register( $label, $class ) {
		$this->start_controls_section(
			$class . '_settings_style_tabs',
			[
				'label' => $label,
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_responsive_control(
			$class . '_settings_border',
			[
				'label'     => esc_html_x( 'Border Type', 'Border Control', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => [
					'none'   => esc_html__( 'None', 'thim-elementor-kit' ),
					'solid'  => esc_html_x( 'Solid', 'Border Control', 'thim-elementor-kit' ),
					'double' => esc_html_x( 'Double', 'Border Control', 'thim-elementor-kit' ),
					'dotted' => esc_html_x( 'Dotted', 'Border Control', 'thim-elementor-kit' ),
					'dashed' => esc_html_x( 'Dashed', 'Border Control', 'thim-elementor-kit' ),
					'groove' => esc_html_x( 'Groove', 'Border Control', 'thim-elementor-kit' ),
				],
				'default'   => 'none',
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class => 'border-style: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			$class . '_border_dimensions',
			[
				'label'     => esc_html_x( 'Width', 'Border Control', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::DIMENSIONS,
				'condition' => [
					$class . '_settings_border!' => 'none',
				],
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class => 'border-width: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->start_controls_tabs( $class . '_tabs_color_settings_style' );
		$this->start_controls_tab(
			$class . '_tab_color_link_normal',
			[
				'label' => esc_html__( 'Normal', 'thim-elementor-kit' ),
			]
		);
		$this->add_control(
			$class . '_text_color',
			[
				'label'     => __( 'Text Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			$class . '_icon_color',
			[
				'label'     => __( 'Icon Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class . ' i'        => 'color: {{VALUE}};',
					'{{WRAPPER}} .thim-login-icon .' . $class . ' svg path' => 'stroke: {{VALUE}}; fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			$class . '_border_text',
			[
				'label'     => __( 'Border Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'condition' => [
					$class . '_settings_border!' => 'none',
				],
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class => 'border-color: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			$class . '_bg_text',
			[
				'label'     => __( 'Background Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class => 'background-color: {{VALUE}};',
				],
			]
		);

		$this->add_responsive_control(
			$class . '_border_radius',
			[
				'label'      => esc_html__( 'Border Radius', 'thim-elementor-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'default'    => [
					'top'    => '',
					'right'  => '',
					'bottom' => '',
					'left'   => '',
				],
				'selectors'  => [
					'{{WRAPPER}} .thim-login-icon .' . $class => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_tab();

		$this->start_controls_tab(
			$class . '_tab_color_hover',
			[
				'label' => esc_html__( 'Hover', 'thim-elementor-kit' ),
			]
		);
		$this->add_control(
			$class . '_text_color_hover',
			[
				'label'     => __( 'Text Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class . ':hover' => 'color: {{VALUE}};',
				],
			]
		);
		$this->add_control(
			$class . '_icon_color_hover',
			[
				'label'     => __( 'Icon Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class . ':hover i'        => 'color: {{VALUE}};',
					'{{WRAPPER}} .thim-login-icon .' . $class . ':hover svg path' => 'stroke: {{VALUE}}; fill: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			$class . '_border_text_hover',
			[
				'label'     => __( 'Border Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class . ':hover' => 'border-color: {{VALUE}};',
				],
				'condition' => [
					$class . '_settings_border!' => 'none',
				],
			]
		);
		$this->add_control(
			$class . '_bg_text_hover',
			[
				'label'     => __( 'Background Color', 'thim-elementor-kit' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .thim-login-icon .' . $class . ':hover' => 'background-color: {{VALUE}};',
				],
			]
		);
		$this->add_responsive_control(
			$class . '_border_radius_h',
			[
				'label'      => esc_html__( 'Border Radius', 'thim-elementor-kit' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%' ],
				'selectors'  => [
					'{{WRAPPER}} .thim-login-icon .' . $class . ':hover' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();
		$this->end_controls_section();
	}

	protected function render() {
		$settings             = $this->get_settings_for_display();
		$layout               = $settings['layout'] ?? 'base';
		$registration_enabled = get_option( 'users_can_register' );
		echo '<div class="thim-login-icon">';

		if ( is_user_logged_in() ) {
			$current_user = wp_get_current_user();
			$avatar_url   = get_avatar_url( $current_user->ID, [ 'size' => 40 ] );
			$display_name = $current_user->display_name;
			if ( $layout === 'popup' ) { ?>
				<div class="thim-login-avatar-wrap">
					<div class="thim-avatar-trigger">
						<span class="thim-user-name"><?php echo esc_html( $display_name ); ?></span>
						<img src="<?php echo esc_url( $avatar_url ); ?>" class="thim-user-avatar"/>
					</div>
					<div class="thim-user-dropdown">
						<a href="<?php echo esc_url( $settings['profile_url'] ); ?>"><?php echo esc_html( $settings['text_profile'] ); ?></a>
						<a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>"><?php echo esc_html( $settings['text_logout'] ); ?></a>
					</div>
				</div>
				<?php
			} else {
				if ( ( isset( $settings['text_profile'] ) && $settings['text_profile'] ) || ( ! empty( $settings['profile_icons']['library'] ) ) ) {
					echo '<a class="profile" href="' . esc_url( $settings['profile_url'] ) . '">';
					Icons_Manager::render_icon( $settings['profile_icons'], [ 'aria-hidden' => 'true' ] );
					echo esc_html( $settings['text_profile'] );
					echo '</a>';
				}
				if ( ( isset( $settings['text_logout'] ) && $settings['text_logout'] ) || ( ! empty( $settings['logout_icons']['library'] ) ) ) {
					echo '<a class="logout" href="' . esc_url( wp_logout_url( home_url() ) ) . '">';
					Icons_Manager::render_icon( $settings['logout_icons'], [ 'aria-hidden' => 'true' ] );
					echo esc_html( $settings['text_logout'] );
					echo '</a>';
				}
			}
		} else {
			if ( $layout === 'popup' ) {
				echo '<a class="login login-popup-trigger" href="javascript:void(0);">';
				Icons_Manager::render_icon( $settings['login_icons'], [ 'aria-hidden' => 'true' ] );
				echo esc_html( $settings['text_login'] );
				echo '</a>';

				if ( $registration_enabled && ( isset( $settings['text_register'] ) && $settings['text_register'] )
					|| ( ! empty( $settings['register_icons']['library'] ) )
				) {
					echo '<a class="register login-popup-trigger" href="javascript:void(0);">';
					Icons_Manager::render_icon( $settings['register_icons'], [ 'aria-hidden' => 'true' ] );
					echo esc_html( $settings['text_register'] );
					echo '</a>';
				}
			} else {
				if ( $registration_enabled && ( isset( $settings['text_register'] ) && $settings['text_register'] ) || ( ! empty( $settings['register_icons']['library'] ) ) ) {
					echo '<a class="register" href="' . esc_url( $settings['url_register'] ) . '">';
					Icons_Manager::render_icon( $settings['register_icons'], [ 'aria-hidden' => 'true' ] );
					echo esc_html( $settings['text_register'] );
					echo '</a>';
				}
				if ( ( isset( $settings['text_login'] ) && $settings['text_login'] ) || ( ! empty( $settings['login_icons']['library'] ) ) ) {
					echo '<a class="login" href="' . esc_url( $settings['login_url'] ) . '">';
					Icons_Manager::render_icon( $settings['login_icons'], [ 'aria-hidden' => 'true' ] );
					echo esc_html( $settings['text_login'] );
					echo '</a>';
				}
			}
		}

		echo '</div>';

		// Append login popup if layout = popup
		if ( $layout === 'popup' && ! is_user_logged_in() ) {
			$this->display_login_popup_form();
		}
	}

	public function display_login_popup_form() {
		$registration_enabled = get_option( 'users_can_register' );
		?>
		<div id="thim-popup-login" class="thim-login-popup" style="display:none;">
			<div class="popup-login-wrapper">
				<div class="thim-login-container">
					<div class="thim-popup-inner">
						<div class="thim-login">
							<h4 class="title"><?php esc_html_e( 'Login with your account', 'thim-elementor-kit' ); ?></h4>
							<form id="thim-login-form">

								<input type="text" name="username"
										placeholder="<?php esc_html_e( 'Username', 'sailing' ); ?>" required>
								<input type="password" name="password"
										placeholder="<?php esc_html_e( 'Password', 'sailing' ); ?>" required>
								<input type="hidden" name="nonce"
										value="<?php echo wp_create_nonce( 'thim_popup_login' ); ?>"/>
								<input type="submit" value="<?php esc_html_e( 'Login', 'sailing' ); ?>">
								<div class="popup-message login-message"></div>
							</form>
							<?php if ( $registration_enabled ) : ?>
								<p class="link-bottom"><?php esc_html_e( 'Not a member?', 'sailing' ); ?>
									<a href="#" class="show-register"><?php esc_html_e( 'Register', 'sailing' ); ?></a>
								</p>
							<?php endif; ?>
						</div>

						<?php if ( $registration_enabled ) : ?>
							<div class="thim-register" style="display:none;">
								<h4 class="title"><?php esc_html_e( 'Register a new account', 'sailing' ); ?></h4>
								<form id="thim-register-form">
									<input type="text" name="username_reg"
											placeholder="<?php esc_html_e( 'Username', 'sailing' ); ?>" required>
									<input type="email" name="email_reg"
											placeholder="<?php esc_html_e( 'Email', 'sailing' ); ?>" required>
									<input type="password" name="password_reg"
											placeholder="<?php esc_html_e( 'Username', 'sailing' ); ?>" required>
									<input type="hidden" name="nonce"
											value="<?php echo wp_create_nonce( 'thim_popup_register' ); ?>"/>
									<input type="submit" value="<?php esc_html_e( 'Register', 'sailing' ); ?>">
									<div class="popup-message register-message"></div>
								</form>
								<p class="link-bottom"><?php esc_html_e( 'Already have an account? ', 'sailing' ); ?><a
										href="#" class="show-login"><?php esc_html_e( 'Login', 'sailing' ); ?></a></p>
							</div>
						<?php endif; ?>
					</div>
					<span class="close-popup"><i class="fa fa-times"></i></span>
				</div>
			</div>
		</div>

		<script>
			document.addEventListener('DOMContentLoaded', function () {
				const popup = document.getElementById('thim-popup-login');
				const triggers = document.querySelectorAll('.login-popup-trigger');
				const close = popup.querySelector('.close-popup');
				const wrapper = document.querySelector('.thim-login-avatar-wrap');
				const dropdown = wrapper?.querySelector('.thim-user-dropdown');
				let hoverTimeout;


				triggers.forEach(btn => btn.addEventListener('click', () => popup.style.display = 'flex'));
				close.addEventListener('click', () => popup.style.display = 'none');
				window.addEventListener('click', e => {
					if (e.target === popup) popup.style.display = 'none';
				});

				document.querySelector('.show-register')?.addEventListener('click', () => {
					document.querySelector('.thim-login').style.display = 'none';
					document.querySelector('.thim-register').style.display = 'flex';
				});
				document.querySelector('.show-login')?.addEventListener('click', () => {
					document.querySelector('.thim-login').style.display = 'flex';
					document.querySelector('.thim-register').style.display = 'none';
				});

				document.getElementById('thim-login-form')?.addEventListener('submit', function (e) {
					e.preventDefault();
					const data = new FormData(this);
					data.append('action', 'thim_ajax_login');
					fetch('<?php echo admin_url( 'admin-ajax.php' ); ?>', {
						method: 'POST',
						body  : data
					})
						.then(res => res.json()).then(response => {
						document.querySelector('.login-message').innerHTML = response.message;
						if (response.success) location.reload();
					});
				});

				document.getElementById('thim-register-form')?.addEventListener('submit', function (e) {
					e.preventDefault();
					const data = new FormData(this);
					data.append('action', 'thim_ajax_register');
					fetch('<?php echo admin_url( 'admin-ajax.php' ); ?>', {
						method: 'POST',
						body  : data
					})
						.then(res => res.json()).then(response => {
						document.querySelector('.register-message').innerText = response.message;
						if (response.success) location.reload();
					});
				});
				if (wrapper && dropdown) {
					wrapper.addEventListener('mouseenter', () => {
						clearTimeout(hoverTimeout);
						dropdown.style.opacity = '1';
						dropdown.style.visibility = 'visible';
						dropdown.style.transform = 'translateY(0)';
					});

					wrapper.addEventListener('mouseleave', () => {
						hoverTimeout = setTimeout(() => {
							dropdown.style.opacity = '0';
							dropdown.style.visibility = 'hidden';
							dropdown.style.transform = 'translateY(10px)';
						}, 250); // delay in ms
					});
				}
			});
		</script>
		<?php
	}
}

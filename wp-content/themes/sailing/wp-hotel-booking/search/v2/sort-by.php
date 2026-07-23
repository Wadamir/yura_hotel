<?php
if ( ! isset( $data ) ) {
	return;
}

$sort_options  = array(
	'date-desc'  => esc_html__( 'Default (Newest)', 'sailing' ),
	'date-asc'   => esc_html__( 'Oldest', 'sailing' ),
	'title-asc'  => esc_html__( 'A to Z', 'sailing' ),
	'title-desc' => esc_html__( 'Z to A', 'sailing' ),
);
$default_sort  = 'date-desc';
$sort_by_value = hb_get_request( 'sort_by' );
do_action( 'wphb/sort-by/wrapper/before' );
?>
	<div
		class="<?php echo esc_attr( apply_filters( 'wphb/filter/sort-by-wrapper', 'thim-room-top switch-layout-container' ) ); ?>">
		<?php
		do_action( 'wphb/sort-by/content/before' );
		?>
		<div class="thim-room-filter-button">
			<button class="filter-button" type="button">
				<svg class="filter-icon" width="16" height="16" viewBox="0 0 16 16" fill="none"
					xmlns="http://www.w3.org/2000/svg">
					<path d="M2 4h12M4 8h8M6 12h4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
				</svg>
				<span><?php esc_html_e( 'Filter', 'sailing' ); ?></span>
			</button>
		</div>

		<div class="show-number">
			<?php
			if ( isset( $data['show_number'] ) ) {
				echo esc_html( $data['show_number'] );
			}
			?>
		</div>
		<?php if ( get_theme_mod( 'thim_hb_cate_enable_sort' ) == true && get_theme_mod( 'thim_hb_cate_style_layout', 'base' ) == 'layout-1' ) { ?>
			<div class="sort-by-wrapper">
				<div class="sort-by">
					<span class="sort-by__label"><?php esc_html_e( 'Sort By :', 'sailing' ); ?></span>
					<div class="select">
						<div class="toggle">
							<?php
							if ( isset( $sort_options[ $sort_by_value ] ) ) {
								echo esc_html( $sort_options[ $sort_by_value ] );
							} else {
								echo esc_html( $sort_options[ $default_sort ] );
							}
							?>
						</div>
						<ul class="sort-by__list">
							<?php
							foreach ( $sort_options as $key => $label ) {
								$class = 'sort-by__list-item';
								if ( empty( $sort_by_value ) ) {
									if ( $key === $default_sort ) {
										$class .= ' active';
									}
								} elseif ( $key === $sort_by_value ) {
									$class .= ' active';
								}
								?>
								<li class="<?php echo esc_attr( $class ); ?>"
									data-value="<?php echo esc_attr( $key ); ?>">
									<?php echo esc_html( $label ); ?>
								</li>
								<?php
							}
							?>
						</ul>
					</div>
				</div>
			</div>
		<?php } ?>
		<?php do_action( 'thim_switch_layout' ); ?>
		<?php
		do_action( 'wphb/sort-by/content/after' );
		?>
	</div>
<?php
do_action( 'wphb/sort-by/wrapper/after' );

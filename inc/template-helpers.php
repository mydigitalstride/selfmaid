<?php
/**
 * Template helpers used by the one-page layout.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Logo URL: the Custom Logo if one is set, otherwise the bundled SelfMaid logo.
 *
 * @param string $size 'large' or 'small'.
 * @return string
 */
function selfmaid_logo_url( $size = 'large' ) {
	$logo_id = get_theme_mod( 'custom_logo' );
	if ( $logo_id ) {
		$src = wp_get_attachment_image_url( $logo_id, 'large' === $size ? 'full' : 'medium' );
		if ( $src ) {
			return $src;
		}
	}
	return SELFMAID_URI . '/assets/img/' . ( 'large' === $size ? 'selfmaid-logo.webp' : 'selfmaid-logo-sm.webp' );
}

/**
 * Print the logo image.
 *
 * @param string $size  'large' or 'small'.
 * @param string $class CSS class.
 */
function selfmaid_logo( $size = 'large', $class = '' ) {
	printf(
		'<img class="%1$s" src="%2$s" alt="%3$s" width="%4$d" height="%5$d" decoding="async">',
		esc_attr( $class ),
		esc_url( selfmaid_logo_url( $size ) ),
		esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'SelfMaid' ),
		'large' === $size ? 979 : 392,
		'large' === $size ? 1000 : 400
	);
}

/**
 * Turn a comma-separated list of attachment IDs into image markup.
 * Falls back to placeholder art until images are chosen.
 *
 * @param string $key  Gallery setting key.
 * @param string $size Image size.
 * @return string[] Array of <img> tags.
 */
function selfmaid_gallery( $key, $size = 'selfmaid-slide' ) {
	$ids  = array_filter( array_map( 'absint', explode( ',', (string) selfmaid_mod( $key ) ) ) );
	$imgs = array();
	foreach ( $ids as $id ) {
		$img = wp_get_attachment_image(
			$id,
			$size,
			false,
			array(
				'loading'  => 'lazy',
				'decoding' => 'async',
			)
		);
		if ( $img ) {
			$imgs[] = $img;
		}
	}
	if ( empty( $imgs ) ) {
		foreach ( selfmaid_placeholder_images( $key ) as $ph ) {
			$imgs[] = sprintf( '<img src="%s" alt="%s" loading="lazy" decoding="async">', esc_url( $ph['src'] ), esc_attr( $ph['alt'] ) );
		}
	}
	return $imgs;
}

/**
 * Render a photo carousel.
 *
 * @param string $key   Gallery setting key.
 * @param string $label Accessible label.
 * @param array  $args  Optional: autoplay (ms), class.
 */
function selfmaid_carousel( $key, $label, $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'autoplay' => 5000,
			'class'    => '',
			'size'     => 'selfmaid-slide',
		)
	);
	$imgs = selfmaid_gallery( $key, $args['size'] );
	?>
	<div class="sm-carousel <?php echo esc_attr( $args['class'] ); ?>" data-autoplay="<?php echo esc_attr( $args['autoplay'] ); ?>" role="region" aria-roledescription="carousel" aria-label="<?php echo esc_attr( $label ); ?>">
		<div class="sm-carousel__viewport">
			<div class="sm-carousel__track">
				<?php foreach ( $imgs as $i => $img ) : ?>
					<div class="sm-carousel__slide" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( '%d / %d', $i + 1, count( $imgs ) ) ); ?>">
						<?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput -- built by wp_get_attachment_image / escaped above. ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<button class="sm-carousel__btn sm-carousel__btn--prev" type="button" aria-label="<?php esc_attr_e( 'Previous photo', 'selfmaid' ); ?>"><?php selfmaid_icon( 'chev-left' ); ?></button>
		<button class="sm-carousel__btn sm-carousel__btn--next" type="button" aria-label="<?php esc_attr_e( 'Next photo', 'selfmaid' ); ?>"><?php selfmaid_icon( 'chev-right' ); ?></button>
		<div class="sm-carousel__dots" role="tablist"></div>
	</div>
	<?php
}

/**
 * Turn a multi-line string into escaped HTML with <br> tags.
 *
 * @param string $text Text.
 * @return string
 */
function selfmaid_lines( $text ) {
	return nl2br( esc_html( $text ), false );
}

/**
 * Default anchors for the one-page menu. Used when no menu is assigned.
 *
 * @return array label => anchor.
 */
function selfmaid_default_menu_items() {
	return array(
		__( 'About', 'selfmaid' )    => 'about',
		__( 'Team', 'selfmaid' )     => 'team',
		__( 'Services', 'selfmaid' ) => 'services',
		__( 'Reviews', 'selfmaid' )  => 'reviews',
	);
}

/**
 * Link to a section of the one-pager (works from any page).
 *
 * @param string $anchor Section id.
 * @return string
 */
function selfmaid_section_url( $anchor ) {
	return is_front_page() ? '#' . $anchor : home_url( '/#' . $anchor );
}

/**
 * Print the one-page menu for a location, falling back to the default anchors.
 *
 * @param string $location Menu location.
 * @param string $class    UL class.
 */
function selfmaid_menu( $location, $class = 'sm-menu' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'      => false,
				'menu_class'     => $class,
				'depth'          => 1,
				'fallback_cb'    => false,
			)
		);
		return;
	}
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( selfmaid_default_menu_items() as $label => $anchor ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( selfmaid_section_url( $anchor ) ), esc_html( $label ) );
	}
	echo '</ul>';
}

/**
 * When a real menu holds "#section" links, make them work from inner pages too.
 *
 * @param array $atts Link attributes.
 * @return array
 */
function selfmaid_menu_anchor_links( $atts ) {
	if ( ! empty( $atts['href'] ) && 0 === strpos( $atts['href'], '#' ) && ! is_front_page() ) {
		$atts['href'] = home_url( '/' . $atts['href'] );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'selfmaid_menu_anchor_links' );

/**
 * Inline SVG icons.
 *
 * @param string $name Icon name.
 */
function selfmaid_icon( $name ) {
	$icons = array(
		'chev-left'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'chev-right'  => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'dbl-left'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5l-7 7 7 7M19 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'dbl-right'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5l7 7-7 7M12 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'dbl-down'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 5l6 6 6-6M6 12l6 6 6-6" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>',
		'star'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5l2.9 6.1 6.6.8-4.9 4.6 1.3 6.6L12 17.3l-5.9 3.3 1.3-6.6L2.5 9.4l6.6-.8z" fill="currentColor"/></svg>',
		'facebook'    => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2a10 10 0 0 0-1.6 19.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.4 2.9h-2.4v7A10 10 0 0 0 12 2z"/></svg>',
		'instagram'   => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.8 2h8.4A5.8 5.8 0 0 1 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8A5.8 5.8 0 0 1 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8A3.6 3.6 0 0 0 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6A3.6 3.6 0 0 0 16.4 4H7.6zm9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/></svg>',
		'menu'        => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>',
		'sparkle'     => '<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 0c.6 5.5 2.5 9.8 12 12-9.5 2.2-11.4 6.5-12 12-.6-5.5-2.5-9.8-12-12 9.5-2.2 11.4-6.5 12-12z"/></svg>',
		'person'      => '<svg viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="36" r="18" fill="currentColor"/><path d="M18 92c0-20 14-32 32-32s32 12 32 32z" fill="currentColor"/></svg>',

		// "SelfMaid Difference" line icons.
		'pet'         => '<svg viewBox="0 0 120 120" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"><ellipse cx="60" cy="80" rx="22" ry="18"/><ellipse cx="32" cy="54" rx="9" ry="12" transform="rotate(-20 32 54)"/><ellipse cx="50" cy="36" rx="9" ry="13"/><ellipse cx="72" cy="36" rx="9" ry="13"/><ellipse cx="89" cy="54" rx="9" ry="12" transform="rotate(20 89 54)"/></g><path d="M60 74c-4-6-13-3-11 4 1 5 11 11 11 11s10-6 11-11c2-7-7-10-11-4z" fill="currentColor"/></svg>',
		'organic'     => '<svg viewBox="0 0 120 120" aria-hidden="true"><defs><path id="smOrgArc" d="M14 60A46 46 0 0 0 106 60"/></defs><circle cx="60" cy="60" r="56" fill="none" stroke="currentColor" stroke-width="4"/><text font-family="Nunito Sans, Avenir, sans-serif" font-size="12" font-weight="800" letter-spacing="4" fill="currentColor" text-anchor="middle"><textPath href="#smOrgArc" startOffset="50%">ORGANIC</textPath></text><g fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"><path d="M60 80V50"/><path d="M60 60c-14 0-22-8-22-22 14 0 22 8 22 22z"/><path d="M60 54c0-14 8-22 22-22 0 14-8 22-22 22z"/></g></svg>',
		'guarantee'   => '<svg viewBox="0 0 120 120" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round" d="M60 4l8 7 10-3 4 9 10 1 1 10 9 4-3 10 7 8-7 8 3 10-9 4-1 10-10 1-4 9-10-3-8 7-8-7-10 3-4-9-10-1-1-10-9-4 3-10-7-8 7-8-3-10 9-4 1-10 10-1 4-9 10 3z"/><circle cx="60" cy="60" r="38" fill="none" stroke="currentColor" stroke-width="2.5"/><text x="60" y="47" text-anchor="middle" font-family="Nunito Sans, Avenir, sans-serif" font-size="8.5" font-weight="800" letter-spacing=".8" fill="currentColor">SATISFACTION</text><text x="60" y="71" text-anchor="middle" font-family="Nunito Sans, Avenir, sans-serif" font-size="22" font-weight="800" fill="currentColor">100%</text><text x="60" y="84" text-anchor="middle" font-family="Nunito Sans, Avenir, sans-serif" font-size="8.5" font-weight="800" letter-spacing=".8" fill="currentColor">GUARANTEED</text></svg>',
		'quality'     => '<svg viewBox="0 0 120 120" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"><path d="M54 14c3 22 10 30 32 34-22 4-29 12-32 34-3-22-10-30-32-34 22-4 29-12 32-34z"/><path d="M90 70c1.5 9 4.5 12.5 13 14-8.5 1.5-11.5 5-13 14-1.5-9-4.5-12.5-13-14 8.5-1.5 11.5-5 13-14z"/></g></svg>',
	);
	if ( isset( $icons[ $name ] ) ) {
		echo $icons[ $name ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static markup.
	}
}

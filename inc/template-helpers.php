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
 * @param string $class    CSS class.
 * @param bool   $priority Load immediately (used for the header logo).
 */
function selfmaid_logo( $size = 'large', $class = '', $priority = false ) {
	printf(
		'<img class="%1$s" src="%2$s" alt="%3$s" width="%4$d" height="%5$d" %6$s>',
		esc_attr( $class ),
		esc_url( selfmaid_logo_url( $size ) ),
		esc_attr( get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'SelfMaid' ),
		'large' === $size ? 1000 : 400,
		'large' === $size ? 958 : 383,
		$priority ? 'loading="eager" fetchpriority="high" decoding="sync"' : 'decoding="async"'
	);
}

/**
 * Preload the header logo on the home page so it is on screen from the first paint.
 */
function selfmaid_preload_logo() {
	if ( is_front_page() ) {
		echo '<link rel="preload" as="image" href="' . esc_url( selfmaid_logo_url( 'large' ) ) . '" fetchpriority="high">' . "\n";
	}
}
add_action( 'wp_head', 'selfmaid_preload_logo', 2 );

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
 * Default items for the one-page menu. Used when no menu is assigned.
 * Values are section anchors, or full URLs (anything with a ":", e.g. mailto:).
 *
 * @return array label => anchor or URL.
 */
function selfmaid_default_menu_items() {
	return array(
		__( 'About', 'selfmaid' )    => 'about',
		__( 'Team', 'selfmaid' )     => 'team',
		__( 'Services', 'selfmaid' ) => 'services',
		__( 'Reviews', 'selfmaid' )  => 'reviews',
		__( 'Contact', 'selfmaid' )  => 'mailto:info@selfmaidcleaningservice.com',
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
	foreach ( selfmaid_default_menu_items() as $label => $target ) {
		$url = false !== strpos( $target, ':' ) ? $target : selfmaid_section_url( $target );
		printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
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
		'guarantee'   => '<svg viewBox="0 0 120 120" aria-hidden="true"><defs><path id="smSatTop" d="M29 60A31 31 0 0 1 91 60"/><path id="smSatBot" d="M20.5 60A39.5 39.5 0 0 0 99.5 60"/></defs><path d="M118.0 60.0L113.4 62.8L117.7 66.1L112.8 68.4L116.7 72.1L111.7 73.8L115.2 77.9L109.9 79.2L113.0 83.6L107.7 84.3L110.2 89.0L104.9 89.1L106.9 94.1L101.6 93.7L103.1 98.8L97.8 97.8L98.8 103.1L93.7 101.6L94.1 106.9L89.1 104.9L89.0 110.2L84.3 107.7L83.6 113.0L79.2 109.9L77.9 115.2L73.8 111.7L72.1 116.7L68.4 112.8L66.1 117.7L62.8 113.4L60.0 118.0L57.2 113.4L53.9 117.7L51.6 112.8L47.9 116.7L46.2 111.7L42.1 115.2L40.8 109.9L36.4 113.0L35.7 107.7L31.0 110.2L30.9 104.9L25.9 106.9L26.3 101.6L21.2 103.1L22.2 97.8L16.9 98.8L18.4 93.7L13.1 94.1L15.1 89.1L9.8 89.0L12.3 84.3L7.0 83.6L10.1 79.2L4.8 77.9L8.3 73.8L3.3 72.1L7.2 68.4L2.3 66.1L6.6 62.8L2.0 60.0L6.6 57.2L2.3 53.9L7.2 51.6L3.3 47.9L8.3 46.2L4.8 42.1L10.1 40.8L7.0 36.4L12.3 35.7L9.8 31.0L15.1 30.9L13.1 25.9L18.4 26.3L16.9 21.2L22.2 22.2L21.2 16.9L26.3 18.4L25.9 13.1L30.9 15.1L31.0 9.8L35.7 12.3L36.4 7.0L40.8 10.1L42.1 4.8L46.2 8.3L47.9 3.3L51.6 7.2L53.9 2.3L57.2 6.6L60.0 2.0L62.8 6.6L66.1 2.3L68.4 7.2L72.1 3.3L73.8 8.3L77.9 4.8L79.2 10.1L83.6 7.0L84.3 12.3L89.0 9.8L89.1 15.1L94.1 13.1L93.7 18.4L98.8 16.9L97.8 22.2L103.1 21.2L101.6 26.3L106.9 25.9L104.9 30.9L110.2 31.0L107.7 35.7L113.0 36.4L109.9 40.8L115.2 42.1L111.7 46.2L116.7 47.9L112.8 51.6L117.7 53.9L113.4 57.2Z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/><circle cx="60" cy="60" r="47.5" fill="currentColor"/><circle cx="60" cy="60" r="24" fill="#f1efe9"/><g font-family="Nunito Sans, Avenir, sans-serif" font-weight="800" fill="#f1efe9" text-anchor="middle"><text font-size="10.5" letter-spacing="1"><textPath href="#smSatTop" startOffset="50%">SATISFACTION</textPath></text><text font-size="10.5" letter-spacing="1"><textPath href="#smSatBot" startOffset="50%">GUARANTEED</textPath></text></g><path d="M24.0 55.8L25.1 58.5L28.0 58.7L25.7 60.6L26.5 63.4L24.0 61.8L21.5 63.4L22.3 60.6L20.0 58.7L22.9 58.5ZM96.0 55.8L97.1 58.5L100.0 58.7L97.7 60.6L98.5 63.4L96.0 61.8L93.5 63.4L94.3 60.6L92.0 58.7L94.9 58.5Z" fill="#f1efe9"/><text x="60" y="66.5" text-anchor="middle" font-family="Nunito Sans, Avenir, sans-serif" font-size="17" font-weight="900" letter-spacing="-.5" fill="currentColor">100%</text></svg>',
		'quality'     => '<svg viewBox="0 0 120 120" aria-hidden="true"><g fill="none" stroke="currentColor" stroke-width="4" stroke-linejoin="round"><path d="M54 14c3 22 10 30 32 34-22 4-29 12-32 34-3-22-10-30-32-34 22-4 29-12 32-34z"/><path d="M90 70c1.5 9 4.5 12.5 13 14-8.5 1.5-11.5 5-13 14-1.5-9-4.5-12.5-13-14 8.5-1.5 11.5-5 13-14z"/></g></svg>',
	);
	if ( isset( $icons[ $name ] ) ) {
		echo $icons[ $name ]; // phpcs:ignore WordPress.Security.EscapeOutput -- static markup.
	}
}

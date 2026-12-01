<?php
/**
 * SelfMaid theme functions.
 *
 * The site is a one-page layout (front-page.php). Almost every piece of copy,
 * every photo carousel and both quote forms are editable from
 * Appearance → Customize → "SelfMaid One-Pager". Testimonials and team members
 * are managed as their own post types in the WordPress admin menu.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SELFMAID_VERSION', '1.0.0' );
define( 'SELFMAID_DIR', get_template_directory() );
define( 'SELFMAID_URI', get_template_directory_uri() );

/**
 * Asset version = the file's last-modified time, so every deploy that changes
 * a CSS/JS file gets a new URL and browsers/caches can't serve the old one.
 *
 * @param string $rel Path relative to the theme folder.
 * @return string
 */
function selfmaid_asset_ver( $rel ) {
	$file = SELFMAID_DIR . '/' . $rel;
	return file_exists( $file ) ? (string) filemtime( $file ) : SELFMAID_VERSION;
}

require SELFMAID_DIR . '/inc/defaults.php';
require SELFMAID_DIR . '/inc/template-helpers.php';
require SELFMAID_DIR . '/inc/customizer.php';
require SELFMAID_DIR . '/inc/post-types.php';
require SELFMAID_DIR . '/inc/forms.php';

/**
 * Theme setup.
 */
function selfmaid_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 600,
			'width'       => 600,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_image_size( 'selfmaid-slide', 1200, 960, true );
	add_image_size( 'selfmaid-team', 480, 480, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu (header)', 'selfmaid' ),
			'footer'  => __( 'Footer Menu', 'selfmaid' ),
		)
	);
}
add_action( 'after_setup_theme', 'selfmaid_setup' );

/**
 * Enqueue styles and scripts.
 */
function selfmaid_assets() {
	wp_enqueue_style( 'selfmaid-fonts', 'https://fonts.googleapis.com/css2?family=Bangers&family=Nunito+Sans:wght@400;600;700;800&display=swap', array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
	wp_enqueue_style( 'selfmaid-style', get_stylesheet_uri(), array(), selfmaid_asset_ver( 'style.css' ) );
	wp_enqueue_style( 'selfmaid-main', SELFMAID_URI . '/assets/css/main.css', array( 'selfmaid-style' ), selfmaid_asset_ver( 'assets/css/main.css' ) );
	wp_enqueue_script( 'selfmaid-main', SELFMAID_URI . '/assets/js/main.js', array(), selfmaid_asset_ver( 'assets/js/main.js' ), true );
	wp_localize_script(
		'selfmaid-main',
		'SelfMaid',
		array(
			'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
			'introEnabled' => (bool) selfmaid_mod( 'intro_enabled' ) && is_front_page(),
			'introOnce'    => (bool) selfmaid_mod( 'intro_once' ),
			'logo'         => selfmaid_logo_url(),
			'i18n'         => array(
				'sending' => __( 'Sending…', 'selfmaid' ),
				'error'   => __( 'Something went wrong. Please call or email us instead.', 'selfmaid' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'selfmaid_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function selfmaid_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'selfmaid_resource_hints', 10, 2 );

/**
 * Runs before first paint: marks that JS is on (so the intro overlay may show)
 * and skips the intro when it was already played this session.
 */
function selfmaid_head_script() {
	$once = selfmaid_mod( 'intro_once' ) ? 'true' : 'false';
	$on   = ( selfmaid_mod( 'intro_enabled' ) && is_front_page() ) ? 'true' : 'false';
	?>
	<script>
	(function(d){var h=d.documentElement;h.className+=' js';
	var on=<?php echo $on; // phpcs:ignore WordPress.Security.EscapeOutput ?>,once=<?php echo $once; // phpcs:ignore WordPress.Security.EscapeOutput ?>,seen=false;
	try{seen=once&&sessionStorage.getItem('selfmaidIntro')==='1';}catch(e){}
	if(!on||seen||/[?&]customize_changeset_uuid=/.test(location.search)){h.className+=' sm-no-intro';}else{h.className+=' sm-intro-active';}
	})(document);
	</script>
	<?php
}
add_action( 'wp_head', 'selfmaid_head_script', 1 );

/**
 * Favicon fallback when no Site Icon is set in the Customizer.
 */
function selfmaid_favicon() {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" type="image/png" href="' . esc_url( SELFMAID_URI . '/assets/img/favicon.png' ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'selfmaid_favicon' );

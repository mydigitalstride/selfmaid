<?php
/**
 * 404 template.
 */
get_header();
?>

<h1><?php esc_html_e( 'Page not found', 'digitalstride' ); ?></h1>
<p><?php esc_html_e( 'Sorry, that page does not exist.', 'digitalstride' ); ?></p>
<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'digitalstride' ); ?></a></p>

<?php
get_footer();

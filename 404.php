<?php
/**
 * 404 template.
 */
get_header();
?>
<div class="sm-container sm-page">

<h1><?php esc_html_e( 'Page not found', 'selfmaid' ); ?></h1>
<p><?php esc_html_e( 'Sorry, that page does not exist.', 'selfmaid' ); ?></p>
<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'selfmaid' ); ?></a></p>

</div>

<?php
get_footer();

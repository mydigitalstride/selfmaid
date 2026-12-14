<?php
/**
 * Customizer: Appearance → Customize → "SelfMaid One-Pager".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a comma-separated list of attachment IDs.
 *
 * @param string $value Raw value.
 * @return string
 */
function selfmaid_sanitize_ids( $value ) {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
	return implode( ',', array_unique( $ids ) );
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Raw value.
 * @return bool
 */
function selfmaid_sanitize_checkbox( $value ) {
	return ( true === $value || '1' === $value || 1 === $value || 'true' === $value );
}

/**
 * Sanitize a list of email addresses into "a@x.com, b@y.com".
 *
 * @param string $value Raw value.
 * @return string
 */
function selfmaid_sanitize_emails( $value ) {
	return implode( ', ', selfmaid_parse_emails( $value ) );
}

/**
 * Sanitize the default quote tab.
 *
 * @param string $value Raw value.
 * @return string
 */
function selfmaid_sanitize_tab( $value ) {
	return in_array( $value, array( 'residential', 'commercial' ), true ) ? $value : 'residential';
}

/**
 * Register settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function selfmaid_customize_register( $wp_customize ) {

	/**
	 * Multi-image picker: choose, drag to reorder and remove photos.
	 * Stores attachment IDs as a comma-separated string.
	 */
	if ( ! class_exists( 'SelfMaid_Gallery_Control' ) ) :
	class SelfMaid_Gallery_Control extends WP_Customize_Control { // phpcs:ignore Generic.Classes.OpeningBraceSameLine
		/**
		 * Control type.
		 *
		 * @var string
		 */
		public $type = 'selfmaid-gallery';

		/**
		 * Load control script.
		 */
		public function enqueue() {
			wp_enqueue_media();
			wp_enqueue_script( 'selfmaid-customizer-gallery', SELFMAID_URI . '/assets/js/customizer-gallery.js', array( 'jquery', 'jquery-ui-sortable', 'customize-controls' ), selfmaid_asset_ver( 'assets/js/customizer-gallery.js' ), true );
			wp_enqueue_style( 'selfmaid-customizer-gallery', SELFMAID_URI . '/assets/css/customizer.css', array(), selfmaid_asset_ver( 'assets/css/customizer.css' ) );
		}

		/**
		 * Control markup.
		 */
		public function render_content() {
			$ids = array_filter( array_map( 'absint', explode( ',', (string) $this->value() ) ) );
			?>
			<span class="customize-control-title"><?php echo esc_html( $this->label ); ?></span>
			<?php if ( $this->description ) : ?>
				<span class="description customize-control-description"><?php echo esc_html( $this->description ); ?></span>
			<?php endif; ?>
			<div class="selfmaid-gallery">
				<ul class="selfmaid-gallery__list">
					<?php foreach ( $ids as $id ) : ?>
						<?php $thumb = wp_get_attachment_image_url( $id, 'thumbnail' ); ?>
						<?php if ( $thumb ) : ?>
							<li data-id="<?php echo esc_attr( $id ); ?>"><img src="<?php echo esc_url( $thumb ); ?>" alt=""><button type="button" class="selfmaid-gallery__remove" aria-label="<?php esc_attr_e( 'Remove', 'selfmaid' ); ?>">&times;</button></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
				<p class="selfmaid-gallery__empty"<?php echo $ids ? ' hidden' : ''; ?>><?php esc_html_e( 'Showing placeholder images. Add your photos:', 'selfmaid' ); ?></p>
				<input type="hidden" class="selfmaid-gallery__input" <?php $this->link(); ?> value="<?php echo esc_attr( implode( ',', $ids ) ); ?>">
				<button type="button" class="button selfmaid-gallery__add"><?php esc_html_e( 'Add / choose photos', 'selfmaid' ); ?></button>
				<button type="button" class="button-link selfmaid-gallery__clear"><?php esc_html_e( 'Remove all', 'selfmaid' ); ?></button>
				<p class="description"><?php esc_html_e( 'Drag thumbnails to change the order.', 'selfmaid' ); ?></p>
			</div>
			<?php
		}
	}
	endif;

	$wp_customize->add_panel(
		'selfmaid',
		array(
			'title'    => __( 'SelfMaid One-Pager', 'selfmaid' ),
			'priority' => 20,
		)
	);

	$sections = array(
		'selfmaid_intro'        => __( 'Intro Bubble Animation', 'selfmaid' ),
		'selfmaid_hero'         => __( 'Header / Hero', 'selfmaid' ),
		'selfmaid_services'     => __( 'Residential & Commercial', 'selfmaid' ),
		'selfmaid_quote'        => __( 'Quote Forms', 'selfmaid' ),
		'selfmaid_awards'       => __( 'Awards', 'selfmaid' ),
		'selfmaid_story'        => __( 'Our Story', 'selfmaid' ),
		'selfmaid_team'         => __( 'Our Team', 'selfmaid' ),
		'selfmaid_difference'   => __( 'The SelfMaid Difference', 'selfmaid' ),
		'selfmaid_testimonials' => __( 'Client Testimonials', 'selfmaid' ),
		'selfmaid_footer'       => __( 'Footer & Contact Info', 'selfmaid' ),
	);
	$i = 10;
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title'    => $title,
				'panel'    => 'selfmaid',
				'priority' => $i,
			)
		);
		$i += 10;
	}

	$field_help = __( "One field per line:\nLabel | type | required | half | Option 1, Option 2\n\nTypes: text, email, tel, number, date, textarea, select, radio, checkbox.\n\"required\", \"half\" (half width) and \"third\" (one-third width) are optional. Options are only for select, radio and checkbox. Reorder lines to reorder fields; delete a line to remove a field.", 'selfmaid' );

	// key => [ section, type, label, description ].
	$fields = array(
		'intro_enabled'        => array( 'selfmaid_intro', 'checkbox', __( 'Play the foam bubble intro', 'selfmaid' ) ),
		'intro_once'           => array( 'selfmaid_intro', 'checkbox', __( 'Only once per visit (not on every reload)', 'selfmaid' ) ),

		'hero_headline'        => array( 'selfmaid_hero', 'text', __( 'Headline', 'selfmaid' ) ),
		'hero_button'          => array( 'selfmaid_hero', 'text', __( 'Button text', 'selfmaid' ) ),

		'res_title'            => array( 'selfmaid_services', 'text', __( 'Residential: title', 'selfmaid' ) ),
		'res_gallery'          => array( 'selfmaid_services', 'gallery', __( 'Residential: carousel photos', 'selfmaid' ) ),
		'res_link'             => array( 'selfmaid_services', 'text', __( 'Residential: link text', 'selfmaid' ) ),
		'com_title'            => array( 'selfmaid_services', 'text', __( 'Commercial: title', 'selfmaid' ) ),
		'com_gallery'          => array( 'selfmaid_services', 'gallery', __( 'Commercial: carousel photos', 'selfmaid' ) ),
		'com_link'             => array( 'selfmaid_services', 'text', __( 'Commercial: link text', 'selfmaid' ) ),

		'quote_heading'        => array( 'selfmaid_quote', 'textarea', __( 'Heading', 'selfmaid' ) ),
		'quote_text'           => array( 'selfmaid_quote', 'textarea', __( 'Intro text', 'selfmaid' ) ),
		'quote_default_tab'    => array( 'selfmaid_quote', 'tab', __( 'Form shown first', 'selfmaid' ) ),
		'quote_fields_res'     => array( 'selfmaid_quote', 'fields', __( 'Residential form fields', 'selfmaid' ), $field_help ),
		'quote_fields_com'     => array( 'selfmaid_quote', 'fields', __( 'Commercial form fields', 'selfmaid' ), $field_help ),
		'quote_submit'         => array( 'selfmaid_quote', 'text', __( 'Submit button text', 'selfmaid' ) ),
		'quote_success'        => array( 'selfmaid_quote', 'textarea', __( 'Thank-you message', 'selfmaid' ) ),
		'quote_email'          => array( 'selfmaid_quote', 'emails', __( 'Send requests to (emails)', 'selfmaid' ), __( 'One or more email addresses, separated by commas, e.g. info@selfmaidcleaningservice.com, office@example.com. Leave blank to use info@selfmaidcleaningservice.com. Every request is also blind-copied to results@mydigitalstride.com and saved under "Quote Requests" in the admin menu.', 'selfmaid' ) ),
		'quote_shortcode_res'  => array( 'selfmaid_quote', 'text', __( 'Optional: residential form plugin shortcode', 'selfmaid' ), __( 'Paste a shortcode from WPForms, Gravity Forms, Contact Form 7, etc. to use that form instead of the built-in one.', 'selfmaid' ) ),
		'quote_shortcode_com'  => array( 'selfmaid_quote', 'text', __( 'Optional: commercial form plugin shortcode', 'selfmaid' ) ),

		'awards_heading'       => array( 'selfmaid_awards', 'text', __( 'Heading', 'selfmaid' ) ),
		'awards_gallery'       => array( 'selfmaid_awards', 'gallery', __( 'Award badges', 'selfmaid' ) ),

		'story_heading'        => array( 'selfmaid_story', 'text', __( 'Heading', 'selfmaid' ) ),
		'story_text'           => array( 'selfmaid_story', 'textarea', __( 'Story text (blank line = new paragraph)', 'selfmaid' ) ),
		'story_gallery'        => array( 'selfmaid_story', 'gallery', __( 'Carousel photos', 'selfmaid' ) ),

		'team_heading'         => array( 'selfmaid_team', 'text', __( 'Heading', 'selfmaid' ), __( 'Add, edit and reorder people under "Team Members" in the admin menu.', 'selfmaid' ) ),

		'diff_heading'         => array( 'selfmaid_difference', 'text', __( 'Heading', 'selfmaid' ) ),
		'diff_1'               => array( 'selfmaid_difference', 'text', __( 'Item 1 (paw icon)', 'selfmaid' ) ),
		'diff_2'               => array( 'selfmaid_difference', 'text', __( 'Item 2 (organic icon)', 'selfmaid' ) ),
		'diff_3'               => array( 'selfmaid_difference', 'text', __( 'Item 3 (100% seal icon)', 'selfmaid' ) ),
		'diff_4'               => array( 'selfmaid_difference', 'text', __( 'Item 4 (sparkle icon)', 'selfmaid' ) ),
		'diff_button'          => array( 'selfmaid_difference', 'text', __( 'Button text', 'selfmaid' ) ),

		'testimonials_heading' => array( 'selfmaid_testimonials', 'text', __( 'Heading', 'selfmaid' ), __( 'Add, edit and reorder reviews under "Testimonials" in the admin menu.', 'selfmaid' ) ),

		'phone'                => array( 'selfmaid_footer', 'text', __( 'Phone (header & footer)', 'selfmaid' ) ),
		'email'                => array( 'selfmaid_footer', 'email', __( 'Email (header & footer)', 'selfmaid' ) ),
		'facebook'             => array( 'selfmaid_footer', 'url', __( 'Facebook URL', 'selfmaid' ) ),
		'instagram'            => array( 'selfmaid_footer', 'url', __( 'Instagram URL', 'selfmaid' ) ),
	);

	$defaults = selfmaid_defaults();

	foreach ( $fields as $key => $f ) {
		list( $section, $type, $label ) = $f;
		$description                    = isset( $f[3] ) ? $f[3] : '';

		switch ( $type ) {
			case 'checkbox':
				$sanitize = 'selfmaid_sanitize_checkbox';
				break;
			case 'gallery':
				$sanitize = 'selfmaid_sanitize_ids';
				break;
			case 'textarea':
			case 'fields':
				$sanitize = 'sanitize_textarea_field';
				break;
			case 'email':
				$sanitize = 'sanitize_email';
				break;
			case 'emails':
				$sanitize = 'selfmaid_sanitize_emails';
				break;
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'tab':
				$sanitize = 'selfmaid_sanitize_tab';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}

		$setting_id = 'selfmaid_' . $key;
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);

		$args = array(
			'section'     => $section,
			'label'       => $label,
			'description' => $description,
		);

		if ( 'gallery' === $type ) {
			$wp_customize->add_control( new SelfMaid_Gallery_Control( $wp_customize, $setting_id, $args ) );
			continue;
		}
		if ( 'tab' === $type ) {
			$args['type']    = 'radio';
			$args['choices'] = array(
				'commercial'  => __( 'Commercial', 'selfmaid' ),
				'residential' => __( 'Residential', 'selfmaid' ),
			);
		} elseif ( 'fields' === $type ) {
			$args['type']        = 'textarea';
			$args['input_attrs'] = array(
				'rows'  => 10,
				'style' => 'font-family:monospace;font-size:12px;white-space:pre;',
			);
		} elseif ( 'emails' === $type ) {
			$args['type']        = 'textarea';
			$args['input_attrs'] = array( 'rows' => 3 );
		} else {
			$args['type'] = $type;
		}
		$wp_customize->add_control( $setting_id, $args );
	}
}
add_action( 'customize_register', 'selfmaid_customize_register' );

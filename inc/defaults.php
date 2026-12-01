<?php
/**
 * Default content for every Customizer setting.
 *
 * Everything here can be changed in Appearance → Customize → SelfMaid One-Pager.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default form field definitions.
 *
 * One field per line:  Label | type | required | half | Option A, Option B
 * Types: text, email, tel, number, date, textarea, select, radio, checkbox.
 */
function selfmaid_default_fields( $type ) {
	if ( 'commercial' === $type ) {
		return implode(
			"\n",
			array(
				'Business Name | text | required',
				'First Name | text | required | half',
				'Last Name | text | required | half',
				'Email | email | required | half',
				'Phone | tel | required | half',
				'Business Address | text | required',
				'Type of Space | select | half | Office, Salon / Spa, Retail, Medical / Dental, Other',
				'Cleaning Frequency | select | half | One-Time, Weekly, Bi-Weekly, Monthly',
				'Comments | textarea',
			)
		);
	}
	return implode(
		"\n",
		array(
			'First Name | text | required | half',
			'Last Name | text | required | half',
			'Email | email | required',
			'Address | text | required',
			'Phone | tel | required',
			'Home Size | select | half | Studio / 1 Bedroom, 2 Bedrooms, 3 Bedrooms, 4+ Bedrooms',
			'Service Type | select | half | Standard Clean, Deep Clean, Move-In / Move-Out, Recurring Service',
			'Comments | textarea',
		)
	);
}

/**
 * All theme_mod defaults.
 *
 * @return array
 */
function selfmaid_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}
	$defaults = array(
		// Intro animation.
		'intro_enabled'          => true,
		'intro_once'             => true,

		// Hero.
		'hero_headline'          => "Let's bring the sparkle back to your space!",
		'hero_button'            => 'Get a Free Quote',

		// Services split.
		'res_title'              => 'Residential',
		'res_link'               => 'Request a Residential Estimate',
		'res_gallery'            => '',
		'com_title'              => 'Commercial',
		'com_link'               => 'Request a Commercial Estimate',
		'com_gallery'            => '',

		// Quote form.
		'quote_heading'          => "Get your free cleaning quote\nfrom the best choice in cleaning!",
		'quote_text'             => 'Request a fast, no-obligation estimate today and see why York trust SelfMaid Cleaning to keep their spaces sparkling clean and tidy.',
		'quote_default_tab'      => 'commercial',
		'quote_submit'           => 'Submit for your Free Quote',
		'quote_success'          => "Thank you! We've received your request and will be in touch shortly with your free quote.",
		'quote_email'            => '',
		'quote_fields_res'       => selfmaid_default_fields( 'residential' ),
		'quote_fields_com'       => selfmaid_default_fields( 'commercial' ),
		'quote_shortcode_res'    => '',
		'quote_shortcode_com'    => '',

		// Awards.
		'awards_heading'         => 'Best Choice in Cleaning 4 Years and Running...',
		'awards_gallery'         => '',

		// Story.
		'story_heading'          => 'Our Story',
		'story_text'             => "At SelfMaid Cleaning, we believe inviting someone into your home requires complete trust. Founded right here in York, PA, we started with a simple mission: to deliver dependable, detail-oriented cleaning services with the personal accountability that only a local small business can provide.\n\nWhen you book with us, you aren't just another appointment on a corporate spreadsheet. You're a neighbor. We treat your home, pets, and belongings with genuine respect, showing up on time and leaving every space fresh, sanitized, and ready for you to relax.",
		'story_gallery'          => '',

		// Team.
		'team_heading'           => 'Our Team',

		// Difference.
		'diff_heading'           => 'The SelfMaid Difference',
		'diff_1'                 => 'Pet-Friendly',
		'diff_2'                 => 'Organic Solutions',
		'diff_3'                 => 'Customer Satisfaction',
		'diff_4'                 => 'Quality Service',
		'diff_button'            => 'Get a Free Estimate',

		// Testimonials.
		'testimonials_heading'   => 'Client Testimonials',

		// Footer / contact.
		'hours'                  => "Monday - Friday\n9:00 am to 6:00 pm\nSaturday - Sunday\n9:00 am to 12 noon",
		'address'                => "123 Anywhere St.\nAny City, ST 12345",
		'phone'                  => '(123) 456-7890',
		'email'                  => 'hello@reallygreatsite.com',
		'facebook'               => '#',
		'instagram'              => '#',
	);
	return $defaults;
}

/**
 * Get a theme mod with the theme's default.
 *
 * @param string $key Setting key (without prefix).
 * @return mixed
 */
function selfmaid_mod( $key ) {
	$defaults = selfmaid_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'selfmaid_' . $key, $default );
}

/**
 * Placeholder images used until real photos are chosen in the Customizer.
 *
 * @param string $gallery Gallery key.
 * @return array[] List of [ src, alt ].
 */
function selfmaid_placeholder_images( $gallery ) {
	$base = SELFMAID_URI . '/assets/img/placeholders/';
	$sets = array(
		'res_gallery'    => array( 'residential-1', 'residential-2', 'residential-3' ),
		'com_gallery'    => array( 'commercial-1', 'commercial-2', 'commercial-3' ),
		'story_gallery'  => array( 'story-1', 'story-2', 'story-3' ),
		'awards_gallery' => array( 'award-2022', 'award-2023', 'award-2024', 'award-2025' ),
	);
	$out = array();
	if ( isset( $sets[ $gallery ] ) ) {
		foreach ( $sets[ $gallery ] as $file ) {
			$out[] = array(
				'src' => $base . $file . '.svg',
				'alt' => ucwords( str_replace( '-', ' ', $file ) ) . ' placeholder',
			);
		}
	}
	return $out;
}

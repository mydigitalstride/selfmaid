<?php
/**
 * Post types: Testimonials, Team Members and Quote Requests.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register post types.
 */
function selfmaid_register_post_types() {
	register_post_type(
		'sm_testimonial',
		array(
			'labels'          => array(
				'name'          => __( 'Testimonials', 'selfmaid' ),
				'singular_name' => __( 'Testimonial', 'selfmaid' ),
				'add_new_item'  => __( 'Add New Testimonial', 'selfmaid' ),
				'edit_item'     => __( 'Edit Testimonial', 'selfmaid' ),
				'enter_title'   => __( 'Client name', 'selfmaid' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-format-quote',
			'menu_position'   => 21,
			'supports'        => array( 'title', 'editor', 'page-attributes' ),
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'sm_team',
		array(
			'labels'          => array(
				'name'               => __( 'Team Members', 'selfmaid' ),
				'singular_name'      => __( 'Team Member', 'selfmaid' ),
				'add_new_item'       => __( 'Add New Team Member', 'selfmaid' ),
				'edit_item'          => __( 'Edit Team Member', 'selfmaid' ),
				'featured_image'     => __( 'Photo', 'selfmaid' ),
				'set_featured_image' => __( 'Set photo', 'selfmaid' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_rest'    => true,
			'menu_icon'       => 'dashicons-groups',
			'menu_position'   => 22,
			'supports'        => array( 'title', 'thumbnail', 'page-attributes' ),
			'capability_type' => 'post',
		)
	);

	register_post_type(
		'sm_quote',
		array(
			'labels'          => array(
				'name'          => __( 'Quote Requests', 'selfmaid' ),
				'singular_name' => __( 'Quote Request', 'selfmaid' ),
				'edit_item'     => __( 'Quote Request', 'selfmaid' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => 'dashicons-email-alt',
			'menu_position'   => 23,
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);

	register_post_meta(
		'sm_testimonial',
		'_sm_rating',
		array(
			'type'              => 'integer',
			'single'            => true,
			'default'           => 5,
			'sanitize_callback' => 'absint',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
	register_post_meta(
		'sm_team',
		'_sm_role',
		array(
			'type'              => 'string',
			'single'            => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => function () {
				return current_user_can( 'edit_posts' );
			},
		)
	);
}
add_action( 'init', 'selfmaid_register_post_types' );

/**
 * Meta boxes.
 */
function selfmaid_meta_boxes() {
	add_meta_box( 'sm_rating', __( 'Star rating', 'selfmaid' ), 'selfmaid_rating_box', 'sm_testimonial', 'side' );
	add_meta_box( 'sm_role', __( 'Role / title', 'selfmaid' ), 'selfmaid_role_box', 'sm_team', 'side', 'high' );
}
add_action( 'add_meta_boxes', 'selfmaid_meta_boxes' );

/**
 * Rating meta box.
 *
 * @param WP_Post $post Post.
 */
function selfmaid_rating_box( $post ) {
	wp_nonce_field( 'selfmaid_meta', 'selfmaid_meta_nonce' );
	$rating = get_post_meta( $post->ID, '_sm_rating', true );
	$rating = $rating ? (int) $rating : 5;
	echo '<select name="sm_rating" style="width:100%">';
	for ( $i = 5; $i >= 1; $i-- ) {
		printf( '<option value="%1$d"%2$s>%3$s</option>', (int) $i, selected( $rating, $i, false ), esc_html( str_repeat( '★', $i ) ) );
	}
	echo '</select><p class="description">' . esc_html__( 'Use the Order field (Page Attributes) to change the display order.', 'selfmaid' ) . '</p>';
}

/**
 * Role meta box.
 *
 * @param WP_Post $post Post.
 */
function selfmaid_role_box( $post ) {
	wp_nonce_field( 'selfmaid_meta', 'selfmaid_meta_nonce' );
	printf(
		'<input type="text" name="sm_role" value="%s" placeholder="%s" style="width:100%%">',
		esc_attr( get_post_meta( $post->ID, '_sm_role', true ) ),
		esc_attr__( 'e.g. Owner', 'selfmaid' )
	);
	echo '<p class="description">' . esc_html__( 'The title is the name. Set the photo with "Photo" below. Use the Order field to change position.', 'selfmaid' ) . '</p>';
}

/**
 * Save meta boxes.
 *
 * @param int $post_id Post ID.
 */
function selfmaid_save_meta( $post_id ) {
	if ( ! isset( $_POST['selfmaid_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['selfmaid_meta_nonce'] ) ), 'selfmaid_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( isset( $_POST['sm_rating'] ) ) {
		update_post_meta( $post_id, '_sm_rating', max( 1, min( 5, absint( $_POST['sm_rating'] ) ) ) );
	}
	if ( isset( $_POST['sm_role'] ) ) {
		update_post_meta( $post_id, '_sm_role', sanitize_text_field( wp_unslash( $_POST['sm_role'] ) ) );
	}
}
add_action( 'save_post_sm_testimonial', 'selfmaid_save_meta' );
add_action( 'save_post_sm_team', 'selfmaid_save_meta' );

/**
 * Testimonials for the front page (placeholders until real ones are added).
 *
 * @return array[] [ quote, name, rating ].
 */
function selfmaid_get_testimonials() {
	$posts = get_posts(
		array(
			'post_type'      => 'sm_testimonial',
			'posts_per_page' => 30,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
	$out   = array();
	foreach ( $posts as $p ) {
		$rating = (int) get_post_meta( $p->ID, '_sm_rating', true );
		$out[]  = array(
			'quote'  => wp_strip_all_tags( $p->post_content ),
			'name'   => get_the_title( $p ),
			'rating' => $rating ? $rating : 5,
		);
	}
	if ( $out ) {
		return $out;
	}
	$sample = 'Boost your product and service\'s credibility by adding testimonials from your clients. People love recommendations so feedback from others who\'ve tried it is invaluable.';
	foreach ( array( 'Powell Finwood', 'Ingrid Correa', 'Hannah Elmore', 'Jordan Reyes' ) as $name ) {
		$out[] = array(
			'quote'  => $sample,
			'name'   => $name,
			'rating' => 5,
		);
	}
	return $out;
}

/**
 * Team members for the front page (placeholders until real ones are added).
 *
 * @return array[] [ name, role, img ].
 */
function selfmaid_get_team() {
	$posts = get_posts(
		array(
			'post_type'      => 'sm_team',
			'posts_per_page' => 40,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);
	$out   = array();
	foreach ( $posts as $p ) {
		$out[] = array(
			'name' => get_the_title( $p ),
			'role' => get_post_meta( $p->ID, '_sm_role', true ),
			'img'  => get_the_post_thumbnail( $p, 'selfmaid-team', array( 'loading' => 'lazy' ) ),
		);
	}
	if ( $out ) {
		return $out;
	}
	return array(
		array(
			'name' => 'Meredith',
			'role' => 'Owner',
			'img'  => '',
		),
		array(
			'name' => '',
			'role' => '',
			'img'  => '',
		),
		array(
			'name' => '',
			'role' => '',
			'img'  => '',
		),
		array(
			'name' => '',
			'role' => '',
			'img'  => '',
		),
	);
}

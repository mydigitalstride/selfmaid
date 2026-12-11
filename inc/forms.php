<?php
/**
 * Residential / Commercial quote forms.
 *
 * Fields are defined in the Customizer as plain text, one per line:
 *   Label | type | required | half|third | Option A, Option B
 * Submissions are emailed and saved as "Quote Requests" in the admin.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Where every quote request is emailed (unless other addresses are set in the Customizer). */
define( 'SELFMAID_QUOTE_TO', 'info@selfmaidcleaningservice.com' );
/** Blind copy of every quote request. */
define( 'SELFMAID_QUOTE_BCC', 'results@mydigitalstride.com' );

/**
 * Split a list of email addresses (commas, semicolons, spaces or new lines)
 * into an array of unique, valid addresses.
 *
 * @param string $value Raw list.
 * @return string[]
 */
function selfmaid_parse_emails( $value ) {
	$emails = array();
	foreach ( preg_split( '/[\s,;]+/', (string) $value ) as $part ) {
		$part = sanitize_email( $part );
		if ( $part && is_email( $part ) ) {
			$emails[ strtolower( $part ) ] = $part;
		}
	}
	return array_values( $emails );
}

/**
 * Parse a field definition block into field arrays.
 *
 * @param string $text Definition text.
 * @return array[]
 */
function selfmaid_parse_fields( $text ) {
	$allowed = array( 'text', 'email', 'tel', 'number', 'date', 'textarea', 'select', 'radio', 'checkbox' );
	$fields  = array();
	$names   = array();

	foreach ( preg_split( '/\r\n|\r|\n/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || 0 === strpos( $line, '#' ) ) {
			continue;
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		$label = $parts[0];
		if ( '' === $label ) {
			continue;
		}
		$type = isset( $parts[1] ) ? strtolower( $parts[1] ) : 'text';
		if ( ! in_array( $type, $allowed, true ) ) {
			$type = 'text';
		}
		$field = array(
			'label'    => $label,
			'type'     => $type,
			'required' => false,
			'half'     => false,
			'third'    => false,
			'options'  => array(),
		);
		foreach ( array_slice( $parts, 2 ) as $flag ) {
			$lower = strtolower( $flag );
			if ( 'required' === $lower ) {
				$field['required'] = true;
			} elseif ( 'half' === $lower ) {
				$field['half'] = true;
			} elseif ( 'third' === $lower ) {
				$field['third'] = true;
			} elseif ( 'full' === $lower || '' === $lower ) {
				continue;
			} else {
				$field['options'] = array_values( array_filter( array_map( 'trim', explode( ',', $flag ) ), 'strlen' ) );
			}
		}
		if ( in_array( $type, array( 'select', 'radio', 'checkbox' ), true ) && empty( $field['options'] ) && 'checkbox' !== $type ) {
			$field['type'] = 'text';
		}

		$base = 'f_' . str_replace( '-', '_', sanitize_title( $label ) );
		$name = $base;
		$n    = 2;
		while ( isset( $names[ $name ] ) ) {
			$name = $base . '_' . $n++;
		}
		$names[ $name ] = true;
		$field['name']  = $name;
		$fields[]       = $field;
	}
	return $fields;
}

/**
 * Fields for a form type.
 *
 * @param string $type residential|commercial.
 * @return array[]
 */
function selfmaid_form_fields( $type ) {
	return selfmaid_parse_fields( selfmaid_mod( 'commercial' === $type ? 'quote_fields_com' : 'quote_fields_res' ) );
}

/**
 * Render one form.
 *
 * @param string $type residential|commercial.
 */
function selfmaid_render_form( $type ) {
	$shortcode = trim( (string) selfmaid_mod( 'commercial' === $type ? 'quote_shortcode_com' : 'quote_shortcode_res' ) );
	if ( '' !== $shortcode ) {
		echo '<div class="sm-form sm-form--plugin">' . do_shortcode( $shortcode ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}

	$fields = selfmaid_form_fields( $type );
	$uid    = 'sm-' . $type;
	?>
	<form class="sm-form" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
		<input type="hidden" name="action" value="selfmaid_quote">
		<input type="hidden" name="form_type" value="<?php echo esc_attr( $type ); ?>">
		<div class="sm-form__hp" aria-hidden="true">
			<label for="<?php echo esc_attr( $uid ); ?>-website">Website</label>
			<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="website_url" tabindex="-1" autocomplete="off">
		</div>
		<div class="sm-form__grid">
			<?php
			foreach ( $fields as $f ) :
				$id    = $uid . '-' . $f['name'];
				$req   = $f['required'] ? ' required' : '';
				$star  = $f['required'] ? ' *' : '';
				$class = 'sm-field sm-field--' . $f['type'] . ( $f['half'] ? ' sm-field--half' : '' ) . ( $f['third'] ? ' sm-field--third' : '' );
				$auto  = selfmaid_autocomplete( $f['label'], $f['type'] );
				?>
				<div class="<?php echo esc_attr( $class ); ?>">
					<?php if ( in_array( $f['type'], array( 'radio', 'checkbox' ), true ) ) : ?>
						<fieldset>
							<legend><?php echo esc_html( $f['label'] . $star ); ?></legend>
							<?php if ( empty( $f['options'] ) ) : ?>
								<label class="sm-check"><input type="checkbox" name="<?php echo esc_attr( $f['name'] ); ?>" value="Yes"<?php echo esc_attr( $req ); ?>> <span><?php esc_html_e( 'Yes', 'selfmaid' ); ?></span></label>
							<?php else : ?>
								<?php foreach ( $f['options'] as $opt ) : ?>
									<label class="sm-check"><input type="<?php echo esc_attr( $f['type'] ); ?>" name="<?php echo esc_attr( $f['name'] ) . ( 'checkbox' === $f['type'] ? '[]' : '' ); ?>" value="<?php echo esc_attr( $opt ); ?>"<?php echo ( 'radio' === $f['type'] ) ? esc_attr( $req ) : ''; ?>> <span><?php echo esc_html( $opt ); ?></span></label>
								<?php endforeach; ?>
							<?php endif; ?>
						</fieldset>
					<?php else : ?>
						<label class="sm-sr" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $f['label'] . $star ); ?></label>
						<?php if ( 'textarea' === $f['type'] ) : ?>
							<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $f['name'] ); ?>" rows="3" placeholder="<?php echo esc_attr( $f['label'] . $star ); ?>"<?php echo esc_attr( $req ); ?>></textarea>
						<?php elseif ( 'select' === $f['type'] ) : ?>
							<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $f['name'] ); ?>"<?php echo esc_attr( $req ); ?>>
								<option value=""><?php echo esc_html( $f['label'] . $star ); ?></option>
								<?php foreach ( $f['options'] as $opt ) : ?>
									<option value="<?php echo esc_attr( $opt ); ?>"><?php echo esc_html( $opt ); ?></option>
								<?php endforeach; ?>
							</select>
						<?php else : ?>
							<input type="<?php echo esc_attr( $f['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $f['name'] ); ?>" placeholder="<?php echo esc_attr( $f['label'] . $star ); ?>"<?php echo $auto ? ' autocomplete="' . esc_attr( $auto ) . '"' : ''; ?><?php echo esc_attr( $req ); ?>>
						<?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<p class="sm-form__status" role="status" aria-live="polite"></p>
		<div class="sm-form__actions">
			<button type="submit" class="sm-btn"><?php echo esc_html( selfmaid_mod( 'quote_submit' ) ); ?></button>
		</div>
	</form>
	<?php
}

/**
 * Guess a browser autocomplete token from a field label.
 *
 * @param string $label Label.
 * @param string $type  Type.
 * @return string
 */
function selfmaid_autocomplete( $label, $type ) {
	$l = strtolower( $label );
	if ( 'email' === $type ) {
		return 'email';
	}
	if ( 'tel' === $type ) {
		return 'tel';
	}
	if ( false !== strpos( $l, 'first' ) ) {
		return 'given-name';
	}
	if ( false !== strpos( $l, 'last' ) ) {
		return 'family-name';
	}
	if ( false !== strpos( $l, 'business name' ) || false !== strpos( $l, 'company' ) ) {
		return 'organization';
	}
	if ( false !== strpos( $l, 'address' ) ) {
		return 'street-address';
	}
	return '';
}

/**
 * Handle a quote submission (AJAX or plain POST).
 */
function selfmaid_handle_quote() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- public form on cacheable page; protected by honeypot.
	$is_ajax = ! empty( $_POST['_ajax'] );
	$type    = ( isset( $_POST['form_type'] ) && 'commercial' === $_POST['form_type'] ) ? 'commercial' : 'residential';

	$respond = function ( $ok, $message, $errors = array() ) use ( $is_ajax ) {
		if ( $is_ajax ) {
			if ( $ok ) {
				wp_send_json_success( array( 'message' => $message ) );
			}
			wp_send_json_error(
				array(
					'message' => $message,
					'errors'  => $errors,
				),
				400
			);
		}
		wp_safe_redirect( add_query_arg( 'quote', $ok ? 'sent' : 'error', home_url( '/' ) ) . '#quote' );
		exit;
	};

	// Spam trap: bots fill the hidden field. Pretend it worked.
	if ( ! empty( $_POST['website_url'] ) ) {
		$respond( true, selfmaid_mod( 'quote_success' ) );
	}

	$fields = selfmaid_form_fields( $type );
	$values = array();
	$errors = array();
	$email  = '';
	$names  = array();

	foreach ( $fields as $f ) {
		$raw = isset( $_POST[ $f['name'] ] ) ? wp_unslash( $_POST[ $f['name'] ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below per type.
		if ( is_array( $raw ) ) {
			$val = implode( ', ', array_map( 'sanitize_text_field', $raw ) );
		} elseif ( 'textarea' === $f['type'] ) {
			$val = sanitize_textarea_field( $raw );
		} elseif ( 'email' === $f['type'] ) {
			$val = sanitize_email( $raw );
			if ( '' !== trim( (string) $raw ) && ! is_email( $val ) ) {
				$errors[ $f['name'] ] = __( 'Please enter a valid email address.', 'selfmaid' );
			}
			if ( ! $email && is_email( $val ) ) {
				$email = $val;
			}
		} else {
			$val = sanitize_text_field( $raw );
		}
		if ( $f['required'] && '' === trim( $val ) && ! isset( $errors[ $f['name'] ] ) ) {
			/* translators: %s: field label */
			$errors[ $f['name'] ] = sprintf( __( '%s is required.', 'selfmaid' ), $f['label'] );
		}
		$values[ $f['label'] ] = $val;
		if ( preg_match( '/\b(first|last|full)?\s*name\b/i', $f['label'] ) && ! preg_match( '/business|company/i', $f['label'] ) ) {
			$names[] = $val;
		}
	}
	// phpcs:enable

	if ( $errors ) {
		$respond( false, __( 'Please fix the highlighted fields.', 'selfmaid' ), $errors );
	}

	$label = 'commercial' === $type ? __( 'Commercial', 'selfmaid' ) : __( 'Residential', 'selfmaid' );
	$who   = trim( implode( ' ', array_filter( $names ) ) );
	$title = sprintf( '%s quote request%s', $label, $who ? ' – ' . $who : '' );

	$body = '';
	foreach ( $values as $k => $v ) {
		$body .= $k . ': ' . ( '' === $v ? '—' : $v ) . "\n";
	}

	wp_insert_post(
		array(
			'post_type'    => 'sm_quote',
			'post_status'  => 'private',
			'post_title'   => $title,
			'post_content' => $body,
		)
	);

	$to = selfmaid_parse_emails( selfmaid_mod( 'quote_email' ) );
	if ( ! $to ) {
		$to = array( SELFMAID_QUOTE_TO );
	}
	$headers = array( 'Bcc: ' . SELFMAID_QUOTE_BCC );
	if ( $email ) {
		$headers[] = 'Reply-To: ' . ( $who ? str_replace( array( "\r", "\n", '<', '>', ',' ), '', $who ) . ' ' : '' ) . '<' . $email . '>';
	}
	$sent = wp_mail( $to, '[' . get_bloginfo( 'name' ) . '] ' . $title, $body . "\n—\nSent from " . home_url( '/' ), $headers );
	if ( ! $sent ) {
		error_log( 'SelfMaid quote email failed to send to ' . implode( ', ', $to ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
	}

	$respond( true, selfmaid_mod( 'quote_success' ) );
}
add_action( 'wp_ajax_selfmaid_quote', 'selfmaid_handle_quote' );
add_action( 'wp_ajax_nopriv_selfmaid_quote', 'selfmaid_handle_quote' );

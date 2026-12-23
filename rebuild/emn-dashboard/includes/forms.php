<?php
/**
 * Front-end forms: Plan Your Visit, Contact, Volunteer, Newsletter.
 * Submissions are stored as emn_message posts and emailed to EMN.
 * Every form carries a nonce and a honeypot; all input is sanitized.
 *
 * @package EMN_Dashboard
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Form field definitions per type.
 */
function emn_dashboard_form_fields( $type ) {
	$common = array(
		'name'  => array( 'label' => __( 'Your name', 'emn-dashboard' ), 'type' => 'text', 'required' => true ),
		'email' => array( 'label' => __( 'Email address', 'emn-dashboard' ), 'type' => 'email', 'required' => true ),
		'phone' => array( 'label' => __( 'Phone (optional)', 'emn-dashboard' ), 'type' => 'tel', 'required' => false ),
	);
	switch ( $type ) {
		case 'visit':
			return array_merge(
				$common,
				array(
					'visit_date' => array( 'label' => __( 'Which Sunday?', 'emn-dashboard' ), 'type' => 'date', 'required' => false ),
					'guests'     => array( 'label' => __( 'How many guests?', 'emn-dashboard' ), 'type' => 'number', 'required' => false ),
					'message'    => array( 'label' => __( 'Anything we should know?', 'emn-dashboard' ), 'type' => 'textarea', 'required' => false ),
				)
			);
		case 'volunteer':
			return array_merge(
				$common,
				array(
					'team'    => array(
						'label'    => __( 'Where would you like to serve?', 'emn-dashboard' ),
						'type'     => 'select',
						'required' => true,
						'options'  => array( 'Outreach', 'Media', 'Hospitality', 'Prayer', 'Youth Ministry', 'Worship', 'Other' ),
					),
					'message' => array( 'label' => __( 'Tell us a little about yourself', 'emn-dashboard' ), 'type' => 'textarea', 'required' => false ),
				)
			);
		case 'newsletter':
			return array(
				'name'  => array( 'label' => __( 'Your name', 'emn-dashboard' ), 'type' => 'text', 'required' => false ),
				'email' => array( 'label' => __( 'Email address', 'emn-dashboard' ), 'type' => 'email', 'required' => true ),
			);
		case 'contact':
		default:
			return array_merge(
				$common,
				array(
					'subject' => array( 'label' => __( 'Subject', 'emn-dashboard' ), 'type' => 'text', 'required' => false ),
					'message' => array( 'label' => __( 'Your message', 'emn-dashboard' ), 'type' => 'textarea', 'required' => true ),
				)
			);
	}
}

/**
 * Render a form (called by the theme via emn_render_form()).
 *
 * @param string $type Form type.
 */
function emn_dashboard_render_form( $type ) {
	$type   = sanitize_key( $type );
	$fields = emn_dashboard_form_fields( $type );
	$status = isset( $_GET['emn_form'] ) ? sanitize_key( wp_unslash( $_GET['emn_form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display-only status flag.
	if ( 'sent' === $status ) {
		echo '<div class="form-success" role="status">' . esc_html__( 'Thank you! Your message has been received. EMN will follow up soon.', 'emn-dashboard' ) . '</div>';
		return;
	}
	if ( 'error' === $status ) {
		echo '<div class="form-error" role="alert">' . esc_html__( 'Please check the form and try again — a name and a valid email are required.', 'emn-dashboard' ) . '</div>';
	}
	$labels = array(
		'visit'      => __( 'Plan My Visit', 'emn-dashboard' ),
		'contact'    => __( 'Send Message', 'emn-dashboard' ),
		'volunteer'  => __( 'Volunteer', 'emn-dashboard' ),
		'newsletter' => __( 'Subscribe', 'emn-dashboard' ),
	);
	?>
	<form class="emn-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="emn_submit_form">
		<input type="hidden" name="emn_form_type" value="<?php echo esc_attr( $type ); ?>">
		<?php wp_nonce_field( 'emn_form_' . $type, 'emn_form_nonce' ); ?>
		<div class="hp" aria-hidden="true"><label><?php esc_html_e( 'Leave this field empty', 'emn-dashboard' ); ?><input type="text" name="emn_website" tabindex="-1" autocomplete="off"></label></div>
		<?php foreach ( $fields as $key => $field ) : ?>
			<?php $id = 'emn-' . $type . '-' . $key; ?>
			<div>
				<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?><?php echo ! empty( $field['required'] ) ? ' *' : ''; ?></label>
				<?php if ( 'textarea' === $field['type'] ) : ?>
					<textarea id="<?php echo esc_attr( $id ); ?>" name="emn_fields[<?php echo esc_attr( $key ); ?>]" <?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>></textarea>
				<?php elseif ( 'select' === $field['type'] ) : ?>
					<select id="<?php echo esc_attr( $id ); ?>" name="emn_fields[<?php echo esc_attr( $key ); ?>]" <?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>>
						<option value=""><?php esc_html_e( 'Choose a team…', 'emn-dashboard' ); ?></option>
						<?php foreach ( $field['options'] as $option ) : ?>
							<option value="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $option ); ?></option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input type="<?php echo esc_attr( $field['type'] ); ?>" id="<?php echo esc_attr( $id ); ?>" name="emn_fields[<?php echo esc_attr( $key ); ?>]" <?php echo ! empty( $field['required'] ) ? 'required' : ''; ?>>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
		<button class="btn btn-gold" type="submit"><?php echo esc_html( isset( $labels[ $type ] ) ? $labels[ $type ] : __( 'Send', 'emn-dashboard' ) ); ?></button>
		<p class="form-note"><?php esc_html_e( 'We only use your details to respond to this message.', 'emn-dashboard' ); ?></p>
	</form>
	<?php
}

/**
 * Handle a form submission.
 */
function emn_dashboard_handle_form() {
	$type = isset( $_POST['emn_form_type'] ) ? sanitize_key( wp_unslash( $_POST['emn_form_type'] ) ) : 'contact';
	if ( ! isset( $_POST['emn_form_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['emn_form_nonce'] ) ), 'emn_form_' . $type ) ) {
		wp_die( esc_html__( 'Security check failed. Please go back and try again.', 'emn-dashboard' ) );
	}
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	// Honeypot: bots fill the hidden field; pretend success, store nothing.
	if ( ! empty( $_POST['emn_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'emn_form', 'sent', $back ) );
		exit;
	}
	$raw    = isset( $_POST['emn_fields'] ) && is_array( $_POST['emn_fields'] ) ? wp_unslash( $_POST['emn_fields'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- sanitized per field below.
	$fields = emn_dashboard_form_fields( $type );
	$clean  = array();
	$valid  = true;
	foreach ( $fields as $key => $field ) {
		$value = isset( $raw[ $key ] ) ? $raw[ $key ] : '';
		switch ( $field['type'] ) {
			case 'email':
				$value = sanitize_email( $value );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( $value );
				break;
			case 'number':
				$value = $value !== '' ? (string) absint( $value ) : '';
				break;
			case 'select':
				$value = in_array( $value, $field['options'], true ) ? $value : '';
				break;
			default:
				$value = sanitize_text_field( $value );
		}
		if ( ! empty( $field['required'] ) && '' === $value ) {
			$valid = false;
		}
		$clean[ $key ] = $value;
	}
	if ( ! $valid || ( isset( $clean['email'] ) && ! is_email( $clean['email'] ) ) ) {
		wp_safe_redirect( add_query_arg( 'emn_form', 'error', $back ) );
		exit;
	}
	$type_labels = array(
		'visit'      => __( 'Plan Your Visit', 'emn-dashboard' ),
		'contact'    => __( 'Contact', 'emn-dashboard' ),
		'volunteer'  => __( 'Volunteer', 'emn-dashboard' ),
		'newsletter' => __( 'Newsletter Signup', 'emn-dashboard' ),
	);
	$label = isset( $type_labels[ $type ] ) ? $type_labels[ $type ] : $type;
	$lines = array();
	foreach ( $fields as $key => $field ) {
		if ( '' !== $clean[ $key ] ) {
			$lines[] = $field['label'] . ': ' . $clean[ $key ];
		}
	}
	$body    = implode( "\n", $lines );
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'emn_message',
			'post_status'  => 'publish',
			'post_title'   => $label . ' — ' . ( isset( $clean['name'] ) && $clean['name'] ? $clean['name'] : __( 'Website visitor', 'emn-dashboard' ) ),
			'post_content' => $body,
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_emn_form_type', $type );
		update_post_meta( $post_id, '_emn_read', '0' );
		update_post_meta( $post_id, '_emn_email', isset( $clean['email'] ) ? $clean['email'] : '' );
	}
	$notify = emn_dashboard_get_setting( 'notification_email', emn_dashboard_get_setting( 'contact_email' ) );
	if ( $notify && is_email( $notify ) ) {
		wp_mail(
			$notify,
			sprintf( __( '[EMN Website] New %s submission', 'emn-dashboard' ), $label ),
			$body . "\n\n" . sprintf( __( 'View it in the EMN Dashboard: %s', 'emn-dashboard' ), admin_url( 'admin.php?page=emn-messages' ) ),
			array( 'Reply-To: ' . ( isset( $clean['email'] ) ? $clean['email'] : $notify ) )
		);
	}
	wp_safe_redirect( add_query_arg( 'emn_form', 'sent', $back ) );
	exit;
}
add_action( 'admin_post_emn_submit_form', 'emn_dashboard_handle_form' );
add_action( 'admin_post_nopriv_emn_submit_form', 'emn_dashboard_handle_form' );

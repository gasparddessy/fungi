<?php
/**
 * Visites request form.
 *
 * The public FR / NL / EN Visites card emails hello@refungi.be via
 * wp_mail. It does not create a Bookly appointment. Bookly stays
 * installed; on these pages its shortcode output is emptied and its
 * assets are dequeued so the 4-step widget cannot render.
 *
 * @package Refungi_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * True on a public Visites page (any WPML language).
 *
 * @return bool
 */
function refungi_child_visite_request_is_page() {
	return ! is_admin() && function_exists( 'refungi_child_is_visites_page' ) && refungi_child_is_visites_page();
}

/**
 * Read a scalar POST field as plain text. Arrays are ignored.
 *
 * @param string $key POST key.
 * @return string
 */
function refungi_child_visite_post_text( $key ) {
	if ( ! isset( $_POST[ $key ] ) || is_array( $_POST[ $key ] ) ) {
		return '';
	}
	return sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
}

/**
 * Read a scalar POST field as a textarea.
 *
 * @param string $key POST key.
 * @return string
 */
function refungi_child_visite_post_textarea( $key ) {
	if ( ! isset( $_POST[ $key ] ) || is_array( $_POST[ $key ] ) ) {
		return '';
	}
	return sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) );
}

/**
 * Clip a string without requiring the mbstring extension.
 *
 * @param string $text  Sanitized text.
 * @param int    $limit Maximum characters.
 * @return string
 */
function refungi_child_visite_clip( $text, $limit ) {
	$text  = (string) $text;
	$limit = (int) $limit;
	if ( $limit < 1 ) {
		return '';
	}
	if ( function_exists( 'mb_substr' ) ) {
		return mb_substr( $text, 0, $limit );
	}
	return substr( $text, 0, $limit );
}

/**
 * Strip characters that must never reach a mail header.
 *
 * @param string $text Header fragment.
 * @return string
 */
function refungi_child_visite_header_token( $text ) {
	$text = wp_strip_all_tags( (string) $text );
	$text = preg_replace( '/[\r\n]+/', ' ', $text );
	$text = str_replace( array( '<', '>' ), '', (string) $text );
	return trim( (string) $text );
}

/**
 * Validate the request and return a result array.
 *
 * Codes: nonce, invalid, sent. A filled honeypot returns sent and
 * does not include data, so the caller skips wp_mail.
 *
 * @return array{ok:bool,code:string,data?:array<string,string>}
 */
function refungi_child_visite_collect() {
	$nonce = refungi_child_visite_post_text( 'visite_nonce' );
	if ( '' === $nonce || ! wp_verify_nonce( $nonce, 'refungi_child_visite_request' ) ) {
		return array(
			'ok'   => false,
			'code' => 'nonce',
		);
	}

	if ( '' !== trim( refungi_child_visite_post_text( 'refungi_hp' ) ) ) {
		return array(
			'ok'   => true,
			'code' => 'sent',
		);
	}

	$name         = refungi_child_visite_clip( refungi_child_visite_post_text( 'nom' ), 120 );
	$email        = sanitize_email( refungi_child_visite_post_text( 'email' ) );
	$organisation = refungi_child_visite_clip( refungi_child_visite_post_text( 'organisation' ), 160 );
	$people_raw   = refungi_child_visite_post_text( 'participants' );
	$date         = refungi_child_visite_clip( refungi_child_visite_post_text( 'date' ), 40 );
	$phone        = refungi_child_visite_clip( refungi_child_visite_post_text( 'telephone' ), 40 );
	$message      = refungi_child_visite_clip( refungi_child_visite_post_textarea( 'message' ), 4000 );
	$lang         = sanitize_key( refungi_child_visite_post_text( 'visite_lang' ) );

	if ( ! in_array( $lang, array( 'fr', 'nl', 'en' ), true ) ) {
		$lang = 'fr';
	}

	$people = 0;
	if ( preg_match( '/^\d+$/', $people_raw ) ) {
		$people = (int) $people_raw;
	}

	if ( '' === $name || '' === $email || ! is_email( $email ) || $people < 1 || $people > 99999 ) {
		return array(
			'ok'   => false,
			'code' => 'invalid',
		);
	}

	return array(
		'ok'   => true,
		'code' => 'valid',
		'data' => array(
			'name'         => $name,
			'email'        => $email,
			'organisation' => $organisation,
			'participants' => (string) $people,
			'date'         => $date,
			'phone'        => $phone,
			'message'      => $message,
			'lang'         => $lang,
		),
	);
}

/**
 * Email one validated request to hello@refungi.be.
 *
 * From stays on the Refungi domain so the host can send it. Reply-To
 * is the address the visitor typed, so a reply reaches them.
 *
 * @param array<string,string> $data Sanitized fields from refungi_child_visite_collect().
 * @return bool
 */
function refungi_child_visite_send( $data ) {
	$recipient = 'hello@refungi.be';
	$name      = refungi_child_visite_header_token( $data['name'] );
	$email     = sanitize_email( $data['email'] );
	if ( '' === $name ) {
		$name = 'Refungi';
	}
	if ( ! is_email( $email ) ) {
		return false;
	}

	$lang_labels = array(
		'fr' => 'FR',
		'nl' => 'NL',
		'en' => 'EN',
	);
	$page_lang   = isset( $lang_labels[ $data['lang'] ] ) ? $lang_labels[ $data['lang'] ] : 'FR';
	$subject     = refungi_child_visite_header_token( 'Demande de visite — ' . $name . ' (' . $email . ')' );
	$body_lines  = array(
		'Nouvelle demande de visite',
		'Page : ' . $page_lang,
		'',
		'Nom et prénom : ' . $data['name'],
		'E-mail : ' . $email,
		'Entreprise, école ou asbl : ' . $data['organisation'],
		'Nombre de participants : ' . $data['participants'],
		'Date souhaitée : ' . $data['date'],
		'Téléphone : ' . $data['phone'],
		'',
		'Votre message :',
		$data['message'],
	);
	$body        = implode( "\n", $body_lines );
	$from_email  = 'hello@refungi.be';
	$headers     = array( 'Content-Type: text/plain; charset=UTF-8' );

	$from_cb = function () use ( $from_email ) {
		return $from_email;
	};
	$name_cb = function () use ( $name ) {
		return $name;
	};
	$mailer_cb = function ( $phpmailer ) use ( $email, $name ) {
		if ( ! is_object( $phpmailer ) || ! method_exists( $phpmailer, 'addReplyTo' ) ) {
			return;
		}
		if ( method_exists( $phpmailer, 'clearReplyTos' ) ) {
			$phpmailer->clearReplyTos();
		}
		$phpmailer->addReplyTo( $email, $name );
	};

	add_filter( 'wp_mail_from', $from_cb, 99 );
	add_filter( 'wp_mail_from_name', $name_cb, 99 );
	add_action( 'phpmailer_init', $mailer_cb, 99 );
	$sent = wp_mail( $recipient, $subject, $body, $headers );
	remove_filter( 'wp_mail_from', $from_cb, 99 );
	remove_filter( 'wp_mail_from_name', $name_cb, 99 );
	remove_action( 'phpmailer_init', $mailer_cb, 99 );

	return (bool) $sent;
}

/**
 * Validate, send, and answer either as JSON or as a redirect.
 */
function refungi_child_visite_handle() {
	$collected = refungi_child_visite_collect();
	$result    = $collected;

	if ( ! empty( $collected['ok'] ) && isset( $collected['data'] ) && is_array( $collected['data'] ) ) {
		$sent   = refungi_child_visite_send( $collected['data'] );
		$result = $sent
			? array(
				'ok'   => true,
				'code' => 'sent',
			)
			: array(
				'ok'   => false,
				'code' => 'mail',
			);
	}

	$is_ajax = function_exists( 'wp_doing_ajax' ) && wp_doing_ajax();
	if ( $is_ajax ) {
		if ( ! empty( $result['ok'] ) ) {
			wp_send_json_success(
				array(
					'code' => 'sent',
				)
			);
		}
		$status = ( isset( $result['code'] ) && 'mail' === $result['code'] ) ? 500 : 400;
		wp_send_json_error(
			array(
				'code' => isset( $result['code'] ) ? $result['code'] : 'invalid',
			),
			$status
		);
	}

	$fallback = home_url( '/' );
	$target   = '';
	if ( isset( $_POST['redirect_to'] ) && ! is_array( $_POST['redirect_to'] ) ) {
		$target = esc_url_raw( wp_unslash( $_POST['redirect_to'] ) );
	}
	$target = wp_validate_redirect( $target, '' );
	if ( '' === $target ) {
		$referer = wp_get_referer();
		$target  = $referer ? wp_validate_redirect( $referer, $fallback ) : $fallback;
	}
	$target = remove_query_arg( 'visite_request', $target );
	$flag   = ! empty( $result['ok'] ) ? 'ok' : 'error';
	$target = add_query_arg( 'visite_request', $flag, $target ) . '#reserver';
	wp_safe_redirect( $target );
	exit;
}
add_action( 'wp_ajax_refungi_child_visite_request', 'refungi_child_visite_handle' );
add_action( 'wp_ajax_nopriv_refungi_child_visite_request', 'refungi_child_visite_handle' );
add_action( 'admin_post_refungi_child_visite_request', 'refungi_child_visite_handle' );
add_action( 'admin_post_nopriv_refungi_child_visite_request', 'refungi_child_visite_handle' );

/**
 * Drop Bookly shortcode output on Visites pages before it becomes HTML.
 * The shortcode stays in the database and still works on other pages.
 *
 * @param string $output Shortcode HTML.
 * @param string $tag    Shortcode tag.
 * @return string
 */
function refungi_child_block_bookly_shortcode( $output, $tag ) {
	if ( ! is_string( $tag ) || 0 !== strpos( $tag, 'bookly' ) ) {
		return $output;
	}
	if ( refungi_child_visite_request_is_page() ) {
		return '';
	}
	return $output;
}
add_filter( 'do_shortcode_tag', 'refungi_child_block_bookly_shortcode', 1, 2 );

/**
 * Remove Bookly shortcodes from Visites content before do_shortcode runs.
 *
 * @param string $content Post content.
 * @return string
 */
function refungi_child_strip_visite_bookly_shortcodes( $content ) {
	if ( ! is_string( $content ) || ! refungi_child_visite_request_is_page() ) {
		return $content;
	}
	$stripped = preg_replace( '/\[bookly[\w-]*[^\]]*\]/', '', $content );
	return is_string( $stripped ) ? $stripped : $content;
}
add_filter( 'the_content', 'refungi_child_strip_visite_bookly_shortcodes', 1 );

/**
 * Dequeue Bookly styles and scripts on Visites pages only.
 */
function refungi_child_dequeue_bookly_on_visites() {
	if ( ! refungi_child_visite_request_is_page() ) {
		return;
	}

	$drop = array(
		'scripts' => array(),
		'styles'  => array(),
	);
	$scripts = function_exists( 'wp_scripts' ) ? wp_scripts() : null;
	$styles  = function_exists( 'wp_styles' ) ? wp_styles() : null;
	$sets    = array(
		'scripts' => $scripts,
		'styles'  => $styles,
	);

	foreach ( $sets as $kind => $registry ) {
		if ( ! is_object( $registry ) || ! isset( $registry->registered ) || ! is_array( $registry->registered ) ) {
			continue;
		}
		foreach ( $registry->registered as $handle => $asset ) {
			$src = '';
			if ( is_object( $asset ) && isset( $asset->src ) && is_string( $asset->src ) ) {
				$src = $asset->src;
			}
			$handle_text = (string) $handle;
			if ( false !== stripos( $handle_text, 'bookly' ) || false !== stripos( $src, 'bookly' ) ) {
				$drop[ $kind ][] = $handle_text;
			}
		}
	}

	foreach ( $drop['scripts'] as $handle ) {
		wp_dequeue_script( $handle );
	}
	foreach ( $drop['styles'] as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'refungi_child_dequeue_bookly_on_visites', 1000 );
add_action( 'wp_print_styles', 'refungi_child_dequeue_bookly_on_visites', 999 );
add_action( 'wp_print_scripts', 'refungi_child_dequeue_bookly_on_visites', 999 );
add_action( 'wp_print_footer_scripts', 'refungi_child_dequeue_bookly_on_visites', 999 );
add_action( 'wp_footer', 'refungi_child_dequeue_bookly_on_visites', 1 );

/**
 * Load the form stylesheet after Bridge and the other child styles.
 */
function refungi_child_enqueue_visite_form_css() {
	if ( ! refungi_child_visite_request_is_page() ) {
		return;
	}
	$relative = '/assets/css/visite-form.css';
	$deps     = array();
	if ( wp_style_is( 'refungi-child-overrides', 'registered' ) ) {
		$deps[] = 'refungi-child-overrides';
	}
	wp_enqueue_style(
		'refungi-visite-form',
		get_stylesheet_directory_uri() . $relative,
		$deps,
		function_exists( 'refungi_child_file_ver' ) ? refungi_child_file_ver( $relative ) : '0.2.2'
	);
}
add_action( 'wp_enqueue_scripts', 'refungi_child_enqueue_visite_form_css', 1000 );

/**
 * Print the same form CSS at the end of the page so it beats Bridge
 * and Bookly styles that are injected after the head.
 */
function refungi_child_visite_form_footer_css() {
	if ( ! refungi_child_visite_request_is_page() ) {
		return;
	}
	$path = get_stylesheet_directory() . '/assets/css/visite-form.css';
	if ( ! is_readable( $path ) ) {
		return;
	}
	$css = file_get_contents( $path );
	if ( ! is_string( $css ) || '' === $css ) {
		return;
	}
	echo '<style id="refungi-visite-form-late">' . $css . "</style>\n";
}
add_action( 'wp_footer', 'refungi_child_visite_form_footer_css', 9999 );

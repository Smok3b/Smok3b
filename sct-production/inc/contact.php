<?php
/**
 * Contact form processing: nonce, honeypot, server validation, wp_mail.
 *
 * Success only when wp_mail reports true. Never invent a success state.
 *
 * ACF Free (later): recipient may come from a text field once registered.
 * // if (function_exists('get_field')) { $to = get_field('sct_contact_recipient', 'option'); }
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * @return array{status:string,message:string,values:array{name:string,email:string,message:string}}
 */
function sct_contact_form_state() {
	static $state = null;
	if (null !== $state) {
		return $state;
	}

	$state = array(
		'status'  => '',
		'message' => '',
		'values'  => array(
			'name'    => '',
			'email'   => '',
			'message' => '',
		),
	);

	if ('POST' !== (isset($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : '') || empty($_POST['sct_contact_nonce'])) {
		return $state;
	}

	$nonce = sanitize_text_field(wp_unslash($_POST['sct_contact_nonce']));
	if (!wp_verify_nonce($nonce, 'sct_contact_submit')) {
		$state['status']  = 'error';
		$state['message'] = 'Security check failed. Please reload the page and try again.';
		return $state;
	}

	// Honeypot: discard silently — do not claim the message was sent.
	if (!empty($_POST['sct_website'])) {
		$state['status']  = '';
		$state['message'] = '';
		return $state;
	}

	$name    = isset($_POST['sct_name']) ? sanitize_text_field(wp_unslash($_POST['sct_name'])) : '';
	$email   = isset($_POST['sct_email']) ? sanitize_email(wp_unslash($_POST['sct_email'])) : '';
	$message = isset($_POST['sct_message']) ? sanitize_textarea_field(wp_unslash($_POST['sct_message'])) : '';

	$state['values'] = array(
		'name'    => $name,
		'email'   => $email,
		'message' => $message,
	);

	if ('' === $name || '' === $email || '' === $message) {
		$state['status']  = 'error';
		$state['message'] = 'Please fill in your name, email, and what you are working on.';
		return $state;
	}

	if (!is_email($email)) {
		$state['status']  = 'error';
		$state['message'] = 'That email address does not look right — please double-check it.';
		return $state;
	}

	$to = sanitize_email((string) get_option('admin_email'));
	if ('' === $to || !is_email($to)) {
		$state['status']  = 'error';
		$state['message'] = 'This site cannot send messages yet: no valid recipient email is configured. Please try again later or use LinkedIn.';
		return $state;
	}

	$site_name = wp_specialchars_decode(get_bloginfo('name'), ENT_QUOTES);
	$subject   = sprintf('[%s] Contact from %s', $site_name, $name);
	$body      = "Name: {$name}\n";
	$body     .= "Email: {$email}\n\n";
	$body     .= "What are you working on?\n{$message}\n";
	$headers   = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf('Reply-To: %s <%s>', $name, $email),
	);

	$sent = wp_mail($to, $subject, $body, $headers);

	if ($sent) {
		$state['status']  = 'success';
		$state['message'] = 'Thanks — your message was sent. We will get back to you.';
		$state['values']  = array(
			'name'    => '',
			'email'   => '',
			'message' => '',
		);
		return $state;
	}

	$state['status']  = 'error';
	$state['message'] = sprintf(
		'Sending failed. Mail is not delivering from this site right now. Please try again later, or reach out on LinkedIn. (Configured recipient: %s)',
		$to
	);
	return $state;
}

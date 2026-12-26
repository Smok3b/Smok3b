<?php
/**
 * Template Name: Contact
 *
 * Message form (default) + call path. Booking calendar stays honest when
 * provider is not configured. No fake submission success.
 */
if (!defined('ABSPATH')) {
	exit;
}

$page  = sct_contact_page();
$state = sct_contact_form_state();
$show_booking_provider = !empty($page['booking']['provider']);

get_header();
?>
<section class="sct-block sct-contact" id="contact" aria-labelledby="sct-contact-heading">
	<h1 id="sct-contact-heading"><?php echo esc_html($page['heading']); ?></h1>
	<p><?php echo esc_html($page['description']); ?></p>

	<div class="sct-contact-tabs" role="tablist" aria-label="<?php esc_attr_e('Contact options', 'sct-production'); ?>">
		<button type="button" role="tab" id="sct-tab-message" aria-controls="sct-panel-message" aria-selected="true" data-sct-contact="message">
			<strong><?php echo esc_html($page['tabs'][0]['title']); ?></strong>
			<span><?php echo esc_html($page['tabs'][0]['description']); ?></span>
		</button>
		<button type="button" role="tab" id="sct-tab-call" aria-controls="sct-panel-call" aria-selected="false" data-sct-contact="call">
			<strong><?php echo esc_html($page['tabs'][1]['title']); ?></strong>
			<span><?php echo esc_html($page['tabs'][1]['description']); ?></span>
		</button>
	</div>

	<?php if ('' !== $state['message']) : ?>
		<p class="sct-contact-notice<?php echo 'error' === $state['status'] ? ' is-error' : ' is-success'; ?>" role="status" aria-live="polite">
			<?php echo esc_html($state['message']); ?>
		</p>
	<?php endif; ?>

	<form
		class="sct-card sct-form"
		id="sct-panel-message"
		role="tabpanel"
		aria-labelledby="sct-tab-message"
		method="post"
		action="<?php echo esc_url(get_permalink()); ?>"
		novalidate
		data-sct-contact-form
	>
		<?php wp_nonce_field('sct_contact_submit', 'sct_contact_nonce'); ?>
		<p class="sct-contact-hp" aria-hidden="true">
			<label for="sct_website"><?php esc_html_e('Leave this field blank', 'sct-production'); ?></label>
			<input id="sct_website" name="sct_website" type="text" tabindex="-1" autocomplete="off">
		</p>

		<label for="sct_name"><?php echo esc_html($page['fields'][0]['label']); ?></label>
		<input
			id="sct_name"
			name="sct_name"
			type="text"
			required
			autocomplete="name"
			placeholder="<?php echo esc_attr($page['fields'][0]['placeholder']); ?>"
			value="<?php echo esc_attr($state['values']['name']); ?>"
			aria-describedby="sct-name-error"
		>
		<p class="sct-field-error" id="sct-name-error" hidden></p>

		<label for="sct_email"><?php echo esc_html($page['fields'][1]['label']); ?></label>
		<input
			id="sct_email"
			name="sct_email"
			type="email"
			required
			autocomplete="email"
			placeholder="<?php echo esc_attr($page['fields'][1]['placeholder']); ?>"
			value="<?php echo esc_attr($state['values']['email']); ?>"
			aria-describedby="sct-email-error"
		>
		<p class="sct-field-error" id="sct-email-error" hidden></p>

		<label for="sct_message"><?php echo esc_html($page['fields'][2]['label']); ?></label>
		<textarea
			id="sct_message"
			name="sct_message"
			rows="4"
			required
			placeholder="<?php echo esc_attr($page['fields'][2]['placeholder']); ?>"
			aria-describedby="sct-message-error"
		><?php echo esc_textarea($state['values']['message']); ?></textarea>
		<p class="sct-field-error" id="sct-message-error" hidden></p>

		<button class="sct-cta" type="submit"><?php echo sct_cta_label_html($page['submit']); ?></button>
		<p class="sct-hint" id="sct-contact-client-status" role="status" aria-live="polite"></p>
		<p class="sct-hint">
			<?php esc_html_e('Messages are used only to reply to your enquiry.', 'sct-production'); ?>
			<a class="sct-secondary" href="<?php echo esc_url(sct_privacy_url()); ?>"><?php esc_html_e('Privacy Policy', 'sct-production'); ?></a>
		</p>
	</form>

	<div
		class="sct-card sct-form"
		id="sct-panel-call"
		role="tabpanel"
		aria-labelledby="sct-tab-call"
		hidden
	>
		<h2><?php echo esc_html($page['booking']['heading']); ?></h2>
		<p><?php echo esc_html($page['booking']['duration'] . ' · ' . $page['booking']['mode']); ?></p>
		<p><?php echo esc_html($page['booking']['description']); ?></p>
		<?php if ($show_booking_provider) : ?>
			<p class="sct-hint"><?php echo esc_html($page['booking']['provider']); ?></p>
		<?php else : ?>
			<p class="sct-hint"><?php esc_html_e('Online scheduling is not configured yet. Use Send a message, or connect on LinkedIn.', 'sct-production'); ?></p>
		<?php endif; ?>
	</div>
</section>

<section class="sct-block" aria-labelledby="sct-contact-social-heading">
	<p id="sct-contact-social-heading">
		<?php echo esc_html($page['socialPrompt']); ?>
		<a class="sct-secondary" href="<?php echo esc_url($page['socialUrl']); ?>" target="_blank" rel="noopener noreferrer"><?php echo sct_cta_label_html($page['socialCTA']); ?></a>
	</p>
</section>
<?php
get_footer();

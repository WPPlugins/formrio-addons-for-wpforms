<?php

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Renders the "Telegram" entry inside WPForms' built-in Settings panel in
 * the form builder. Unlike Webhooks, this isn't a repeater — one bot +
 * channel per form — so it renders as plain settings fields (the same
 * shape WPForms' own General section uses), not a
 * `wpforms-builder-settings-block`.
 *
 * @since 1.0.0
 */
class FAWPF_Telegram_Renderer
{

	/**
	 * The content section — shown when "Telegram" is selected in the
	 * Settings panel sidebar.
	 *
	 * @param array $form_data Decoded form data.
	 */
	public function content($form_data)
	{
		$settings = FAWPF\Telegram::get_settings_from_form_data($form_data);
		$enabled  = ! empty($settings['enabled']);
		?>

		<div class="wpforms-panel-content-section wpforms-panel-content-section-fawpf_telegram">

			<div class="wpforms-panel-content-section-title">
				<?php esc_html_e('Telegram', 'formrio-addons-for-wpforms'); ?>
			</div>

			<p class="wpforms-panel-content-section-fawpf_telegram-description">
				<?php esc_html_e('Send this form\'s submissions as a message to a Telegram chat or channel, via a bot.', 'formrio-addons-for-wpforms'); ?>
			</p>

			<?php
			// Passing $form_data (rather than an empty array) lets
			// wpforms_panel_field() compute both the field_name
			// ("settings[fawpf_telegram][enabled]") and the current value
			// automatically — no manual overrides needed here, unlike
			// Webhooks' per-connection fields (which need the "%id%"
			// JS-template workaround; there's no repeatable ID here).
			wpforms_panel_field(
				'toggle',
				'fawpf_telegram',
				'enabled',
				$form_data,
				esc_html__('Enable Telegram notifications', 'formrio-addons-for-wpforms'),
				array(
					'parent'      => 'settings',
					'input_class' => 'fawpf-telegram-enabled-toggle',
				)
			);
			?>

			<div class="fawpf-telegram-fields"<?php echo $enabled ? '' : ' style="display:none;"'; ?>>

				<?php
				wpforms_panel_field(
					'text',
					'fawpf_telegram',
					'bot_token',
					$form_data,
					esc_html__('Bot Token', 'formrio-addons-for-wpforms'),
					array(
						'parent'      => 'settings',
						'type'        => 'password',
						'placeholder' => '123456789:ABC-DEF1234ghIkl-zyx57W2v1u123ew11',
						'input_class' => 'fawpf-telegram-bot-token-input',
						'tooltip'     => esc_html__('Get a bot token from @BotFather on Telegram.', 'formrio-addons-for-wpforms'),
					)
				);

				wpforms_panel_field(
					'text',
					'fawpf_telegram',
					'channel_id',
					$form_data,
					esc_html__('Channel ID', 'formrio-addons-for-wpforms'),
					array(
						'parent'      => 'settings',
						'placeholder' => '-1001234567890',
						'input_class' => 'fawpf-telegram-channel-id-input',
						'tooltip'     => esc_html__('The chat/channel that will receive submissions. Use a negative number for a channel or group.', 'formrio-addons-for-wpforms'),
					)
				);

				wpforms_panel_field(
					'textarea',
					'fawpf_telegram',
					'custom_message',
					$form_data,
					esc_html__('Custom Message (optional)', 'formrio-addons-for-wpforms'),
					array(
						'parent'      => 'settings',
						'placeholder' => esc_html__('E.g., New form submission received!', 'formrio-addons-for-wpforms'),
						'input_class' => 'fawpf-telegram-message-input',
						'rows'        => 3,
					)
				);
				?>

				<div class="wpforms-panel-field fawpf-telegram-test">
					<button type="button" class="wpforms-btn wpforms-btn-sm wpforms-btn-light-grey fawpf-telegram-test-btn">
						<?php esc_html_e('Send Test Message', 'formrio-addons-for-wpforms'); ?>
					</button>

					<span class="fawpf-telegram-test-result"></span>
				</div>

			</div><!-- .fawpf-telegram-fields -->

		</div>

		<?php
	}
}

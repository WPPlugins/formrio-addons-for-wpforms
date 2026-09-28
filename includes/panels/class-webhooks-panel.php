<?php

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Renders the "Webhooks" entry inside WPForms' built-in Settings panel in
 * the form builder — the multi-connection repeater content. The sidebar
 * link itself is rendered by WPForms core's own
 * WPForms_Builder_Panel::panel_sidebar_section(), driven by the
 * `wpforms_builder_settings_sections` entry Webhooks.php adds.
 *
 * Blocks use WPForms core's own `wpforms-builder-settings-block-*` markup
 * convention (the same one Notifications/Confirmations use) so styling is
 * entirely native — and so core's own JS (assets/js/admin/builder/modules/
 * settings-panel.js, always loaded, not Pro-gated) handles clone, delete,
 * collapse/expand and rename for free. Only "Add New Webhook" needs our own
 * JS, since core's built-in Add flow is Pro-gated (wpforms_builder.pro).
 *
 * @since 1.0.0
 */
class FAWPF_Webhooks_Renderer
{

	/**
	 * The content section — connection repeater — shown when "Webhooks" is
	 * selected in the Settings panel sidebar.
	 *
	 * @param array $form_data Decoded form data.
	 */
	public function content($form_data)
	{
		// NOTE: the settings key is deliberately namespaced. A plain "webhooks"
		// key collides with WPForms' own official Webhooks addon slug, and core's
		// Addons::preserve_addon_settings() then restores any settings key
		// starting with "webhooks" from the previous DB copy on every save —
		// silently reverting anything saved here.
		$connections = FAWPF\Webhooks::get_connections_from_form_data($form_data);
		$form_id     = ! empty($form_data['id']) ? (int) $form_data['id'] : 0;

		$next_id = ! empty($connections) ? max(array_keys($connections)) + 1 : 1;
		?>

		<div class="wpforms-panel-content-section wpforms-panel-content-section-fawpf_webhooks">

			<div class="wpforms-panel-content-section-title">
				<?php esc_html_e('Webhooks', 'formrio-addons-for-wpforms'); ?>

				<button
					type="button"
					class="wpforms-btn wpforms-btn-md wpforms-btn-orange wpforms-builder-settings-block-add fawpf-webhook-add"
					data-block-type="webhook"
					data-next-id="<?php echo esc_attr($next_id); ?>"
				>
					<i class="fa fa-plus"></i>
					<?php esc_html_e('Add New Webhook', 'formrio-addons-for-wpforms'); ?>
				</button>
			</div>

			<p class="wpforms-panel-content-section-fawpf_webhooks-description">
				<?php esc_html_e('Send this form\'s submissions to one or more external URLs. Each connection is sent the submitted field data as soon as the form is submitted.', 'formrio-addons-for-wpforms'); ?>
			</p>

			<div class="fawpf-webhooks-list" id="fawpf-webhooks-list">
				<?php
				if (empty($connections)) {
					$this->empty_state();
				} else {
					foreach ($connections as $id => $connection) {
						$this->block($id, $connection, $form_id);
					}
				}
				?>
			</div>

		</div>

		<?php
		// Hidden template used by JS to build a new block when "Add New Webhook"
		// is clicked. %id% is replaced client-side with the real connection ID.
		// New blocks default to enabled, so the fields are visible right away.
		?>
		<script type="text/html" id="fawpf-webhook-template-block">
			<?php $this->block('%id%', array('enabled' => true)); ?>
		</script>

		<?php
	}

	/**
	 * Empty state shown when a form has no webhook connections yet.
	 */
	private function empty_state()
	{
		?>
		<div class="fawpf-webhooks-empty">
			<p><?php esc_html_e('You haven\'t added any webhooks yet.', 'formrio-addons-for-wpforms'); ?></p>
		</div>
		<?php
	}

	/**
	 * Render a single webhook connection block.
	 *
	 * @param int|string $id         Connection ID (numeric, or the literal
	 *                                "%id%" placeholder for the JS template).
	 * @param array      $connection {name, url, method, format, enabled}.
	 * @param int        $form_id    Current form ID (0 for the JS template
	 *                                block, which has no saved collapse state).
	 */
	private function block($id, $connection, $form_id = 0)
	{
		$name    = ! empty($connection['name']) ? $connection['name'] : esc_html__('Webhook', 'formrio-addons-for-wpforms');
		$enabled = ! empty($connection['enabled']);

		$toggle_icon  = 'fa-chevron-circle-up';
		$closed_attr  = '';

		if ($form_id && is_numeric($id) && function_exists('wpforms_builder_settings_block_get_state')
			&& 'closed' === wpforms_builder_settings_block_get_state($form_id, (int) $id, 'webhook')
		) {
			$toggle_icon = 'fa-chevron-circle-down';
			$closed_attr = ' style="display:none;"';
		}

		// Built by hand (not via wpforms_panel_field()'s "subsection" arg,
		// which runs the value through sanitize_html_class() — that silently
		// strips the "%" characters from our "%id%" JS-template placeholder,
		// breaking every new block's field names). esc_attr() preserves "%",
		// so both real numeric IDs and the template placeholder survive intact.
		$id_attr = esc_attr($id);
		$name_field    = "settings[fawpf_webhooks][{$id_attr}][name]";
		$enabled_field = "settings[fawpf_webhooks][{$id_attr}][enabled]";
		$enabled_id    = "wpforms-panel-field-fawpf_webhooks-{$id_attr}-enabled";
		$url_field     = "settings[fawpf_webhooks][{$id_attr}][url]";
		$url_id        = "wpforms-panel-field-fawpf_webhooks-{$id_attr}-url";
		$method_field  = "settings[fawpf_webhooks][{$id_attr}][method]";
		$method_id     = "wpforms-panel-field-fawpf_webhooks-{$id_attr}-method";
		$format_field  = "settings[fawpf_webhooks][{$id_attr}][format]";
		$format_id     = "wpforms-panel-field-fawpf_webhooks-{$id_attr}-format";
		?>

		<div class="wpforms-builder-settings-block fawpf-webhook" data-block-type="webhook" data-block-id="<?php echo esc_attr($id); ?>">

			<div class="wpforms-builder-settings-block-header">

				<div class="wpforms-builder-settings-block-name-holder">
					<span class="wpforms-builder-settings-block-name"><?php echo esc_html($name); ?></span>

					<div class="wpforms-builder-settings-block-name-edit">
						<input type="text" name="<?php echo esc_attr($name_field); ?>" value="<?php echo esc_attr($name); ?>">
					</div>

					<button type="button" class="wpforms-builder-settings-block-edit" title="<?php esc_attr_e('Edit Name', 'formrio-addons-for-wpforms'); ?>">
						<i class="fa fa-pencil"></i>
					</button>
				</div>

				<div class="wpforms-builder-settings-block-actions">
					<button type="button" class="wpforms-builder-settings-block-clone" title="<?php esc_attr_e('Duplicate', 'formrio-addons-for-wpforms'); ?>">
						<i class="fa fa-clone"></i>
					</button>

					<button type="button" class="wpforms-builder-settings-block-delete" title="<?php esc_attr_e('Delete', 'formrio-addons-for-wpforms'); ?>">
						<i class="fa fa-trash-o"></i>
					</button>

					<button type="button" class="wpforms-builder-settings-block-toggle">
						<i class="fa <?php echo esc_attr($toggle_icon); ?>"></i>
					</button>
				</div>

			</div><!-- .wpforms-builder-settings-block-header -->

			<div class="wpforms-builder-settings-block-content"<?php echo $closed_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>

				<?php
				// Gates the rest of this block's fields — only sent while enabled.
				wpforms_panel_field(
					'toggle',
					'fawpf_webhooks',
					'enabled',
					array(),
					esc_html__('Enable this webhook', 'formrio-addons-for-wpforms'),
					array(
						'field_name'  => $enabled_field,
						'input_id'    => $enabled_id,
						'value'       => $enabled,
						'input_class' => 'fawpf-webhook-enabled-toggle',
					)
				);
				?>

				<div class="fawpf-webhook-fields"<?php echo $enabled ? '' : ' style="display:none;"'; ?>>

					<?php
					wpforms_panel_field(
						'text',
						'fawpf_webhooks',
						'url',
						array(),
						esc_html__('Request URL', 'formrio-addons-for-wpforms'),
						array(
							'field_name'  => $url_field,
							'input_id'    => $url_id,
							'value'       => ! empty($connection['url']) ? $connection['url'] : '',
							'placeholder' => 'https://example.com/hook',
							'input_class' => 'fawpf-webhook-url-input',
						)
					);

					wpforms_panel_field(
						'select',
						'fawpf_webhooks',
						'method',
						array(),
						esc_html__('Request Method', 'formrio-addons-for-wpforms'),
						array(
							'field_name' => $method_field,
							'input_id'   => $method_id,
							'value'      => ! empty($connection['method']) ? $connection['method'] : 'POST',
							'options'    => array(
								'POST' => 'POST',
								'GET'  => 'GET',
								'PUT'  => 'PUT',
							),
						)
					);

					wpforms_panel_field(
						'radio',
						'fawpf_webhooks',
						'format',
						array(),
						esc_html__('Request Format', 'formrio-addons-for-wpforms'),
						array(
							'field_name' => $format_field,
							'input_id'   => $format_id,
							'value'      => ! empty($connection['format']) ? $connection['format'] : 'json',
							'options'    => array(
								'json'         => array('label' => esc_html__('JSON', 'formrio-addons-for-wpforms')),
								'form-encoded' => array('label' => esc_html__('Form-encoded', 'formrio-addons-for-wpforms')),
							),
						)
					);
					?>

					<div class="wpforms-panel-field fawpf-webhook-test">
						<button type="button" class="wpforms-btn wpforms-btn-sm wpforms-btn-light-grey fawpf-webhook-test-btn">
							<?php esc_html_e('Send Test Request', 'formrio-addons-for-wpforms'); ?>
						</button>

						<span class="fawpf-webhook-test-result"></span>
					</div>

				</div><!-- .fawpf-webhook-fields -->

			</div><!-- .wpforms-builder-settings-block-content -->

		</div><!-- .wpforms-builder-settings-block -->

		<?php
	}
}

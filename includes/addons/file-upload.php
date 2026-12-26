<?php

namespace FAWPF;

// Prevent direct access.
if (! defined('ABSPATH')) {
	exit;
}

/**
 * File Upload field class.
 *
 * Processes uploads via wp_handle_upload() on form submission — the
 * WordPress Plugin Directory recommended approach. No custom AJAX
 * endpoint, no temp directory. Files are stored under
 * wp-content/uploads/fawpf-uploads/{form_id}/.
 */
class FAWPF_Field_File_Upload extends \WPForms_Field
{

	/**
	 * Primary class constructor.
	 */
	public function init()
	{
		// Define field type information.
		$this->name  = esc_html__('File Upload', 'formrio-addons-for-wpforms');
		$this->type  = 'fawpf_file_upload';
		$this->icon  = 'fa-upload';
		$this->order = 200;
		$this->group = 'fawpf_addons';

		// Frontend CSS/JS.
		add_action('wpforms_frontend_css', [$this, 'frontend_css']);
		add_action('wpforms_frontend_js', [$this, 'frontend_js']);

		// Set the form enctype to multipart/form-data.
		add_filter('wpforms_frontend_form_atts', [$this, 'form_atts'], 10, 2);

		// Protect the upload directory.
		add_action('init', [$this, 'protect_upload_dir']);

		// Attach uploaded files to notification emails.
		add_filter('wpforms_email_attachments', [$this, 'email_attachments'], 10, 3);
	}

	/**
	 * Ensure forms containing this field use multipart/form-data encoding.
	 */
	public function form_atts($atts, $form_data)
	{
		if (! empty($form_data['fields'])) {
			foreach ($form_data['fields'] as $field) {
				if (! empty($field['type']) && $field['type'] === $this->type) {
					$atts['atts']['enctype'] = 'multipart/form-data';
					break;
				}
			}
		}

		return $atts;
	}

	/**
	 * Create .htaccess in the upload directory to prevent PHP execution.
	 */
	public function protect_upload_dir()
	{
		$upload_dir = $this->get_upload_dir();

		if (! is_dir($upload_dir)) {
			return;
		}

		$htaccess = $upload_dir . '/.htaccess';

		if (! file_exists($htaccess)) {
			$rules  = "Options -Indexes\n";
			$rules .= "<Files *.php>\n";
			$rules .= "deny from all\n";
			$rules .= "</Files>\n";
			$rules .= "<Files *.phtml>\n";
			$rules .= "deny from all\n";
			$rules .= "</Files>\n";
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			file_put_contents($htaccess, $rules);
		}
	}

	/**
	 * Get the base upload directory path.
	 *
	 * @return string
	 */
	private function get_upload_dir()
	{
		$wp_upload = wp_upload_dir();

		return trailingslashit($wp_upload['basedir']) . 'fawpf-uploads';
	}

	/**
	 * Get the base upload directory URL.
	 *
	 * @return string
	 */
	private function get_upload_url()
	{
		$wp_upload = wp_upload_dir();

		return trailingslashit($wp_upload['baseurl']) . 'fawpf-uploads';
	}

	/**
	 * Read and sanitize the uploaded files for one field from $_FILES.
	 *
	 * Returns the same name/type/tmp_name/error/size layout PHP uses for a
	 * multi-file input, with empty slots dropped. WPForms verifies its own
	 * nonce before validate() and format() run, so no nonce check here.
	 *
	 * @param string $input_name The file input's name attribute (without []).
	 * @return array Empty array when no files were submitted.
	 */
	private function get_uploaded_files($input_name)
	{
		// phpcs:disable WordPress.Security.NonceVerification.Missing
		if (empty($_FILES[$input_name]['name']) || ! is_array($_FILES[$input_name]['name'])) {
			return [];
		}

		$files = [
			'name'     => [],
			'type'     => [],
			'tmp_name' => [],
			'error'    => [],
			'size'     => [],
		];

		$count = count($_FILES[$input_name]['name']);

		for ($i = 0; $i < $count; $i++) {
			$name = isset($_FILES[$input_name]['name'][$i]) ? sanitize_file_name($_FILES[$input_name]['name'][$i]) : '';

			// Skip empty slots (no file chosen).
			if ('' === $name) {
				continue;
			}

			$error = isset($_FILES[$input_name]['error'][$i]) ? absint($_FILES[$input_name]['error'][$i]) : UPLOAD_ERR_NO_FILE;

			// tmp_name is a server path PHP generated, not visitor input; no
			// sanitizer fits it (wp_unslash() would break Windows paths). It is
			// verified with is_uploaded_file() instead.
			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			$tmp_name = isset($_FILES[$input_name]['tmp_name'][$i]) ? (string) $_FILES[$input_name]['tmp_name'][$i] : '';

			// Drop anything PHP didn't actually receive in this request.
			// Failed uploads are kept so validate() can report the error.
			if (UPLOAD_ERR_OK === $error && ! is_uploaded_file($tmp_name)) {
				continue;
			}

			$files['name'][]     = $name;
			$files['type'][]     = isset($_FILES[$input_name]['type'][$i]) ? sanitize_mime_type($_FILES[$input_name]['type'][$i]) : '';
			$files['tmp_name'][] = $tmp_name;
			$files['error'][]    = $error;
			$files['size'][]     = isset($_FILES[$input_name]['size'][$i]) ? absint($_FILES[$input_name]['size'][$i]) : 0;
		}
		// phpcs:enable WordPress.Security.NonceVerification.Missing

		return empty($files['name']) ? [] : $files;
	}

	/**
	 * Get the server's maximum upload size in MB.
	 *
	 * @return int
	 */
	private function get_server_max_upload_mb()
	{
		$max_upload   = wp_max_upload_size();
		$max_upload_mb = floor($max_upload / (1024 * 1024));

		return max(1, (int) $max_upload_mb);
	}

	/**
	 * Field options inside the builder.
	 */
	public function field_options($field)
	{
		// Basic field options.
		$this->field_option('basic-options', $field, array('markup' => 'open'));

		$this->field_option('label', $field);
		$this->field_option('description', $field);

		// Allowed File Extensions.
		$ext_label = $this->field_element(
			'label',
			$field,
			[
				'slug'    => 'extensions',
				'value'   => esc_html__('Allowed File Extensions', 'formrio-addons-for-wpforms'),
				'tooltip' => esc_html__('Enter allowed file extensions separated by commas. Leave blank to allow all WordPress-safe file types.', 'formrio-addons-for-wpforms'),
			],
			false
		);

		$ext_control = $this->field_element(
			'text',
			$field,
			[
				'slug'  => 'extensions',
				'value' => ! empty($field['extensions']) ? esc_attr($field['extensions']) : 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip',
			],
			false
		);

		$this->field_element('row', $field, [
			'slug'    => 'extensions',
			'content' => $ext_label . $ext_control,
		]);

		// Max File Size (MB).
		$server_max = $this->get_server_max_upload_mb();

		$size_label = $this->field_element(
			'label',
			$field,
			[
				'slug'    => 'max_size',
				'value'   => esc_html__('Max File Size (MB)', 'formrio-addons-for-wpforms'),
				/* translators: %d: server max upload size in MB */
				'tooltip' => sprintf(esc_html__('Maximum file size in megabytes. Your server allows up to %d MB.', 'formrio-addons-for-wpforms'), $server_max),
			],
			false
		);

		$size_control = $this->field_element(
			'text',
			$field,
			[
				'slug'  => 'max_size',
				'value' => ! empty($field['max_size']) ? esc_attr($field['max_size']) : $server_max,
			],
			false
		);

		$this->field_element('row', $field, [
			'slug'    => 'max_size',
			'content' => $size_label . $size_control,
		]);

		// Max Number of Files.
		$max_files_label = $this->field_element(
			'label',
			$field,
			[
				'slug'    => 'max_files',
				'value'   => esc_html__('Max Number of Files', 'formrio-addons-for-wpforms'),
				'tooltip' => esc_html__('Maximum number of files a visitor can upload in this field (1-10).', 'formrio-addons-for-wpforms'),
			],
			false
		);

		$max_files_options = [];
		for ($i = 1; $i <= 10; $i++) {
			$max_files_options[(string) $i] = (string) $i;
		}

		$max_files_control = $this->field_element(
			'select',
			$field,
			[
				'slug'    => 'max_files',
				'value'   => ! empty($field['max_files']) ? esc_attr($field['max_files']) : '1',
				'options' => $max_files_options,
			],
			false
		);

		$this->field_element('row', $field, [
			'slug'    => 'max_files',
			'content' => $max_files_label . $max_files_control,
		]);

		// Add to Email Attachment toggle (same pattern as the Required toggle).
		$email_value = isset($field['attach_to_email']) ? esc_attr($field['attach_to_email']) : '0';

		$email_output = $this->field_element(
			'toggle',
			$field,
			[
				'slug'    => 'attach_to_email',
				'value'   => $email_value,
				'desc'    => esc_html__('Add to Email Attachment', 'formrio-addons-for-wpforms'),
				'tooltip' => esc_html__('When enabled, uploaded files will be attached to the notification email sent for this form.', 'formrio-addons-for-wpforms'),
			],
			false
		);

		$this->field_element('row', $field, [
			'slug'    => 'attach_to_email',
			'content' => $email_output,
		]);

		// Required.
		$this->field_option('required', $field);

		$this->field_option('basic-options', $field, array('markup' => 'close'));

		// Advanced field options.
		$this->field_option('advanced-options', $field, array('markup' => 'open'));

		$this->field_option('css', $field);
		$this->field_option('label_hide', $field);

		$this->field_option('advanced-options', $field, array('markup' => 'close'));
	}

	/**
	 * Field preview inside the builder.
	 */
	public function field_preview($field)
	{
		$this->field_preview_option('label', $field);

		$extensions = ! empty($field['extensions']) ? esc_attr($field['extensions']) : 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip';
		$max_size   = ! empty($field['max_size']) ? $field['max_size'] : $this->get_server_max_upload_mb();
		$max_files  = ! empty($field['max_files']) ? $field['max_files'] : 1;

		echo '<div class="fawpf-file-upload-preview">';
		echo '<div class="fawpf-file-upload-dropzone">';
		echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>';
		echo '<p>' . esc_html__('Drop files here or click to upload', 'formrio-addons-for-wpforms') . '</p>';
		echo '<small>';
		printf(
			/* translators: 1: allowed extensions, 2: max file size, 3: max number of files */
			esc_html__('Allowed: %1$s | Max size: %2$d MB | Max files: %3$d', 'formrio-addons-for-wpforms'),
			esc_html($extensions),
			absint($max_size),
			absint($max_files)
		);
		echo '</small>';
		echo '</div>';
		echo '</div>';

		$this->field_preview_option('description', $field);
	}

	/**
	 * Field display on the form frontend.
	 */
	public function field_display($field, $deprecated, $form_data)
	{
		$primary    = ! empty($field['properties']['inputs']['primary']) ? $field['properties']['inputs']['primary'] : array();
		$extensions = ! empty($field['extensions']) ? sanitize_text_field($field['extensions']) : 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip';
		$max_size   = ! empty($field['max_size']) ? absint($field['max_size']) : $this->get_server_max_upload_mb();
		$max_files  = ! empty($field['max_files']) ? absint($field['max_files']) : 1;

		// Build the accept attribute from extensions.
		$ext_array = array_map('trim', explode(',', $extensions));
		$accept    = implode(',', array_map(function ($ext) {
			return '.' . ltrim($ext, '.');
		}, $ext_array));

		$field_id = absint($field['id']);
		$form_id  = absint($form_data['id']);

		echo '<div class="fawpf-file-upload-wrap"'
			. ' data-max-size="' . esc_attr($max_size) . '"'
			. ' data-max-files="' . esc_attr($max_files) . '"'
			. ' data-extensions="' . esc_attr($extensions) . '"'
			. '>';

		// Dropzone area.
		echo '<div class="fawpf-file-upload-dropzone" tabindex="0" role="button" aria-label="' . esc_attr__('Click or drag files to upload', 'formrio-addons-for-wpforms') . '">';
		echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>';
		echo '<p>' . esc_html__('Drop files here or click to upload', 'formrio-addons-for-wpforms') . '</p>';
		echo '<small>';
		printf(
			/* translators: 1: allowed extensions, 2: max file size */
			esc_html__('Allowed: %1$s | Max size: %2$d MB', 'formrio-addons-for-wpforms'),
			esc_html(str_replace(',', ', ', $extensions)),
			absint($max_size)
		);
		if ($max_files > 1) {
			echo ' | ';
			/* translators: %d: max number of files */
			printf(esc_html__('Max files: %d', 'formrio-addons-for-wpforms'), absint($max_files));
		}
		echo '</small>';
		echo '</div>';

		// File input (hidden, triggered by dropzone click).
		printf(
			'<input type="file" name="fawpf_file_upload_%1$d_%2$d[]" id="%3$s" class="fawpf-file-upload-input" accept="%4$s"%5$s style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">',
			absint($form_id),
			absint($field_id),
			esc_attr($primary['id']),
			esc_attr($accept),
			$max_files > 1 ? ' multiple' : ''
		);

		// File list container.
		echo '<div class="fawpf-file-upload-list" aria-live="polite"></div>';

		// Hidden field to track that files were selected (for required validation).
		printf(
			'<input type="hidden" name="wpforms[fields][%1$d]" class="fawpf-file-upload-hidden" value="">',
			absint($field_id)
		);

		echo '</div>';
	}

	/**
	 * Validate field on form submit.
	 */
	public function validate($field_id, $field_submit, $form_data)
	{
		$form_id = $form_data['id'];
		$field   = $form_data['fields'][$field_id];

		$input_name = 'fawpf_file_upload_' . absint($form_id) . '_' . absint($field_id);

		// Check if files were uploaded.
		$files     = $this->get_uploaded_files($input_name);
		$has_files = ! empty($files['name']);

		// Required validation.
		if (! empty($field['required']) && ! $has_files) {
			wpforms()->obj('process')->errors[$form_id][$field_id] = wpforms_get_required_label();
			return;
		}

		if (! $has_files) {
			return;
		}

		$file_count = count($files['name']);

		// Max files check.
		$max_files = ! empty($field['max_files']) ? absint($field['max_files']) : 1;
		if ($file_count > $max_files) {
			wpforms()->obj('process')->errors[$form_id][$field_id] = sprintf(
				/* translators: %d: maximum number of files */
				esc_html__('You can upload a maximum of %d file(s).', 'formrio-addons-for-wpforms'),
				$max_files
			);
			return;
		}

		// Allowed extensions.
		$allowed_ext = ! empty($field['extensions'])
			? array_map('trim', array_map('strtolower', explode(',', $field['extensions'])))
			: ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'zip'];

		// Max file size (in bytes).
		$max_size    = ! empty($field['max_size']) ? absint($field['max_size']) : $this->get_server_max_upload_mb();
		$max_bytes   = $max_size * 1024 * 1024;

		for ($i = 0; $i < $file_count; $i++) {

			// Skip empty slots.
			if (empty($files['name'][$i])) {
				continue;
			}

			// Check for upload errors.
			if ($files['error'][$i] !== UPLOAD_ERR_OK) {
				wpforms()->obj('process')->errors[$form_id][$field_id] = esc_html__('There was an error uploading your file. Please try again.', 'formrio-addons-for-wpforms');
				return;
			}

			// Check file size.
			if ($files['size'][$i] > $max_bytes) {
				wpforms()->obj('process')->errors[$form_id][$field_id] = sprintf(
					/* translators: %d: maximum file size in MB */
					esc_html__('File size exceeds the maximum allowed size of %d MB.', 'formrio-addons-for-wpforms'),
					$max_size
				);
				return;
			}

			// Check extension.
			$file_ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
			if (! in_array($file_ext, $allowed_ext, true)) {
				wpforms()->obj('process')->errors[$form_id][$field_id] = sprintf(
					/* translators: %s: allowed extensions */
					esc_html__('File type not allowed. Accepted types: %s', 'formrio-addons-for-wpforms'),
					implode(', ', $allowed_ext)
				);
				return;
			}

			// MIME type verification using WordPress core.
			$file_check = wp_check_filetype_and_ext(
				$files['tmp_name'][$i],
				$files['name'][$i]
			);

			if (empty($file_check['ext']) || empty($file_check['type'])) {
				wpforms()->obj('process')->errors[$form_id][$field_id] = esc_html__('The uploaded file could not be verified. Please try a different file.', 'formrio-addons-for-wpforms');
				return;
			}
		}
	}

	/**
	 * Format field before saving.
	 */
	public function format($field_id, $field_submit, $form_data)
	{
		$form_id    = absint($form_data['id']);
		$field      = $form_data['fields'][$field_id];
		$name       = ! empty($field['label']) ? $field['label'] : '';
		$input_name = 'fawpf_file_upload_' . $form_id . '_' . absint($field_id);
		$files      = $this->get_uploaded_files($input_name);
		$has_files  = ! empty($files['name']);

		if (! $has_files) {
			wpforms()->obj('process')->fields[$field_id] = [
				'name'  => $name,
				'value' => '',
				'id'    => absint($field_id),
				'type'  => $this->type,
			];
			return;
		}

		$file_count = count($files['name']);
		$file_urls  = [];

		// Create the form-specific upload directory.
		$upload_dir = trailingslashit($this->get_upload_dir()) . $form_id;

		if (! is_dir($upload_dir)) {
			wp_mkdir_p($upload_dir);

			// Add an index.html to prevent directory listing.
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
			file_put_contents($upload_dir . '/index.html', '');
		}

		// Protect the upload directory.
		$this->write_htaccess($upload_dir);

		// Resolve the URL BEFORE hooking upload_dir. get_upload_url() calls
		// wp_upload_dir(), which applies the upload_dir filter; calling it
		// from inside the filter callback recursed until memory ran out.
		$upload_url = trailingslashit($this->get_upload_url()) . $form_id;

		// Temporarily override the upload directory (no wp_upload_dir() calls in here).
		$override_dir = function ($uploads) use ($upload_dir, $upload_url) {
			$uploads['path']   = $upload_dir;
			$uploads['url']    = $upload_url;
			$uploads['subdir'] = '';
			return $uploads;
		};

		for ($i = 0; $i < $file_count; $i++) {

			if (empty($files['name'][$i]) || $files['error'][$i] !== UPLOAD_ERR_OK) {
				continue;
			}

			// Use wp_handle_upload() — the WordPress-recommended approach.
			$file_array = [
				'name'     => $files['name'][$i],
				'type'     => $files['type'][$i],
				'tmp_name' => $files['tmp_name'][$i],
				'error'    => $files['error'][$i],
				'size'     => $files['size'][$i],
			];

			add_filter('upload_dir', $override_dir);

			$uploaded = wp_handle_upload($file_array, [
				'test_form' => false,
			]);

			remove_filter('upload_dir', $override_dir);

			if (! empty($uploaded['url']) && empty($uploaded['error'])) {
				$file_urls[] = esc_url_raw($uploaded['url']);
			}
		}

		$value = implode("\n", $file_urls);

		wpforms()->obj('process')->fields[$field_id] = [
			'name'       => $name,
			'value'      => $value,
			'value_raw'  => $value,
			'id'         => absint($field_id),
			'type'       => $this->type,
		];
	}

	/**
	 * Attach uploaded files to WPForms notification emails.
	 *
	 * Hooks into the `wpforms_email_attachments` filter. For each file
	 * upload field that has the "Add to Email Attachment" toggle enabled,
	 * converts the stored URLs back to local file paths and adds them to
	 * the email's attachment list.
	 *
	 * @param array $attachments Existing attachments.
	 * @param array $data        Notification data.
	 * @param array $fields      Processed fields.
	 * @return array
	 */
	public function email_attachments($attachments, $data, $fields)
	{
		if (empty($fields) || ! is_array($fields)) {
			return $attachments;
		}

		// Get the form data to check field settings.
		$form_id   = ! empty($data['entry']['form_id']) ? absint($data['entry']['form_id']) : 0;
		$form_data = [];

		if ($form_id && function_exists('wpforms') && is_object(wpforms()->form)) {
			$form_obj = wpforms()->form->get($form_id);

			if (! empty($form_obj)) {
				$form_data = wpforms_decode($form_obj->post_content);
			}
		}

		foreach ($fields as $field) {

			if (empty($field['type']) || $field['type'] !== $this->type) {
				continue;
			}

			if (empty($field['value'])) {
				continue;
			}

			$field_id = absint($field['id']);

			// Check if the toggle is enabled for this field.
			if (empty($form_data['fields'][$field_id]['attach_to_email'])) {
				continue;
			}

			// Convert URLs to local file paths.
			$urls       = array_filter(array_map('trim', explode("\n", $field['value'])));
			$upload_dir = wp_upload_dir();
			$base_url   = trailingslashit($upload_dir['baseurl']);
			$base_path  = trailingslashit($upload_dir['basedir']);

			foreach ($urls as $url) {
				// Convert the URL to a local path.
				if (strpos($url, $base_url) === 0) {
					$relative  = str_replace($base_url, '', $url);
					$file_path = $base_path . $relative;

					if (file_exists($file_path)) {
						$attachments[] = $file_path;
					}
				}
			}
		}

		return $attachments;
	}

	/**
	 * Write an .htaccess file to prevent PHP execution in a directory.
	 *
	 * @param string $dir Directory path.
	 */
	private function write_htaccess($dir)
	{
		$htaccess = trailingslashit($dir) . '.htaccess';

		if (file_exists($htaccess)) {
			return;
		}

		$rules  = "Options -Indexes\n";
		$rules .= "<Files *.php>\n";
		$rules .= "deny from all\n";
		$rules .= "</Files>\n";
		$rules .= "<Files *.phtml>\n";
		$rules .= "deny from all\n";
		$rules .= "</Files>\n";

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		file_put_contents($htaccess, $rules);
	}

	/**
	 * Enqueue frontend CSS.
	 */
	public function frontend_css()
	{
		wp_enqueue_style('fawpf-frontend');
	}

	/**
	 * Enqueue frontend JS.
	 */
	public function frontend_js()
	{
		wp_enqueue_script('fawpf-frontend');
	}
}

new FAWPF_Field_File_Upload();

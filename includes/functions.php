<?php

if (! defined('ABSPATH')) {
	exit;
}

function fawpf_size_to_bytes($size)
{

	if (is_numeric($size)) {
		return $size;
	}

	$suffix = substr($size, -1);
	$value  = substr($size, 0, -1);

	switch (strtoupper($suffix)) {
		case 'P':
			$value *= 1024;

		case 'T':
			$value *= 1024;

		case 'G':
			$value *= 1024;

		case 'M':
			$value *= 1024;

		case 'K':
			$value *= 1024;
			break;
	}

	return $value;
}

/**
 * Get Max Upload size
 */
function fawpf_get_max_upload_size($bytes = false)
{

	$max = wp_max_upload_size();
	if ($bytes) {
		return $max;
	}

	return size_format($max);
}

/**
 * Countries
 */
function fawpf_get_countries()
{

	$countries = array(
		'AF' => __('Afghanistan', 'formrio-addons-for-wpforms'),
		'AL' => __('Albania', 'formrio-addons-for-wpforms'),
		'DZ' => __('Algeria', 'formrio-addons-for-wpforms'),
		'AS' => __('American Samoa', 'formrio-addons-for-wpforms'),
		'AD' => __('Andorra', 'formrio-addons-for-wpforms'),
		'AO' => __('Angola', 'formrio-addons-for-wpforms'),
		'AI' => __('Anguilla', 'formrio-addons-for-wpforms'),
		'AQ' => __('Antarctica', 'formrio-addons-for-wpforms'),
		'AG' => __('Antigua and Barbuda', 'formrio-addons-for-wpforms'),
		'AR' => __('Argentina', 'formrio-addons-for-wpforms'),
		'AM' => __('Armenia', 'formrio-addons-for-wpforms'),
		'AW' => __('Aruba', 'formrio-addons-for-wpforms'),
		'AU' => __('Australia', 'formrio-addons-for-wpforms'),
		'AT' => __('Austria', 'formrio-addons-for-wpforms'),
		'AZ' => __('Azerbaijan', 'formrio-addons-for-wpforms'),
		'BS' => __('Bahamas', 'formrio-addons-for-wpforms'),
		'BH' => __('Bahrain', 'formrio-addons-for-wpforms'),
		'BD' => __('Bangladesh', 'formrio-addons-for-wpforms'),
		'BB' => __('Barbados', 'formrio-addons-for-wpforms'),
		'BY' => __('Belarus', 'formrio-addons-for-wpforms'),
		'BE' => __('Belgium', 'formrio-addons-for-wpforms'),
		'BZ' => __('Belize', 'formrio-addons-for-wpforms'),
		'BJ' => __('Benin', 'formrio-addons-for-wpforms'),
		'BM' => __('Bermuda', 'formrio-addons-for-wpforms'),
		'BT' => __('Bhutan', 'formrio-addons-for-wpforms'),
		'BO' => __('Bolivia', 'formrio-addons-for-wpforms'),
		'BA' => __('Bosnia and Herzegovina', 'formrio-addons-for-wpforms'),
		'BW' => __('Botswana', 'formrio-addons-for-wpforms'),
		'BV' => __('Bouvet Island', 'formrio-addons-for-wpforms'),
		'BR' => __('Brazil', 'formrio-addons-for-wpforms'),
		'BQ' => __('British Antarctic Territory', 'formrio-addons-for-wpforms'),
		'IO' => __('British Indian Ocean Territory', 'formrio-addons-for-wpforms'),
		'VG' => __('British Virgin Islands', 'formrio-addons-for-wpforms'),
		'BN' => __('Brunei', 'formrio-addons-for-wpforms'),
		'BG' => __('Bulgaria', 'formrio-addons-for-wpforms'),
		'BF' => __('Burkina Faso', 'formrio-addons-for-wpforms'),
		'BI' => __('Burundi', 'formrio-addons-for-wpforms'),
		'KH' => __('Cambodia', 'formrio-addons-for-wpforms'),
		'CM' => __('Cameroon', 'formrio-addons-for-wpforms'),
		'CA' => __('Canada', 'formrio-addons-for-wpforms'),
		'CV' => __('Cape Verde', 'formrio-addons-for-wpforms'),
		'KY' => __('Cayman Islands', 'formrio-addons-for-wpforms'),
		'CF' => __('Central African Republic', 'formrio-addons-for-wpforms'),
		'TD' => __('Chad', 'formrio-addons-for-wpforms'),
		'CL' => __('Chile', 'formrio-addons-for-wpforms'),
		'CN' => __('China', 'formrio-addons-for-wpforms'),
		'CX' => __('Christmas Island', 'formrio-addons-for-wpforms'),
		'CC' => __('Cocos [Keeling] Islands', 'formrio-addons-for-wpforms'),
		'CO' => __('Colombia', 'formrio-addons-for-wpforms'),
		'KM' => __('Comoros', 'formrio-addons-for-wpforms'),
		'CG' => __('Congo - Brazzaville', 'formrio-addons-for-wpforms'),
		'CD' => __('Congo - Kinshasa', 'formrio-addons-for-wpforms'),
		'CK' => __('Cook Islands', 'formrio-addons-for-wpforms'),
		'CR' => __('Costa Rica', 'formrio-addons-for-wpforms'),
		'HR' => __('Croatia', 'formrio-addons-for-wpforms'),
		'CU' => __('Cuba', 'formrio-addons-for-wpforms'),
		'CY' => __('Cyprus', 'formrio-addons-for-wpforms'),
		'CZ' => __('Czech Republic', 'formrio-addons-for-wpforms'),
		'CI' => __('Côte d’Ivoire', 'formrio-addons-for-wpforms'),
		'DK' => __('Denmark', 'formrio-addons-for-wpforms'),
		'DJ' => __('Djibouti', 'formrio-addons-for-wpforms'),
		'DM' => __('Dominica', 'formrio-addons-for-wpforms'),
		'DO' => __('Dominican Republic', 'formrio-addons-for-wpforms'),
		'EC' => __('Ecuador', 'formrio-addons-for-wpforms'),
		'EG' => __('Egypt', 'formrio-addons-for-wpforms'),
		'SV' => __('El Salvador', 'formrio-addons-for-wpforms'),
		'GQ' => __('Equatorial Guinea', 'formrio-addons-for-wpforms'),
		'ER' => __('Eritrea', 'formrio-addons-for-wpforms'),
		'EE' => __('Estonia', 'formrio-addons-for-wpforms'),
		'ET' => __('Ethiopia', 'formrio-addons-for-wpforms'),
		'FK' => __('Falkland Islands', 'formrio-addons-for-wpforms'),
		'FO' => __('Faroe Islands', 'formrio-addons-for-wpforms'),
		'FJ' => __('Fiji', 'formrio-addons-for-wpforms'),
		'FI' => __('Finland', 'formrio-addons-for-wpforms'),
		'FR' => __('France', 'formrio-addons-for-wpforms'),
		'GF' => __('French Guiana', 'formrio-addons-for-wpforms'),
		'PF' => __('French Polynesia', 'formrio-addons-for-wpforms'),
		'TF' => __('French Southern Territories', 'formrio-addons-for-wpforms'),
		'GA' => __('Gabon', 'formrio-addons-for-wpforms'),
		'GM' => __('Gambia', 'formrio-addons-for-wpforms'),
		'GE' => __('Georgia', 'formrio-addons-for-wpforms'),
		'DE' => __('Germany', 'formrio-addons-for-wpforms'),
		'GH' => __('Ghana', 'formrio-addons-for-wpforms'),
		'GI' => __('Gibraltar', 'formrio-addons-for-wpforms'),
		'GR' => __('Greece', 'formrio-addons-for-wpforms'),
		'GL' => __('Greenland', 'formrio-addons-for-wpforms'),
		'GD' => __('Grenada', 'formrio-addons-for-wpforms'),
		'GP' => __('Guadeloupe', 'formrio-addons-for-wpforms'),
		'GU' => __('Guam', 'formrio-addons-for-wpforms'),
		'GT' => __('Guatemala', 'formrio-addons-for-wpforms'),
		'GG' => __('Guernsey', 'formrio-addons-for-wpforms'),
		'GN' => __('Guinea', 'formrio-addons-for-wpforms'),
		'GW' => __('Guinea-Bissau', 'formrio-addons-for-wpforms'),
		'GY' => __('Guyana', 'formrio-addons-for-wpforms'),
		'HT' => __('Haiti', 'formrio-addons-for-wpforms'),
		'HM' => __('Heard Island and McDonald Islands', 'formrio-addons-for-wpforms'),
		'HN' => __('Honduras', 'formrio-addons-for-wpforms'),
		'HK' => __('Hong Kong SAR China', 'formrio-addons-for-wpforms'),
		'HU' => __('Hungary', 'formrio-addons-for-wpforms'),
		'IS' => __('Iceland', 'formrio-addons-for-wpforms'),
		'IN' => __('India', 'formrio-addons-for-wpforms'),
		'ID' => __('Indonesia', 'formrio-addons-for-wpforms'),
		'IR' => __('Iran', 'formrio-addons-for-wpforms'),
		'IQ' => __('Iraq', 'formrio-addons-for-wpforms'),
		'IE' => __('Ireland', 'formrio-addons-for-wpforms'),
		'IM' => __('Isle of Man', 'formrio-addons-for-wpforms'),
		'IL' => __('Israel', 'formrio-addons-for-wpforms'),
		'IT' => __('Italy', 'formrio-addons-for-wpforms'),
		'JM' => __('Jamaica', 'formrio-addons-for-wpforms'),
		'JP' => __('Japan', 'formrio-addons-for-wpforms'),
		'JE' => __('Jersey', 'formrio-addons-for-wpforms'),
		'JO' => __('Jordan', 'formrio-addons-for-wpforms'),
		'KZ' => __('Kazakhstan', 'formrio-addons-for-wpforms'),
		'KE' => __('Kenya', 'formrio-addons-for-wpforms'),
		'KI' => __('Kiribati', 'formrio-addons-for-wpforms'),
		'KW' => __('Kuwait', 'formrio-addons-for-wpforms'),
		'KG' => __('Kyrgyzstan', 'formrio-addons-for-wpforms'),
		'LA' => __('Laos', 'formrio-addons-for-wpforms'),
		'LV' => __('Latvia', 'formrio-addons-for-wpforms'),
		'LB' => __('Lebanon', 'formrio-addons-for-wpforms'),
		'LS' => __('Lesotho', 'formrio-addons-for-wpforms'),
		'LR' => __('Liberia', 'formrio-addons-for-wpforms'),
		'LY' => __('Libya', 'formrio-addons-for-wpforms'),
		'LI' => __('Liechtenstein', 'formrio-addons-for-wpforms'),
		'LT' => __('Lithuania', 'formrio-addons-for-wpforms'),
		'LU' => __('Luxembourg', 'formrio-addons-for-wpforms'),
		'MO' => __('Macau SAR China', 'formrio-addons-for-wpforms'),
		'MK' => __('Macedonia', 'formrio-addons-for-wpforms'),
		'MG' => __('Madagascar', 'formrio-addons-for-wpforms'),
		'MW' => __('Malawi', 'formrio-addons-for-wpforms'),
		'MY' => __('Malaysia', 'formrio-addons-for-wpforms'),
		'MV' => __('Maldives', 'formrio-addons-for-wpforms'),
		'ML' => __('Mali', 'formrio-addons-for-wpforms'),
		'MT' => __('Malta', 'formrio-addons-for-wpforms'),
		'MH' => __('Marshall Islands', 'formrio-addons-for-wpforms'),
		'MQ' => __('Martinique', 'formrio-addons-for-wpforms'),
		'MR' => __('Mauritania', 'formrio-addons-for-wpforms'),
		'MU' => __('Mauritius', 'formrio-addons-for-wpforms'),
		'YT' => __('Mayotte', 'formrio-addons-for-wpforms'),
		'MX' => __('Mexico', 'formrio-addons-for-wpforms'),
		'FM' => __('Micronesia', 'formrio-addons-for-wpforms'),
		'MD' => __('Moldova', 'formrio-addons-for-wpforms'),
		'MC' => __('Monaco', 'formrio-addons-for-wpforms'),
		'MN' => __('Mongolia', 'formrio-addons-for-wpforms'),
		'ME' => __('Montenegro', 'formrio-addons-for-wpforms'),
		'MS' => __('Montserrat', 'formrio-addons-for-wpforms'),
		'MA' => __('Morocco', 'formrio-addons-for-wpforms'),
		'MZ' => __('Mozambique', 'formrio-addons-for-wpforms'),
		'MM' => __('Myanmar [Burma]', 'formrio-addons-for-wpforms'),
		'NA' => __('Namibia', 'formrio-addons-for-wpforms'),
		'NR' => __('Nauru', 'formrio-addons-for-wpforms'),
		'NP' => __('Nepal', 'formrio-addons-for-wpforms'),
		'NL' => __('Netherlands', 'formrio-addons-for-wpforms'),
		'NC' => __('New Caledonia', 'formrio-addons-for-wpforms'),
		'NZ' => __('New Zealand', 'formrio-addons-for-wpforms'),
		'NI' => __('Nicaragua', 'formrio-addons-for-wpforms'),
		'NE' => __('Niger', 'formrio-addons-for-wpforms'),
		'NG' => __('Nigeria', 'formrio-addons-for-wpforms'),
		'NU' => __('Niue', 'formrio-addons-for-wpforms'),
		'NF' => __('Norfolk Island', 'formrio-addons-for-wpforms'),
		'KP' => __('North Korea', 'formrio-addons-for-wpforms'),
		'MP' => __('Northern Mariana Islands', 'formrio-addons-for-wpforms'),
		'NO' => __('Norway', 'formrio-addons-for-wpforms'),
		'OM' => __('Oman', 'formrio-addons-for-wpforms'),
		'PK' => __('Pakistan', 'formrio-addons-for-wpforms'),
		'PW' => __('Palau', 'formrio-addons-for-wpforms'),
		'PS' => __('Palestinian Territories', 'formrio-addons-for-wpforms'),
		'PA' => __('Panama', 'formrio-addons-for-wpforms'),
		'PG' => __('Papua New Guinea', 'formrio-addons-for-wpforms'),
		'PY' => __('Paraguay', 'formrio-addons-for-wpforms'),
		'PE' => __('Peru', 'formrio-addons-for-wpforms'),
		'PH' => __('Philippines', 'formrio-addons-for-wpforms'),
		'PN' => __('Pitcairn Islands', 'formrio-addons-for-wpforms'),
		'PL' => __('Poland', 'formrio-addons-for-wpforms'),
		'PT' => __('Portugal', 'formrio-addons-for-wpforms'),
		'PR' => __('Puerto Rico', 'formrio-addons-for-wpforms'),
		'QA' => __('Qatar', 'formrio-addons-for-wpforms'),
		'RO' => __('Romania', 'formrio-addons-for-wpforms'),
		'RU' => __('Russia', 'formrio-addons-for-wpforms'),
		'RW' => __('Rwanda', 'formrio-addons-for-wpforms'),
		'BL' => __('Saint Barthélemy', 'formrio-addons-for-wpforms'),
		'SH' => __('Saint Helena', 'formrio-addons-for-wpforms'),
		'KN' => __('Saint Kitts and Nevis', 'formrio-addons-for-wpforms'),
		'LC' => __('Saint Lucia', 'formrio-addons-for-wpforms'),
		'MF' => __('Saint Martin', 'formrio-addons-for-wpforms'),
		'PM' => __('Saint Pierre and Miquelon', 'formrio-addons-for-wpforms'),
		'VC' => __('Saint Vincent and the Grenadines', 'formrio-addons-for-wpforms'),
		'WS' => __('Samoa', 'formrio-addons-for-wpforms'),
		'SM' => __('San Marino', 'formrio-addons-for-wpforms'),
		'SA' => __('Saudi Arabia', 'formrio-addons-for-wpforms'),
		'SN' => __('Senegal', 'formrio-addons-for-wpforms'),
		'RS' => __('Serbia', 'formrio-addons-for-wpforms'),
		'SC' => __('Seychelles', 'formrio-addons-for-wpforms'),
		'SL' => __('Sierra Leone', 'formrio-addons-for-wpforms'),
		'SG' => __('Singapore', 'formrio-addons-for-wpforms'),
		'SK' => __('Slovakia', 'formrio-addons-for-wpforms'),
		'SI' => __('Slovenia', 'formrio-addons-for-wpforms'),
		'SB' => __('Solomon Islands', 'formrio-addons-for-wpforms'),
		'SO' => __('Somalia', 'formrio-addons-for-wpforms'),
		'ZA' => __('South Africa', 'formrio-addons-for-wpforms'),
		'GS' => __('South Georgia and the South Sandwich Islands', 'formrio-addons-for-wpforms'),
		'KR' => __('South Korea', 'formrio-addons-for-wpforms'),
		'ES' => __('Spain', 'formrio-addons-for-wpforms'),
		'LK' => __('Sri Lanka', 'formrio-addons-for-wpforms'),
		'SD' => __('Sudan', 'formrio-addons-for-wpforms'),
		'SR' => __('Suriname', 'formrio-addons-for-wpforms'),
		'SJ' => __('Svalbard and Jan Mayen', 'formrio-addons-for-wpforms'),
		'SZ' => __('Swaziland', 'formrio-addons-for-wpforms'),
		'SE' => __('Sweden', 'formrio-addons-for-wpforms'),
		'CH' => __('Switzerland', 'formrio-addons-for-wpforms'),
		'SY' => __('Syria', 'formrio-addons-for-wpforms'),
		'ST' => __('São Tomé and Príncipe', 'formrio-addons-for-wpforms'),
		'TW' => __('Taiwan', 'formrio-addons-for-wpforms'),
		'TJ' => __('Tajikistan', 'formrio-addons-for-wpforms'),
		'TZ' => __('Tanzania', 'formrio-addons-for-wpforms'),
		'TH' => __('Thailand', 'formrio-addons-for-wpforms'),
		'TL' => __('Timor-Leste', 'formrio-addons-for-wpforms'),
		'TG' => __('Togo', 'formrio-addons-for-wpforms'),
		'TK' => __('Tokelau', 'formrio-addons-for-wpforms'),
		'TO' => __('Tonga', 'formrio-addons-for-wpforms'),
		'TT' => __('Trinidad and Tobago', 'formrio-addons-for-wpforms'),
		'TN' => __('Tunisia', 'formrio-addons-for-wpforms'),
		'TR' => __('Turkey', 'formrio-addons-for-wpforms'),
		'TM' => __('Turkmenistan', 'formrio-addons-for-wpforms'),
		'TC' => __('Turks and Caicos Islands', 'formrio-addons-for-wpforms'),
		'TV' => __('Tuvalu', 'formrio-addons-for-wpforms'),
		'UM' => __('U.S. Minor Outlying Islands', 'formrio-addons-for-wpforms'),
		'VI' => __('U.S. Virgin Islands', 'formrio-addons-for-wpforms'),
		'UG' => __('Uganda', 'formrio-addons-for-wpforms'),
		'UA' => __('Ukraine', 'formrio-addons-for-wpforms'),
		'AE' => __('United Arab Emirates', 'formrio-addons-for-wpforms'),
		'GB' => __('United Kingdom', 'formrio-addons-for-wpforms'),
		'US' => __('United States', 'formrio-addons-for-wpforms'),
		'UY' => __('Uruguay', 'formrio-addons-for-wpforms'),
		'UZ' => __('Uzbekistan', 'formrio-addons-for-wpforms'),
		'VU' => __('Vanuatu', 'formrio-addons-for-wpforms'),
		'VA' => __('Vatican City', 'formrio-addons-for-wpforms'),
		'VE' => __('Venezuela', 'formrio-addons-for-wpforms'),
		'VN' => __('Vietnam', 'formrio-addons-for-wpforms'),
		'WF' => __('Wallis and Futuna', 'formrio-addons-for-wpforms'),
		'EH' => __('Western Sahara', 'formrio-addons-for-wpforms'),
		'YE' => __('Yemen', 'formrio-addons-for-wpforms'),
		'ZM' => __('Zambia', 'formrio-addons-for-wpforms'),
		'ZW' => __('Zimbabwe', 'formrio-addons-for-wpforms'),
		'AX' => __('Åland Islands', 'formrio-addons-for-wpforms'),
	);

	return $countries;
}

/**
 * Sanitize Array
 */
function fawpf_sanitize_array($array)
{
	foreach ($array as $key => &$value) {
		if (is_array($value)) {
			$value = fawpf_sanitize_array($value);
		} elseif (in_array($value, array('true', 'false'))) {
			$value = filter_var($value, FILTER_VALIDATE_BOOLEAN);
		} elseif (is_numeric($value)) {
			if (strpos($value, '.') !== false) {
				$value = floatval($value);
			} elseif (filter_var($value, FILTER_VALIDATE_INT) !== false && $value <= PHP_INT_MAX) {
				$value = intval($value);
			} else {
				// Keep large integers or non-integer values as string
				$value = $value;
			}
		} else {
			$value = wp_kses_post($value);
		}
	}

	return $array;
}

/**
 * Settings
 */
function fawpf_get_settings($key = null, $default = null)
{
	$settings = (array) get_option('fawpf_settings', array());

	// Single flat list of active addon keys — fields, features, and
	// integrations alike (see Addons::get_fields_map() for the
	// key => title map every entry here refers to). No per-type storage.
	if (! isset($settings['addons'])) {
		$settings['addons'] = array(
			'address',
			'country-list',
			'file-upload',
			'image-upload',
			'honeypot',
			'phone',
			'range-slider',
			'star-rating',
			'yes-no',
			'section-divider',
			'dynamic-text',
			'date-time',
			'website-url',
			'hidden-field',
			'preview',
			'entries',
		);
	}

	if (empty($settings) && ! empty($default)) {
		return $default;
	}

	if (empty($key)) {
		return ! empty($settings) ? $settings : array();
	}

	return $settings[$key] ?? $default;
}

/**
 * Get Forms
 */
function fawpf_get_forms()
{
	$posts = get_posts(
		array(
			'post_type'   => 'wpforms',
			'numberposts' => -1,
		)
	);

	$forms = array();
	foreach ($posts as $post) {
		$post_id           = $post->ID;
		$post_title        = $post->post_title;
		$forms[$post_id] = ! empty($post_title) ? $post_title : '';
	}

	return $forms;
}


/**
 * Get all contact forms and their content
 *
 * @since 1.0.1
 *
 * @return array An array of contact forms and their content.
 */
function fawpf_get_forms_data()
{
	$posts = get_posts(
		array(
			'post_type'   => 'wpforms',
			'numberposts' => -1,
		)
	);

	$forms = array();

	foreach ($posts as $post) {
		$post_id = $post->ID;

		$meta_keys = array(
			'_form',
			'_mail',
			'_mail_2',
			'_messages',
			'_additional_settings',
			'_locale',
			'_hash',
		);

		// Initialize form data with basic post details.
		$form_data = array_filter(
			array(
				'id'      => $post_id,
				'title'   => $post->post_title ?? '',
				'status'  => $post->post_status ?? '',
			)
		);

		// Fetch and add meta values only if they exist.
		foreach ($meta_keys as $key) {
			$meta_value = get_post_meta($post_id, $key, true);
			if (! empty($meta_value)) {
				$form_data[$key] = $meta_value;
			}
		}

		// Add to the forms array.
		$forms[] = $form_data;
	}

	return $forms;
}

/**
 * Formats and sanitizes an entry array for a form.
 *
 * This function takes an associative array representing a form entry
 * and performs the following operations:
 * - Converts the 'id', 'form_id', and 'status' fields to integers.
 * - Sanitizes the 'form_name', 'form_data', 'created_at', and 'updated_at'
 *   fields as text.
 *
 * @param array $entry An associative array containing the form entry data.
 * @return array The formatted and sanitized entry array.
 */
function fawpf_get_formatted_entry($entry)
{
	if (empty($entry)) {
		return array();
	}

	$entry['id']         = intval($entry['id']);
	$entry['form_id']    = intval($entry['form_id']);
	$entry['form_name']  = sanitize_text_field($entry['form_name']);
	$entry['form_data']  = sanitize_text_field($entry['form_data']);
	$entry['status']     = intval($entry['status']);
	$entry['created_at'] = sanitize_text_field($entry['created_at']);
	$entry['updated_at'] = sanitize_text_field($entry['updated_at']);

	return $entry;
}

/**
 * Retrieves one or all entries from the database.
 *
 * If an ID is provided, retrieves the single entry with that ID.
 * If no ID is provided, retrieves all entries.
 *
 * @param int $id The ID of the entry to retrieve.
 * @return array An array of entry data, or a single entry if $id is provided.
 */
function fawpf_get_entries($id = false)
{
	global $wpdb;

	$table_name = esc_sql($wpdb->prefix . 'fawpf_entries');

	if ($id) {
		// Custom plugin table; $table_name is esc_sql()'d, the id goes through prepare().
		$entry = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id), ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

		return fawpf_get_formatted_entry($entry);
	}

	// Custom plugin table; $table_name is esc_sql()'d and the query takes no input.
	$entries = $wpdb->get_results("SELECT * FROM $table_name", ARRAY_A); // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.PreparedSQL.InterpolatedNotPrepared

	$formatted_entries = array();

	if (! empty($entries)) {
		foreach ($entries as $entry) {
			$formatted_entries[] = fawpf_get_formatted_entry($entry);
		}
	}

	if (0 === $id) {
		return $formatted_entries[0];
	}

	return $formatted_entries;
}


/**
 * Retrieves all exportable data
 *
 * This function returns an array with all exportable data, including all form data,
 * all entries, and all settings.
 *
 * @return array An array of exportable data.
 */
function fawpf_get_all_export_data()
{
	return array(
		'forms'    => fawpf_get_forms_data(),
		'entries'  => fawpf_get_entries(),
		'settings' => fawpf_get_settings(),
	);
}

<?php

namespace FAWPF;

if (! defined('ABSPATH')) {
	exit;
}

/**
 * Pure-PHP IBAN validator (PHP 7.4 compatible).
 *
 * Replaces jschaedl/iban-validation, whose PHP 8-only syntax (match,
 * union/nullable typed properties) made it unusable as a Composer
 * dependency on PHP 7.4. The country-rule data this class reads was
 * ported verbatim from that library's iban_registry.php resource.
 */
class Iban_Validator
{

	/**
	 * @var array|null Lazily-loaded SWIFT IBAN registry (country code => rules).
	 */
	private static $registry = null;

	/**
	 * @var string[] Human-readable violations from the last validate() call.
	 */
	private $violations = array();

	/**
	 * Validate a raw IBAN string.
	 *
	 * @param string $iban Raw, user-supplied IBAN (may contain spaces/lowercase).
	 * @return bool True when the IBAN is structurally and checksum valid.
	 */
	public function validate($iban)
	{
		$this->violations = array();

		$normalized   = self::normalize($iban);
		$country_code = substr($normalized, 0, 2);
		$registry     = self::get_registry();

		if (! isset($registry[$country_code])) {
			$this->violations[] = __('The requested country is not supported!', 'formrio-addons-for-wpforms');

			// Unsupported country makes every other check meaningless.
			return false;
		}

		$rules = $registry[$country_code];
		$valid = true;

		if (strlen($normalized) !== (int) $rules['iban_length']) {
			$this->violations[] = __('The length of the given Iban is not valid!', 'formrio-addons-for-wpforms');
			$valid = false;
		}

		if (1 !== preg_match($rules['iban_regex'], $normalized)) {
			$this->violations[] = __('The format of the given Iban is not valid!', 'formrio-addons-for-wpforms');
			$valid = false;
		}

		if (! self::has_valid_checksum($normalized, $country_code)) {
			$this->violations[] = __('The checksum of the given Iban is not valid!', 'formrio-addons-for-wpforms');
			$valid = false;
		}

		return $valid;
	}

	/**
	 * Violations recorded by the most recent validate() call.
	 *
	 * @return string[]
	 */
	public function get_violations()
	{
		return $this->violations;
	}

	/**
	 * Normalize a raw IBAN: uppercase, strip an "IBAN"/"IIBAN" prefix and
	 * any character that isn't alphanumeric.
	 *
	 * @param string $iban
	 * @return string
	 */
	public static function normalize($iban)
	{
		$normalized = trim(strtoupper((string) $iban));

		return preg_replace(array('/^I?IBAN/', '/[^A-Z0-9]/'), '', $normalized);
	}

	/**
	 * ISO 7064 mod-97-10 checksum check (rearranged BBAN + country + checksum,
	 * letters converted to numbers A=10..Z=35, result mod 97 must equal 1).
	 *
	 * @param string $normalized_iban
	 * @param string $country_code
	 * @return bool
	 */
	private static function has_valid_checksum($normalized_iban, $country_code)
	{
		$checksum = substr($normalized_iban, 2, 2);

		if (! preg_match('/^\d{2}$/', $checksum)) {
			return false;
		}

		$bban          = substr($normalized_iban, 4);
		$rearranged    = $bban . $country_code . $checksum;
		$numeric_string = '';

		foreach (str_split($rearranged) as $char) {
			$numeric_string .= ctype_upper($char) ? (ord($char) - 55) : $char;
		}

		return '1' === self::big_int_mod97($numeric_string);
	}

	/**
	 * Modulo 97 of an arbitrary-length numeric string, without requiring bcmath.
	 *
	 * @param string $numeric_string
	 * @return string
	 */
	private static function big_int_mod97($numeric_string)
	{
		if (function_exists('bcmod')) {
			return bcmod($numeric_string, '97');
		}

		$chunk_size    = 5;
		$carried_mod   = '';
		$remaining     = $numeric_string;

		do {
			$chunk       = (int) ($carried_mod . substr($remaining, 0, $chunk_size));
			$remaining   = substr($remaining, $chunk_size);
			$carried_mod = (string) ($chunk % 97);
		} while (strlen($remaining));

		return $carried_mod;
	}

	/**
	 * Load and cache the SWIFT IBAN registry data.
	 *
	 * @return array
	 */
	private static function get_registry()
	{
		if (null === self::$registry) {
			self::$registry = require FAWPF_INCLUDES . '/data/iban-registry.php';
		}

		return self::$registry;
	}
}

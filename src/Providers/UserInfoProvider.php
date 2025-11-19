<?php
namespace Layered\IfMenu\Providers;

/**
 * User Info Provider
 *
 * Provides user information utilities including:
 * - IP address detection
 * - Country code detection (via WooCommerce, HTTP headers, or external API)
 *
 * @package Layered\IfMenu
 * @since 0.20.0
 */
class UserInfoProvider {

	/**
	 * Get visitor's IP address
	 *
	 * @return string IP address or empty string
	 */
	public static function getUserIp(): string {
		$ip = apply_filters('user_ip', '');

		if (empty($ip)) {
			$headers = [
				'HTTP_CLIENT_IP',
				'HTTP_X_FORWARDED_FOR',
				'HTTP_X_FORWARDED',
				'HTTP_X_CLUSTER_CLIENT_IP',
				'HTTP_FORWARDED_FOR',
				'HTTP_FORWARDED',
				'REMOTE_ADDR'
			];

			foreach ($headers as $key) {
				if (array_key_exists($key, $_SERVER) === true) {
					foreach (array_map('trim', explode(',', $_SERVER[$key])) as $ip) {
						if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false) {
							return $ip;
						}
					}
				}
			}
		}

		return $ip;
	}

	/**
	 * Get visitor's country code (e.g., US, ES, etc.)
	 *
	 * @return string Country code or empty string
	 */
	public static function getUserCountryCode(): string {
		$countryCode = apply_filters('user_country_code', '');
		return strtoupper($countryCode);
	}

	/**
	 * Detect country code via WooCommerce geolocation
	 *
	 * @param string $countryCode Current country code
	 * @return string Country code
	 */
	public static function detectCountryCodeViaWooCommerce(string $countryCode = ''): string {
		if (!$countryCode && class_exists('WC_Geolocation')) {
			$location = \WC_Geolocation::geolocate_ip();
			if ($location['country'] && !in_array($location['country'], ['A1', 'A2', 'EU', 'AP'])) {
				$countryCode = $location['country'];
			}
		}

		return $countryCode;
	}

	/**
	 * Detect country code via HTTP headers
	 *
	 * @param string $countryCode Current country code
	 * @return string Country code
	 */
	public static function detectCountryCodeViaHeaders(string $countryCode = ''): string {
		if (empty($countryCode)) {
			$headers = [
				'HTTP_CF_IPCOUNTRY',
				'X-AppEngine-country',
				'CloudFront-Viewer-Country',
				'GEOIP_COUNTRY_CODE',
				'HTTP_X_COUNTRY_CODE',
				'HTTP_X_GEO_COUNTRY'
			];

			foreach ($headers as $key) {
				if (isset($_SERVER[$key]) && $_SERVER[$key] && !in_array($_SERVER[$key], ['XX', 'ZZ', 'A1', 'A2', 'EU', 'AP'])) {
					return $_SERVER[$key];
				}
			}
		}

		return $countryCode;
	}

	/**
	 * Detect country code via external API
	 *
	 * @param string $countryCode Current country code
	 * @return string Country code
	 */
	public static function detectCountryCodeViaApi(string $countryCode = ''): string {
		if (!$countryCode) {
			$ip = self::getUserIp();

			if (false === ($countryCode = get_transient('ip-country-code-' . sanitize_key($ip)))) {
				$response = wp_remote_get('https://web-api.com/ip-info/' . $ip . '?key=api_01j9rbgkf8vz3rxa5d6p9h8j20');
				$data = json_decode(wp_remote_retrieve_body($response) ?: '[]');

				if (isset($data->country) && $data->country) {
					$countryCode = $data->country;
					set_transient('ip-country-code-' . sanitize_key($ip), $countryCode, WEEK_IN_SECONDS);
				} else {
					$countryCode = '';
				}
			}
		}

		return $countryCode;
	}

	/**
	 * Register hooks for backward compatibility
	 *
	 * @return void
	 */
	public static function registerHooks() {
		add_filter('user_ip', [self::class, 'getUserIp']);
		add_filter('user_country_code', [self::class, 'detectCountryCodeViaWooCommerce']);
		add_filter('user_country_code', [self::class, 'detectCountryCodeViaHeaders']);
		add_filter('user_country_code', [self::class, 'detectCountryCodeViaApi']);
	}
}

// Backward compatibility: Global functions
if (!function_exists('get_user_ip')) {
	function get_user_ip() {
		return \Layered\IfMenu\Providers\UserInfoProvider::getUserIp();
	}
}

if (!function_exists('get_user_country_code')) {
	function get_user_country_code() {
		return \Layered\IfMenu\Providers\UserInfoProvider::getUserCountryCode();
	}
}

// Register hooks on load
\Layered\IfMenu\Providers\UserInfoProvider::registerHooks();

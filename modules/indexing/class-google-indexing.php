<?php
/**
 * Google Indexing API
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Google_Indexing {

	private $service_account;

	public function __construct() {

		$options = get_option( 'np_ai_settings' );

		$this->service_account = $options['google_service_json'] ?? '';

	}

	public function submit( $url ) {

		if ( empty( $this->service_account ) ) {
			return false;
		}

		/**
		 * Sprint 5
		 *
		 * Google OAuth
		 * JWT Authentication
		 * Access Token
		 * URL_UPDATED Request
		 */

		np_ai_logger()->info(
			'Google Indexing Queue : ' . $url
		);

		return true;

	}

}
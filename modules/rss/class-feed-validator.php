<?php
/**
 * Feed Validator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Feed_Validator {

	public function validate( $url ) {

		if ( empty( $url ) ) {
			return new WP_Error( 'empty_url', 'RSS URL is empty.' );
		}

		if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
			return new WP_Error( 'invalid_url', 'Invalid RSS URL.' );
		}

		require_once ABSPATH . WPINC . '/feed.php';

		$rss = fetch_feed( $url );

		if ( is_wp_error( $rss ) ) {
			return $rss;
		}

		if ( $rss->get_item_quantity() == 0 ) {
			return new WP_Error(
				'empty_feed',
				'Feed contains no articles.'
			);
		}

		return true;

	}

}
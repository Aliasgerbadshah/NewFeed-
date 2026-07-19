<?php
/**
 * Plugin Deactivator
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Deactivator {

	/**
	 * Runs on plugin deactivation.
	 *
	 * @return void
	 */
	public static function deactivate() {

		// Remove scheduled cron
		$timestamp = wp_next_scheduled( 'np_ai_fetch_feeds' );

		if ( $timestamp ) {
			wp_unschedule_event( $timestamp, 'np_ai_fetch_feeds' );
		}

		flush_rewrite_rules();

	}

}
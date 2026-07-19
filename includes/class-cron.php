<?php
/**
 * Cron Manager
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Cron {

	/**
	 * Constructor
	 */
	public function __construct() {

		add_filter(
			'cron_schedules',
			array( $this, 'add_intervals' )
		);

		add_action(
			'np_ai_fetch_feeds',
			array( $this, 'process_queue' )
		);

	}

	/**
	 * Custom Cron Intervals
	 */
	public function add_intervals( $schedules ) {

		$schedules['five_minutes'] = array(
			'interval' => 300,
			'display'  => __( 'Every 5 Minutes', 'newspilot-ai' ),
		);

		$schedules['ten_minutes'] = array(
			'interval' => 600,
			'display'  => __( 'Every 10 Minutes', 'newspilot-ai' ),
		);

		$schedules['fifteen_minutes'] = array(
			'interval' => 900,
			'display'  => __( 'Every 15 Minutes', 'newspilot-ai' ),
		);

		$schedules['thirty_minutes'] = array(
			'interval' => 1800,
			'display'  => __( 'Every 30 Minutes', 'newspilot-ai' ),
		);

		return $schedules;

	}

	/**
	 * Cron Callback
	 */
	public function process_queue() {

		/**
		 * Current Flow
		 *
		 * RSS Fetch
		 * ↓
		 * Queue
		 * ↓
		 * AI
		 * ↓
		 * Publish
		 *
		 * Sprint 2 se yahan RSS Fetcher call hoga.
		 */

		do_action( 'np_ai_process_queue' );

	}

}
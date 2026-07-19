<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Health_Monitor {

	public function check() {

		global $wpdb;

		$status = array();

		$status['feeds'] = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->prefix}np_feeds WHERE status=1"
		);

		$status['queue'] = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->prefix}np_queue WHERE status='pending'"
		);

		$status['failed'] = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->prefix}np_queue WHERE status='failed'"
		);

		$status['published'] = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->prefix}np_queue WHERE status='completed'"
		);

		update_option(
			'np_ai_health',
			$status
		);

		return $status;

	}

}
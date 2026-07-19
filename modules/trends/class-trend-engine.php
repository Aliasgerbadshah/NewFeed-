<?php
/**
 * Trend Engine
 *
 * Detects duplicate news from multiple RSS sources.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Trend_Engine {

	private $wpdb;

	public function __construct() {

		global $wpdb;

		$this->wpdb = $wpdb;

	}

	/**
	 * Find Similar Articles
	 */
	public function detect() {

		$queue = $this->wpdb->get_results(

			"SELECT *

			FROM {$this->wpdb->prefix}np_queue

			WHERE status='pending'

			ORDER BY created_at DESC"

		);

		$groups = array();

		foreach ( $queue as $item ) {

			$key = $this->normalize(
				$item->title
			);

			$groups[$key][] = $item;

		}

		return $groups;

	}

	/**
	 * Normalize Title
	 */
	private function normalize( $title ) {

		$title = strtolower( $title );

		$title = preg_replace(
			'/[^a-z0-9 ]/',
			'',
			$title
		);

		$title = preg_replace(
			'/\s+/',
			' ',
			$title
		);

		return trim( $title );

	}

}
<?php
/**
 * Queue Engine
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Queue {

	/**
	 * Database
	 *
	 * @var wpdb
	 */
	private $db;

	/**
	 * Queue Table
	 *
	 * @var string
	 */
	private $table;

	/**
	 * Maximum items per cron
	 */
	private $batch_size = 10;

	public function __construct() {

		global $wpdb;

		$this->db    = $wpdb;
		$this->table = $wpdb->prefix . 'np_queue';

		add_action(
			'np_ai_process_queue',
			array( $this, 'process' )
		);

	}

	/**
	 * Process Queue
	 */
	public function process() {

		if ( get_transient( 'np_ai_queue_lock' ) ) {
			return;
		}

		set_transient(
			'np_ai_queue_lock',
			1,
			300
		);

		$items = $this->get_pending_items();

		if ( empty( $items ) ) {

			delete_transient( 'np_ai_queue_lock' );

			return;

		}

		foreach ( $items as $item ) {

			$this->process_item( $item );

		}

		delete_transient( 'np_ai_queue_lock' );

	}

	/**
	 * Get Pending Queue
	 */
	private function get_pending_items() {

		return $this->db->get_results(

			$this->db->prepare(

				"SELECT *
				FROM {$this->table}
				WHERE status=%s
				ORDER BY id ASC
				LIMIT %d",

				'pending',

				$this->batch_size

			)

		);

	}

	/**
	 * Process One Item
	 */
	private function process_item( $item ) {

		$this->update_status(
			$item->id,
			'processing'
		);

		try {

			/**
			 * Sprint 3
			 *
			 * AI Summary
			 * SEO
			 * Publisher
			 */

			$this->update_status(
				$item->id,
				'completed'
			);

			$this->log(

				'queue',

				'Queue Item #' . $item->id . ' processed.'

			);

		}
		catch ( Exception $e ) {

			$this->update_status(
				$item->id,
				'failed'
			);

			$this->log(

				'error',

				$e->getMessage()

			);

		}

	}

	/**
	 * Update Status
	 */
	public function update_status(
		$id,
		$status
	) {

		$this->db->update(

			$this->table,

			array(

				'status' => $status

			),

			array(

				'id' => intval( $id )

			)

		);

	}

	/**
	 * Reset Failed Queue
	 */
	public function retry_failed() {

		$this->db->query(

			"UPDATE {$this->table}

			SET status='pending'

			WHERE status='failed'"

		);

	}

	/**
	 * Empty Queue
	 */
	public function clear_completed() {

		$this->db->query(

			"DELETE FROM {$this->table}

			WHERE status='completed'"

		);

	}

	/**
	 * Logger
	 */
	private function log(
		$type,
		$message
	) {

		$this->db->insert(

			$this->db->prefix . 'np_logs',

			array(

				'type' => $type,

				'message' => $message

			)

		);

	}

}
<?php
/**
 * Logger
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Logger {

	private $wpdb;
	private $table;

	public function __construct() {

		global $wpdb;

		$this->wpdb  = $wpdb;
		$this->table = $wpdb->prefix . 'np_logs';

	}

	public function info( $message ) {

		$this->insert( 'info', $message );

	}

	public function warning( $message ) {

		$this->insert( 'warning', $message );

	}

	public function error( $message ) {

		$this->insert( 'error', $message );

	}

	public function success( $message ) {

		$this->insert( 'success', $message );

	}

	private function insert( $type, $message ) {

		$this->wpdb->insert(

			$this->table,

			array(

				'type'       => sanitize_text_field( $type ),
				'message'    => wp_kses_post( $message ),
				'created_at' => current_time( 'mysql' )

			),

			array(
				'%s',
				'%s',
				'%s'
			)

		);

	}

	public function latest( $limit = 20 ) {

		return $this->wpdb->get_results(

			$this->wpdb->prepare(

				"SELECT *
				FROM {$this->table}
				ORDER BY id DESC
				LIMIT %d",

				$limit

			)

		);

	}

	public function clear() {

		$this->wpdb->query(

			"TRUNCATE TABLE {$this->table}"

		);

	}

}
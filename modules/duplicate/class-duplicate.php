<?php
/**
 * Duplicate Detection Engine
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Duplicate {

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

	public function __construct() {

		global $wpdb;

		$this->db    = $wpdb;
		$this->table = $wpdb->prefix . 'np_queue';

	}

	/**
	 * Check GUID
	 */
	public function guid_exists( $guid ) {

		$count = $this->db->get_var(

			$this->db->prepare(

				"SELECT COUNT(*) FROM {$this->table}
				WHERE guid=%s",

				$guid

			)

		);

		return ( $count > 0 );

	}

	/**
	 * Check Original URL
	 */
	public function url_exists( $url ) {

		$count = $this->db->get_var(

			$this->db->prepare(

				"SELECT COUNT(*) FROM {$this->table}
				WHERE original_url=%s",

				$url

			)

		);

		return ( $count > 0 );

	}

	/**
	 * Check Duplicate
	 */
	public function is_duplicate( $guid, $url ) {

		if ( $this->guid_exists( $guid ) ) {
			return true;
		}

		if ( $this->url_exists( $url ) ) {
			return true;
		}

		return false;

	}

	/**
	 * Insert if not duplicate
	 */
	public function insert( $data ) {

		if (
			$this->is_duplicate(
				$data['guid'],
				$data['original_url']
			)
		) {

			return false;

		}

		$this->db->insert(

			$this->table,

			array(

				'feed_id'      => intval( $data['feed_id'] ),
				'guid'         => sanitize_text_field( $data['guid'] ),
				'title'        => sanitize_text_field( $data['title'] ),
				'description'  => wp_kses_post( $data['description'] ),
				'source'       => sanitize_text_field( $data['source'] ),
				'original_url' => esc_url_raw( $data['original_url'] ),
				'image'        => esc_url_raw( $data['image'] ),
				'status'       => 'pending',
				'ai_status'    => 'waiting'

			)

		);

		return $this->db->insert_id;

	}

	/**
	 * Total Duplicates
	 */
	public function total_duplicates() {

		return (int) $this->db->get_var(

			"SELECT COUNT(*)
			FROM {$this->table}
			WHERE status='duplicate'"

		);

	}

}
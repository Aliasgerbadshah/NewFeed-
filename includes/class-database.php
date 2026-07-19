<?php
/**
 * Database Manager
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Database {

	/**
	 * Database Version
	 */
	const VERSION = '1.0.0';

	/**
	 * WPDB
	 */
	private $wpdb;

	/**
	 * Charset
	 */
	private $charset;

	/**
	 * Constructor
	 */
	public function __construct() {

		global $wpdb;

		$this->wpdb = $wpdb;

		$this->charset = $wpdb->get_charset_collate();

	}

	/**
	 * Install
	 */
	public function install() {

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$this->create_tables();

		update_option(
			'np_ai_db_version',
			self::VERSION
		);

	}

	/**
	 * Upgrade Database
	 */
	public function maybe_upgrade() {

		$current = get_option(
			'np_ai_db_version',
			'0'
		);

		if ( version_compare(
			$current,
			self::VERSION,
			'<'
		) ) {

			$this->install();

		}

	}

	/**
	 * Create Tables
	 */
	private function create_tables() {

		$this->create_feeds_table();

		$this->create_queue_table();

		$this->create_logs_table();

		$this->create_tokens_table();

		$this->create_costs_table();

		$this->create_trends_table();

		$this->create_statistics_table();

		$this->create_jobs_table();

		$this->create_sources_table();

	}

	private function create_feeds_table() {

		$table = $this->wpdb->prefix . 'np_feeds';

		$sql = "CREATE TABLE {$table} (

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			feed_name VARCHAR(255) NOT NULL,

			rss_url TEXT NOT NULL,

			category VARCHAR(150),

			language VARCHAR(20) DEFAULT 'en',

			country VARCHAR(20),

			fetch_interval INT DEFAULT 5,

			status TINYINT DEFAULT 1,

			last_run DATETIME,

			last_success DATETIME,

			last_error LONGTEXT,

			total_fetched INT DEFAULT 0,

			total_published INT DEFAULT 0,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
			ON UPDATE CURRENT_TIMESTAMP,

			PRIMARY KEY(id)

		) {$this->charset};";

		dbDelta( $sql );

	}

	private function create_queue_table() {

		$table = $this->wpdb->prefix . 'np_queue';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			feed_id BIGINT UNSIGNED,

			guid VARCHAR(255),

			title TEXT,

			description LONGTEXT,

			summary LONGTEXT,

			source VARCHAR(255),

			original_url TEXT,

			image TEXT,

			featured_image TEXT,

			ai_title TEXT,

			seo_title TEXT,

			meta_description TEXT,

			slug VARCHAR(255),

			category VARCHAR(255),

			tags TEXT,

			status VARCHAR(30) DEFAULT 'pending',

			ai_status VARCHAR(30) DEFAULT 'waiting',

			retry_count INT DEFAULT 0,

			last_error LONGTEXT,

			published_post BIGINT DEFAULT 0,

			seo_score INT DEFAULT 0,

			ai_tokens INT DEFAULT 0,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
			ON UPDATE CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			KEY status(status),

			KEY ai_status(ai_status),

			KEY feed_id(feed_id),

			UNIQUE KEY guid(guid(191))

		) {$this->charset};";

		dbDelta($sql);

	}

	private function create_logs_table() {

		$table = $this->wpdb->prefix . 'np_logs';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			type VARCHAR(30),

			message LONGTEXT,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Tokens Table
	 */
	private function create_tokens_table() {

		$table = $this->wpdb->prefix . 'np_tokens';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			provider VARCHAR(50) NOT NULL,

			model VARCHAR(100),

			tokens INT DEFAULT 0,

			input_tokens INT DEFAULT 0,

			output_tokens INT DEFAULT 0,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			KEY provider(provider),

			KEY created_at(created_at)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Costs Table
	 */
	private function create_costs_table() {

		$table = $this->wpdb->prefix . 'np_costs';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			provider VARCHAR(50),

			model VARCHAR(100),

			tokens INT DEFAULT 0,

			cost DECIMAL(12,6) DEFAULT 0,

			currency VARCHAR(10) DEFAULT 'USD',

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			KEY provider(provider),

			KEY created_at(created_at)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Trends Table
	 */
	private function create_trends_table() {

		$table = $this->wpdb->prefix . 'np_trends';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			trend_key VARCHAR(255) NOT NULL,

			title TEXT,

			score INT DEFAULT 0,

			sources INT DEFAULT 0,

			last_detected DATETIME,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			KEY trend_key(trend_key),

			KEY score(score)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Sources Table
	 */
	private function create_sources_table() {

		$table = $this->wpdb->prefix . 'np_sources';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			queue_id BIGINT UNSIGNED,

			source_name VARCHAR(255),

			source_url TEXT,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			KEY queue_id(queue_id)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Jobs Table
	 */
	private function create_jobs_table() {

		$table = $this->wpdb->prefix . 'np_jobs';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			job_type VARCHAR(100),

			status VARCHAR(30) DEFAULT 'pending',

			payload LONGTEXT,

			attempts INT DEFAULT 0,

			last_error LONGTEXT,

			run_at DATETIME,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			KEY status(status),

			KEY job_type(job_type)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Statistics Table
	 */
	private function create_statistics_table() {

		$table = $this->wpdb->prefix . 'np_statistics';

		$sql = "CREATE TABLE {$table}(

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			stat_date DATE,

			articles INT DEFAULT 0,

			feeds INT DEFAULT 0,

			tokens INT DEFAULT 0,

			cost DECIMAL(12,6) DEFAULT 0,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id),

			UNIQUE KEY stat_date(stat_date)

		) {$this->charset};";

		dbDelta($sql);

	}

	/**
	 * Get All Feeds
	 */
	public function get_feeds() {

		return $this->wpdb->get_results(
			"SELECT * FROM {$this->wpdb->prefix}np_feeds
			ORDER BY feed_name ASC"
		);

	}

	/**
	 * Get Active Feeds
	 */
	public function get_active_feeds() {

		return $this->wpdb->get_results(
			"SELECT * FROM {$this->wpdb->prefix}np_feeds
			WHERE status = 1
			ORDER BY feed_name ASC"
		);

	}

	/**
	 * Get Feed By ID
	 */
	public function get_feed( $id ) {

		return $this->wpdb->get_row(

			$this->wpdb->prepare(

				"SELECT *
				FROM {$this->wpdb->prefix}np_feeds
				WHERE id = %d",

				$id

			)

		);

	}

	/**
	 * Add Feed
	 */
	public function add_feed( $data ) {

		return $this->wpdb->insert(

			$this->wpdb->prefix . 'np_feeds',

			array(

				'feed_name' => sanitize_text_field( $data['feed_name'] ),

				'rss_url' => esc_url_raw( $data['rss_url'] ),

				'category' => sanitize_text_field( $data['category'] ),

				'language' => sanitize_text_field( $data['language'] ),

				'country' => sanitize_text_field( $data['country'] ),

				'fetch_interval' => intval( $data['fetch_interval'] ),

				'status' => intval( $data['status'] )

			)

		);

	}

	/**
	 * Update Feed
	 */
	public function update_feed( $id, $data ) {

		return $this->wpdb->update(

			$this->wpdb->prefix . 'np_feeds',

			array(

				'feed_name' => sanitize_text_field( $data['feed_name'] ),

				'rss_url' => esc_url_raw( $data['rss_url'] ),

				'category' => sanitize_text_field( $data['category'] ),

				'language' => sanitize_text_field( $data['language'] ),

				'country' => sanitize_text_field( $data['country'] ),

				'fetch_interval' => intval( $data['fetch_interval'] ),

				'status' => intval( $data['status'] )

			),

			array(

				'id' => intval( $id )

			)

		);

	}

	/**
	 * Delete Feed
	 */
	public function delete_feed( $id ) {

		return $this->wpdb->delete(

			$this->wpdb->prefix . 'np_feeds',

			array(

				'id' => intval( $id )

			)

		);

	}

	/**
	 * Feed Exists
	 */
	public function feed_exists( $rss_url ) {

		$count = $this->wpdb->get_var(

			$this->wpdb->prepare(

				"SELECT COUNT(*)

				FROM {$this->wpdb->prefix}np_feeds

				WHERE rss_url = %s",

				$rss_url

			)

		);

		return intval( $count ) > 0;

	}

	/**
	 * Update Feed Last Run
	 */
	public function update_feed_last_run( $feed_id ) {

		return $this->wpdb->update(

			$this->wpdb->prefix . 'np_feeds',

			array(

				'last_run' => current_time( 'mysql' )

			),

			array(

				'id' => intval( $feed_id )

			)

		);

	}

	/**
	 * Add Queue Item
	 */
	public function add_queue_item( $data ) {

		return $this->wpdb->insert(

			$this->wpdb->prefix . 'np_queue',

			array(

				'feed_id' => intval( $data['feed_id'] ),

				'guid' => sanitize_text_field( $data['guid'] ),

				'title' => sanitize_text_field( $data['title'] ),

				'description' => wp_kses_post( $data['description'] ),

				'source' => sanitize_text_field( $data['source'] ),

				'original_url' => esc_url_raw( $data['original_url'] ),

				'image' => esc_url_raw( $data['image'] ),

				'status' => 'pending',

				'ai_status' => 'waiting'

			)

		);

	}

	/**
	 * Get Pending Queue
	 */
	public function get_pending_queue( $limit = 10 ) {

		return $this->wpdb->get_results(

			$this->wpdb->prepare(

				"SELECT *

				FROM {$this->wpdb->prefix}np_queue

				WHERE status='pending'

				ORDER BY created_at ASC

				LIMIT %d",

				$limit

			)

		);

	}

	/**
	 * Update Queue Status
	 */
	public function update_queue_status( $id, $status ) {

		return $this->wpdb->update(

			$this->wpdb->prefix . 'np_queue',

			array(

				'status' => sanitize_text_field( $status )

			),

			array(

				'id' => intval( $id )

			)

		);

	}

	/**
	 * Mark Queue Completed
	 */
	public function mark_completed( $id, $post_id ) {

		return $this->wpdb->update(

			$this->wpdb->prefix . 'np_queue',

			array(

				'status' => 'completed',

				'published_post' => intval( $post_id )

			),

			array(

				'id' => intval( $id )

			)

		);

	}

	/**
	 * Mark Queue Failed
	 */
	public function mark_failed( $id, $error ) {

		$item = $this->get_queue_item( $id );

		if ( ! $item ) {

			return false;

		}

		return $this->wpdb->update(

			$this->wpdb->prefix . 'np_queue',

			array(

				'status' => 'failed',

				'retry_count' => intval( $item->retry_count ) + 1,

				'last_error' => sanitize_textarea_field( $error )

			),

			array(

				'id' => intval( $id )

			)

		);

	}

	/**
	 * Get Queue Item
	 */
	public function get_queue_item( $id ) {

		return $this->wpdb->get_row(

			$this->wpdb->prepare(

				"SELECT *

				FROM {$this->wpdb->prefix}np_queue

				WHERE id=%d",

				$id

			)

		);

	}

	/**
	 * Duplicate Check
	 */
	public function duplicate_exists( $guid ) {

		$count = $this->wpdb->get_var(

			$this->wpdb->prepare(

				"SELECT COUNT(*)

				FROM {$this->wpdb->prefix}np_queue

				WHERE guid=%s",

				$guid

			)

		);

		return intval( $count ) > 0;

	}

	/**
	 * Get Database Version
	 */
	public function version() {

		return self::VERSION;

	}

}
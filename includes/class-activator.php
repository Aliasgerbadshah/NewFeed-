<?php
/**
 * Plugin Activator
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Activator {

	/**
	 * Plugin Activation
	 *
	 * @return void
	 */
	public static function activate() {

		self::create_tables();

		self::create_default_settings();

		self::register_cron();

		update_option( 'np_ai_version', NP_AI_VERSION );

		flush_rewrite_rules();

	}

	/**
	 * Create Database Tables
	 *
	 * @return void
	 */
	private static function create_tables() {

		global $wpdb;

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();

		/*
		|--------------------------------------------------------------------------
		| Feeds Table
		|--------------------------------------------------------------------------
		*/

		$table = $wpdb->prefix . 'np_feeds';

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

) {$charset};";

dbDelta($sql);

		/*
|--------------------------------------------------------------------------
| Queue Table
|--------------------------------------------------------------------------
*/

$table = $wpdb->prefix . 'np_queue';

$sql = "CREATE TABLE {$table} (

	id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

	feed_id BIGINT UNSIGNED NOT NULL,

	guid VARCHAR(255) NOT NULL,

	title TEXT NOT NULL,

	description LONGTEXT,

	summary LONGTEXT,

	source VARCHAR(255),

	original_url TEXT,

	image TEXT,

	featured_image TEXT,

	ai_title TEXT,

	seo_title TEXT,

	meta_description TEXT,

	tags TEXT,

	category VARCHAR(255),

	slug VARCHAR(255),

	status VARCHAR(30) DEFAULT 'pending',

	ai_status VARCHAR(30) DEFAULT 'waiting',

	published_post BIGINT UNSIGNED DEFAULT 0,

	ai_tokens INT DEFAULT 0,

	seo_score INT DEFAULT 0,

	retry_count INT DEFAULT 0,

	last_error LONGTEXT,

	created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

	updated_at DATETIME DEFAULT CURRENT_TIMESTAMP
		ON UPDATE CURRENT_TIMESTAMP,

	PRIMARY KEY (id),

	KEY status (status),

	KEY ai_status (ai_status),

	KEY feed_id (feed_id),

	KEY published_post (published_post),

	UNIQUE KEY guid (guid(191))

) {$charset};";

dbDelta( $sql );

		/*
		|--------------------------------------------------------------------------
		| Logs Table
		|--------------------------------------------------------------------------
		*/

		$table = $wpdb->prefix . 'np_logs';

		$sql = "CREATE TABLE {$table} (

			id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

			type VARCHAR(50),

			message LONGTEXT,

			created_at DATETIME DEFAULT CURRENT_TIMESTAMP,

			PRIMARY KEY(id)

		) {$charset};";

		dbDelta( $sql );

	}

	/**
	 * Default Plugin Settings
	 *
	 * @return void
	 */
	private static function create_default_settings() {

		$defaults = array(

			'publish_mode' => 'draft',

			'cron_interval' => 5,

			'language' => 'en',

			'ai_provider' => 'gemini',

			'gemini_api_key' => '',

			'image_mode' => 'none',

			'auto_internal_links' => 1,

			'auto_schema' => 1,

			'auto_tags' => 1,

			'auto_categories' => 1,

		);

		if ( ! get_option( 'np_ai_settings' ) ) {

			add_option(
				'np_ai_settings',
				$defaults
			);

		}

	}

	/**
	 * Register Cron
	 *
	 * @return void
	 */
	private static function register_cron() {

		if ( ! wp_next_scheduled( 'np_ai_fetch_feeds' ) ) {

			wp_schedule_event(

				time(),

				'five_minutes',

				'np_ai_fetch_feeds'

			);

		}

	}

}
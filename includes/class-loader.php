<?php
/**
 * Core Loader Class
 *
 * Responsible for loading all plugin modules.
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Loader {

	/**
	 * Plugin modules
	 *
	 * @var array
	 */
	private $modules = array();

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->load_dependencies();

	}

	/**
	 * Load all required files
	 *
	 * @return void
	 */
	private function load_dependencies() {

		$files = array(

			// Admin
			'admin/class-admin.php',

			// Database
			'includes/class-database.php',

			// Logger
			'includes/class-logger.php',

			// Cron
			'includes/class-cron.php',

			// RSS
			'modules/rss/class-feed-manager.php',
			'modules/rss/class-rss-fetcher.php',

			// Queue
			'modules/queue/class-queue.php',

			// Duplicate Checker
			'modules/duplicate/class-duplicate.php',

			// AI
			'modules/ai/class-gemini.php',

			// Publisher
			'modules/publish/class-publisher.php',

			// SEO
			'modules/seo/class-seo.php',

		);

		foreach ( $files as $file ) {

			$path = NP_AI_PLUGIN_DIR . $file;

			if ( file_exists( $path ) ) {
				require_once $path;
			}

		}

	}

	/**
	 * Run Plugin
	 *
	 * @return void
	 */
	public function run() {

		// Database
		if ( class_exists( 'NP_AI_Database' ) ) {
			new NP_AI_Database();
		}

		// Admin
		if ( is_admin() && class_exists( 'NP_AI_Admin' ) ) {
			new NP_AI_Admin();
		}

		// Cron
		if ( class_exists( 'NP_AI_Cron' ) ) {
			new NP_AI_Cron();
		}

		// Queue
		if ( class_exists( 'NP_AI_Queue' ) ) {
			new NP_AI_Queue();
		}

		// RSS Fetcher
		if ( class_exists( 'NP_AI_RSS_Fetcher' ) ) {
			new NP_AI_RSS_Fetcher();
		}

		// SEO
		if ( class_exists( 'NP_AI_SEO' ) ) {
			new NP_AI_SEO();
		}

		// Publisher
		if ( class_exists( 'NP_AI_Publisher' ) ) {
			new NP_AI_Publisher();
		}

	}

}
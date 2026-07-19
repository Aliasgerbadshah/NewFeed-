<?php
/**
 * Admin Class
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Admin {

	/**
	 * Database
	 *
	 * @var NP_AI_Database
	 */
	private $db;

	/**
	 * Constructor
	 */
	public function __construct() {

		$this->db = new NP_AI_Database();

		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );

	}

	/**
	 * Register Admin Menu
	 */
	public function register_menu() {

		add_menu_page(
			'NewsPilot AI',
			'NewsPilot AI',
			'manage_options',
			'newspilot-ai',
			array( $this, 'dashboard_page' ),
			'dashicons-rss',
			26
		);

		add_submenu_page(
			'newspilot-ai',
			'Dashboard',
			'Dashboard',
			'manage_options',
			'newspilot-ai',
			array( $this, 'dashboard_page' )
		);

		add_submenu_page(
			'newspilot-ai',
			'RSS Feeds',
			'RSS Feeds',
			'manage_options',
			'np-ai-feeds',
			array( $this, 'feeds_page' )
		);

		add_submenu_page(
			'newspilot-ai',
			'Queue',
			'Queue',
			'manage_options',
			'np-ai-queue',
			array( $this, 'queue_page' )
		);

		add_submenu_page(
			'newspilot-ai',
			'Logs',
			'Logs',
			'manage_options',
			'np-ai-logs',
			array( $this, 'logs_page' )
		);

		add_submenu_page(
			'newspilot-ai',
			'Settings',
			'Settings',
			'manage_options',
			'np-ai-settings',
			array( $this, 'settings_page' )
		);

	}

	/**
	 * Load CSS & JS
	 */
	public function enqueue_assets( $hook ) {

		if ( strpos( $hook, 'newspilot-ai' ) === false && strpos( $hook, 'np-ai' ) === false ) {
			return;
		}

		wp_enqueue_style(
			'np-ai-admin',
			NP_AI_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			NP_AI_VERSION
		);

		wp_enqueue_script(
			'np-ai-admin',
			NP_AI_PLUGIN_URL . 'assets/js/admin.js',
			array( 'jquery' ),
			NP_AI_VERSION,
			true
		);

	}

	/**
	 * Dashboard
	 */
	public function dashboard_page() {

		include NP_AI_PLUGIN_DIR . 'admin/views/dashboard.php';

	}

	/**
	 * RSS Feeds
	 */
	public function feeds_page() {

		include NP_AI_PLUGIN_DIR . 'admin/views/feeds.php';

	}

	/**
	 * Queue
	 */
	public function queue_page() {

		include NP_AI_PLUGIN_DIR . 'admin/views/queue.php';

	}

	/**
	 * Logs
	 */
	public function logs_page() {

		include NP_AI_PLUGIN_DIR . 'admin/views/logs.php';

	}

	/**
	 * Settings
	 */
	public function settings_page() {

		include NP_AI_PLUGIN_DIR . 'admin/views/settings.php';

	}

}
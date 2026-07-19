<?php
/**
 * RSS Feed Manager
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Feed_Manager {

	/**
	 * Database
	 *
	 * @var NP_AI_Database
	 */
	private $db;

	public function __construct() {

		$this->db = new NP_AI_Database();

		add_action(
			'admin_post_np_ai_test_feed',
			array( $this, 'test_feed' )
		);

	}

	/**
	 * Validate Feed URL
	 */
	public function validate_feed( $url ) {

		if ( empty( $url ) ) {
			return false;
		}

		if ( ! filter_var( $url, FILTER_VALIDATE_URL ) ) {
			return false;
		}

		return true;

	}

	/**
	 * Read RSS Feed
	 */
	public function fetch_feed( $url ) {

		if ( ! $this->validate_feed( $url ) ) {
			return false;
		}

		require_once ABSPATH . WPINC . '/feed.php';

		$rss = fetch_feed( $url );

		if ( is_wp_error( $rss ) ) {
			return false;
		}

		return $rss;

	}

	/**
	 * Get Feed Items
	 */
	public function get_items( $url, $limit = 10 ) {

		$rss = $this->fetch_feed( $url );

		if ( ! $rss ) {
			return array();
		}

		return $rss->get_items( 0, $limit );

	}

	/**
	 * Test Feed
	 */
	public function test_feed() {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Permission denied.' );
		}

		check_admin_referer( 'np_ai_test_feed' );

		$url = esc_url_raw( $_GET['rss_url'] );

		$items = $this->get_items( $url, 5 );

		if ( empty( $items ) ) {

			wp_redirect(

				add_query_arg(

					'np_status',

					'failed',

					admin_url( 'admin.php?page=np-ai-feeds' )

				)

			);

			exit;

		}

		foreach ( $items as $item ) {

			$duplicate = new NP_AI_Duplicate();

                                     $duplicate->insert(

				array(

					'feed_id'      => 0,

					'guid'         => $item->get_id(),

					'title'        => $item->get_title(),

					'description'  => $item->get_description(),

					'source'       => $item->get_feed()->get_title(),

					'original_url' => $item->get_permalink(),

					'image'        => ''

				)

			);

		}

		$this->db->log(

			'feed',

			'RSS Feed Tested Successfully.'

		);

		wp_redirect(

			add_query_arg(

				'np_status',

				'success',

				admin_url( 'admin.php?page=np-ai-feeds' )

			)

		);

		exit;

	}

	/**
	 * Fetch All Active Feeds
	 */
	public function process_all_feeds() {

		$feeds = $this->db->get_feeds();

		if ( empty( $feeds ) ) {
			return;
		}

		foreach ( $feeds as $feed ) {

			if ( ! $feed->status ) {
				continue;
			}

			$items = $this->get_items(
				$feed->rss_url,
				10
			);

			if ( empty( $items ) ) {
				continue;
			}

			foreach ( $items as $item ) {

				$duplicate = new NP_AI_Duplicate();

                                     $duplicate->insert(

					array(

						'feed_id'      => $feed->id,

						'guid'         => $item->get_id(),

						'title'        => $item->get_title(),

						'description'  => $item->get_description(),

						'source'       => $item->get_feed()->get_title(),

						'original_url' => $item->get_permalink(),

						'image'        => ''

					)

				);

			}

			$this->db->log(

				'feed',

				$feed->feed_name . ' fetched successfully.'

			);

		}

	}

}
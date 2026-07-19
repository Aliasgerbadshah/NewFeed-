<?php
/**
 * RSS Fetcher
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_RSS_Fetcher {

	private $db;
	private $duplicate;
	private $logger;

	public function __construct() {

		$this->db = np_ai_database();
		$this->duplicate = new NP_AI_Duplicate();
		$this->logger = np_ai_logger();

		add_action(
			'np_ai_fetch_feeds',
			array(
				$this,
				'fetch_all'
			)
		);

	}

	public function fetch_all() {

		$feeds = $this->db->get_feeds();

		if ( empty( $feeds ) ) {
			return;
		}

		require_once ABSPATH . WPINC . '/feed.php';

		foreach ( $feeds as $feed ) {

			if ( ! $feed->status ) {
				continue;
			}

			$rss = fetch_feed(
				$feed->rss_url
			);

			if ( is_wp_error( $rss ) ) {

				$this->logger->error(
					$feed->feed_name .
					' failed.'
				);

				continue;
			}

			$items = $rss->get_items(0,20);

			foreach ( $items as $item ) {

				$guid = $item->get_id();

				$url = $item->get_permalink();

				if (
					$this->duplicate->is_duplicate(
						$guid,
						$url
					)
				){
					continue;
				}

				$this->duplicate->insert(

					array(

						'feed_id'=>$feed->id,

						'guid'=>$guid,

						'title'=>$item->get_title(),

						'description'=>$item->get_description(),

						'source'=>$rss->get_title(),

						'original_url'=>$url,

						'image'=>''

					)

				);

			}

			$this->logger->success(

				$feed->feed_name .
				' synced.'

			);

		}

	}

}
<?php
/**
 * SEO Engine
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_SEO {

	public function __construct() {}

	/**
	 * Calculate SEO Score
	 */
	public function calculate_score( $article ) {

		$score = 100;

		if ( empty( $article['seo_title'] ) ) {
			$score -= 15;
		}

		if ( empty( $article['meta_description'] ) ) {
			$score -= 15;
		}

		if ( empty( $article['slug'] ) ) {
			$score -= 10;
		}

		if ( empty( $article['tags'] ) ) {
			$score -= 10;
		}

		if ( strlen( wp_strip_all_tags( $article['content'] ) ) < 800 ) {
			$score -= 20;
		}

		if ( empty( $article['faq'] ) ) {
			$score -= 10;
		}

		if ( $score < 0 ) {
			$score = 0;
		}

		return $score;

	}

	/**
	 * Generate Schema
	 */
	public function schema( $post_id ) {

		$schema = array(

			'@context' => 'https://schema.org',

			'@type' => 'NewsArticle',

			'headline' => get_the_title( $post_id ),

			'datePublished' => get_the_date( 'c', $post_id ),

			'dateModified' => get_the_modified_date( 'c', $post_id ),

			'mainEntityOfPage' => get_permalink( $post_id )

		);

		update_post_meta(

			$post_id,

			'_np_schema',

			wp_json_encode( $schema )

		);

	}

}
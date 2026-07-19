<?php
/**
 * News Schema
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_News_Schema {

	public function output( $post_id ) {

		$image = get_the_post_thumbnail_url(
			$post_id,
			'full'
		);

		$schema = array(

			'@context' => 'https://schema.org',

			'@type' => 'NewsArticle',

			'headline' => get_the_title( $post_id ),

			'image' => array( $image ),

			'datePublished' => get_the_date(
				'c',
				$post_id
			),

			'dateModified' => get_the_modified_date(
				'c',
				$post_id
			),

			'author' => array(

				'@type' => 'Organization',

				'name' => get_bloginfo( 'name' )

			),

			'publisher' => array(

				'@type' => 'Organization',

				'name' => get_bloginfo( 'name' ),

				'logo' => array(

					'@type' => 'ImageObject',

					'url' => ''

				)

			),

			'mainEntityOfPage' => get_permalink(
				$post_id
			)

		);

		update_post_meta(

			$post_id,

			'_np_news_schema',

			wp_json_encode(
				$schema,
				JSON_UNESCAPED_SLASHES
			)

		);

	}

}
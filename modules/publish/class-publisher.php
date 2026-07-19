<?php
/**
 * Publisher
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Publisher {

	public function publish( $queue ) {

		$options = get_option( 'np_ai_settings' );

		$status = 'draft';

		if (
			isset( $options['publish_mode'] ) &&
			$options['publish_mode'] === 'publish'
		) {
			$status = 'publish';
		}

		$content = $queue['content'];

		/*
		|--------------------------------------------------------------------------
		| Source Box
		|--------------------------------------------------------------------------
		*/

		$content .= '

<hr>

<div class="np-source-box">

<h3>Source</h3>

<p>

Original Source:

<a href="' .
esc_url( $queue['original_url'] ) .
'" target="_blank" rel="nofollow noopener">

' .
esc_html( $queue['source'] ) .
'

</a>

</p>

<p>

This article is an original AI-generated summary based on publicly
available news. Full credit belongs to the original publisher.

</p>

</div>';

		$post = array(

			'post_title'   => $queue['seo_title'],

			'post_content' => $content,

			'post_status'  => $status,

			'post_type'    => 'post',

			'post_name'    => $queue['slug']

		);

		$post_id = wp_insert_post( $post );

		if ( is_wp_error( $post_id ) ) {

			return false;

		}

		/*
		|--------------------------------------------------------------------------
		| Meta
		|--------------------------------------------------------------------------
		*/

		update_post_meta(

			$post_id,

			'_np_meta_description',

			$queue['meta_description']

		);

		update_post_meta(

			$post_id,

			'_np_original_url',

			$queue['original_url']

		);

		update_post_meta(

			$post_id,

			'_np_source',

			$queue['source']

		);

		/*
		|--------------------------------------------------------------------------
		| Tags
		|--------------------------------------------------------------------------
		*/

		if ( ! empty( $queue['tags'] ) ) {

			wp_set_post_tags(

				$post_id,

				$queue['tags']

			);

		}

		/*
		|--------------------------------------------------------------------------
		| Category
		|--------------------------------------------------------------------------
		*/

		if ( ! empty( $queue['category'] ) ) {

			$term = term_exists(
				$queue['category'],
				'category'
			);

			if ( ! $term ) {

				$term = wp_insert_term(
					$queue['category'],
					'category'
				);

			}

			if ( ! is_wp_error( $term ) ) {

				$term_id = is_array( $term )
					? $term['term_id']
					: $term;

				wp_set_post_categories(
					$post_id,
					array( $term_id )
				);

			}

		}

		/*
		|--------------------------------------------------------------------------
		| SEO Schema
		|--------------------------------------------------------------------------
		*/

		$seo = new NP_AI_SEO();

		$seo->schema( $post_id );

		return $post_id;

	}

}
<?php
/**
 * Internal Linking Engine
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Internal_Links {

	private $max_links = 5;

	public function build( $content ) {

		$posts = get_posts( array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'orderby'        => 'rand'
		) );

		if ( empty( $posts ) ) {
			return $content;
		}

		$count = 0;

		foreach ( $posts as $post ) {

			if ( $count >= $this->max_links ) {
				break;
			}

			$title = trim( $post->post_title );

			if ( strlen( $title ) < 5 ) {
				continue;
			}

			$url = get_permalink( $post->ID );

			$replacement = sprintf(
				'<a href="%s">%s</a>',
				esc_url( $url ),
				esc_html( $title )
			);

			$new = preg_replace(
				'/\b' . preg_quote( $title, '/' ) . '\b/i',
				$replacement,
				$content,
				1
			);

			if ( $new !== $content ) {

				$content = $new;

				$count++;

			}

		}

		return $content;

	}

}
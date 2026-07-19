<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Meta_Generator {

	public function output( $post_id ) {

		$meta = get_post_meta(
			$post_id,
			'_np_meta_description',
			true
		);

		if ( empty( $meta ) ) {
			return;
		}

		echo "\n";

		echo '<meta name="description" content="' .
		esc_attr( $meta ) .
		'">';

		echo "\n";

		echo '<meta property="og:title" content="' .
		esc_attr(
			get_the_title(
				$post_id
			)
		) .
		'">';

		echo "\n";

		echo '<meta property="og:url" content="' .
		esc_url(
			get_permalink(
				$post_id
			)
		) .
		'">';

		echo "\n";

		echo '<meta property="og:type" content="article">';

		echo "\n";

	}
}
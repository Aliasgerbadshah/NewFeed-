<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Merge_Engine {

	public function merge( $articles ) {

		$title = '';

		$content = '';

		$sources = array();

		foreach ( $articles as $article ) {

			if ( empty( $title ) ) {

				$title = $article->title;

			}

			$content .= "\n\n";

			$content .= strip_tags(
				$article->description
			);

			$sources[] = array(

				'name' => $article->source,

				'url' => $article->original_url

			);

		}

		return array(

			'title' => $title,

			'description' => $content,

			'sources' => $sources

		);

	}

}
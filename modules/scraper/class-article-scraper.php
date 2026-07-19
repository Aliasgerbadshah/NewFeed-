<?php
/**
 * Article Scraper
 *
 * Downloads the original article and extracts the readable content.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Article_Scraper {

	private $timeout = 30;

	public function scrape( $url ) {

		$response = wp_remote_get(
			$url,
			array(
				'timeout' => $this->timeout,
				'user-agent' => 'Mozilla/5.0 NewsPilotAI'
			)
		);

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$html = wp_remote_retrieve_body( $response );

		if ( empty( $html ) ) {

			return new WP_Error(
				'empty_html',
				'Article HTML empty.'
			);

		}

		libxml_use_internal_errors( true );

		$dom = new DOMDocument();

		$dom->loadHTML( $html );

		libxml_clear_errors();

		$xpath = new DOMXPath( $dom );

		$content = '';

		/*
		 * Priority selectors
		 */

		$selectors = array(

			'//article',

			'//*[contains(@class,"article")]',

			'//*[contains(@class,"content")]',

			'//*[contains(@class,"post")]',

			'//*[contains(@class,"entry-content")]',

			'//*[contains(@id,"content")]'

		);

		foreach ( $selectors as $selector ) {

			$nodes = $xpath->query( $selector );

			if ( $nodes->length ) {

				foreach ( $nodes as $node ) {

					$content .= ' ' . $node->textContent;

				}

				break;

			}

		}

		$content = $this->clean( $content );

		return array(

			'content' => $content,

			'word_count' => str_word_count( $content )

		);

	}

	private function clean( $text ) {

		$text = html_entity_decode( $text );

		$text = preg_replace(
			'/\s+/',
			' ',
			$text
		);

		return trim( $text );

	}

}
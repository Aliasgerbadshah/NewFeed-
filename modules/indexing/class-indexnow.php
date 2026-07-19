<?php
/**
 * IndexNow
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_IndexNow {

	public function submit( $url ) {

		$key = get_option(
			'np_ai_indexnow_key'
		);

		if ( empty( $key ) ) {
			return false;
		}

		$endpoint = 'https://api.indexnow.org/indexnow';

		$body = array(

			'host' => parse_url(
				home_url(),
				PHP_URL_HOST
			),

			'key' => $key,

			'keyLocation' => home_url(
				"/{$key}.txt"
			),

			'urlList' => array(
				$url
			)

		);

		wp_remote_post(

			$endpoint,

			array(

				'headers' => array(

					'Content-Type'=>'application/json'

				),

				'body'=>wp_json_encode(
					$body
				)

			)

		);

		return true;

	}

}
<?php
/**
 * Gemini API
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Gemini {

	private $endpoint =
	'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent';

	private $api_key;

	public function __construct() {

		$options = get_option( 'np_ai_settings' );

		$this->api_key = $options['gemini_api_key'] ?? '';

	}

	/**
	 * Generate AI Article
	 */
	public function generate( $article ) {

		if ( empty( $this->api_key ) ) {

			return new WP_Error(
				'no_api_key',
				'Gemini API Key Missing'
			);

		}

		$prompt = NP_AI_Prompts::build( $article );

		$body = array(

			'contents' => array(

				array(

					'parts' => array(

						array(

							'text' => $prompt

						)

					)

				)

			)

		);

		$response = wp_remote_post(

			$this->endpoint .
			'?key=' .
			$this->api_key,

			array(

				'headers' => array(

					'Content-Type'=>'application/json'

				),

				'body'=>wp_json_encode($body),

				'timeout'=>120

			)

		);

		if ( is_wp_error( $response ) ) {

			return $response;

		}

		$data = json_decode(

			wp_remote_retrieve_body(
				$response
			),

			true

		);

		if (

			empty(
				$data['candidates'][0]['content']['parts'][0]['text']
			)

		){

			return new WP_Error(
				'empty_response',
				'Gemini returned empty response.'
			);

		}

		$json = $data['candidates'][0]['content']['parts'][0]['text'];

		$json = trim($json);

		$json = preg_replace('/^```json/','',$json);

		$json = preg_replace('/```$/','',$json);

		return json_decode($json,true);

	}

}
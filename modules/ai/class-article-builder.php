<?php
/**
 * AI Article Builder
 *
 * @package NewsPilotAI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Article_Builder {

	private $router;

	private $validator;

	public function __construct() {

		$this->router = new NP_AI_Model_Router();

		$this->validator = new NP_AI_Response_Validator();

	}

	public function build( $queue ) {

		$article = array(

			'title'       => $queue->title,

			'description' => $queue->description,

			'source'      => $queue->source,

			'url'         => $queue->original_url

		);

		$response = $this->router->generate( $article );

		if ( is_wp_error( $response ) ) {

			return $response;

		}

		return $this->validator->validate( $response );

	}

}
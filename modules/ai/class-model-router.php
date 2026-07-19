<?php
/**
 * AI Model Router
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Model_Router {

	public function generate( $article ) {

		$options = get_option(
			'np_ai_settings'
		);

		$model = $options['ai_provider'] ?? 'gemini';

		switch ( $model ) {

			case 'openai':

				$provider = new NP_AI_OpenAI();

			break;

			case 'deepseek':

				$provider = new NP_AI_DeepSeek();

			break;

			case 'grok':

				$provider = new NP_AI_Grok();

			break;

			default:

				$provider = new NP_AI_Gemini();

		}

		return $provider->generate(
			$article
		);

	}

}
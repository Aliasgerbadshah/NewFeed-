<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Cost_Tracker {

	private $pricing = array(

		'gemini' => 0,

		'openai' => 0,

		'deepseek' => 0,

		'grok' => 0

	);

	public function record(
		$provider,
		$tokens
	) {

		$cost = 0;

		if ( isset( $this->pricing[ $provider ] ) ) {

			$cost = $this->pricing[ $provider ] * $tokens;

		}

		global $wpdb;

		$wpdb->insert(

			$wpdb->prefix . 'np_costs',

			array(

				'provider'=>$provider,

				'tokens'=>$tokens,

				'cost'=>$cost,

				'created_at'=>current_time('mysql')

			)

		);

	}

}
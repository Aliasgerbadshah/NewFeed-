<?php
/**
 * Token Tracker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Token_Tracker {

	public function add(
		$model,
		$tokens
	) {

		global $wpdb;

		$wpdb->insert(

			$wpdb->prefix . 'np_tokens',

			array(

				'provider'=>$model,

				'tokens'=>$tokens,

				'created_at'=>current_time(
					'mysql'
				)

			)

		);

	}

	public function today() {

		global $wpdb;

		return intval(

			$wpdb->get_var(

				"SELECT SUM(tokens)

				FROM {$wpdb->prefix}np_tokens

				WHERE DATE(created_at)=CURDATE()"

			)

		);

	}

}
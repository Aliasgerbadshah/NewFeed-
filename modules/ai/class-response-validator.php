<?php
/**
 * AI Response Validator
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Response_Validator {

	public function validate( $response ) {

		if ( empty( $response ) ) {
			return new WP_Error(
				'empty_response',
				'AI returned empty response.'
			);
		}

		if ( is_array( $response ) ) {
			return $this->validate_schema( $response );
		}

		$response = trim( $response );

		$response = preg_replace( '/^```json/i', '', $response );
		$response = preg_replace( '/^```/i', '', $response );
		$response = preg_replace( '/```$/', '', $response );

		$data = json_decode( $response, true );

		if ( json_last_error() !== JSON_ERROR_NONE ) {
			return new WP_Error(
				'invalid_json',
				json_last_error_msg()
			);
		}

		return $this->validate_schema( $data );

	}

	private function validate_schema( $data ) {

		$required = array(
			'title',
			'seo_title',
			'meta_description',
			'slug',
			'category',
			'tags',
			'summary',
			'content'
		);

		foreach ( $required as $field ) {

			if ( ! isset( $data[ $field ] ) ) {

				return new WP_Error(
					'missing_field',
					$field . ' missing'
				);

			}

		}

		return $data;

	}

}
<?php
/**
 * Image Fallback
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Unsplash_Fallback {

	public function get( $keyword ) {

		/**
		 * Disabled by default.
		 *
		 * User should configure:
		 *
		 * Unsplash API
		 * OR
		 * Pexels API
		 */

		return '';

	}

}
<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'np_ai_array_get' ) ) {

	function np_ai_array_get( $array, $key, $default = '' ) {

		return isset( $array[ $key ] ) ? $array[ $key ] : $default;

	}

}

if ( ! function_exists( 'np_ai_clean_text' ) ) {

	function np_ai_clean_text( $text ) {

		$text = wp_strip_all_tags( $text );
		$text = html_entity_decode( $text );

		return trim( $text );

	}

}

if ( ! function_exists( 'np_ai_limit_words' ) ) {

	function np_ai_limit_words( $text, $words = 50 ) {

		return wp_trim_words( $text, $words );

	}

}

if ( ! function_exists( 'np_ai_slug' ) ) {

	function np_ai_slug( $text ) {

		return sanitize_title( $text );

	}

}

if ( ! function_exists( 'np_ai_now' ) ) {

	function np_ai_now() {

		return current_time( 'mysql' );

	}

}
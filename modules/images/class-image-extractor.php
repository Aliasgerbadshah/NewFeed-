<?php
/**
 * RSS Image Extractor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Image_Extractor {

	public function extract( $item ) {

		$image = '';

		$enclosure = $item->get_enclosure();

		if ( $enclosure ) {

			$image = $enclosure->get_link();

		}

		if ( empty( $image ) ) {

			$content = $item->get_content();

			if (

				preg_match(

					'/<img[^>]+src=[\'"]([^\'"]+)/i',

					$content,

					$match

				)

			) {

				$image = $match[1];

			}

		}

		if ( empty( $image ) ) {

			$description = $item->get_description();

			if (

				preg_match(

					'/<img[^>]+src=[\'"]([^\'"]+)/i',

					$description,

					$match

				)

			) {

				$image = $match[1];

			}

		}

		return esc_url_raw( $image );

	}

}
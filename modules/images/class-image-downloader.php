<?php
/**
 * Featured Image Downloader
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Image_Downloader {

	public function attach( $image_url, $post_id ) {

		if ( empty( $image_url ) ) {
			return false;
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';

		$tmp = download_url( $image_url );

		if ( is_wp_error( $tmp ) ) {
			return false;
		}

		$file = array(
			'name'     => basename( $image_url ),
			'tmp_name' => $tmp
		);

		$id = media_handle_sideload(
			$file,
			$post_id
		);

		if ( is_wp_error( $id ) ) {

			@unlink( $tmp );

			return false;

		}

		set_post_thumbnail(
			$post_id,
			$id
		);

		return $id;

	}

}
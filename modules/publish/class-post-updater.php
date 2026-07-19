<?php
/**
 * Queue Updater
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class NP_AI_Post_Updater {

	public function mark_published(
		$queue_id,
		$post_id
	) {

		global $wpdb;

		$wpdb->update(

			$wpdb->prefix . 'np_queue',

			array(

				'status' => 'completed',

				'published_post' => $post_id

			),

			array(

				'id' => $queue_id

			)

		);

	}

	public function mark_failed(
		$queue_id,
		$error
	) {

		global $wpdb;

		$wpdb->update(

			$wpdb->prefix . 'np_queue',

			array(

				'status'=>'failed',

				'last_error'=>$error,

				$wpdb->query(
    $wpdb->prepare(
        "UPDATE {$wpdb->prefix}np_queue
         SET retry_count = retry_count + 1,
             status = %s,
             last_error = %s
         WHERE id = %d",
        'failed',
        $error,
        $queue_id
    )
);

			),

			array(

				'id'=>$queue_id

			)

		);

	}

}
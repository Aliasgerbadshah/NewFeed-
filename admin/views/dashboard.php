<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$db = new NP_AI_Database();

global $wpdb;

$feeds_table = $wpdb->prefix . 'np_feeds';
$queue_table = $wpdb->prefix . 'np_queue';
$logs_table  = $wpdb->prefix . 'np_logs';

$total_feeds = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$feeds_table}" );

$pending_queue = (int) $wpdb->get_var(
	"SELECT COUNT(*) FROM {$queue_table} WHERE status='pending'"
);

$completed_queue = (int) $wpdb->get_var(
	"SELECT COUNT(*) FROM {$queue_table} WHERE status='completed'"
);

$failed_queue = (int) $wpdb->get_var(
	"SELECT COUNT(*) FROM {$queue_table} WHERE status='failed'"
);

$total_logs = (int) $wpdb->get_var(
	"SELECT COUNT(*) FROM {$logs_table}"
);

$latest_logs = $db->get_logs(10);
?>

<div class="wrap">

    <h1 style="margin-bottom:20px;">
        🚀 NewsPilot AI Dashboard
    </h1>

    <div class="np-grid">

        <div class="np-card">
            <h2><?php echo esc_html( $total_feeds ); ?></h2>
            <p>Total RSS Feeds</p>
        </div>

        <div class="np-card">
            <h2><?php echo esc_html( $pending_queue ); ?></h2>
            <p>Pending Queue</p>
        </div>

        <div class="np-card">
            <h2><?php echo esc_html( $completed_queue ); ?></h2>
            <p>Published</p>
        </div>

        <div class="np-card">
            <h2><?php echo esc_html( $failed_queue ); ?></h2>
            <p>Failed</p>
        </div>

        <div class="np-card">
            <h2><?php echo esc_html( $total_logs ); ?></h2>
            <p>Total Logs</p>
        </div>

    </div>

    <br><br>

    <div class="postbox">

        <h2 class="hndle" style="padding:15px;">
            Latest Activity
        </h2>

        <div class="inside">

            <table class="widefat striped">

                <thead>

                    <tr>

                        <th width="180">Date</th>

                        <th width="120">Type</th>

                        <th>Message</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                if ( $latest_logs ) :

                    foreach ( $latest_logs as $log ) :

                ?>

                    <tr>

                        <td>

                            <?php echo esc_html( $log->created_at ); ?>

                        </td>

                        <td>

                            <?php echo esc_html( ucfirst( $log->type ) ); ?>

                        </td>

                        <td>

                            <?php echo esc_html( $log->message ); ?>

                        </td>

                    </tr>

                <?php

                    endforeach;

                else :

                ?>

                    <tr>

                        <td colspan="3">

                            No activity found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>
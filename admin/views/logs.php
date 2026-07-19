<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$logger = np_ai_logger();

$logs = $logger->latest(200);

?>

<div class="wrap">

<h1>Logs</h1>

<table class="widefat striped">

<thead>

<tr>

<th>Date</th>

<th>Type</th>

<th>Message</th>

</tr>

</thead>

<tbody>

<?php if ( $logs ) : ?>

<?php foreach ( $logs as $log ) : ?>

<tr>

<td>

<?php echo esc_html( $log->created_at ); ?>

</td>

<td>

<?php echo esc_html( strtoupper( $log->type ) ); ?>

</td>

<td>

<?php echo esc_html( $log->message ); ?>

</td>

</tr>

<?php endforeach; ?>

<?php else : ?>

<tr>

<td colspan="3">

No Logs Found

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>
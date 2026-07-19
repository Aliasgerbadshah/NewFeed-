<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

$table = $wpdb->prefix . 'np_queue';

$items = $wpdb->get_results(
	"SELECT * FROM {$table}
	ORDER BY id DESC
	LIMIT 200"
);
?>

<div class="wrap">

<h1>Queue Manager</h1>

<table class="widefat striped">

<thead>

<tr>

<th>ID</th>
<th>Title</th>
<th>Source</th>
<th>Status</th>
<th>AI</th>
<th>Date</th>

</tr>

</thead>

<tbody>

<?php if ( $items ) : ?>

<?php foreach ( $items as $item ) : ?>

<tr>

<td><?php echo esc_html( $item->id ); ?></td>

<td>

<a href="<?php echo esc_url( $item->original_url ); ?>" target="_blank">

<?php echo esc_html( $item->title ); ?>

</a>

</td>

<td>

<?php echo esc_html( $item->source ); ?>

</td>

<td>

<?php echo esc_html( ucfirst( $item->status ) ); ?>

</td>

<td>

<?php echo esc_html( ucfirst( $item->ai_status ) ); ?>

</td>

<td>

<?php echo esc_html( $item->created_at ); ?>

</td>

</tr>

<?php endforeach; ?>

<?php else : ?>

<tr>

<td colspan="6">

Queue Empty

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>
<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$db = new NP_AI_Database();

/*
|--------------------------------------------------------------------------
| Save Feed
|--------------------------------------------------------------------------
*/

if (
	isset($_POST['np_ai_save_feed']) &&
	check_admin_referer('np_ai_save_feed')
) {

	$data = array(

		'feed_name'       => sanitize_text_field($_POST['feed_name']),
		'rss_url'         => esc_url_raw($_POST['rss_url']),
		'category'        => sanitize_text_field($_POST['category']),
		'language'        => sanitize_text_field($_POST['language']),
		'country'         => sanitize_text_field($_POST['country']),
		'fetch_interval'  => intval($_POST['fetch_interval']),
		'status'          => intval($_POST['status'])

	);

	$db->insert_feed($data);

	echo '<div class="notice notice-success"><p>RSS Feed Added Successfully.</p></div>';

}

/*
|--------------------------------------------------------------------------
| Delete Feed
|--------------------------------------------------------------------------
*/

if ( isset($_GET['delete']) ) {

	$db->delete_feed( intval($_GET['delete']) );

	echo '<div class="notice notice-success"><p>Feed Deleted.</p></div>';

}

$feeds = $db->get_feeds();

?>

<div class="wrap">

<h1 class="wp-heading-inline">RSS Feed Manager</h1>

<hr>

<div class="postbox">

<h2 class="hndle" style="padding:15px;">Add New Feed</h2>

<div class="inside">

<form method="post">

<?php wp_nonce_field('np_ai_save_feed'); ?>

<table class="form-table">

<tr>

<th>Feed Name</th>

<td>

<input
type="text"
name="feed_name"
class="regular-text"
required>

</td>

</tr>

<tr>

<th>RSS URL</th>

<td>

<input
type="url"
name="rss_url"
class="large-text"
placeholder="https://example.com/feed"
required>

</td>

</tr>

<tr>

<th>Category</th>

<td>

<input
type="text"
name="category"
class="regular-text">

</td>

</tr>

<tr>

<th>Language</th>

<td>

<select name="language">

<option value="en">English</option>

<option value="hi">Hindi</option>

<option value="ar">Arabic</option>

</select>

</td>

</tr>

<tr>

<th>Country</th>

<td>

<input
type="text"
name="country"
class="regular-text">

</td>

</tr>

<tr>

<th>Fetch Every</th>

<td>

<select name="fetch_interval">

<option value="5">5 Minutes</option>

<option value="10">10 Minutes</option>

<option value="15">15 Minutes</option>

<option value="30">30 Minutes</option>

<option value="60">1 Hour</option>

</select>

</td>

</tr>

<tr>

<th>Status</th>

<td>

<select name="status">

<option value="1">Enabled</option>

<option value="0">Disabled</option>

</select>

</td>

</tr>

</table>

<p>

<input
type="submit"
name="np_ai_save_feed"
class="button button-primary"
value="Save Feed">

</p>

</form>

</div>

</div>

<hr>

<h2>All RSS Feeds</h2>

<table class="widefat striped">

<thead>

<tr>

<th>ID</th>

<th>Name</th>

<th>Category</th>

<th>Interval</th>

<th>Status</th>

<th width="220">Actions</th>

</tr>

</thead>

<tbody>

<?php if($feeds): ?>

<?php foreach($feeds as $feed): ?>

<tr>

<td><?php echo esc_html($feed->id); ?></td>

<td>

<strong>

<?php echo esc_html($feed->feed_name); ?>

</strong>

<br>

<small>

<?php echo esc_html($feed->rss_url); ?>

</small>

</td>

<td>

<?php echo esc_html($feed->category); ?>

</td>

<td>

<?php echo esc_html($feed->fetch_interval); ?>

min

</td>

<td>

<?php

echo $feed->status

? '<span style="color:green;">Enabled</span>'

: '<span style="color:red;">Disabled</span>';

?>

</td>

<td>

<a
href="#"
class="button">

Edit

</a>

<a
href="?page=np-ai-feeds&delete=<?php echo $feed->id;?>"
class="button button-secondary"
onclick="return confirm('Delete this feed?')">

Delete

</a>

<a
href="#"
class="button button-primary">

Test Feed

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="6">

No RSS Feeds Added Yet.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>
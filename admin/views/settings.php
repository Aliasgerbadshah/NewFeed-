<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( isset( $_POST['np_ai_save_settings'] ) ) {

	check_admin_referer( 'np_ai_settings' );

	update_option(

		'np_ai_settings',

		array(

			'gemini_api_key' => sanitize_text_field(
				$_POST['gemini_api_key']
			),

			'publish_mode' => sanitize_text_field(
				$_POST['publish_mode']
			),

			'language' => sanitize_text_field(
				$_POST['language']
			)

		)

	);

	echo '<div class="notice notice-success"><p>Settings Saved.</p></div>';

}

$options = get_option( 'np_ai_settings' );

?>

<div class="wrap">

<h1>Settings</h1>

<form method="post">

<?php wp_nonce_field( 'np_ai_settings' ); ?>

<table class="form-table">

<tr>

<th>Gemini API Key</th>

<td>

<input
type="password"
name="gemini_api_key"
class="large-text"
value="<?php echo esc_attr( $options['gemini_api_key'] ?? '' ); ?>">

</td>

</tr>

<tr>

<th>Publish Mode</th>

<td>

<select name="publish_mode">

<option value="draft">Draft</option>

<option value="publish">Publish</option>

</select>

</td>

</tr>

<tr>

<th>Language</th>

<td>

<select name="language">

<option value="en">English</option>

<option value="hi">Hindi</option>

</select>

</td>

</tr>

</table>

<p>

<input
type="submit"
class="button button-primary"
name="np_ai_save_settings"
value="Save Settings">

</p>

</form>

</div>
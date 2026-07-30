<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$active_provider      = isset( $settings['ai_provider'] ) ? $settings['ai_provider'] : 'openai';
$openai_text_models   = array(
	'gpt-5.4-nano' => 'gpt-5.4-nano — Budget ($0.20 / $1.25 per 1M)',
	'gpt-4.1-mini' => 'gpt-4.1-mini — Balanced ($0.40 / $1.60 per 1M)',
	'gpt-5.5'      => 'gpt-5.5 — Flagship (mahal)',
);
$openai_image_models  = array(
	'gpt-image-1-mini' => 'gpt-image-1-mini — Cheapest (~$0.008/image)',
	'gpt-image-1'      => 'gpt-image-1 — Standard (~$0.04/image)',
	'gpt-image-2'      => 'gpt-image-2 — Premium (~$0.08/image)',
);
$gemini_text_models   = array(
	'gemini-3.1-flash-lite' => 'gemini-3.1-flash-lite — Cheapest ($0.25 / $1.50 per 1M)',
	'gemini-3.5-flash'      => 'gemini-3.5-flash — Recommended / Balanced ($1.50 / $9.00 per 1M)',
	'gemini-3.6-flash'      => 'gemini-3.6-flash — Latest ($1.50 / $7.50 per 1M)',
);
$gemini_image_models  = array(
	'gemini-3.1-flash-image'                    => 'gemini-3.1-flash-image — Recommended (~$0.067/image)',
	'gemini-3-pro-image'                        => 'gemini-3-pro-image — Premium (~$0.134/image)',
);
?>
<div class="wrap">
	<h1>Settings</h1>
	<p>Konfigurasi AI provider, model, dan default behavior PersonaPress.</p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width: 1000px;" id="pp-settings-form">
		<?php wp_nonce_field( 'personapress_save_settings' ); ?>
		<input type="hidden" name="action" value="personapress_save_settings">

		<!-- ================================================================
		     SECTION: AI Provider
		     ================================================================ -->
		<h2 style="margin-top: 0; padding-top: 15px;">AI Provider</h2>
		<table class="form-table">
			<tr>
				<th scope="row">Active Provider</th>
				<td>
					<fieldset>
						<label style="display:inline-block; margin-right: 20px;">
							<input type="radio" name="ai_provider" value="openai" id="pp_provider_openai"
								<?php checked( $active_provider, 'openai' ); ?>>
							<strong>OpenAI</strong>
						</label>
						<label style="display:inline-block;">
							<input type="radio" name="ai_provider" value="gemini" id="pp_provider_gemini"
								<?php checked( $active_provider, 'gemini' ); ?>>
							<strong>Google Gemini</strong> <span style="color:#666;">(via AI Studio)</span>
						</label>
					</fieldset>
				</td>
			</tr>
		</table>

		<!-- ================================================================
		     SECTION: OpenAI Settings
		     ================================================================ -->
		<div id="pp-openai-section" class="pp-provider-section">
			<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 20px;">
				<span style="display:inline-flex;align-items:center;gap:8px;">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M22.282 9.821a5.985 5.985 0 0 0-.516-4.91 6.046 6.046 0 0 0-6.51-2.9A6.065 6.065 0 0 0 4.981 4.18a5.985 5.985 0 0 0-3.998 2.9 6.046 6.046 0 0 0 .743 7.097 5.98 5.98 0 0 0 .51 4.911 6.051 6.051 0 0 0 6.515 2.9A5.985 5.985 0 0 0 13.26 24a6.056 6.056 0 0 0 5.772-4.206 5.99 5.99 0 0 0 3.997-2.9 6.056 6.056 0 0 0-.747-7.073zM13.26 22.43a4.476 4.476 0 0 1-2.876-1.04l.141-.081 4.779-2.759a.795.795 0 0 0 .392-.681v-6.737l2.02 1.168a.071.071 0 0 1 .038.052v5.583a4.504 4.504 0 0 1-4.494 4.494zM3.6 18.304a4.47 4.47 0 0 1-.535-3.014l.142.085 4.783 2.759a.77.77 0 0 0 .78 0l5.843-3.369v2.332a.08.08 0 0 1-.033.062L9.74 19.95a4.5 4.5 0 0 1-6.14-1.646zM2.34 7.896a4.485 4.485 0 0 1 2.366-1.973V11.6a.766.766 0 0 0 .388.676l5.815 3.355-2.02 1.168a.076.076 0 0 1-.071 0l-4.83-2.786A4.504 4.504 0 0 1 2.34 7.872zm16.597 3.855l-5.843-3.369 2.02-1.168a.076.076 0 0 1 .071 0l4.83 2.78a4.494 4.494 0 0 1-.676 8.1v-5.678a.79.79 0 0 0-.402-.665zm2.01-3.023l-.141-.085-4.774-2.782a.776.776 0 0 0-.785 0L9.409 9.23V6.897a.066.066 0 0 1 .028-.061l4.83-2.787a4.5 4.5 0 0 1 6.68 4.66zm-12.64 4.135l-2.02-1.164a.08.08 0 0 1-.038-.057V6.075a4.5 4.5 0 0 1 7.375-3.453l-.142.08L8.704 5.46a.795.795 0 0 0-.393.681zm1.097-2.365l2.602-1.5 2.607 1.5v2.999l-2.597 1.5-2.607-1.5z" fill="currentColor"/></svg>
					OpenAI Settings
				</span>
			</h2>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="api_key">OpenAI API Key</label></th>
					<td>
						<input name="api_key" id="api_key" type="password" class="regular-text"
							value="<?php echo esc_attr( $settings['api_key'] ); ?>" autocomplete="off">
						<p class="description">Dapatkan dari <a href="https://platform.openai.com/api-keys" target="_blank" rel="noopener">platform.openai.com/api-keys</a></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="text_model">Text Model</label></th>
					<td>
						<select name="text_model" id="text_model">
							<?php foreach ( $openai_text_models as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $settings['text_model'], $value ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="image_model">Image Model</label></th>
					<td>
						<select name="image_model" id="image_model">
							<?php foreach ( $openai_image_models as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $settings['image_model'], $value ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
			</table>
		</div>

		<!-- ================================================================
		     SECTION: Gemini Settings
		     ================================================================ -->
		<div id="pp-gemini-section" class="pp-provider-section">
			<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 20px;">
				<span style="display:inline-flex;align-items:center;gap:8px;">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm0 4.5c.414 0 .75.336.75.75v6.75h6.75a.75.75 0 0 1 0 1.5H12.75v6.75a.75.75 0 0 1-1.5 0V13.5H4.5a.75.75 0 0 1 0-1.5h6.75V5.25c0-.414.336-.75.75-.75z" fill="#4285F4"/></svg>
					Google Gemini Settings <span style="background:#e8f0fe;color:#1a73e8;font-size:11px;padding:2px 6px;border-radius:3px;font-weight:normal;margin-left:5px;">AI Studio</span>
				</span>
			</h2>
			<div style="background:#e8f0fe;border-left:4px solid #1a73e8;padding:10px 15px;margin-bottom:15px;border-radius:0 4px 4px 0;">
				<p style="margin:0;font-size:13px;">Gunakan API key dari <a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener"><strong>Google AI Studio</strong></a> — gratis, tanpa setup Google Cloud. Satu key untuk text <em>dan</em> image.</p>
			</div>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="gemini_api_key">Google AI Studio API Key</label></th>
					<td>
						<input name="gemini_api_key" id="gemini_api_key" type="password" class="regular-text"
							value="<?php echo esc_attr( isset( $settings['gemini_api_key'] ) ? $settings['gemini_api_key'] : '' ); ?>" autocomplete="off">
						<p class="description">Dapatkan dari <a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener">aistudio.google.com/app/apikey</a></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="gemini_text_model">Text Model</label></th>
					<td>
						<select name="gemini_text_model" id="gemini_text_model">
							<?php foreach ( $gemini_text_models as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php selected( isset( $settings['gemini_text_model'] ) ? $settings['gemini_text_model'] : 'gemini-3.1-flash-lite', $value ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="gemini_image_model">Image Model</label></th>
					<td>
						<select name="gemini_image_model" id="gemini_image_model">
							<?php foreach ( $gemini_image_models as $value => $label ) : ?>
								<option value="<?php echo esc_attr( $value ); ?>" <?php selected( isset( $settings['gemini_image_model'] ) ? $settings['gemini_image_model'] : 'gemini-3.1-flash-image', $value ); ?>>
									<?php echo esc_html( $label ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</td>
				</tr>
			</table>
		</div>

		<!-- ================================================================
		     SECTION: Shared Settings
		     ================================================================ -->
		<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 20px;">Image &amp; Post Defaults</h2>
		<table class="form-table">
			<tr>
				<th scope="row"><label for="default_image_width">Default Image Width</label></th>
				<td><input name="default_image_width" id="default_image_width" type="number" class="small-text"
					value="<?php echo esc_attr( $settings['default_image_width'] ); ?>"> px</td>
			</tr>
			<tr>
				<th scope="row"><label for="default_image_height">Default Image Height</label></th>
				<td><input name="default_image_height" id="default_image_height" type="number" class="small-text"
					value="<?php echo esc_attr( $settings['default_image_height'] ); ?>"> px</td>
			</tr>
			<tr>
				<th scope="row"><label for="default_post_status">Default Post Status</label></th>
				<td>
					<select name="default_post_status" id="default_post_status">
						<option value="draft" <?php selected( $settings['default_post_status'], 'draft' ); ?>>draft</option>
						<option value="pending" <?php selected( $settings['default_post_status'], 'pending' ); ?>>pending</option>
						<option value="private" <?php selected( $settings['default_post_status'], 'private' ); ?>>private</option>
					</select>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="max_retries">Max Retries</label></th>
				<td><input name="max_retries" id="max_retries" type="number" class="small-text"
					value="<?php echo esc_attr( $settings['max_retries'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row"><label for="batch_size">Batch Size</label></th>
				<td><input name="batch_size" id="batch_size" type="number" class="small-text"
					value="<?php echo esc_attr( $settings['batch_size'] ); ?>"></td>
			</tr>
			<tr>
				<th scope="row">Background Queue</th>
				<td><label><input name="cron_enabled" type="checkbox" value="1"
					<?php checked( (int) $settings['cron_enabled'], 1 ); ?>>
					Enable WP-Cron queue processing every 5 minutes</label></td>
			</tr>
		</table>
		<?php submit_button( 'Save Settings' ); ?>
	</form>

	<!-- ================================================================
	     SECTION: Auto-Pilot Engine
	     ================================================================ -->
	<h2 style="margin-top: 30px;">Auto-Pilot Engine</h2>
	<p>Mode ini memungkinkan plugin meriset keyword secara otomatis dari kategori WordPress Anda dan menulis artikel setiap harinya tanpa campur tangan Anda.</p>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width: 1000px; margin-bottom: 20px;">
		<?php wp_nonce_field( 'personapress_autopilot_action' ); ?>
		<input type="hidden" name="action" value="personapress_autopilot_action">

		<div style="background: #fff; border: 1px solid #ccd0d4; padding: 15px; border-left: 4px solid <?php echo 'running' === ( isset( $settings['autopilot_status'] ) ? $settings['autopilot_status'] : '' ) ? '#46b450' : '#ffb900'; ?>;">
			<p><strong>Status saat ini:</strong> <?php echo esc_html( strtoupper( isset( $settings['autopilot_status'] ) ? $settings['autopilot_status'] : 'STOPPED' ) ); ?></p>
			<div style="display: flex; gap: 10px;">
				<button type="submit" name="autopilot_cmd" value="start" class="button button-primary">Start Auto-Pilot</button>
				<button type="submit" name="autopilot_cmd" value="pause" class="button">Pause</button>
				<button type="submit" name="autopilot_cmd" value="stop" class="button button-secondary" style="color: #a00;">Stop</button>
			</div>
		</div>
	</form>

	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width: 1000px;">
		<?php wp_nonce_field( 'personapress_save_settings' ); ?>
		<input type="hidden" name="action" value="personapress_save_settings">

		<!-- Preserve all current settings as hidden fields so they aren't cleared by this sub-form -->
		<input type="hidden" name="ai_provider" value="<?php echo esc_attr( $active_provider ); ?>">
		<input type="hidden" name="api_key" value="<?php echo esc_attr( $settings['api_key'] ); ?>">
		<input type="hidden" name="text_model" value="<?php echo esc_attr( $settings['text_model'] ); ?>">
		<input type="hidden" name="image_model" value="<?php echo esc_attr( $settings['image_model'] ); ?>">
		<input type="hidden" name="gemini_api_key" value="<?php echo esc_attr( isset( $settings['gemini_api_key'] ) ? $settings['gemini_api_key'] : '' ); ?>">
		<input type="hidden" name="gemini_text_model" value="<?php echo esc_attr( isset( $settings['gemini_text_model'] ) ? $settings['gemini_text_model'] : 'gemini-3.1-flash-lite' ); ?>">
		<input type="hidden" name="gemini_image_model" value="<?php echo esc_attr( isset( $settings['gemini_image_model'] ) ? $settings['gemini_image_model'] : 'gemini-3.1-flash-image' ); ?>">
		<input type="hidden" name="default_image_width" value="<?php echo esc_attr( $settings['default_image_width'] ); ?>">
		<input type="hidden" name="default_image_height" value="<?php echo esc_attr( $settings['default_image_height'] ); ?>">
		<input type="hidden" name="default_post_status" value="<?php echo esc_attr( $settings['default_post_status'] ); ?>">
		<input type="hidden" name="max_retries" value="<?php echo esc_attr( $settings['max_retries'] ); ?>">
		<input type="hidden" name="batch_size" value="<?php echo esc_attr( $settings['batch_size'] ); ?>">
		<input type="hidden" name="cron_enabled" value="<?php echo esc_attr( $settings['cron_enabled'] ); ?>">
		<input type="hidden" name="autopilot_status" value="<?php echo esc_attr( isset( $settings['autopilot_status'] ) ? $settings['autopilot_status'] : 'stopped' ); ?>">

		<table class="form-table">
			<tr>
				<th scope="row"><label for="autopilot_daily_limit">Max Articles per Day</label></th>
				<td>
					<input name="autopilot_daily_limit" id="autopilot_daily_limit" type="number" class="small-text"
						value="<?php echo esc_attr( isset( $settings['autopilot_daily_limit'] ) ? $settings['autopilot_daily_limit'] : 3 ); ?>">
					<p class="description">Berapa banyak artikel yang boleh dicari dan dibuat otomatis per hari.</p>
				</td>
			</tr>
			<tr>
				<th scope="row"><label for="autopilot_end_date">Run Until Date</label></th>
				<td>
					<input name="autopilot_end_date" id="autopilot_end_date" type="date" class="regular-text"
						value="<?php echo esc_attr( isset( $settings['autopilot_end_date'] ) ? $settings['autopilot_end_date'] : '' ); ?>">
					<p class="description">Auto-Pilot akan otomatis berhenti pada akhir hari (23:59) di tanggal ini.</p>
				</td>
			</tr>
		</table>
		<?php submit_button( 'Save Auto-Pilot Rules' ); ?>
	</form>
</div>

<script>
(function () {
	var radios   = document.querySelectorAll( 'input[name="ai_provider"]' );
	var sections = {
		openai: document.getElementById( 'pp-openai-section' ),
		gemini: document.getElementById( 'pp-gemini-section' ),
	};

	function toggleSections( selectedProvider ) {
		Object.keys( sections ).forEach( function ( provider ) {
			if ( sections[ provider ] ) {
				sections[ provider ].style.display = ( provider === selectedProvider ) ? '' : 'none';
			}
		} );
	}

	// Apply on page load.
	var current = document.querySelector( 'input[name="ai_provider"]:checked' );
	if ( current ) {
		toggleSections( current.value );
	}

	// Apply on change.
	radios.forEach( function ( radio ) {
		radio.addEventListener( 'change', function () {
			toggleSections( this.value );
		} );
	} );
}());
</script>

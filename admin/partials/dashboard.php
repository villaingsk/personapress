<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1>PersonaPress Dashboard</h1>
	<p>Ringkasan phase 1 untuk workflow draft evergreen SEO.</p>

	<div style="display: flex; gap: 20px; max-width: 900px; margin-top: 20px; align-items: flex-start;">
		<!-- Column 1 (Left): Keyword Status -->
		<div style="flex: 1;">
			<h2 style="margin-top: 0;">Keyword Status</h2>
			<table class="widefat striped">
				<thead>
					<tr>
						<th>Status</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $status_counts ) ) : ?>
						<tr><td colspan="2">No keyword data yet.</td></tr>
					<?php else : ?>
						<?php foreach ( $status_counts as $status => $total ) : ?>
							<tr>
								<td><?php echo esc_html( $status ); ?></td>
								<td><?php echo esc_html( $total ); ?></td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<!-- Column 2 (Right): Ringkasan phase 1 -->
		<div style="flex: 1;">
			<h2 style="margin-top: 0;">Workflow Summary</h2>
			<table class="widefat striped">
				<tbody>
					<tr>
						<th scope="row">Active Authors</th>
						<td><?php echo esc_html( count( $active_authors ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">Total Authors</th>
						<td><?php echo esc_html( count( $authors ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">Pending Keywords</th>
						<td><?php echo esc_html( $pending_keywords ); ?></td>
					</tr>
					<tr>
						<th scope="row">Queued Keywords</th>
						<td><?php echo esc_html( $queued_keywords ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>

	<h2 style="margin-top: 30px;">Quick Links</h2>
	<p>
		<a class="button button-primary" href="<?php echo esc_url( admin_url( 'admin.php?page=personapress-generate' ) ); ?>">Open Generator</a>
		<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=personapress-authors' ) ); ?>">Manage Authors</a>
		<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=personapress-keywords' ) ); ?>">Manage Keywords</a>
	</p>

	<h2 style="margin-top: 30px;">Recent Logs</h2>
	<table class="widefat striped">
		<thead>
			<tr>
				<th>Time</th>
				<th>Type</th>
				<th>Message</th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $recent_logs ) ) : ?>
				<tr>
					<td colspan="3">No logs yet.</td>
				</tr>
			<?php else : ?>
				<?php foreach ( $recent_logs as $log ) : ?>
					<tr>
						<td><?php echo esc_html( $log->created_at ); ?></td>
						<td><?php echo esc_html( $log->log_type ); ?></td>
						<td><?php echo esc_html( $log->message ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>

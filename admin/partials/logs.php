<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1>Logs</h1>
	<p>Semua perubahan phase 1 dicatat di sini agar alur plugin tetap bisa diaudit.</p>

	<table class="widefat striped">
		<thead>
			<tr>
				<th>Time</th>
				<th>Type</th>
				<th>Message</th>
				<th>Context</th>
				<th>Keyword ID</th>
				<th>Author ID</th>
				<th>Post ID</th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $logs ) ) : ?>
				<tr>
					<td colspan="7">No logs yet.</td>
				</tr>
			<?php else : ?>
				<?php foreach ( $logs as $log ) : ?>
					<tr>
						<td><?php echo esc_html( $log->created_at ); ?></td>
						<td><?php echo esc_html( $log->log_type ); ?></td>
						<td><?php echo esc_html( $log->message ); ?></td>
						<td>
							<?php
							$context = json_decode( (string) $log->context, true );
							echo esc_html( $context ? wp_json_encode( $context ) : '-' );
							?>
						</td>
						<td><?php echo esc_html( $log->keyword_id ? $log->keyword_id : '-' ); ?></td>
						<td><?php echo esc_html( $log->author_id ? $log->author_id : '-' ); ?></td>
						<td><?php echo esc_html( $log->post_id ? $log->post_id : '-' ); ?></td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>

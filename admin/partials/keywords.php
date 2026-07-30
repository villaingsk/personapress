<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1>Keywords</h1>
	<p>Queue keyword untuk workflow evergreen. Plugin SEO tetap menangani riset dan scoring di luar PersonaPress.</p>

	<div style="display: flex; gap: 20px; max-width: 100%; margin-right: 20px; align-items: flex-start; margin-top: 15px;">
		<!-- Column 1 (Left 70%): Keyword Management Tools -->
		<div style="flex: 7; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
			
			<!-- SECTION A: Add Keyword -->
			<h2 style="margin-top: 0;">Add Keyword</h2>
			<p style="color: #666; margin-bottom: 15px; line-height: 1.5;">
				<strong>Fungsi:</strong> Menambahkan kata kunci tunggal secara manual ke dalam antrean. Anda dapat menentukan kategori WordPress, mode penulis, serta catatan khusus untuk artikel ini secara mandiri.
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom: 30px;">
				<?php wp_nonce_field( 'personapress_save_keyword' ); ?>
				<input type="hidden" name="action" value="personapress_save_keyword">
				<table class="form-table">
					<tr>
						<th scope="row"><label for="keyword_text">Keyword</label></th>
						<td><input name="keyword_text" id="keyword_text" type="text" class="regular-text" required style="max-width: 100%;"></td>
					</tr>
					<tr>
						<th scope="row"><label for="category_id">Category</label></th>
						<td>
							<select name="category_id" id="category_id" style="max-width: 100%;">
								<option value="0">No category</option>
								<?php foreach ( $categories as $category ) : ?>
									<option value="<?php echo esc_attr( $category->term_id ); ?>"><?php echo esc_html( $category->name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="author_mode">Author Mode</label></th>
						<td>
							<select name="author_mode" id="author_mode" style="max-width: 100%;">
								<option value="rotate_round_robin">Rotate Round Robin</option>
								<option value="rotate_random">Rotate Random</option>
								<option value="manual">Manual</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="author_id">Manual Author</label></th>
						<td>
							<select name="author_id" id="author_id" style="max-width: 100%;">
								<option value="0">Auto / none</option>
								<?php foreach ( $authors as $author ) : ?>
									<option value="<?php echo esc_attr( $author->id ); ?>"><?php echo esc_html( $author->name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="status">Status</label></th>
						<td>
							<select name="status" id="status" style="max-width: 100%;">
								<option value="pending">Pending</option>
								<option value="generated">Generated</option>
								<option value="failed">Failed</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="notes">Notes</label></th>
						<td><textarea name="notes" id="notes" rows="3" class="large-text" style="max-width: 100%;"></textarea></td>
					</tr>
				</table>
				<?php submit_button( 'Add Keyword', 'primary', 'submit', false ); ?>
			</form>

			<!-- SECTION B: Import Keywords -->
			<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">Import Keywords</h2>
			<p style="color: #666; margin-bottom: 15px; line-height: 1.5;">
				<strong>Fungsi:</strong> Memasukkan banyak kata kunci sekaligus (satu kata kunci per baris). Sangat praktis untuk mengimpor daftar kata kunci dalam jumlah besar hasil ekspor dari tool SEO (seperti Ahrefs atau Semrush). Semua kata kunci yang diimpor akan menggunakan pengaturan kategori dan penulis yang sama.
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom: 30px;">
				<?php wp_nonce_field( 'personapress_import_keywords' ); ?>
				<input type="hidden" name="action" value="personapress_import_keywords">
				<table class="form-table">
					<tr>
						<th scope="row"><label for="bulk_keywords">Keyword List</label></th>
						<td>
							<textarea name="bulk_keywords" id="bulk_keywords" rows="6" class="large-text" style="max-width: 100%;" placeholder="Satu keyword per baris" required></textarea>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="import_category_id">Category</label></th>
						<td>
							<select name="category_id" id="import_category_id" style="max-width: 100%;">
								<option value="0">No category</option>
								<?php foreach ( $categories as $category ) : ?>
									<option value="<?php echo esc_attr( $category->term_id ); ?>"><?php echo esc_html( $category->name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="import_author_mode">Author Mode</label></th>
						<td>
							<select name="author_mode" id="import_author_mode" style="max-width: 100%;">
								<option value="rotate_round_robin">Rotate Round Robin</option>
								<option value="rotate_random">Rotate Random</option>
								<option value="manual">Manual</option>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="import_author_id">Manual Author</label></th>
						<td>
							<select name="author_id" id="import_author_id" style="max-width: 100%;">
								<option value="0">Auto / none</option>
								<?php foreach ( $authors as $author ) : ?>
									<option value="<?php echo esc_attr( $author->id ); ?>"><?php echo esc_html( $author->name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
				</table>
				<?php submit_button( 'Import Keywords', 'primary', 'submit', false ); ?>
			</form>

			<!-- SECTION C: Export Keywords -->
			<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">Export Keywords</h2>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom: 30px;">
				<?php wp_nonce_field( 'personapress_export_keywords' ); ?>
				<input type="hidden" name="action" value="personapress_export_keywords">
				<?php submit_button( 'Download CSV', 'secondary', '', false ); ?>
			</form>

			<!-- SECTION D: Keyword Queue Table -->
			<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">Keyword Queue</h2>
			<table class="widefat striped" style="max-width: 100%;">
				<thead>
					<tr>
						<th>ID</th>
						<th>Keyword</th>
						<th>Category</th>
						<th>Duplicate Guard</th>
						<th>Author Mode</th>
						<th>Status</th>
						<th>Created</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $keywords ) ) : ?>
						<tr>
							<td colspan="8">No keywords yet.</td>
						</tr>
					<?php else : ?>
						<?php foreach ( $keywords as $keyword ) : ?>
							<tr>
								<td><?php echo esc_html( $keyword->id ); ?></td>
								<td><strong><?php echo esc_html( $keyword->keyword_text ); ?></strong></td>
								<td>
									<?php
									$cat = $keyword->category_id ? get_category( (int) $keyword->category_id ) : null;
									echo esc_html( $cat ? $cat->name : '-' );
									?>
								</td>
								<td>
									<?php 
									$dup_status = ! empty( $keyword->duplicate_status ) ? $keyword->duplicate_status : 'unchecked';
									if ( 'clean' === $dup_status ) {
										echo '<span style="color:#46b450; font-weight:bold;">✅ Clean</span>';
									} elseif ( 'duplicate' === $dup_status ) {
										echo '<span style="color:#d63638; font-weight:bold;">❌ Duplicate</span>';
									} else {
										echo esc_html( $dup_status );
									}
									?>
									<?php if ( ! empty( $keyword->duplicate_notes ) ) : ?>
										<br><small style="color:#666;"><?php echo esc_html( $keyword->duplicate_notes ); ?></small>
									<?php endif; ?>
								</td>
								<td><?php echo esc_html( $keyword->author_mode ); ?></td>
								<td>
									<?php
									$status = $keyword->status;
									if ( 'pending' === $status ) {
										echo '<span style="background:#f0f0f1; padding:3px 8px; border-radius:3px;">pending</span>';
									} elseif ( 'queued' === $status ) {
										echo '<span style="background:#e8f0fe; color:#1a73e8; padding:3px 8px; border-radius:3px; font-weight:bold;">queued</span>';
									} elseif ( 'generated' === $status ) {
										echo '<span style="background:#edfaef; color:#137333; padding:3px 8px; border-radius:3px; font-weight:bold;">generated</span>';
									} else {
										echo esc_html( $status );
									}
									?>
								</td>
								<td><?php echo esc_html( date( 'd M Y', strtotime( $keyword->created_at ) ) ); ?></td>
								<td>
									<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline-block;">
										<?php wp_nonce_field( 'personapress_delete_keyword' ); ?>
										<input type="hidden" name="action" value="personapress_delete_keyword">
										<input type="hidden" name="keyword_id" value="<?php echo esc_attr( $keyword->id ); ?>">
										<?php submit_button( 'Delete', 'delete small', '', false ); ?>
									</form>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<!-- Column 2 (Right 30%): Cara Pakai Keywords -->
		<div style="flex: 3; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04); position: -webkit-sticky; position: sticky; top: 50px;">
			<h3 style="margin-top: 0; color: #1d2327;">Cara Pakai</h3>
			<ol style="list-style-type: decimal; padding-left: 20px; margin-bottom: 20px; line-height: 1.5; color: #50575e;">
				<li style="margin-bottom: 8px;"><strong>Tambah Kata Kunci:</strong> Gunakan form <em>Add Keyword</em> jika ingin menginput satu kata kunci spesifik secara manual.</li>
				<li style="margin-bottom: 8px;"><strong>Import Massal:</strong> Gunakan form <em>Import Keywords</em> untuk menyalin banyak kata kunci sekaligus dari riset eksternal Anda. Tulis satu kata kunci per baris.</li>
				<li style="margin-bottom: 8px;"><strong>Kategori &amp; Penulis:</strong> Tentukan kategori WordPress tujuan dan tentukan mode pemilihan penulis agar karakter AI menulis artikel dengan gaya yang tepat.</li>
				<li style="margin-bottom: 8px;"><strong>Monitor Status:</strong> Periksa kolom status di tabel antrean untuk melihat apakah artikel masih mengantre (pending/queued), gagal, atau sudah sukses terbit (generated).</li>
			</ol>

			<h3 style="color: #1d2327; margin-top: 20px;">Penjelasan Duplicate Guard</h3>
			<ul style="list-style-type: disc; padding-left: 20px; line-height: 1.5; color: #50575e;">
				<li style="margin-bottom: 8px;"><strong style="color:#46b450;">Clean:</strong> Kata kunci aman untuk ditulis oleh AI.</li>
				<li style="margin-bottom: 8px;"><strong style="color:#d63638;">Duplicate:</strong> Topik/kata kunci ini sudah pernah ditulis atau sudah ada di daftar antrean. Direkomendasikan untuk dihapus agar menghindari duplikasi konten.</li>
			</ul>
		</div>
	</div>
</div>

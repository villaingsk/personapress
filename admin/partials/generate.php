<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1>Generate Draft</h1>
	<p>Halaman ini sekarang bisa membuat draft artikel dari keyword queue menggunakan OpenAI dan rotasi author.</p>

	<div style="display: flex; gap: 20px; max-width: 950px; align-items: flex-start; margin-top: 15px;">
		<!-- Column 1 (Left): Summary Stats -->
		<div style="flex: 1; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
			<table class="widefat striped">
				<tbody>
					<tr>
						<th scope="row">Queued Keywords</th>
						<td><?php echo esc_html( count( $keywords ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">Active Authors</th>
						<td><?php echo esc_html( count( $authors ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">Default Draft Status</th>
						<td><?php echo esc_html( $post_status ); ?></td>
					</tr>
					<tr>
						<th scope="row">Default Image Size</th>
						<td><?php echo esc_html( $dimensions['width'] . 'x' . $dimensions['height'] ); ?> px</td>
					</tr>
					<tr>
						<th scope="row">API Key Status</th>
						<td><?php echo $has_api_key ? 'Configured' : 'Missing'; ?></td>
					</tr>
					<tr>
						<th scope="row">Image API Size</th>
						<td><?php echo esc_html( $image_api_size ); ?></td>
					</tr>
				</tbody>
			</table>
		</div>

		<!-- Column 2 (Right): Preview Context -->
		<div style="flex: 1;">
			<table class="widefat striped">
				<thead>
					<tr>
						<th colspan="2" style="background:#f6f7f7;"><strong>Next Queue Preview</strong></th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $preview ) ) : ?>
						<tr>
							<td colspan="2" style="padding: 15px 10px;">
								Belum ada keyword queue. Tambahkan keyword dulu di menu <a href="<?php echo esc_url( admin_url( 'admin.php?page=personapress-keywords' ) ); ?>">Keywords</a>.
							</td>
						</tr>
					<?php else : ?>
						<tr>
							<th scope="row">Keyword</th>
							<td><?php echo esc_html( $preview['keyword'] ); ?></td>
						</tr>
						<tr>
							<th scope="row">Category</th>
							<td><?php echo esc_html( $preview['category'] ? $preview['category'] : '-' ); ?></td>
						</tr>
						<tr>
							<th scope="row">Author</th>
							<td><?php echo esc_html( $preview['author'] ? $preview['author'] : '-' ); ?></td>
						</tr>
						<tr>
							<th scope="row">Language</th>
							<td><?php echo esc_html( $preview['language'] ); ?></td>
						</tr>
						<tr>
							<th scope="row">Target Words</th>
							<td><?php echo esc_html( $preview['words'] ); ?></td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>

	<h2 style="margin-top: 30px;">Generate Now</h2>
	<div style="display: flex; gap: 20px; max-width: 100%; margin-right: 20px; align-items: flex-start; margin-top: 15px;">
		<!-- Column 1 (Left 70%): Generate Now Box -->
		<div style="flex: 7; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
			<h3 style="margin-top: 0;">Batch Queue</h3>
	<p style="color: #666; max-width: 100%; margin-bottom: 15px; line-height: 1.5;">
		<strong>Fungsi:</strong> Mengirim banyak kata kunci sekaligus ke dalam antrean pengerjaan otomatis di latar belakang. Sistem WP-Cron akan memproses pembuatan draf artikel secara bertahap setiap 5 menit sesuai kapasitas batch yang ditentukan di Settings, sehingga Anda tidak perlu menunggu proses pembuatan satu per satu di browser.
	</p>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="max-width: 100%; margin-bottom: 24px;">
		<?php wp_nonce_field( 'personapress_queue_batch' ); ?>
		<input type="hidden" name="action" value="personapress_queue_batch">
		<table class="form-table">
			<tr>
				<th scope="row">Select Keywords</th>
				<td>
					<select name="keyword_ids[]" multiple size="6" style="min-width: 380px;">
						<?php foreach ( $keywords as $keyword_row ) : ?>
							<option value="<?php echo esc_attr( $keyword_row->id ); ?>">
								<?php echo esc_html( '#' . $keyword_row->id . ' - ' . $keyword_row->keyword_text . ' (' . $keyword_row->status . ')' ); ?>
							</option>
						<?php endforeach; ?>
					</select>
					<p class="description">Kosongkan pilihan untuk auto-queue sebanyak `batch size` dari status pending/failed.</p>
				</td>
			</tr>
		</table>
		<?php submit_button( 'Queue Batch Generation', 'secondary', '', false, $has_api_key ? array() : array( 'disabled' => 'disabled' ) ); ?>
	</form>

	<form method="get" action="<?php echo esc_url( admin_url( 'admin.php' ) ); ?>" style="margin-bottom: 18px;">
		<input type="hidden" name="page" value="personapress-generate">
		<label for="keyword_focus"><strong>Inspect keyword:</strong></label>
		<select name="keyword_id" id="keyword_focus">
			<option value="0">Select keyword</option>
			<?php foreach ( $keywords as $keyword_row ) : ?>
				<option value="<?php echo esc_attr( $keyword_row->id ); ?>" <?php selected( $selected_keyword_id, (int) $keyword_row->id ); ?>>
					<?php echo esc_html( '#' . $keyword_row->id . ' - ' . $keyword_row->keyword_text ); ?>
				</option>
			<?php endforeach; ?>
		</select>
		<?php submit_button( 'Load Keyword Context', 'secondary', '', false ); ?>
	</form>

	<?php if ( $selected_keyword ) : ?>
		<h2>Duplicate Topic Guard</h2>
		<table class="widefat striped" style="max-width: 100%; margin-bottom: 20px;">
			<tbody>
				<tr>
					<th scope="row">Keyword</th>
					<td><?php echo esc_html( $selected_keyword->keyword_text ); ?></td>
				</tr>
				<tr>
					<th scope="row">Status</th>
					<td><?php echo esc_html( ! empty( $duplicate_report['status'] ) ? $duplicate_report['status'] : 'clean' ); ?></td>
				</tr>
				<tr>
					<th scope="row">Notes</th>
					<td><?php echo esc_html( ! empty( $duplicate_report['notes'] ) ? $duplicate_report['notes'] : 'No duplicate signal found.' ); ?></td>
				</tr>
			</tbody>
		</table>

		<?php if ( ! empty( $duplicate_report['keywords'] ) ) : ?>
			<p><strong>Matching keywords in queue</strong></p>
			<ul style="list-style: disc; padding-left: 20px;">
				<?php foreach ( $duplicate_report['keywords'] as $dup_keyword ) : ?>
					<li><?php echo esc_html( '#' . $dup_keyword['id'] . ' - ' . $dup_keyword['keyword'] . ' (' . $dup_keyword['status'] . ')' ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<?php if ( ! empty( $duplicate_report['posts'] ) ) : ?>
			<p><strong>Similar WordPress posts</strong></p>
			<ul style="list-style: disc; padding-left: 20px;">
				<?php foreach ( $duplicate_report['posts'] as $dup_post ) : ?>
					<li><a href="<?php echo esc_url( $dup_post['url'] ); ?>"><?php echo esc_html( $dup_post['title'] ); ?></a> (<?php echo esc_html( $dup_post['status'] ); ?>)</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

		<h2>Content Brief</h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom: 20px;">
			<?php wp_nonce_field( 'personapress_generate_brief' ); ?>
			<input type="hidden" name="action" value="personapress_generate_brief">
			<input type="hidden" name="keyword_id" value="<?php echo esc_attr( $selected_keyword->id ); ?>">
			<input type="hidden" name="category_id" value="<?php echo esc_attr( (int) $selected_keyword->category_id ); ?>">
			<input type="hidden" name="author_mode" value="<?php echo esc_attr( ! empty( $selected_keyword->author_mode ) ? $selected_keyword->author_mode : 'rotate_round_robin' ); ?>">
			<input type="hidden" name="author_id" value="<?php echo esc_attr( (int) $selected_keyword->author_id ); ?>">
			<?php submit_button( 'Generate Content Brief', 'secondary', '', false, $has_api_key ? array() : array( 'disabled' => 'disabled' ) ); ?>
		</form>

		<?php if ( ! empty( $selected_brief ) ) : ?>
			<table class="widefat striped" style="max-width: 100%;">
				<tbody>
					<tr>
						<th scope="row">Primary Keyword</th>
						<td><?php echo esc_html( $selected_brief['primary_keyword'] ); ?></td>
					</tr>
					<tr>
						<th scope="row">Search Intent</th>
						<td><?php echo esc_html( $selected_brief['search_intent'] ); ?></td>
					</tr>
					<tr>
						<th scope="row">Target Audience</th>
						<td><?php echo esc_html( $selected_brief['target_audience'] ); ?></td>
					</tr>
					<tr>
						<th scope="row">Angle</th>
						<td><?php echo esc_html( $selected_brief['angle'] ); ?></td>
					</tr>
					<tr>
						<th scope="row">Outline</th>
						<td><?php echo esc_html( implode( ' | ', (array) $selected_brief['outline'] ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">Secondary Keywords</th>
						<td><?php echo esc_html( implode( ', ', (array) $selected_brief['secondary_keywords'] ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">FAQ Questions</th>
						<td><?php echo esc_html( implode( ' | ', (array) $selected_brief['faq_questions'] ) ); ?></td>
					</tr>
					<tr>
						<th scope="row">Title Variations</th>
						<td><?php echo esc_html( implode( ' | ', (array) $selected_brief['title_variations'] ) ); ?></td>
					</tr>
				</tbody>
			</table>
		<?php else : ?>
			<p>No brief saved for this keyword yet.</p>
		<?php endif; ?>
	<?php endif; ?>

			<!-- SECTION C: Generate Manual Draft -->
			<h3 style="margin-top: 30px;">Generate Manual Draft</h3>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'personapress_generate_draft' ); ?>
				<input type="hidden" name="action" value="personapress_generate_draft">
				<table class="form-table" style="margin-top: 0;">
					<tr>
						<th scope="row"><label for="keyword_id">Keyword</label></th>
						<td>
							<select name="keyword_id" id="keyword_id" required style="max-width: 100%;">
								<option value="">Select keyword</option>
								<?php foreach ( $keywords as $keyword_row ) : ?>
									<option value="<?php echo esc_attr( $keyword_row->id ); ?>">
										<?php echo esc_html( '#' . $keyword_row->id . ' - ' . $keyword_row->keyword_text . ' (' . $keyword_row->status . ')' ); ?>
									</option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="category_id">Category Override</label></th>
						<td>
							<select name="category_id" id="category_id" style="max-width: 100%;">
								<option value="0">Use keyword category</option>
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
								<?php foreach ( $authors as $author_row ) : ?>
									<option value="<?php echo esc_attr( $author_row->id ); ?>"><?php echo esc_html( $author_row->name ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">Featured Image</th>
						<td><label><input name="generate_image" type="checkbox" value="1"> Generate and attach featured image</label></td>
					</tr>
				</table>
				<?php submit_button( 'Generate Draft Article', 'primary', 'submit', false, $has_api_key ? array() : array( 'disabled' => 'disabled' ) ); ?>
				<?php if ( ! $has_api_key ) : ?>
					<p class="description" style="color: #d63638; margin-top: 10px;">Set API key in Settings before generating.</p>
				<?php endif; ?>
			</form>

			<!-- SECTION D: Regenerate Section -->
			<h3 style="margin-top: 30px;">Regenerate Section</h3>
			<p style="color: #666; margin-bottom: 15px; line-height: 1.5;">
				<strong>Fungsi:</strong> Menulis ulang bagian tertentu dari draf artikel yang sudah dibuat (seperti Judul, Paragraf Intro, Penutup, atau FAQ) menggunakan AI tanpa mengubah bagian isi artikel lainnya. Fitur ini sangat berguna untuk menyempurnakan bagian draf secara instan dan menghemat biaya API.
			</p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'personapress_regenerate_section' ); ?>
				<input type="hidden" name="action" value="personapress_regenerate_section">
				<table class="form-table">
					<tr>
						<th scope="row"><label for="post_id">Draft Post</label></th>
						<td>
							<select name="post_id" id="post_id" required style="max-width: 100%;">
								<option value="">Select post</option>
								<?php foreach ( $draft_posts as $draft_post ) : ?>
									<option value="<?php echo esc_attr( $draft_post->ID ); ?>"><?php echo esc_html( '#' . $draft_post->ID . ' - ' . $draft_post->post_title . ' (' . $draft_post->post_status . ')' ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="section">Section</label></th>
						<td>
							<select name="section" id="section" style="max-width: 100%;">
								<option value="title">Title</option>
								<option value="excerpt">Excerpt</option>
								<option value="meta_description">Meta Description</option>
								<option value="opening_section">Opening Section</option>
								<option value="closing_section">Closing Section</option>
								<option value="faq_section">FAQ Section</option>
							</select>
						</td>
					</tr>
				</table>
				<?php submit_button( 'Regenerate Section', 'secondary', '', false, $has_api_key ? array() : array( 'disabled' => 'disabled' ) ); ?>
			</form>
		</div>

		<!-- Column 2 (Right 30%): Cara Pakai & Author Mode Explanation -->
		<div style="flex: 3; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04); position: -webkit-sticky; position: sticky; top: 50px;">
			<h3 style="margin-top: 0; color: #1d2327;">Cara Pakai</h3>
			<ol style="list-style-type: decimal; padding-left: 20px; margin-bottom: 20px; line-height: 1.5; color: #50575e;">
				<li style="margin-bottom: 8px;">Pilih <strong>Keyword</strong> yang ingin Anda buatkan draf artikelnya.</li>
				<li style="margin-bottom: 8px;">Pilih <strong>Category Override</strong> jika ingin memaksa artikel masuk kategori tertentu (jika diisi "Use keyword category", maka sistem akan menggunakan kategori bawaan keyword).</li>
				<li style="margin-bottom: 8px;">Tentukan <strong>Author Mode</strong> dan <strong>Manual Author</strong> yang bertugas menulis artikel.</li>
				<li style="margin-bottom: 8px;">Centang <strong>Featured Image</strong> jika ingin men-generate gambar utama otomatis.</li>
				<li style="margin-bottom: 8px;">Klik <strong>Generate Draft Article</strong> untuk memulai.</li>
			</ol>

			<h3 style="color: #1d2327; margin-top: 20px;">Penjelasan Author Mode</h3>
			<ul style="list-style-type: disc; padding-left: 20px; line-height: 1.5; color: #50575e;">
				<li style="margin-bottom: 8px;"><strong>Rotate Round Robin:</strong> Menugaskan penulis aktif secara bergiliran/urut satu per satu dari daftar antrean.</li>
				<li style="margin-bottom: 8px;"><strong>Rotate Random:</strong> Memilih salah satu penulis aktif secara acak untuk setiap artikel baru.</li>
				<li style="margin-bottom: 8px;"><strong>Manual:</strong> Memungkinkan Anda menentukan secara spesifik satu penulis tertentu pada pilihan *Manual Author* di bawah.</li>
			</ul>
		</div>
	</div>

	<h2 style="margin-top: 30px;">Next Phase</h2>
	<ul style="list-style: disc; padding-left: 20px;">
		<li>Refine prompt quality based on hasil draft pertama.</li>
		<li>Optimize queue safety and retry policy for larger batches.</li>
		<li>Optionally expose prompt templates in admin settings.</li>
	</ul>
</div>

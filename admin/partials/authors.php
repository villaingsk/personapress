<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1>Authors</h1>
	<p>Mengelola karakter (Persona) penulis AI. Setiap penulis memiliki bio, nada suara, gaya tulisan, dan niche riset kata kuncinya sendiri.</p>

	<div style="display: flex; gap: 20px; max-width: 100%; margin-right: 20px; align-items: flex-start; margin-top: 15px;">
		<!-- Column 1 (Left 70%): Author Forms & Lists Box -->
		<div style="flex: 7; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
			
			<!-- SECTION A: Add/Edit Author -->
			<h2 style="margin-top: 0;"><?php echo $editing_author ? 'Edit Author Persona' : 'Add Author Persona'; ?></h2>
			<p style="color: #666; margin-bottom: 15px; line-height: 1.5;">
				<strong>Fungsi:</strong> Membuat karakter penulis AI yang unik dengan gaya penulisan, nada bicara, dan ciri khas tertentu. Setiap penulis akan memberikan gaya tulisan yang berbeda meskipun membahas topik yang sama.
			</p>
			
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-bottom: 30px;">
				<?php wp_nonce_field( 'personapress_save_author' ); ?>
				<input type="hidden" name="action" value="personapress_save_author">
				<input type="hidden" name="author_id" value="<?php echo $editing_author ? esc_attr( $editing_author->id ) : '0'; ?>">
				
				<table class="form-table">
					<tr>
						<th scope="row"><label for="name">Display Name</label></th>
						<td>
							<input name="name" id="name" type="text" class="regular-text" style="max-width: 100%;" value="<?php echo $editing_author ? esc_attr( $editing_author->name ) : ''; ?>" required>
							<p class="description">Nama tampilan penulis yang akan muncul sebagai nama author postingan WordPress dan di log aktivitas.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="wp_user_id">WP User Mapping</label></th>
						<td>
							<select name="wp_user_id" id="wp_user_id" style="max-width: 100%;">
								<option value="0">No mapping</option>
								<?php foreach ( $wp_users as $wp_user ) : ?>
									<option value="<?php echo esc_attr( $wp_user->ID ); ?>" <?php selected( $editing_author ? $editing_author->wp_user_id : 0, $wp_user->ID ); ?>><?php echo esc_html( $wp_user->display_name ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description">Hubungkan persona AI ini dengan Pengguna WordPress asli agar postingan draf yang dibuat otomatis tertulis atas nama akun tersebut.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="tone">Tone</label></th>
						<td>
							<input name="tone" id="tone" type="text" class="regular-text" style="max-width: 100%;" value="<?php echo $editing_author ? esc_attr( $editing_author->tone ) : ''; ?>" placeholder="Formal, teknis, ramah, lugas">
							<p class="description">Karakteristik penyampaian tulisan (contoh: <em>Formal, Cerdas, Humoris, Teknis, Ramah, Inspiratif</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="bio">Persona Bio</label></th>
						<td>
							<textarea name="bio" id="bio" rows="3" class="large-text" style="max-width: 100%;"><?php echo $editing_author ? esc_textarea( $editing_author->bio ) : ''; ?></textarea>
							<p class="description">Latar belakang, profesi, atau keahlian penulis AI ini. Membantu AI dalam memosisikan sudut pandang kepakarannya saat menulis.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="writing_style">Writing Style</label></th>
						<td>
							<textarea name="writing_style" id="writing_style" rows="3" class="large-text" style="max-width: 100%;"><?php echo $editing_author ? esc_textarea( $editing_author->writing_style ) : ''; ?></textarea>
							<p class="description">Bagaimana penulis menyusun kalimat (contoh: <em>Menggunakan kalimat pendek yang lugas, sering memberikan analogi kehidupan sehari-hari</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="opening_style">Opening Style</label></th>
						<td>
							<textarea name="opening_style" id="opening_style" rows="2" class="large-text" style="max-width: 100%;"><?php echo $editing_author ? esc_textarea( $editing_author->opening_style ) : ''; ?></textarea>
							<p class="description">Gaya khas penulis saat menyapa pembaca di paragraf pertama (contoh: <em>Memulai dengan pertanyaan retoris yang memancing rasa penasaran</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="closing_style">Closing Style</label></th>
						<td>
							<textarea name="closing_style" id="closing_style" rows="2" class="large-text" style="max-width: 100%;"><?php echo $editing_author ? esc_textarea( $editing_author->closing_style ) : ''; ?></textarea>
							<p class="description">Gaya penulis saat mengakhiri artikel (contoh: <em>Memberikan kesimpulan berupa kutipan bijak dan ajakan berdiskusi di kolom komentar</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="vocabulary_preferences">Vocabulary Preferences</label></th>
						<td>
							<textarea name="vocabulary_preferences" id="vocabulary_preferences" rows="2" class="large-text" style="max-width: 100%;"><?php echo $editing_author ? esc_textarea( $editing_author->vocabulary_preferences ) : ''; ?></textarea>
							<p class="description">Kata-kata tertentu yang disukai penulis agar tulisan terasa lebih khas (contoh: <em>gunakan kata 'sobat', 'rekan', 'kamu', 'menariknya'</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="forbidden_phrases">Forbidden Phrases</label></th>
						<td>
							<textarea name="forbidden_phrases" id="forbidden_phrases" rows="2" class="large-text" style="max-width: 100%;"><?php echo $editing_author ? esc_textarea( $editing_author->forbidden_phrases ) : ''; ?></textarea>
							<p class="description">Kata atau frasa yang tidak boleh ditulis oleh penulis ini untuk menghindari gaya tulisan yang terlalu klise oleh AI (contoh: <em>hindari kata 'pada era digital ini', 'terlebih lagi'</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="rotation_order">Rotation Order</label></th>
						<td>
							<input name="rotation_order" id="rotation_order" type="number" style="max-width: 100%;" value="<?php echo $editing_author ? esc_attr( $editing_author->rotation_order ) : '0'; ?>" class="small-text">
							<p class="description">Urutan rotasi penulis saat menggunakan mode Round Robin (angka lebih kecil diproses lebih dahulu).</p>
						</td>
					</tr>
					<tr>
						<th scope="row">Active</th>
						<td>
							<label><input name="is_active" type="checkbox" value="1" <?php checked( $editing_author ? $editing_author->is_active : 1, 1 ); ?>> Include in automatic rotation</label>
							<p class="description">Centang jika penulis ini ingin diikutsertakan dalam sistem rotasi penulisan draf otomatis.</p>
						</td>
					</tr>
					
					<!-- Auto-Pilot Niche Section -->
					<tr style="border-top: 1px solid #ccc; padding-top: 10px; margin-top: 10px;">
						<th scope="row" colspan="2" style="padding-left: 0; padding-top: 20px;">
							<strong style="font-size: 1.1em; color: #1d2327;">Niche Research &amp; Auto-Pilot</strong>
							<p style="color: #666; margin-top: 5px; font-weight: normal; line-height: 1.4;">
								<strong>Fungsi:</strong> Mengatur fokus keahlian penulis ini agar mesin Auto-Pilot secara otomatis mencarikan kata kunci baru yang relevan dengan minat/niche penulis ini saja secara periodik.
							</p>
						</th>
					</tr>
					<tr>
						<th scope="row">Auto-Research Keywords</th>
						<td>
							<label><input name="auto_research" type="checkbox" value="1" <?php checked( $editing_author && isset( $editing_author->auto_research ) ? (int) $editing_author->auto_research : 0, 1 ); ?>> Aktifkan riset kata kunci otomatis untuk penulis ini di Auto-Pilot</label>
							<p class="description">Mengizinkan AI meriset kata kunci mandiri yang disesuaikan dengan topik niche penulis ini saat Autopilot berjalan.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="niche_topics">Niche / Topik Penulis</label></th>
						<td>
							<textarea name="niche_topics" id="niche_topics" rows="3" class="large-text" style="max-width: 100%;" placeholder="Contoh: skincare, perawatan jerawat, kecantikan wajah, tips anti-aging"><?php echo $editing_author && isset( $editing_author->niche_topics ) ? esc_textarea( $editing_author->niche_topics ) : ''; ?></textarea>
							<p class="description">Pisahkan topik dengan tanda koma. Topik ini menjadi panduan AI untuk mencari keyword baru yang dikunci khusus untuk ditulis penulis ini.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="keyword_style">Keyword Style / Intent</label></th>
						<td>
							<input name="keyword_style" id="keyword_style" type="text" class="regular-text" style="max-width: 100%;" value="<?php echo $editing_author && isset( $editing_author->keyword_style ) ? esc_attr( $editing_author->keyword_style ) : ''; ?>" placeholder="Contoh: review produk, how-to, long-tail informational">
							<p class="description">Gaya pencarian keyword (misal: review, tips praktis, panduan pemula, cara kerja).</p>
						</td>
					</tr>
				</table>
				
				<div style="display: flex; gap: 10px; align-items: center; margin-top: 20px;">
					<?php submit_button( $editing_author ? 'Update Author Persona' : 'Save Author Persona', 'primary', 'submit', false ); ?>
					<?php if ( $editing_author ) : ?>
						<a href="<?php echo esc_url( admin_url( 'admin.php?page=personapress-authors' ) ); ?>" class="button">Cancel Edit</a>
					<?php endif; ?>
				</div>
			</form>

			<!-- SECTION B: Author List Table -->
			<h2 style="border-top: 1px solid #eee; padding-top: 20px; margin-top: 30px;">Author Personas</h2>
			<table class="widefat striped" style="max-width: 100%;">
				<thead>
					<tr>
						<th>ID</th>
						<th>Name</th>
						<th>Tone</th>
						<th>Rotation</th>
						<th>Niche &amp; Auto-Pilot</th>
						<th>Status</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $authors ) ) : ?>
						<tr>
							<td colspan="7">No author personas yet.</td>
						</tr>
					<?php else : ?>
						<?php foreach ( $authors as $author ) : ?>
							<tr>
								<td><?php echo esc_html( $author->id ); ?></td>
								<td><strong><?php echo esc_html( $author->name ); ?></strong></td>
								<td><?php echo esc_html( $author->tone ); ?></td>
								<td>Urutan: <?php echo esc_html( $author->rotation_order ); ?></td>
								<td>
									<?php if ( ! empty( $author->auto_research ) ) : ?>
										<span style="color: #46b450; font-weight: bold;">✅ On</span>
										<?php if ( ! empty( $author->niche_topics ) ) : ?>
											<br><small style="color: #666;">(<?php echo esc_html( wp_trim_words( $author->niche_topics, 8 ) ); ?>)</small>
										<?php endif; ?>
									<?php else : ?>
										<span style="color: #c3c4c7;">Off</span>
									<?php endif; ?>
								</td>
								<td>
									<?php echo $author->is_active ? '<span style="color:#137333; font-weight:bold;">Active</span>' : '<span style="color:#666;">Inactive</span>'; ?>
								</td>
								<td>
									<div style="display: flex; gap: 5px;">
										<a href="<?php echo esc_url( admin_url( 'admin.php?page=personapress-authors&edit_id=' . $author->id ) ); ?>" class="button button-small">Edit</a>
										<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display: inline-block;">
											<?php wp_nonce_field( 'personapress_delete_author' ); ?>
											<input type="hidden" name="action" value="personapress_delete_author">
											<input type="hidden" name="author_id" value="<?php echo esc_attr( $author->id ); ?>">
											<?php submit_button( 'Delete', 'delete small', '', false ); ?>
										</form>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>

		<!-- Column 2 (Right 30%): Cara Pakai Authors -->
		<div style="flex: 3; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04); position: -webkit-sticky; position: sticky; top: 50px;">
			<h3 style="margin-top: 0; color: #1d2327;">Cara Pakai</h3>
			<ol style="list-style-type: decimal; padding-left: 20px; margin-bottom: 20px; line-height: 1.5; color: #50575e;">
				<li style="margin-bottom: 8px;"><strong>Buat Persona:</strong> Isi form di samping kiri untuk mendefinisikan kepribadian penulis AI (bio, nada bicara, gaya pembuka/penutup).</li>
				<li style="margin-bottom: 8px;"><strong>Hubungkan ke Akun WordPress:</strong> Gunakan <em>WP User Mapping</em> agar draf artikel yang dipublikasikan secara otomatis diposting menggunakan nama user WordPress tersebut.</li>
				<li style="margin-bottom: 8px;"><strong>Aktifkan Autopilot Niche:</strong> Centang opsi <em>Auto-Research Keywords</em> agar penulis AI ini dapat meriset kata kuncinya sendiri di latar belakang sesuai niche dan gaya riset yang diatur.</li>
				<li style="margin-bottom: 8px;"><strong>Gunakan di Generator:</strong> Penulis yang aktif akan secara otomatis dipanggil bergantian saat generate artikel (Round Robin / Random), atau Anda bisa memilih penulis secara manual saat membuat draf satu per satu.</li>
			</ol>

			<h3 style="color: #1d2327; margin-top: 20px;">Mengapa Harus Mengisi Detail Persona?</h3>
			<p style="color: #50575e; line-height: 1.5; font-size: 13px;">
				Semakin lengkap detail penulisan yang diisi (seperti <em>Writing Style</em>, <em>Opening/Closing Style</em>, dan frasa terlarang), hasil artikel AI akan terasa semakin unik, natural, konsisten, dan memiliki "jiwa" tersendiri seolah-olah ditulis oleh manusia sungguhan.
			</p>
		</div>
	</div>
</div>

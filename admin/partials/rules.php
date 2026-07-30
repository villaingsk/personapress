<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1>Writing Rules</h1>
	<p>Aturan global ini menjadi baseline/aturan dasar untuk seluruh artikel sebelum gaya tulisan (Persona) penulis diterapkan.</p>

	<div style="display: flex; gap: 20px; max-width: 100%; margin-right: 20px; align-items: flex-start; margin-top: 15px;">
		<!-- Column 1 (Left 70%): Rules Form Box -->
		<div style="flex: 7; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04);">
			<h2 style="margin-top: 0;">Global Writing Rules</h2>
			
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'personapress_save_rules' ); ?>
				<input type="hidden" name="action" value="personapress_save_rules">
				
				<table class="form-table">
					<tr>
						<th scope="row"><label for="language">Language</label></th>
						<td>
							<input name="language" id="language" type="text" class="regular-text" style="max-width: 100%;" value="<?php echo esc_attr( $rules['language'] ); ?>">
							<p class="description">Bahasa utama yang digunakan AI untuk menghasilkan konten (contoh: <em>Bahasa Indonesia</em>, <em>English</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="min_words">Min Words</label></th>
						<td>
							<input name="min_words" id="min_words" type="number" class="small-text" value="<?php echo esc_attr( $rules['min_words'] ); ?>">
							<p class="description">Batas minimum jumlah kata per artikel draf (rekomendasi: 800).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="max_words">Max Words</label></th>
						<td>
							<input name="max_words" id="max_words" type="number" class="small-text" value="<?php echo esc_attr( $rules['max_words'] ); ?>">
							<p class="description">Batas maksimum jumlah kata per artikel draf (rekomendasi: 1200).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="heading_structure">Heading Structure</label></th>
						<td>
							<textarea name="heading_structure" id="heading_structure" rows="3" class="large-text" style="max-width: 100%;"><?php echo esc_textarea( $rules['heading_structure'] ); ?></textarea>
							<p class="description">Aturan struktur heading (H2/H3). Contoh: <em>Gunakan struktur H2 untuk poin utama dan H3 untuk sub-poin. Jangan gunakan H4.</em></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="paragraph_style">Paragraph Style</label></th>
						<td>
							<textarea name="paragraph_style" id="paragraph_style" rows="3" class="large-text" style="max-width: 100%;"><?php echo esc_textarea( $rules['paragraph_style'] ); ?></textarea>
							<p class="description">Aturan penulisan paragraf. Contoh: <em>Maksimal 3-4 kalimat dalam satu paragraf. Gunakan poin list jika memaparkan lebih dari 3 barang.</em></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="cta_style">CTA Style</label></th>
						<td>
							<textarea name="cta_style" id="cta_style" rows="3" class="large-text" style="max-width: 100%;"><?php echo esc_textarea( $rules['cta_style'] ); ?></textarea>
							<p class="description">Gaya Call to Action (CTA) di bagian akhir artikel. Contoh: <em>Tawarkan pembaca untuk menuliskan pendapatnya di kolom komentar atau bagikan artikel ini ke media sosial.</em></p>
						</td>
					</tr>
					<tr>
						<th scope="row">FAQ</th>
						<td>
							<label><input name="faq_enabled" type="checkbox" value="1" <?php checked( (int) $rules['faq_enabled'], 1 ); ?>> Include FAQ section by default</label>
							<p class="description">Centang jika ingin menyertakan seksi tanya-jawab (FAQ) secara otomatis di akhir artikel.</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="default_image_style">Default Image Style</label></th>
						<td>
							<input name="default_image_style" id="default_image_style" type="text" class="regular-text" style="max-width: 100%;" value="<?php echo esc_attr( $rules['default_image_style'] ); ?>">
							<p class="description">Gaya gambar default yang akan diinput ke AI pembuat gambar (contoh: <em>minimalist flat lay photograph, pastel color tone, professional shot</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="global_brand_rules">Global Brand Rules</label></th>
						<td>
							<textarea name="global_brand_rules" id="global_brand_rules" rows="4" class="large-text" style="max-width: 100%;"><?php echo esc_textarea( $rules['global_brand_rules'] ); ?></textarea>
							<p class="description">Aturan penting terkait brand yang wajib diikuti (contoh: <em>Selalu sebutkan keunggulan produk kami secara halus, jangan menjelekkan kompetitor secara langsung</em>).</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="forbidden_phrases">Forbidden Phrases</label></th>
						<td>
							<textarea name="forbidden_phrases" id="forbidden_phrases" rows="3" class="large-text" style="max-width: 100%;"><?php echo esc_textarea( $rules['forbidden_phrases'] ); ?></textarea>
							<p class="description">Kata atau frasa yang tidak boleh ditulis di seluruh artikel (contoh: <em>jangan gunakan kata 'menakjubkan', 'dalam era modern ini', 'tahukah Anda'</em>).</p>
						</td>
					</tr>
				</table>
				
				<div style="margin-top: 20px;">
					<?php submit_button( 'Save Writing Rules', 'primary', 'submit', false ); ?>
				</div>
			</form>
		</div>

		<!-- Column 2 (Right 30%): Cara Pakai Writing Rules -->
		<div style="flex: 3; background: #fff; padding: 20px; border: 1px solid #ccd0d4; border-radius: 4px; box-shadow: 0 1px 1px rgba(0,0,0,.04); position: -webkit-sticky; position: sticky; top: 50px;">
			<h3 style="margin-top: 0; color: #1d2327;">Cara Pakai</h3>
			<ol style="list-style-type: decimal; padding-left: 20px; margin-bottom: 20px; line-height: 1.5; color: #50575e;">
				<li style="margin-bottom: 8px;"><strong>Tentukan Standar Brand:</strong> Isi aturan dasar seperti bahasa, target jumlah kata, dan aturan paragraf yang wajib dipatuhi.</li>
				<li style="margin-bottom: 8px;"><strong>Hindari Frasa Klise:</strong> Isi frasa terlarang (<em>Forbidden Phrases</em>) agar tulisan AI tidak terdengar murahan atau repetitif.</li>
				<li style="margin-bottom: 8px;"><strong>Promp Gambar Konsisten:</strong> Atur <em>Image Style</em> agar gambar unggulan artikel memiliki gaya visual yang seragam di seluruh website Anda.</li>
				<li style="margin-bottom: 8px;"><strong>Simpan:</strong> Klik tombol <em>Save Writing Rules</em> untuk menyimpan aturan dasar.</li>
			</ol>

			<h3 style="color: #1d2327; margin-top: 20px;">Catatan Hirarki</h3>
			<p style="color: #50575e; line-height: 1.5; font-size: 13px;">
				Aturan di halaman ini bersifat <strong>global</strong>. Saat artikel ditulis, AI pertama-tama akan mengikuti aturan dasar di sini, lalu melapisinya dengan kepribadian unik dari <strong>Persona Penulis (Author)</strong> yang bertugas.
			</p>
		</div>
	</div>
</div>

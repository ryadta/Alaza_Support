<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<div>
		<h2 class="h4 mb-1">Pengaturan Kop Laporan</h2>
		<p class="text-soft mb-0">Atur data kop surat untuk export PDF dan Excel.</p>
	</div>
	<a href="<?php echo base_url('admin/reports'); ?>" class="btn btn-outline-secondary">Kembali Laporan</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="card-body">
		<form method="post" action="<?php echo base_url('admin/settings/save'); ?>" enctype="multipart/form-data" class="row g-3">
			<div class="col-md-6">
				<label class="form-label">Nama Instansi</label>
				<input type="text" name="org_name" class="form-control" value="<?php echo html_escape($settings['org_name']); ?>" required>
			</div>
			<div class="col-md-6">
				<label class="form-label">Nomor Telepon</label>
				<input type="text" name="org_phone" class="form-control" value="<?php echo html_escape($settings['org_phone']); ?>">
			</div>
			<div class="col-12">
				<label class="form-label">Alamat</label>
				<input type="text" name="org_address" class="form-control" value="<?php echo html_escape($settings['org_address']); ?>">
			</div>
			<div class="col-md-6">
				<label class="form-label">Email</label>
				<input type="text" name="org_email" class="form-control" value="<?php echo html_escape($settings['org_email']); ?>">
			</div>
			<div class="col-md-6">
				<label class="form-label">Website</label>
				<input type="text" name="org_website" class="form-control" value="<?php echo html_escape($settings['org_website']); ?>">
			</div>
			<div class="col-md-8">
				<label class="form-label">Logo Kop (opsional)</label>
				<input type="file" name="org_logo" class="form-control" accept=".jpg,.jpeg,.png,.gif,.webp">
				<small class="text-secondary">Maks 2MB. Format: JPG, PNG, GIF, WEBP.</small>
			</div>
			<div class="col-md-4">
				<label class="form-label d-block">Logo Saat Ini</label>
				<img src="<?php echo base_url($settings['org_logo_path']); ?>" alt="Logo Kop" style="max-height:70px; max-width:100%;">
			</div>
			<div class="col-12">
				<button type="submit" class="btn btn-brand">Simpan Pengaturan</button>
			</div>

			<div class="col-12"><hr class="my-2"></div>
			<div class="col-12">
				<h3 class="h6 mb-1">Pengaturan SMTP</h3>
				<p class="text-soft mb-0">Dipakai untuk kirim email notifikasi dan laporan via email.</p>
			</div>
			<div class="col-md-4">
				<label class="form-label">SMTP Host</label>
				<input type="text" name="smtp_host" class="form-control" value="<?php echo html_escape($settings['smtp_host']); ?>" placeholder="smtp.gmail.com">
			</div>
			<div class="col-md-2">
				<label class="form-label">SMTP Port</label>
				<input type="text" name="smtp_port" class="form-control" value="<?php echo html_escape($settings['smtp_port']); ?>" placeholder="587">
			</div>
			<div class="col-md-2">
				<label class="form-label">Crypto</label>
				<select name="smtp_crypto" class="form-select">
					<option value="tls" <?php echo strtolower((string) $settings['smtp_crypto']) === 'tls' ? 'selected' : ''; ?>>TLS</option>
					<option value="ssl" <?php echo strtolower((string) $settings['smtp_crypto']) === 'ssl' ? 'selected' : ''; ?>>SSL</option>
					<option value="" <?php echo trim((string) $settings['smtp_crypto']) === '' ? 'selected' : ''; ?>>Tanpa Crypto</option>
				</select>
			</div>
			<div class="col-md-4">
				<label class="form-label">SMTP User</label>
				<input type="text" name="smtp_user" class="form-control" value="<?php echo html_escape($settings['smtp_user']); ?>" placeholder="email@domain.com">
			</div>
			<div class="col-md-4">
				<label class="form-label">SMTP Password</label>
				<input type="password" name="smtp_pass" class="form-control" value="<?php echo html_escape($settings['smtp_pass']); ?>" autocomplete="new-password">
			</div>
			<div class="col-md-4">
				<label class="form-label">From Email</label>
				<input type="text" name="smtp_from_email" class="form-control" value="<?php echo html_escape($settings['smtp_from_email']); ?>" placeholder="noreply@domain.com">
			</div>
			<div class="col-md-4">
				<label class="form-label">From Name</label>
				<input type="text" name="smtp_from_name" class="form-control" value="<?php echo html_escape($settings['smtp_from_name']); ?>" placeholder="Alaza Support">
			</div>
		</form>
	</div>
</div>

<?php $this->load->view('partials/footer'); ?>

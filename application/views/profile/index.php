<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="page-head">
	<h2 class="h4 mb-1">Profil Pengguna</h2>
	<p class="text-soft mb-0">Informasi akun yang sedang login.</p>
</div>

<div class="card border-0 shadow-sm">
	<div class="card-body">
		<div class="row g-3">
			<div class="col-md-4">
				<div class="small text-soft">Nama</div>
				<div class="fw-semibold"><?php echo html_escape($user['nama']); ?></div>
			</div>
			<div class="col-md-4">
				<div class="small text-soft">Role</div>
				<div class="fw-semibold text-capitalize"><?php echo html_escape($user['role']); ?></div>
			</div>
			<div class="col-md-4">
				<div class="small text-soft">Identitas</div>
				<div class="fw-semibold"><?php echo html_escape($user['nip_nim']); ?></div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('partials/footer'); ?>

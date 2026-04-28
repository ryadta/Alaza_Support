<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login - Alaza Support</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/app.css'); ?>">
</head>
<body class="bg-soft">
<div class="container min-vh-100 d-flex align-items-center justify-content-center">
	<div class="card shadow-lg border-0 login-card">
		<div class="card-body p-4 p-md-5">
			<div class="d-flex align-items-center justify-content-center gap-2 mb-4">
				<img src="<?php echo base_url('assets/images/alaza-logo.png'); ?>" alt="Alaza" width="36" height="36" class="rounded-circle bg-white p-1">
				<h1 class="h4 mb-0 fw-bold text-white">Alaza Support</h1>
			</div>

			<?php if ($this->session->flashdata('error')): ?>
				<div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
			<?php endif; ?>

			<form method="post" action="<?php echo base_url('auth/login'); ?>">
				<div class="mb-3">
					<label class="form-label">Username</label>
					<input type="text" name="identity" class="form-control form-control-lg" required>
				</div>
				<div class="mb-4">
					<label class="form-label">Password</label>
					<input type="password" name="password" class="form-control form-control-lg" required>
				</div>
				<button class="btn btn-brand btn-lg w-100" type="submit">Masuk</button>
			</form>
		</div>
	</div>
</div>
</body>
</html>

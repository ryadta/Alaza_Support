<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
</div>
</main>
</div>
<?php
$current_path = trim($this->uri->uri_string(), '/');
$is_admin = !empty($user) && (isset($user['role']) && $user['role'] === 'admin');
?>
<footer class="app-footer">
	<div class="container py-4">
		<div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
			<div class="d-flex align-items-center gap-3">
				<img src="<?php echo base_url('assets/images/alaza-logo.png'); ?>" alt="Logo Alaza Support" class="footer-logo">
				<div>
					<div class="fw-semibold footer-title">Alaza Support</div>
					<div class="small footer-subtitle">Sistem Pelaporan Gangguan Klinik Utama Alaza</div>
				</div>
			</div>
			<div class="small footer-subtitle text-md-end">
				&copy; <?php echo date('Y'); ?> Alaza Support. Semua hak dilindungi.
			</div>
		</div>
	</div>
</footer>
<?php if (!empty($user)): ?>
<nav class="mobile-tabbar d-md-none <?php echo $is_admin ? 'admin-tabs-full' : 'staff-tabs-full'; ?>" aria-label="Navigasi bawah">
	<?php if ($is_admin): ?>
		<a href="<?php echo base_url('admin/dashboard'); ?>" class="tab-item <?php echo ($current_path === 'admin/dashboard' || $current_path === '') ? 'is-active' : ''; ?>">
			<i class="bi bi-speedometer2 tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Dashboard</span>
		</a>
		<a href="<?php echo base_url('admin/tickets'); ?>" class="tab-item <?php echo strpos($current_path, 'admin/tickets') === 0 ? 'is-active' : ''; ?>">
			<i class="bi bi-ticket-perforated tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Tiket</span>
		</a>
		<a href="<?php echo base_url('admin/categories'); ?>" class="tab-item <?php echo strpos($current_path, 'admin/categories') === 0 ? 'is-active' : ''; ?>">
			<i class="bi bi-tags tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Kategori</span>
		</a>
		<a href="<?php echo base_url('admin/reports'); ?>" class="tab-item <?php echo strpos($current_path, 'admin/reports') === 0 ? 'is-active' : ''; ?>">
			<i class="bi bi-file-earmark-bar-graph tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Laporan</span>
		</a>
		<a href="<?php echo base_url('admin/settings'); ?>" class="tab-item <?php echo strpos($current_path, 'admin/settings') === 0 ? 'is-active' : ''; ?>">
			<i class="bi bi-gear tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Setting</span>
		</a>
	<?php else: ?>
		<a href="<?php echo base_url('tickets'); ?>" class="tab-item <?php echo $current_path === 'tickets' ? 'is-active' : ''; ?>">
			<i class="bi bi-clock-history tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Riwayat</span>
		</a>
		<a href="<?php echo base_url('tickets/create'); ?>" class="tab-item <?php echo $current_path === 'tickets/create' ? 'is-active' : ''; ?>">
			<i class="bi bi-plus-circle tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Buat Tiket</span>
		</a>
		<a href="<?php echo base_url('profile'); ?>" class="tab-item <?php echo strpos($current_path, 'profile') === 0 ? 'is-active' : ''; ?>">
			<i class="bi bi-person-circle tab-icon" aria-hidden="true"></i>
			<span class="tab-label">Profil</span>
		</a>
	<?php endif; ?>
</nav>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
	const body = document.body;
	const toggleBtn = document.getElementById('sidebarToggleBtn');
	const key = 'alaza_sidebar_collapsed';
	const initial = localStorage.getItem(key);
	if (initial === '1') {
		body.classList.add('sidebar-collapsed');
	}
	if (toggleBtn) {
		toggleBtn.addEventListener('click', function () {
			body.classList.toggle('sidebar-collapsed');
			localStorage.setItem(key, body.classList.contains('sidebar-collapsed') ? '1' : '0');
		});
	}
})();
</script>
<script>
(function () {
	if (!('serviceWorker' in navigator)) {
		return;
	}

	window.addEventListener('load', function () {
		navigator.serviceWorker.register('<?php echo base_url('service-worker.js'); ?>')
			.catch(function (error) {
				console.error('Service worker gagal terdaftar:', error);
			});
	});
})();
</script>
</body>
</html>

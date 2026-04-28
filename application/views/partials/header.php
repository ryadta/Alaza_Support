<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0d6efd">
	<meta name="mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="default">
	<title><?php echo isset($title) ? $title.' - Alaza Support' : 'Alaza Support'; ?></title>
	<link rel="icon" type="image/png" href="<?php echo base_url('assets/images/favicon.png?v='.filemtime(FCPATH.'assets/images/favicon.png')); ?>">
	<link rel="apple-touch-icon" href="<?php echo base_url('assets/images/icon-192.png'); ?>">
	<link rel="manifest" href="<?php echo base_url('manifest.json'); ?>">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
	<link rel="stylesheet" href="<?php echo base_url('assets/css/app.css?v='.filemtime(FCPATH.'assets/css/app.css')); ?>">
</head>
<body class="bg-app ios-ui">
<?php
$current_path = trim($this->uri->uri_string(), '/');
$notif_unread = 0;
if (!empty($user)) {
	/** @var CI_Controller $ci */
	$ci =& get_instance();
	$db = $ci->load->database('default', TRUE);
	$db->query("
		CREATE TABLE IF NOT EXISTS `notifications` (
			`id` INT NOT NULL AUTO_INCREMENT,
			`master_user_id` INT NOT NULL,
			`ticket_id` INT DEFAULT NULL,
			`title` VARCHAR(150) NOT NULL,
			`message` TEXT NOT NULL,
			`is_read` TINYINT(1) NOT NULL DEFAULT 0,
			`created_at` DATETIME DEFAULT NULL,
			PRIMARY KEY (`id`),
			KEY `idx_notifications_user_read` (`master_user_id`,`is_read`,`created_at`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
	");
	$notif_unread = (int) $db
		->where('master_user_id', (int) $user['user_id'])
		->where('is_read', 0)
		->count_all_results('notifications');
}
?>
<nav class="navbar navbar-expand-lg bg-brand shadow-sm ios-navbar">
	<div class="container-fluid px-4 nav-mobile-wrap">
		<div class="d-flex align-items-center gap-2 nav-mobile-brand">
			<?php if (!empty($user)): ?>
				<button type="button" id="sidebarToggleBtn" class="btn btn-sm btn-outline-secondary d-none d-lg-inline-flex" aria-label="Toggle sidebar">☰</button>
			<?php endif; ?>
			<a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="<?php echo base_url(); ?>">
				<img src="<?php echo base_url('assets/images/alaza-logo.png'); ?>" alt="Alaza" width="28" height="28" class="rounded-circle bg-white p-1">
				<span>Alaza Support</span>
			</a>
		</div>
		<div class="d-flex align-items-center gap-2 nav-mobile-actions">
			<?php if (!empty($user)): ?>
				<a class="btn btn-sm btn-outline-secondary position-relative" href="<?php echo base_url('notifications'); ?>">
					<i class="bi bi-bell nav-icon" aria-hidden="true"></i>
					<span class="nav-label">Notifikasi</span>
					<?php if ($notif_unread > 0): ?>
						<span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?php echo (int) $notif_unread; ?></span>
					<?php endif; ?>
				</a>
				<div class="dropdown nav-user-dropdown">
					<button class="brand-chip border-0 dropdown-toggle nav-user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false">
						<i class="bi bi-person-circle nav-icon" aria-hidden="true"></i>
						<span class="nav-label"><?php echo html_escape($user['nama']); ?> - <?php echo html_escape($user['role']); ?></span>
					</button>
					<ul class="dropdown-menu dropdown-menu-end">
						<li><a class="dropdown-item" href="<?php echo base_url('profile'); ?>">Lihat Profil</a></li>
						<li><hr class="dropdown-divider"></li>
						<li><a class="dropdown-item text-danger" href="<?php echo base_url('logout'); ?>">Logout</a></li>
					</ul>
				</div>
				<a class="btn btn-sm btn-outline-secondary d-lg-none" href="<?php echo base_url('logout'); ?>">
					<i class="bi bi-box-arrow-right nav-icon" aria-hidden="true"></i>
					<span class="nav-label">Logout</span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</nav>
<div class="app-shell">
<?php if (!empty($user)): ?>
<aside class="app-sidebar d-none d-lg-flex" id="appSidebar">
	<div>
	<div class="sidebar-title">Navigasi</div>
	<nav class="sidebar-nav">
		<?php if ((isset($user['role']) && $user['role'] === 'admin')): ?>
			<a href="<?php echo base_url('admin/dashboard'); ?>" class="sidebar-link <?php echo ($current_path === 'admin/dashboard' || $current_path === '') ? 'active' : ''; ?>">Dashboard</a>
			<a href="<?php echo base_url('admin/tickets'); ?>" class="sidebar-link <?php echo strpos($current_path, 'admin/tickets') === 0 ? 'active' : ''; ?>">Manajemen Tiket</a>
			<a href="<?php echo base_url('admin/categories'); ?>" class="sidebar-link <?php echo strpos($current_path, 'admin/categories') === 0 ? 'active' : ''; ?>">Kategori</a>
			<a href="<?php echo base_url('admin/reports'); ?>" class="sidebar-link <?php echo strpos($current_path, 'admin/reports') === 0 ? 'active' : ''; ?>">Laporan</a>
			<a href="<?php echo base_url('admin/settings'); ?>" class="sidebar-link <?php echo strpos($current_path, 'admin/settings') === 0 ? 'active' : ''; ?>">Pengaturan</a>
			<a href="<?php echo base_url('notifications'); ?>" class="sidebar-link <?php echo strpos($current_path, 'notifications') === 0 ? 'active' : ''; ?>">Notifikasi<?php echo $notif_unread > 0 ? ' ('.$notif_unread.')' : ''; ?></a>
		<?php else: ?>
			<a href="<?php echo base_url('tickets'); ?>" class="sidebar-link <?php echo $current_path === 'tickets' ? 'active' : ''; ?>">Riwayat Tiket</a>
			<a href="<?php echo base_url('tickets/create'); ?>" class="sidebar-link <?php echo $current_path === 'tickets/create' ? 'active' : ''; ?>">Buat Tiket</a>
			<a href="<?php echo base_url('notifications'); ?>" class="sidebar-link <?php echo strpos($current_path, 'notifications') === 0 ? 'active' : ''; ?>">Notifikasi<?php echo $notif_unread > 0 ? ' ('.$notif_unread.')' : ''; ?></a>
		<?php endif; ?>
	</nav>
	</div>
	<div class="sidebar-footer">
		<a href="<?php echo base_url('logout'); ?>" class="sidebar-link sidebar-logout">Logout</a>
	</div>
</aside>
<?php endif; ?>
<main class="app-main app-main-content">
<div class="container-fluid py-4 px-3 px-md-4">
<?php if ($this->session->flashdata('success')): ?>
	<div class="alert alert-success"><?php echo $this->session->flashdata('success'); ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
	<div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
<?php endif; ?>

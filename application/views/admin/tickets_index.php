<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<h2 class="h4 mb-0">Manajemen Tiket</h2>
	<div class="d-flex gap-2">
		<a href="<?php echo base_url('admin/categories'); ?>" class="btn btn-outline-success">Kelola Kategori</a>
		<a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-outline-secondary">Kembali Dashboard</a>
	</div>
</div>

<form method="get" class="row g-2 mb-3">
	<div class="col-md-3">
		<select class="form-select" name="status">
			<option value="">Semua status</option>
			<?php foreach (array('Menunggu', 'Diproses', 'Selesai') as $status): ?>
				<option value="<?php echo $status; ?>" <?php echo $status_filter === $status ? 'selected' : ''; ?>><?php echo $status; ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-2"><button type="submit" class="btn btn-brand w-100">Filter</button></div>
</form>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-modern align-middle mb-0">
			<thead><tr><th>#</th><th>Pelapor</th><th>Judul</th><th>Kategori</th><th>Status</th><th></th></tr></thead>
			<tbody>
			<?php if (empty($tickets)): ?>
				<tr><td colspan="6" class="text-center text-secondary py-4">Tidak ada data.</td></tr>
			<?php else:
				$row_no = !empty($pagination)
					? (((int) $pagination['current_page'] - 1) * (int) $pagination['per_page']) + 1
					: 1;
				foreach ($tickets as $ticket):
			?>
				<tr>
					<td><?php echo $row_no++; ?></td>
					<td><?php echo html_escape($ticket['reporter_name']); ?></td>
					<td><?php echo html_escape($ticket['title']); ?></td>
					<td><?php echo html_escape($ticket['category_name']); ?></td>
					<td><?php echo html_escape($ticket['status']); ?></td>
					<td><a class="btn btn-sm btn-outline-primary" href="<?php echo base_url('admin/tickets/'.$ticket['id']); ?>">Kelola</a></td>
				</tr>
			<?php endforeach; endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
<div class="d-flex justify-content-between align-items-center mt-3">
	<small class="text-soft">
		Menampilkan <?php echo count($tickets); ?> dari <?php echo (int) $pagination['total_items']; ?> tiket
	</small>
	<nav aria-label="Navigasi halaman tiket admin">
		<ul class="pagination mb-0">
			<?php
				$base_qs = $status_filter !== '' ? '&status='.rawurlencode($status_filter) : '';
				$prev_page = $pagination['current_page'] - 1;
				$next_page = $pagination['current_page'] + 1;
			?>
			<li class="page-item <?php echo $pagination['current_page'] <= 1 ? 'disabled' : ''; ?>">
				<a class="page-link" href="<?php echo $pagination['current_page'] <= 1 ? '#' : base_url('admin/tickets?page='.$prev_page.$base_qs); ?>">Sebelumnya</a>
			</li>
			<?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
				<li class="page-item <?php echo $i === (int) $pagination['current_page'] ? 'active' : ''; ?>">
					<a class="page-link" href="<?php echo base_url('admin/tickets?page='.$i.$base_qs); ?>"><?php echo $i; ?></a>
				</li>
			<?php endfor; ?>
			<li class="page-item <?php echo $pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : ''; ?>">
				<a class="page-link" href="<?php echo $pagination['current_page'] >= $pagination['total_pages'] ? '#' : base_url('admin/tickets?page='.$next_page.$base_qs); ?>">Berikutnya</a>
			</li>
		</ul>
	</nav>
</div>
<?php endif; ?>

<?php $this->load->view('partials/footer'); ?>

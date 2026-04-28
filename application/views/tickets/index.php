<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<div>
		<h2 class="h4 mb-1">Riwayat Tiket</h2>
		<p class="text-soft mb-0">Pantau progres penanganan laporan Anda secara berkala.</p>
	</div>
	<a href="<?php echo base_url('tickets/create'); ?>" class="btn btn-brand">+ Buat Tiket</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="table-responsive">
		<table class="table table-modern align-middle mb-0">
			<thead>
				<tr>
					<th>#</th>
					<th>Judul</th>
					<th>Kategori</th>
					<th>Urgensi</th>
					<th>Status</th>
					<th>Dibuat</th>
					<th></th>
				</tr>
			</thead>
			<tbody>
			<?php if (empty($tickets)): ?>
				<tr><td colspan="7" class="text-center text-secondary py-4">Belum ada tiket.</td></tr>
			<?php else: ?>
				<?php
					$row_no = !empty($pagination)
						? (((int) $pagination['current_page'] - 1) * (int) $pagination['per_page']) + 1
						: 1;
				?>
				<?php foreach ($tickets as $ticket): ?>
				<tr>
					<td><?php echo $row_no++; ?></td>
					<td><?php echo html_escape($ticket['title']); ?></td>
					<td><?php echo html_escape($ticket['category_name']); ?></td>
					<td><?php echo html_escape($ticket['urgency']); ?></td>
					<td>
						<?php $status_class = strtolower($ticket['status']) === 'menunggu' ? 'status-menunggu' : (strtolower($ticket['status']) === 'diproses' ? 'status-diproses' : 'status-selesai'); ?>
						<span class="status-pill <?php echo $status_class; ?>"><?php echo html_escape($ticket['status']); ?></span>
					</td>
					<td><?php echo html_escape($ticket['created_at']); ?></td>
					<td><a class="btn btn-sm btn-outline-primary" href="<?php echo base_url('tickets/'.$ticket['id']); ?>">Detail</a></td>
				</tr>
				<?php endforeach; ?>
			<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

<?php if (!empty($pagination) && $pagination['total_pages'] > 1): ?>
<div class="d-flex justify-content-between align-items-center mt-3">
	<small class="text-soft">
		Menampilkan <?php echo count($tickets); ?> dari <?php echo (int) $pagination['total_items']; ?> tiket
	</small>
	<nav aria-label="Navigasi halaman tiket">
		<ul class="pagination mb-0">
			<?php $prev_page = $pagination['current_page'] - 1; ?>
			<li class="page-item <?php echo $pagination['current_page'] <= 1 ? 'disabled' : ''; ?>">
				<a class="page-link" href="<?php echo $pagination['current_page'] <= 1 ? '#' : base_url('tickets?page='.$prev_page); ?>">Sebelumnya</a>
			</li>
			<?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
				<li class="page-item <?php echo $i === (int) $pagination['current_page'] ? 'active' : ''; ?>">
					<a class="page-link" href="<?php echo base_url('tickets?page='.$i); ?>"><?php echo $i; ?></a>
				</li>
			<?php endfor; ?>
			<?php $next_page = $pagination['current_page'] + 1; ?>
			<li class="page-item <?php echo $pagination['current_page'] >= $pagination['total_pages'] ? 'disabled' : ''; ?>">
				<a class="page-link" href="<?php echo $pagination['current_page'] >= $pagination['total_pages'] ? '#' : base_url('tickets?page='.$next_page); ?>">Berikutnya</a>
			</li>
		</ul>
	</nav>
</div>
<?php endif; ?>

<?php $this->load->view('partials/footer'); ?>

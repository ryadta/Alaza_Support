<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<div>
		<h2 class="h4 mb-1">Laporan</h2>
		<p class="text-soft mb-0">Ringkasan data tiket berdasarkan rentang tanggal.</p>
	</div>
	<div class="d-flex gap-2">
		<a href="<?php echo base_url('admin/settings'); ?>" class="btn btn-outline-primary">Pengaturan Kop</a>
		<a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-outline-secondary">Kembali Dashboard</a>
	</div>
</div>

<div class="card border-0 shadow-sm mb-4">
	<div class="card-body">
		<form method="get" class="row g-2 align-items-end">
			<div class="col-md-4">
				<label for="start_date" class="form-label mb-1">Dari Tanggal</label>
				<input type="date" id="start_date" name="start_date" class="form-control" value="<?php echo html_escape($selected_start_date); ?>">
			</div>
			<div class="col-md-4">
				<label for="end_date" class="form-label mb-1">Sampai Tanggal</label>
				<input type="date" id="end_date" name="end_date" class="form-control" value="<?php echo html_escape($selected_end_date); ?>">
			</div>
			<div class="col-md-4 d-flex gap-2 flex-nowrap">
				<button type="submit" class="btn btn-brand">Terapkan</button>
				<a href="<?php echo base_url('admin/reports'); ?>" class="btn btn-outline-secondary text-nowrap" title="Reset rentang 6 bulan">Reset 6 Bulan</a>
			</div>
		</form>
		<div class="d-flex gap-2 mt-3">
			<a href="<?php echo base_url('admin/reports/export/pdf?start_date='.rawurlencode($selected_start_date).'&end_date='.rawurlencode($selected_end_date)); ?>" class="btn btn-outline-danger">Cetak PDF</a>
			<a href="<?php echo base_url('admin/reports/export/excel?start_date='.rawurlencode($selected_start_date).'&end_date='.rawurlencode($selected_end_date)); ?>" class="btn btn-outline-success">Export Excel</a>
		</div>
		<form method="post" action="<?php echo base_url('admin/reports/send-email'); ?>" class="row g-2 mt-2 align-items-end">
			<input type="hidden" name="start_date" value="<?php echo html_escape($selected_start_date); ?>">
			<input type="hidden" name="end_date" value="<?php echo html_escape($selected_end_date); ?>">
			<div class="col-md-5">
				<label class="form-label mb-1">Kirim Laporan ke Email</label>
				<input type="email" name="email_to" class="form-control" placeholder="tujuan@email.com" required>
			</div>
			<div class="col-md-3">
				<label class="form-label mb-1">Format</label>
				<select name="format" class="form-select">
					<option value="pdf">PDF</option>
					<option value="excel">Excel</option>
				</select>
			</div>
			<div class="col-md-4">
				<button type="submit" class="btn btn-brand">Kirim via Email</button>
			</div>
		</form>
		<?php if ($this->session->flashdata('report_email_success')): ?>
			<div class="alert alert-success mt-3 mb-0"><?php echo $this->session->flashdata('report_email_success'); ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('report_email_error')): ?>
			<div class="alert alert-danger mt-3 mb-0"><?php echo $this->session->flashdata('report_email_error'); ?></div>
		<?php endif; ?>
	</div>
</div>

<div class="row g-3 mb-4">
	<div class="col-md-4"><div class="card stat-card"><div class="card-body"><small>Total Periode</small><div class="h3 mb-0"><?php echo (int) $total_period; ?></div></div></div></div>
	<div class="col-md-4"><div class="card stat-card"><div class="card-body"><small>Total Semua Tiket</small><div class="h3 mb-0"><?php echo (int) $summary['total']; ?></div></div></div></div>
	<div class="col-md-4"><div class="card stat-card"><div class="card-body"><small>Status Selesai (Global)</small><div class="h3 mb-0"><?php echo (int) $summary['selesai']; ?></div></div></div></div>
</div>

<div class="card border-0 shadow-sm mb-4">
	<div class="card-body">
		<h3 class="h6 mb-3">Rekap Bulanan</h3>
		<div class="table-responsive">
			<table class="table table-modern align-middle mb-0">
				<thead>
					<tr>
						<th>Bulan</th>
						<th>Total Tiket</th>
					</tr>
				</thead>
				<tbody>
				<?php if (empty($monthly_counts)): ?>
					<tr><td colspan="2" class="text-center text-secondary py-4">Belum ada data.</td></tr>
				<?php else: foreach ($monthly_counts as $row): ?>
					<tr>
						<td><?php echo html_escape($row['label']); ?></td>
						<td><?php echo (int) $row['total']; ?></td>
					</tr>
				<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<div class="card border-0 shadow-sm">
	<div class="card-body">
		<h3 class="h6 mb-3">Top Kategori Gangguan (Periode Aktif)</h3>
		<div class="table-responsive">
			<table class="table table-modern align-middle mb-0">
				<thead>
					<tr>
						<th>#</th>
						<th>Kategori</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody>
				<?php if (empty($top_categories)): ?>
					<tr><td colspan="3" class="text-center text-secondary py-4">Belum ada data.</td></tr>
				<?php else:
					$no = 1;
					foreach ($top_categories as $row):
				?>
					<tr>
						<td><?php echo $no++; ?></td>
						<td><?php echo html_escape($row['category_name'] ? $row['category_name'] : 'Tanpa Kategori'); ?></td>
						<td><?php echo (int) $row['total']; ?></td>
					</tr>
				<?php endforeach; endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<?php $this->load->view('partials/footer'); ?>

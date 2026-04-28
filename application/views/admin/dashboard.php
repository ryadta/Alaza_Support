<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<div>
		<h2 class="h4 mb-1">Dashboard Admin</h2>
		<p class="text-soft mb-0">Visualisasi data tiket dalam bentuk grafik.</p>
	</div>
	<a href="<?php echo base_url('admin/tickets'); ?>" class="btn btn-brand">Kelola Tiket</a>
</div>

<div class="card border-0 shadow-sm mb-4">
	<div class="card-body">
		<form method="get" class="row g-2 align-items-end">
			<div class="col-md-3">
				<label for="start_date" class="form-label mb-1">Dari Tanggal</label>
				<input type="date" id="start_date" name="start_date" class="form-control" value="<?php echo html_escape($selected_start_date); ?>">
			</div>
			<div class="col-md-3">
				<label for="end_date" class="form-label mb-1">Sampai Tanggal</label>
				<input type="date" id="end_date" name="end_date" class="form-control" value="<?php echo html_escape($selected_end_date); ?>">
			</div>
			<div class="col-md-2">
				<label for="group_by" class="form-label mb-1">Mode Grafik</label>
				<select id="group_by" name="group_by" class="form-select">
					<option value="day" <?php echo $selected_group_by === 'day' ? 'selected' : ''; ?>>Harian</option>
					<option value="month" <?php echo $selected_group_by === 'month' ? 'selected' : ''; ?>>Bulanan</option>
					<option value="year" <?php echo $selected_group_by === 'year' ? 'selected' : ''; ?>>Tahunan</option>
				</select>
			</div>
			<div class="col-md-4 d-flex gap-2 flex-nowrap justify-content-md-end">
				<button type="submit" class="btn btn-brand">Terapkan</button>
				<a href="<?php echo base_url('admin/dashboard'); ?>" class="btn btn-outline-secondary text-nowrap" title="Reset rentang 6 bulan">Reset 6 Bulan</a>
			</div>
		</form>
		<div class="small text-soft mt-2">
			Periode aktif: <?php echo html_escape($selected_start_date); ?> s/d <?php echo html_escape($selected_end_date); ?>
			| Mode:
			<?php
				$mode_label = 'Bulanan';
				if ($selected_group_by === 'day') {
					$mode_label = 'Harian';
				} elseif ($selected_group_by === 'year') {
					$mode_label = 'Tahunan';
				}
				echo $mode_label;
			?>
		</div>
	</div>
</div>

<div class="row g-3 mb-4">
	<div class="col-lg-4">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body">
				<h3 class="h6 mb-3">Distribusi Urgensi</h3>
				<div class="chart-box">
					<canvas id="urgencyChart"></canvas>
				</div>
			</div>
		</div>
	</div>
	<div class="col-lg-8">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body">
				<h3 class="h6 mb-3">Tren Tiket</h3>
				<div class="chart-box chart-box-lg">
					<canvas id="monthlyChart"></canvas>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="card border-0 shadow-sm mb-4">
	<div class="card-body">
		<h3 class="h6 mb-3">Top Kategori Gangguan</h3>
		<div class="chart-box">
			<canvas id="categoryChart"></canvas>
		</div>
	</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
	const urgencyData = {
		labels: ['Rendah', 'Sedang', 'Darurat'],
		values: [<?php echo (int) $urgency_stats['Rendah']; ?>, <?php echo (int) $urgency_stats['Sedang']; ?>, <?php echo (int) $urgency_stats['Darurat']; ?>]
	};
	const urgencyTotal = urgencyData.values.reduce((sum, value) => sum + value, 0);
	const formatUrgencyLabel = (label, value) => {
		if (urgencyTotal <= 0) {
			return `${label} (0%)`;
		}
		const percent = ((value / urgencyTotal) * 100).toFixed(1);
		return `${label} (${percent}%)`;
	};

	const monthlyLabels = [<?php foreach ($monthly_counts as $i => $m) { echo ($i ? ', ' : '')."'".addslashes($m['label'])."'"; } ?>];
	const monthlyValues = [<?php foreach ($monthly_counts as $i => $m) { echo ($i ? ', ' : '').(int) $m['total']; } ?>];

	const categoryLabels = [<?php foreach ($top_categories as $i => $row) { $name = $row['category_name'] ? $row['category_name'] : 'Tanpa Kategori'; echo ($i ? ', ' : '')."'".addslashes($name)."'"; } ?>];
	const categoryValues = [<?php foreach ($top_categories as $i => $row) { echo ($i ? ', ' : '').(int) $row['total']; } ?>];

	new Chart(document.getElementById('urgencyChart'), {
		type: 'doughnut',
		data: {
			labels: urgencyData.labels.map((label, index) => formatUrgencyLabel(label, urgencyData.values[index])),
			datasets: [{
				data: urgencyData.values,
				backgroundColor: ['#22c55e', '#facc15', '#ef4444'],
				borderWidth: 0
			}]
		},
		options: {
			plugins: {
				legend: { position: 'bottom' },
				tooltip: {
					callbacks: {
						label: function (context) {
							const raw = context.raw || 0;
							return formatUrgencyLabel(context.label.split(' (')[0], raw) + ` - ${raw} tiket`;
						}
					}
				}
			},
			maintainAspectRatio: false
		}
	});

	new Chart(document.getElementById('monthlyChart'), {
		type: 'line',
		data: {
			labels: monthlyLabels,
			datasets: [{
				label: 'Jumlah tiket',
				data: monthlyValues,
				borderColor: '#16a34a',
				backgroundColor: 'rgba(22, 163, 74, 0.15)',
				fill: true,
				tension: 0.35
			}]
		},
		options: {
			plugins: { legend: { display: false } },
			maintainAspectRatio: false,
			scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
		}
	});

	new Chart(document.getElementById('categoryChart'), {
		type: 'bar',
		data: {
			labels: categoryLabels,
			datasets: [{
				label: 'Total',
				data: categoryValues,
				backgroundColor: '#22c55e'
			}]
		},
		options: {
			indexAxis: 'y',
			plugins: { legend: { display: false } },
			maintainAspectRatio: false,
			scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
		}
	});
})();
</script>

<?php $this->load->view('partials/footer'); ?>

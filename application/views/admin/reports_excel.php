<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title><?php echo html_escape($title); ?></title>
	<style>
		body { font-family: Arial, sans-serif; font-size: 12px; }
		.letterhead { margin-bottom: 12px; border-bottom: 2px solid #222; padding-bottom: 8px; }
		.letterhead table { width: 100%; border-collapse: collapse; }
		.meta { margin-bottom: 10px; }
		table.data { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
		table.data th, table.data td { border: 1px solid #bbb; padding: 6px; }
		table.data th { background: #eee; }
	</style>
</head>
<body>
	<div class="letterhead">
		<table>
			<tr>
				<td style="width:60px;">
					<img src="<?php echo base_url($organization_logo); ?>" alt="Logo" width="48">
				</td>
				<td>
					<div style="font-size:18px;font-weight:bold;"><?php echo html_escape($organization_name); ?></div>
					<div><?php echo html_escape($organization_address); ?></div>
					<div>Telepon: <?php echo html_escape($organization_phone); ?></div>
					<div>E-Mail: <?php echo html_escape($organization_email); ?></div>
					<div>Website: <?php echo html_escape($organization_website); ?></div>
				</td>
			</tr>
		</table>
	</div>

	<h2 style="margin:0 0 8px;">Laporan Tiket</h2>
	<div class="meta">
		<div>Periode: <?php echo html_escape($selected_start_date); ?> s/d <?php echo html_escape($selected_end_date); ?></div>
		<div>Dicetak pada: <?php echo html_escape($generated_at); ?></div>
	</div>

	<h3>Ringkasan</h3>
	<table class="data">
		<tr>
			<th>Total Periode</th>
			<th>Total Semua Tiket</th>
			<th>Status Selesai (Global)</th>
		</tr>
		<tr>
			<td><?php echo (int) $total_period; ?></td>
			<td><?php echo (int) $summary['total']; ?></td>
			<td><?php echo (int) $summary['selesai']; ?></td>
		</tr>
	</table>

	<h3>Rekap Bulanan</h3>
	<table class="data">
		<tr>
			<th>Bulan</th>
			<th>Total Tiket</th>
		</tr>
		<?php if (empty($monthly_counts)): ?>
			<tr><td colspan="2">Belum ada data.</td></tr>
		<?php else: foreach ($monthly_counts as $row): ?>
			<tr>
				<td><?php echo html_escape($row['label']); ?></td>
				<td><?php echo (int) $row['total']; ?></td>
			</tr>
		<?php endforeach; endif; ?>
	</table>

	<h3>Top Kategori Gangguan</h3>
	<table class="data">
		<tr>
			<th>#</th>
			<th>Kategori</th>
			<th>Total</th>
		</tr>
		<?php if (empty($top_categories)): ?>
			<tr><td colspan="3">Belum ada data.</td></tr>
		<?php else: $no = 1; foreach ($top_categories as $row): ?>
			<tr>
				<td><?php echo $no++; ?></td>
				<td><?php echo html_escape($row['category_name'] ? $row['category_name'] : 'Tanpa Kategori'); ?></td>
				<td><?php echo (int) $row['total']; ?></td>
			</tr>
		<?php endforeach; endif; ?>
	</table>
</body>
</html>

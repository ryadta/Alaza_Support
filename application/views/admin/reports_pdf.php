<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title><?php echo html_escape($title); ?></title>
	<style>
		body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
		.letterhead { border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 16px; }
		.letterhead-table { width: 100%; border-collapse: collapse; }
		.letterhead-logo { width: 60px; }
		.letterhead-title { font-size: 18px; font-weight: bold; margin: 0; }
		.letterhead-sub { margin: 2px 0; font-size: 11px; color: #374151; }
		.meta { margin: 10px 0 16px; }
		.meta p { margin: 2px 0; }
		table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
		th, td { border: 1px solid #d1d5db; padding: 6px 8px; }
		th { background: #f3f4f6; text-align: left; }
		h3 { margin: 12px 0 6px; font-size: 13px; }
	</style>
</head>
<body>
	<div class="letterhead">
		<table class="letterhead-table">
			<tr>
				<td class="letterhead-logo">
					<img src="<?php echo base_url($organization_logo); ?>" alt="Logo" width="48">
				</td>
				<td>
					<p class="letterhead-title"><?php echo html_escape($organization_name); ?></p>
					<p class="letterhead-sub"><?php echo html_escape($organization_address); ?></p>
					<p class="letterhead-sub">Telepon: <?php echo html_escape($organization_phone); ?></p>
					<p class="letterhead-sub">E-Mail: <?php echo html_escape($organization_email); ?></p>
					<p class="letterhead-sub">Website: <?php echo html_escape($organization_website); ?></p>
				</td>
			</tr>
		</table>
	</div>

	<h2 style="margin:0 0 8px;">Laporan Tiket</h2>
	<div class="meta">
		<p>Periode: <?php echo html_escape($selected_start_date); ?> s/d <?php echo html_escape($selected_end_date); ?></p>
		<p>Dicetak pada: <?php echo html_escape($generated_at); ?></p>
	</div>

	<h3>Ringkasan</h3>
	<table>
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
	<table>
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
	<table>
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

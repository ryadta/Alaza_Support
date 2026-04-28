<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<h2 class="h4 mb-0">Detail Tiket <?php echo html_escape(!empty($ticket['ticket_no']) ? $ticket['ticket_no'] : ('TKT-'.str_pad((string) ((int) $ticket['id']), 6, '0', STR_PAD_LEFT))); ?></h2>
	<a href="<?php echo base_url('tickets'); ?>" class="btn btn-outline-secondary">Kembali</a>
</div>

<div class="card border-0 shadow-sm mb-4">
	<div class="card-body">
		<div class="row g-3">
			<div class="col-md-6"><strong>Judul:</strong> <?php echo html_escape($ticket['title']); ?></div>
			<div class="col-md-3"><strong>Kategori:</strong> <?php echo html_escape($ticket['category_name']); ?></div>
			<div class="col-md-3"><strong>Urgensi:</strong> <?php echo html_escape($ticket['urgency']); ?></div>
			<div class="col-md-3"><strong>Status:</strong> <?php echo html_escape($ticket['status']); ?></div>
			<div class="col-md-9"><strong>Estimasi:</strong> <?php echo html_escape($ticket['eta'] ? $ticket['eta'] : '-'); ?></div>
			<div class="col-12"><strong>Deskripsi:</strong><br><?php echo nl2br(html_escape($ticket['description'])); ?></div>
		</div>
	</div>
</div>

<div class="row g-4">
	<div class="col-md-6">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body">
				<h3 class="h6 mb-3">Lampiran</h3>
				<?php if (empty($attachments)): ?>
					<p class="text-secondary mb-0">Tidak ada lampiran.</p>
				<?php else: ?>
					<div class="row g-2">
						<?php foreach ($attachments as $attachment): ?>
							<?php
							$ext = strtolower(pathinfo((string) $attachment['file_name'], PATHINFO_EXTENSION));
							$is_image = in_array($ext, array('jpg', 'jpeg', 'png', 'webp', 'gif'), TRUE);
							$file_url = base_url($attachment['file_path']);
							?>
							<div class="col-6">
								<div class="border rounded p-2 bg-white h-100">
									<?php if ($is_image): ?>
										<a href="<?php echo $file_url; ?>" target="_blank">
											<img src="<?php echo $file_url; ?>" alt="<?php echo html_escape($attachment['file_name']); ?>" class="img-fluid rounded attachment-preview mb-2">
										</a>
									<?php endif; ?>
									<a href="<?php echo $file_url; ?>" target="_blank" class="small d-block text-truncate">
										<?php echo html_escape($attachment['file_name']); ?>
									</a>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="col-md-6">
		<div class="card border-0 shadow-sm h-100">
			<div class="card-body">
				<h3 class="h6 mb-3">Riwayat Status</h3>
				<?php if (empty($logs)): ?>
					<p class="text-secondary mb-0">Belum ada log status.</p>
				<?php else: ?>
					<ul class="timeline mb-0">
						<?php foreach ($logs as $log): ?>
							<li class="timeline-item">
								<div class="fw-semibold"><?php echo html_escape($log['from_status']); ?> -> <?php echo html_escape($log['to_status']); ?></div>
								<div class="small text-secondary"><?php echo html_escape($log['created_at']); ?> oleh <?php echo html_escape($log['actor_name'] ? $log['actor_name'] : 'Sistem'); ?></div>
								<?php if (!empty($log['note'])): ?><div><?php echo html_escape($log['note']); ?></div><?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</div>

<div class="card border-0 shadow-sm mt-4">
	<div class="card-body">
		<h3 class="h6 mb-3">Komentar</h3>
		<form method="post" action="<?php echo base_url('tickets/'.$ticket['id'].'/comment'); ?>" class="mb-3">
			<div class="input-group">
				<input type="text" name="comment" class="form-control" placeholder="Tulis komentar..." required>
				<button class="btn btn-brand" type="submit">Kirim</button>
			</div>
		</form>
		<?php if (empty($comments)): ?>
			<p class="text-soft mb-0">Belum ada komentar.</p>
		<?php else: ?>
			<div class="list-group list-group-flush">
				<?php foreach ($comments as $comment): ?>
					<div class="list-group-item px-0 py-2">
						<div class="small fw-semibold"><?php echo html_escape($comment['actor_name']); ?></div>
						<div><?php echo nl2br(html_escape($comment['comment'])); ?></div>
						<div class="small text-soft"><?php echo html_escape($comment['created_at']); ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php $this->load->view('partials/footer'); ?>

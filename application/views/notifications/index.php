<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<div>
		<h2 class="h4 mb-1">Notifikasi</h2>
		<p class="text-soft mb-0">Pembaruan status dan komentar tiket Anda.</p>
	</div>
	<a href="<?php echo base_url('notifications/read-all'); ?>" class="btn btn-outline-secondary">Tandai semua dibaca</a>
</div>

<div class="card border-0 shadow-sm">
	<div class="card-body p-0">
		<?php if (empty($notifications)): ?>
			<div class="p-4 text-soft">Belum ada notifikasi.</div>
		<?php else: ?>
			<div class="list-group list-group-flush">
				<?php foreach ($notifications as $notif): ?>
					<div class="list-group-item py-3 <?php echo (int) $notif['is_read'] === 0 ? 'notif-unread' : ''; ?>">
						<div class="d-flex justify-content-between gap-3">
							<div>
								<div class="fw-semibold"><?php echo html_escape($notif['title']); ?></div>
								<div class="text-soft small"><?php echo html_escape($notif['message']); ?></div>
								<?php if (!empty($notif['ticket_id'])): ?>
									<?php $ticket_url = ($user['role'] === 'admin') ? base_url('admin/tickets/'.$notif['ticket_id']) : base_url('tickets/'.$notif['ticket_id']); ?>
									<?php $ticket_label = !empty($notif['ticket_no']) ? $notif['ticket_no'] : ('TKT-'.str_pad((string) ((int) $notif['ticket_id']), 6, '0', STR_PAD_LEFT)); ?>
									<a class="small" href="<?php echo $ticket_url; ?>">Lihat tiket <?php echo html_escape($ticket_label); ?></a>
								<?php endif; ?>
							</div>
							<div class="small text-soft text-nowrap"><?php echo html_escape($notif['created_at']); ?></div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>

<?php $this->load->view('partials/footer'); ?>

<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="d-flex justify-content-between align-items-center page-head">
	<div>
		<h2 class="h4 mb-1">Manajemen Kategori</h2>
		<p class="text-soft mb-0">Atur kategori tiket agar form pelaporan selalu dinamis.</p>
	</div>
	<a href="<?php echo base_url('admin/tickets'); ?>" class="btn btn-outline-secondary">Kembali ke Tiket</a>
</div>

<div class="row g-4">
	<div class="col-lg-4">
		<div class="card border-0 shadow-sm">
			<div class="card-body">
				<h3 class="h6 mb-3">Tambah Kategori</h3>
				<form method="post" action="<?php echo base_url('admin/categories/store'); ?>">
					<div class="mb-3">
						<label class="form-label">Nama kategori</label>
						<input type="text" name="name" class="form-control" required>
					</div>
					<div class="form-check mb-3">
						<input class="form-check-input" type="checkbox" name="is_active" id="isActiveAdd" checked>
						<label class="form-check-label" for="isActiveAdd">Aktif</label>
					</div>
					<button type="submit" class="btn btn-brand w-100">Simpan Kategori</button>
				</form>
			</div>
		</div>
	</div>

	<div class="col-lg-8">
		<div class="card border-0 shadow-sm">
			<div class="card-body">
				<h3 class="h6 mb-3">Daftar Kategori</h3>
				<div class="table-responsive">
					<table class="table table-modern align-middle mb-0">
						<thead>
							<tr>
								<th>#</th>
								<th>Nama</th>
								<th>Status</th>
								<th style="width: 40%;">Aksi</th>
							</tr>
						</thead>
						<tbody>
							<?php if (empty($categories)): ?>
								<tr><td colspan="4" class="text-center text-soft py-4">Belum ada kategori.</td></tr>
							<?php else: ?>
								<?php $no = 1; foreach ($categories as $category): ?>
									<tr>
										<td><?php echo $no++; ?></td>
										<td><?php echo html_escape($category['name']); ?></td>
										<td><?php echo (int) $category['is_active'] === 1 ? 'Aktif' : 'Nonaktif'; ?></td>
										<td>
											<div class="d-flex flex-wrap gap-1">
												<button type="button" class="btn btn-outline-secondary btn-sm" data-bs-toggle="collapse" data-bs-target="#read-<?php echo (int) $category['id']; ?>" aria-expanded="false">Read</button>
												<button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#edit-<?php echo (int) $category['id']; ?>" aria-expanded="false">Edit</button>
												<form method="post" action="<?php echo base_url('admin/categories/'.$category['id'].'/delete'); ?>" onsubmit="return confirm('Hapus kategori ini?');">
													<button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
												</form>
											</div>
											<div class="collapse mt-2" id="read-<?php echo (int) $category['id']; ?>">
												<div class="border rounded p-2 small bg-light">
													<div><strong>ID:</strong> <?php echo (int) $category['id']; ?></div>
													<div><strong>Nama:</strong> <?php echo html_escape($category['name']); ?></div>
													<div><strong>Status:</strong> <?php echo (int) $category['is_active'] === 1 ? 'Aktif' : 'Nonaktif'; ?></div>
												</div>
											</div>
											<div class="collapse mt-2" id="edit-<?php echo (int) $category['id']; ?>">
												<form method="post" action="<?php echo base_url('admin/categories/'.$category['id'].'/update'); ?>" class="row g-2">
													<div class="col-md-6">
														<input type="text" name="name" class="form-control form-control-sm" value="<?php echo html_escape($category['name']); ?>" required>
													</div>
													<div class="col-md-3 d-flex align-items-center">
														<div class="form-check">
															<input class="form-check-input" type="checkbox" name="is_active" id="active-<?php echo (int) $category['id']; ?>" <?php echo (int) $category['is_active'] === 1 ? 'checked' : ''; ?>>
															<label class="form-check-label small" for="active-<?php echo (int) $category['id']; ?>">Aktif</label>
														</div>
													</div>
													<div class="col-md-3 d-flex gap-1">
														<button type="submit" class="btn btn-outline-primary btn-sm w-100">Simpan</button>
													</div>
												</form>
											</div>
										</td>
									</tr>
								<?php endforeach; ?>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<?php $this->load->view('partials/footer'); ?>

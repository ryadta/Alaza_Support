<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>

<div class="row justify-content-center">
	<div class="col-lg-8">
		<div class="card border-0 shadow-sm">
			<div class="card-body p-4">
				<h2 class="h4 mb-3">Buat Tiket Baru</h2>
				<form method="post" action="<?php echo base_url('tickets/store'); ?>" enctype="multipart/form-data">
					<div class="mb-3">
						<label class="form-label">Judul Gangguan</label>
						<input type="text" class="form-control" name="title" required>
					</div>
					<div class="row g-3">
						<div class="col-md-6">
							<label class="form-label">Kategori</label>
							<select class="form-select" name="category_id" required>
								<option value="">Pilih kategori</option>
								<?php foreach ($categories as $category): ?>
									<option value="<?php echo (int) $category['id']; ?>"><?php echo html_escape($category['name']); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
						<div class="col-md-6">
							<label class="form-label">Urgensi</label>
							<select class="form-select" name="urgency" required>
								<?php foreach ($urgencies as $urgency): ?>
									<option value="<?php echo html_escape($urgency); ?>"><?php echo html_escape($urgency); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>
					<div class="mt-3 mb-3">
						<label class="form-label">Deskripsi Error</label>
						<textarea class="form-control" name="description" rows="5" required></textarea>
					</div>
					<div class="mb-4">
						<label class="form-label d-block">Lampiran Foto</label>

						<input type="file" class="d-none" id="cameraInputFallback" accept="image/*" capture="environment">
						<button type="button" id="openCameraBtn" class="btn btn-brand mb-2">Ambil Foto</button>
						<div class="form-text mb-3">Jika didukung, kamera akan terbuka langsung. Jika tidak, sistem akan membuka file gambar.</div>

						<input
							type="file"
							class="form-control"
							id="attachmentsInput"
							name="attachments[]"
							accept="image/*"
							multiple
						>
						<div class="form-text">Atau pilih dari galeri/file (jpg, jpeg, png, webp - max 5MB/file).</div>
						<div id="attachmentsPreview" class="row g-2 mt-2"></div>
					</div>
					<div class="d-flex justify-content-end gap-2">
						<a href="<?php echo base_url('tickets'); ?>" class="btn btn-outline-secondary">Batal</a>
						<button type="submit" class="btn btn-brand">Kirim Tiket</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="cameraModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Ambil Foto</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<video id="cameraPreview" class="w-100 rounded border" autoplay playsinline></video>
				<canvas id="cameraCanvas" class="d-none"></canvas>
				<div id="cameraError" class="alert alert-warning mt-3 d-none mb-0"></div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button type="button" id="capturePhotoBtn" class="btn btn-brand">Jepret</button>
			</div>
		</div>
	</div>
</div>

<script>
(function () {
	const openCameraBtn = document.getElementById('openCameraBtn');
	const capturePhotoBtn = document.getElementById('capturePhotoBtn');
	const attachmentsInput = document.getElementById('attachmentsInput');
	const fallbackInput = document.getElementById('cameraInputFallback');
	const previewContainer = document.getElementById('attachmentsPreview');
	const modalElement = document.getElementById('cameraModal');
	const video = document.getElementById('cameraPreview');
	const canvas = document.getElementById('cameraCanvas');
	const cameraError = document.getElementById('cameraError');
	let stream = null;
	let modal = null;

	function stopStream() {
		if (stream) {
			stream.getTracks().forEach(track => track.stop());
			stream = null;
		}
	}

	async function openCamera() {
		if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
			fallbackInput.click();
			return;
		}

		if (!modal) {
			modal = new bootstrap.Modal(modalElement);
		}

		cameraError.classList.add('d-none');
		cameraError.textContent = '';
		modal.show();

		try {
			stream = await navigator.mediaDevices.getUserMedia({
				video: { facingMode: { ideal: 'environment' } },
				audio: false
			});
			video.srcObject = stream;
		} catch (err) {
			cameraError.classList.remove('d-none');
			cameraError.textContent = 'Tidak dapat mengakses kamera. Gunakan upload file sebagai alternatif.';
		}
	}

	function appendFileToAttachments(file) {
		const transfer = new DataTransfer();
		Array.from(attachmentsInput.files).forEach(existing => transfer.items.add(existing));
		transfer.items.add(file);
		attachmentsInput.files = transfer.files;
		renderPreview();
	}

	function removeFileAt(index) {
		const transfer = new DataTransfer();
		Array.from(attachmentsInput.files).forEach((file, i) => {
			if (i !== index) {
				transfer.items.add(file);
			}
		});
		attachmentsInput.files = transfer.files;
		renderPreview();
	}

	function renderPreview() {
		previewContainer.innerHTML = '';
		const files = Array.from(attachmentsInput.files);
		if (!files.length) {
			return;
		}

		files.forEach((file, index) => {
			const col = document.createElement('div');
			col.className = 'col-6 col-md-4';

			const card = document.createElement('div');
			card.className = 'border rounded p-2 bg-white';

			const img = document.createElement('img');
			img.className = 'img-fluid rounded mb-2';
			img.style.height = '120px';
			img.style.width = '100%';
			img.style.objectFit = 'cover';
			img.alt = file.name;

			const info = document.createElement('div');
			info.className = 'small text-truncate mb-2';
			info.textContent = file.name;

			const removeBtn = document.createElement('button');
			removeBtn.type = 'button';
			removeBtn.className = 'btn btn-sm btn-outline-danger w-100';
			removeBtn.textContent = 'Hapus';
			removeBtn.addEventListener('click', () => removeFileAt(index));

			const reader = new FileReader();
			reader.onload = function (e) {
				img.src = e.target.result;
			};
			reader.readAsDataURL(file);

			card.appendChild(img);
			card.appendChild(info);
			card.appendChild(removeBtn);
			col.appendChild(card);
			previewContainer.appendChild(col);
		});
	}

	openCameraBtn.addEventListener('click', openCamera);

	capturePhotoBtn.addEventListener('click', function () {
		if (!stream || !video.videoWidth || !video.videoHeight) {
			return;
		}

		canvas.width = video.videoWidth;
		canvas.height = video.videoHeight;
		const ctx = canvas.getContext('2d');
		ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

		canvas.toBlob(function (blob) {
			if (!blob) {
				return;
			}
			const file = new File([blob], 'kamera-' + Date.now() + '.jpg', { type: 'image/jpeg' });
			appendFileToAttachments(file);
			if (modal) {
				modal.hide();
			}
			stopStream();
		}, 'image/jpeg', 0.92);
	});

	fallbackInput.addEventListener('change', function () {
		if (!fallbackInput.files.length) {
			return;
		}
		const transfer = new DataTransfer();
		Array.from(attachmentsInput.files).forEach(existing => transfer.items.add(existing));
		Array.from(fallbackInput.files).forEach(file => transfer.items.add(file));
		attachmentsInput.files = transfer.files;
		fallbackInput.value = '';
		renderPreview();
	});

	attachmentsInput.addEventListener('change', renderPreview);

	modalElement.addEventListener('hidden.bs.modal', stopStream);
})();
</script>

<?php $this->load->view('partials/footer'); ?>

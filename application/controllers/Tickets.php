<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Ticket_model $ticket_model
 * @property Category_model $category_model
 * @property Notification_model $notification_model
 * @property Staff_model $staff_model
 * @property CI_Upload $upload
 */
class Tickets extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('Ticket_model', 'ticket_model');
		$this->load->model('Category_model', 'category_model');
		$this->load->model('Notification_model', 'notification_model');
		$this->load->model('Staff_model', 'staff_model');
		$this->load->helper(array('form', 'url'));
	}

	public function index()
	{
		$user = $this->current_user();
		$per_page = 10;
		$page = (int) $this->input->get('page', TRUE);
		if ($page < 1) {
			$page = 1;
		}
		$total = $this->ticket_model->count_by_user($user['user_id']);
		$total_pages = (int) ceil($total / $per_page);
		if ($total_pages < 1) {
			$total_pages = 1;
		}
		if ($page > $total_pages) {
			$page = $total_pages;
		}
		$offset = ($page - 1) * $per_page;

		$data = array(
			'title' => 'Riwayat Tiket',
			'user' => $user,
			'tickets' => $this->ticket_model->get_by_user($user['user_id'], $per_page, $offset),
			'pagination' => array(
				'current_page' => $page,
				'total_pages' => $total_pages,
				'total_items' => $total,
				'per_page' => $per_page,
			),
		);
		$this->load->view('tickets/index', $data);
	}

	public function create()
	{
		$data = array(
			'title' => 'Buat Tiket',
			'user' => $this->current_user(),
			'categories' => $this->category_model->all_active(),
			'urgencies' => array('Rendah', 'Sedang', 'Darurat'),
		);
		$this->load->view('tickets/create', $data);
	}

	public function store()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('tickets/create');
			return;
		}

		$user = $this->current_user();
		$payload = array(
			'ticket_no' => $this->ticket_model->generate_ticket_no(),
			'user_id' => $user['user_id'],
			'reporter_identity' => $user['nip_nim'],
			'reporter_name' => $user['nama'],
			'title' => trim((string) $this->input->post('title', TRUE)),
			'category_id' => (int) $this->input->post('category_id'),
			'urgency' => trim((string) $this->input->post('urgency', TRUE)),
			'description' => trim((string) $this->input->post('description', TRUE)),
			'status' => 'Menunggu',
			'created_at' => date('Y-m-d H:i:s'),
			'updated_at' => date('Y-m-d H:i:s'),
		);

		if ($payload['title'] === '' || $payload['category_id'] <= 0 || $payload['description'] === '') {
			$this->session->set_flashdata('error', 'Judul, kategori, dan deskripsi wajib diisi.');
			redirect('tickets/create');
			return;
		}

		$ticket_id = $this->ticket_model->create($payload);
		$ticket_created = $this->ticket_model->get_by_id($ticket_id);
		$ticket_label = $this->ticket_model->get_ticket_label($ticket_created);
		$this->ticket_model->create_log($ticket_id, $user['user_id'], $user['nama'], '-', 'Menunggu', 'Tiket dibuat oleh staf.');
		$this->handle_attachments($ticket_id);
		$this->notify_admins((int) $ticket_id, 'Tiket baru', 'Tiket '.$ticket_label.' baru dilaporkan oleh '.$user['nama'].'.');

		$this->session->set_flashdata('success', 'Tiket berhasil dibuat.');
		redirect('tickets');
	}

	public function show($ticket_id)
	{
		$user = $this->current_user();
		$ticket = $this->ticket_model->get_by_id((int) $ticket_id);
		if (!$ticket || (int) $ticket['user_id'] !== $user['user_id']) {
			show_404();
		}

		$this->notification_model->mark_ticket_read($user['user_id'], (int) $ticket_id);

		$data = array(
			'title' => 'Detail Tiket',
			'user' => $user,
			'ticket' => $ticket,
			'logs' => $this->ticket_model->get_logs((int) $ticket_id),
			'attachments' => $this->ticket_model->get_attachments((int) $ticket_id),
			'comments' => $this->ticket_model->get_comments((int) $ticket_id),
		);
		$this->load->view('tickets/show', $data);
	}

	public function add_comment($ticket_id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('tickets/'.$ticket_id);
			return;
		}

		$user = $this->current_user();
		$ticket = $this->ticket_model->get_by_id((int) $ticket_id);
		if (!$ticket || (int) $ticket['user_id'] !== $user['user_id']) {
			show_404();
		}

		$comment = trim((string) $this->input->post('comment', TRUE));
		if ($comment === '') {
			$this->session->set_flashdata('error', 'Komentar tidak boleh kosong.');
			redirect('tickets/'.$ticket_id);
			return;
		}

		$this->ticket_model->create_comment((int) $ticket_id, $user['user_id'], $user['nama'], $comment);
		$this->ticket_model->create_log((int) $ticket_id, $user['user_id'], $user['nama'], $ticket['status'], $ticket['status'], 'Staf menambahkan komentar.');
		$ticket_label = $this->ticket_model->get_ticket_label($ticket);
		$this->notify_admins((int) $ticket_id, 'Komentar baru dari staf', 'Ada komentar baru pada tiket '.$ticket_label.'.');

		$this->session->set_flashdata('success', 'Komentar berhasil ditambahkan.');
		redirect('tickets/'.$ticket_id);
	}

	private function notify_admins($ticket_id, $title, $message)
	{
		$admins = $this->staff_model->get_admin_users();
		foreach ($admins as $admin) {
			$this->notification_model->create((int) $admin['id'], (int) $ticket_id, $title, $message);
		}
	}

	private function handle_attachments($ticket_id)
	{
		if (empty($_FILES['attachments']['name'][0])) {
			return;
		}

		$upload_path = FCPATH.'uploads/tickets/';
		if (!is_dir($upload_path)) {
			mkdir($upload_path, 0755, TRUE);
		}

		$files = $_FILES['attachments'];
		for ($i = 0; $i < count($files['name']); $i++) {
			if ($files['error'][$i] !== UPLOAD_ERR_OK) {
				continue;
			}

			$_FILES['single_attachment']['name'] = $files['name'][$i];
			$_FILES['single_attachment']['type'] = $files['type'][$i];
			$_FILES['single_attachment']['tmp_name'] = $files['tmp_name'][$i];
			$_FILES['single_attachment']['error'] = $files['error'][$i];
			$_FILES['single_attachment']['size'] = $files['size'][$i];

			$config = array(
				'upload_path' => $upload_path,
				'allowed_types' => 'jpg|jpeg|png|webp',
				'max_size' => 5120,
				'encrypt_name' => TRUE,
			);

			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if ($this->upload->do_upload('single_attachment')) {
				$file_data = $this->upload->data();
				$this->ticket_model->create_attachment(
					(int) $ticket_id,
					$file_data['client_name'],
					'uploads/tickets/'.$file_data['file_name'],
					$file_data['file_type'],
					(int) $file_data['file_size'] * 1024
				);
			}
		}
	}
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Ticket_model $ticket_model
 * @property Category_model $category_model
 * @property Notification_model $notification_model
 */
class AdminTickets extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_admin();
		$this->load->model('Ticket_model', 'ticket_model');
		$this->load->model('Category_model', 'category_model');
		$this->load->model('Notification_model', 'notification_model');
	}

	public function dashboard()
	{
		$today = date('Y-m-d');
		$default_start = date('Y-m-d', strtotime('-6 months', strtotime($today)));
		$start_date = trim((string) $this->input->get('start_date', TRUE));
		$end_date = trim((string) $this->input->get('end_date', TRUE));
		$group_by = trim((string) $this->input->get('group_by', TRUE));
		if (!in_array($group_by, array('day', 'month', 'year'), TRUE)) {
			$group_by = 'month';
		}

		$is_valid_start = (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date);
		$is_valid_end = (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date);

		if (!$is_valid_start) {
			$start_date = $default_start;
		}
		if (!$is_valid_end) {
			$end_date = $today;
		}
		if (strtotime($start_date) > strtotime($end_date)) {
			$tmp = $start_date;
			$start_date = $end_date;
			$end_date = $tmp;
		}

		$data = array(
			'title' => 'Dashboard Admin',
			'user' => $this->current_user(),
			'summary' => $this->ticket_model->get_dashboard_summary(),
			'urgency_stats' => $this->ticket_model->get_urgency_stats(),
			'top_categories' => $this->ticket_model->get_top_categories(5, $start_date, $end_date),
			'monthly_counts' => $this->ticket_model->get_monthly_ticket_counts($start_date, $end_date, $group_by),
			'selected_group_by' => $group_by,
			'selected_start_date' => $start_date,
			'selected_end_date' => $end_date,
			'tickets' => array_slice($this->ticket_model->get_all(), 0, 10),
		);
		$this->load->view('admin/dashboard', $data);
	}

	public function index()
	{
		$status = trim((string) $this->input->get('status', TRUE));
		$per_page = 10;
		$page = (int) $this->input->get('page', TRUE);
		if ($page < 1) {
			$page = 1;
		}
		$filters = array('status' => $status);
		$total = $this->ticket_model->count_all_filtered($filters);
		$total_pages = (int) ceil($total / $per_page);
		if ($total_pages < 1) {
			$total_pages = 1;
		}
		if ($page > $total_pages) {
			$page = $total_pages;
		}
		$offset = ($page - 1) * $per_page;

		$data = array(
			'title' => 'Manajemen Tiket',
			'user' => $this->current_user(),
			'status_filter' => $status,
			'tickets' => $this->ticket_model->get_all($filters, $per_page, $offset),
			'pagination' => array(
				'current_page' => $page,
				'total_pages' => $total_pages,
				'total_items' => $total,
				'per_page' => $per_page,
			),
		);
		$this->load->view('admin/tickets_index', $data);
	}

	public function show($ticket_id)
	{
		$user = $this->current_user();
		$ticket = $this->ticket_model->get_by_id((int) $ticket_id);
		if (!$ticket) {
			show_404();
		}

		$this->notification_model->mark_ticket_read($user['user_id'], (int) $ticket_id);

		$data = array(
			'title' => 'Detail Tiket Admin',
			'user' => $user,
			'ticket' => $ticket,
			'logs' => $this->ticket_model->get_logs((int) $ticket_id),
			'attachments' => $this->ticket_model->get_attachments((int) $ticket_id),
			'comments' => $this->ticket_model->get_comments((int) $ticket_id),
			'status_options' => array('Menunggu', 'Diproses', 'Selesai'),
		);
		$this->load->view('admin/tickets_show', $data);
	}

	public function update_status($ticket_id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/tickets/'.$ticket_id);
			return;
		}

		$status = trim((string) $this->input->post('status', TRUE));
		$eta = trim((string) $this->input->post('eta', TRUE));
		$note = trim((string) $this->input->post('admin_note', TRUE));
		$actor = $this->current_user();
		$actor_id = $actor['user_id'];
		$actor_name = $actor['nama'];
		if ($eta !== '') {
			$eta = str_replace('T', ' ', $eta).':00';
		}

		if (!in_array($status, array('Menunggu', 'Diproses', 'Selesai'), TRUE)) {
			$this->session->set_flashdata('error', 'Status tidak valid.');
			redirect('admin/tickets/'.$ticket_id);
			return;
		}

		$this->ticket_model->update_status((int) $ticket_id, $status, $eta, $note, $actor_id, $actor_name);
		$ticket_after_update = $this->ticket_model->get_by_id((int) $ticket_id);
		if ($ticket_after_update) {
			$ticket_label = $this->ticket_model->get_ticket_label($ticket_after_update);
			$this->notification_model->create((int) $ticket_after_update['user_id'], (int) $ticket_id, 'Status tiket diperbarui', 'Tiket '.$ticket_label.' sekarang berstatus '.$status.'.');
		}
		$this->session->set_flashdata('success', 'Status tiket berhasil diperbarui.');
		redirect('admin/tickets/'.$ticket_id);
	}

	public function add_comment($ticket_id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/tickets/'.$ticket_id);
			return;
		}

		$ticket = $this->ticket_model->get_by_id((int) $ticket_id);
		if (!$ticket) {
			show_404();
		}

		$actor = $this->current_user();
		$comment = trim((string) $this->input->post('comment', TRUE));
		if ($comment === '') {
			$this->session->set_flashdata('error', 'Komentar tidak boleh kosong.');
			redirect('admin/tickets/'.$ticket_id);
			return;
		}

		$this->ticket_model->create_comment((int) $ticket_id, $actor['user_id'], $actor['nama'], $comment);
		$this->ticket_model->create_log((int) $ticket_id, $actor['user_id'], $actor['nama'], $ticket['status'], $ticket['status'], 'Admin menambahkan komentar.');
		$ticket_label = $this->ticket_model->get_ticket_label($ticket);
		$this->notification_model->create((int) $ticket['user_id'], (int) $ticket_id, 'Komentar dari tim IT', 'Ada komentar baru dari tim IT pada tiket '.$ticket_label.'.');
		$this->session->set_flashdata('success', 'Komentar berhasil ditambahkan.');
		redirect('admin/tickets/'.$ticket_id);
	}

	public function categories()
	{
		$data = array(
			'title' => 'Manajemen Kategori',
			'user' => $this->current_user(),
			'categories' => $this->category_model->all(),
		);
		$this->load->view('admin/categories', $data);
	}

	public function categories_store()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/categories');
			return;
		}

		$name = trim((string) $this->input->post('name', TRUE));
		$is_active = $this->input->post('is_active') ? 1 : 0;
		if ($name === '') {
			$this->session->set_flashdata('error', 'Nama kategori wajib diisi.');
			redirect('admin/categories');
			return;
		}

		$this->category_model->create($name, $is_active);
		$this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
		redirect('admin/categories');
	}

	public function categories_update($id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/categories');
			return;
		}

		$name = trim((string) $this->input->post('name', TRUE));
		$is_active = $this->input->post('is_active') ? 1 : 0;
		if ($name === '') {
			$this->session->set_flashdata('error', 'Nama kategori wajib diisi.');
			redirect('admin/categories');
			return;
		}

		$this->category_model->update((int) $id, $name, $is_active);
		$this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
		redirect('admin/categories');
	}

	public function categories_delete($id)
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/categories');
			return;
		}

		$deleted = $this->category_model->delete((int) $id);
		if (!$deleted) {
			$this->session->set_flashdata('error', 'Kategori tidak dapat dihapus. Pastikan belum dipakai tiket.');
			redirect('admin/categories');
			return;
		}

		$this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
		redirect('admin/categories');
	}
}

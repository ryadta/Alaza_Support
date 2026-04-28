<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Notification_model $notification_model
 */
class Notifications extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
		$this->load->model('Notification_model', 'notification_model');
	}

	public function index()
	{
		$user = $this->current_user();
		$data = array(
			'title' => 'Notifikasi',
			'user' => $user,
			'notifications' => $this->notification_model->get_by_user($user['user_id']),
		);
		$this->load->view('notifications/index', $data);
	}

	public function read_all()
	{
		$user = $this->current_user();
		$this->notification_model->mark_all_read($user['user_id']);
		$this->session->set_flashdata('success', 'Semua notifikasi ditandai sudah dibaca.');
		redirect('notifications');
	}
}

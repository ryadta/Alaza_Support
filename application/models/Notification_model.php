<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Setting_model $setting_model
 * @property CI_Email $email
 */
class Notification_model extends MY_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Setting_model', 'setting_model');
		$this->ensure_table();
	}

	public function create($master_user_id, $ticket_id, $title, $message)
	{
		$this->ensure_table();
		$master_user_id = (int) $master_user_id;
		$ticket_id = $ticket_id ? (int) $ticket_id : NULL;
		$this->db_support->insert('notifications', array(
			'master_user_id' => $master_user_id,
			'ticket_id' => $ticket_id,
			'title' => $title,
			'message' => $message,
			'is_read' => 0,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$this->send_notification_email($master_user_id, $ticket_id, $title, $message);
	}

	public function get_by_user($master_user_id)
	{
		$this->ensure_table();
		return $this->db_support
			->select('notifications.*, tickets.ticket_no')
			->from('notifications')
			->join('tickets', 'tickets.id = notifications.ticket_id', 'left')
			->where('notifications.master_user_id', (int) $master_user_id)
			->order_by('id', 'DESC')
			->get()
			->result_array();
	}

	public function unread_count($master_user_id)
	{
		$this->ensure_table();
		return (int) $this->db_support
			->where('master_user_id', (int) $master_user_id)
			->where('is_read', 0)
			->count_all_results('notifications');
	}

	public function mark_all_read($master_user_id)
	{
		$this->ensure_table();
		$this->db_support
			->where('master_user_id', (int) $master_user_id)
			->update('notifications', array('is_read' => 1));
	}

	public function mark_ticket_read($master_user_id, $ticket_id)
	{
		$this->ensure_table();
		$this->db_support
			->where('master_user_id', (int) $master_user_id)
			->where('ticket_id', (int) $ticket_id)
			->update('notifications', array('is_read' => 1));
	}

	private function ensure_table()
	{
		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `notifications` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`master_user_id` INT NOT NULL,
				`ticket_id` INT DEFAULT NULL,
				`title` VARCHAR(150) NOT NULL,
				`message` TEXT NOT NULL,
				`is_read` TINYINT(1) NOT NULL DEFAULT 0,
				`created_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`id`),
				KEY `idx_notifications_user_read` (`master_user_id`,`is_read`,`created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");
	}

	private function send_notification_email($master_user_id, $ticket_id, $title, $message)
	{
		$recipient = $this->get_user_email($master_user_id);
		if ($recipient === '') {
			return;
		}

		$smtp = $this->setting_model->get_smtp_config();
		if (!$smtp) {
			return;
		}

		$config = array(
			'protocol' => $smtp['protocol'],
			'smtp_host' => $smtp['smtp_host'],
			'smtp_port' => $smtp['smtp_port'],
			'smtp_user' => $smtp['smtp_user'],
			'smtp_pass' => $smtp['smtp_pass'],
			'smtp_timeout' => $smtp['smtp_timeout'],
			'charset' => $smtp['charset'],
			'mailtype' => $smtp['mailtype'],
			'newline' => $smtp['newline'],
			'crlf' => $smtp['crlf'],
		);
		if (!empty($smtp['smtp_crypto'])) {
			$config['smtp_crypto'] = $smtp['smtp_crypto'];
		}

		$this->load->library('email', $config);
		$body = '<p>'.html_escape($message).'</p>';
		if (!empty($ticket_id)) {
			$ticket_label = $this->get_ticket_label_by_id((int) $ticket_id);
			$body .= '<p>Tiket '.html_escape($ticket_label).'</p>';
		}

		$this->email->clear(TRUE);
		$this->email->from($smtp['from_email'], $smtp['from_name']);
		$this->email->to($recipient);
		$this->email->subject('[Notifikasi] '.$title);
		$this->email->message($body);
		@$this->email->send();
	}

	private function get_user_email($master_user_id)
	{
		$master_user_id = (int) $master_user_id;
		if ($master_user_id <= 0) {
			return '';
		}

		$fields = $this->db_master->list_fields('mlite_users');
		if (empty($fields)) {
			return '';
		}

		$user = $this->db_master
			->from('mlite_users')
			->where('id', $master_user_id)
			->limit(1)
			->get()
			->row_array();
		if (!$user) {
			return '';
		}

		foreach (array('email', 'user_email', 'mail') as $col) {
			if (in_array($col, $fields, TRUE) && !empty($user[$col]) && filter_var($user[$col], FILTER_VALIDATE_EMAIL)) {
				return (string) $user[$col];
			}
		}
		return '';
	}

	private function get_ticket_label_by_id($ticket_id)
	{
		$ticket_id = (int) $ticket_id;
		if ($ticket_id <= 0) {
			return '';
		}

		$ticket = $this->db_support
			->select('id, ticket_no')
			->from('tickets')
			->where('id', $ticket_id)
			->limit(1)
			->get()
			->row_array();
		if (!$ticket) {
			return 'TKT-'.str_pad((string) $ticket_id, 6, '0', STR_PAD_LEFT);
		}
		if (!empty($ticket['ticket_no'])) {
			return (string) $ticket['ticket_no'];
		}
		return 'TKT-'.str_pad((string) ((int) $ticket['id']), 6, '0', STR_PAD_LEFT);
	}
}

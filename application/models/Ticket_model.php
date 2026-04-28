<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ticket_model extends MY_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->ensure_schema();
	}

	public function create($data)
	{
		$this->ensure_schema();
		$this->db_support->insert('tickets', $data);
		$row = $this->db_support->query('SELECT LAST_INSERT_ID() AS id')->row_array();
		return isset($row['id']) ? (int) $row['id'] : 0;
	}

	public function generate_ticket_no()
	{
		$this->ensure_schema();
		for ($i = 0; $i < 10; $i++) {
			$random = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
			$ticket_no = 'TKT-'.$random;
			$exists = (int) $this->db_support
				->where('ticket_no', $ticket_no)
				->count_all_results('tickets');
			if ($exists === 0) {
				return $ticket_no;
			}
		}
		return 'TKT-'.strtoupper(substr(sha1(uniqid((string) mt_rand(), TRUE)), 0, 6));
	}

	public function get_ticket_label($ticket)
	{
		if (is_array($ticket) && !empty($ticket['ticket_no'])) {
			return (string) $ticket['ticket_no'];
		}
		if (is_array($ticket) && isset($ticket['id'])) {
			return 'TKT-'.str_pad((string) ((int) $ticket['id']), 6, '0', STR_PAD_LEFT);
		}
		return '';
	}

	public function get_by_user($user_id, $limit = NULL, $offset = 0)
	{
		$this->ensure_schema();
		$this->db_support
			->select('tickets.*, categories.name AS category_name')
			->from('tickets')
			->join('categories', 'categories.id = tickets.category_id', 'left')
			->where('tickets.user_id', $user_id)
			->order_by('tickets.id', 'DESC');

		if ($limit !== NULL) {
			$this->db_support->limit((int) $limit, (int) $offset);
		}

		return $this->db_support->get()->result_array();
	}

	public function get_by_id($ticket_id)
	{
		$this->ensure_schema();
		return $this->db_support
			->select('tickets.*, categories.name AS category_name')
			->from('tickets')
			->join('categories', 'categories.id = tickets.category_id', 'left')
			->where('tickets.id', (int) $ticket_id)
			->limit(1)
			->get()
			->row_array();
	}

	public function get_all($filters = array(), $limit = NULL, $offset = 0)
	{
		$this->ensure_schema();
		$this->db_support
			->select('tickets.*, categories.name AS category_name')
			->from('tickets')
			->join('categories', 'categories.id = tickets.category_id', 'left');

		if (!empty($filters['status'])) {
			$this->db_support->where('tickets.status', $filters['status']);
		}

		$this->db_support->order_by('tickets.id', 'DESC');
		if ($limit !== NULL) {
			$this->db_support->limit((int) $limit, (int) $offset);
		}

		return $this->db_support->get()->result_array();
	}

	public function count_by_user($user_id)
	{
		$this->ensure_schema();
		return (int) $this->db_support
			->where('user_id', (int) $user_id)
			->count_all_results('tickets');
	}

	public function count_all_filtered($filters = array())
	{
		$this->ensure_schema();
		$this->db_support->from('tickets');
		if (!empty($filters['status'])) {
			$this->db_support->where('status', $filters['status']);
		}
		return (int) $this->db_support->count_all_results();
	}

	public function update_status($ticket_id, $status, $eta, $admin_note, $actor_id, $actor_name = NULL)
	{
		$this->ensure_schema();
		$ticket = $this->get_by_id($ticket_id);
		if (!$ticket) {
			return FALSE;
		}

		$update = array(
			'status' => $status,
			'eta' => $eta !== '' ? $eta : NULL,
			'admin_note' => $admin_note,
			'updated_at' => date('Y-m-d H:i:s'),
		);

		if ($status === 'Selesai') {
			$update['closed_at'] = date('Y-m-d H:i:s');
		}

		$this->db_support->where('id', (int) $ticket_id)->update('tickets', $update);

		$this->db_support->insert('ticket_logs', array(
			'ticket_id' => (int) $ticket_id,
			'actor_id' => (int) $actor_id,
			'actor_name' => $actor_name,
			'from_status' => $ticket['status'],
			'to_status' => $status,
			'note' => $admin_note,
			'created_at' => date('Y-m-d H:i:s'),
		));

		return TRUE;
	}

	public function create_log($ticket_id, $actor_id, $actor_name, $from_status, $to_status, $note)
	{
		$this->ensure_schema();
		$this->db_support->insert('ticket_logs', array(
			'ticket_id' => (int) $ticket_id,
			'actor_id' => (int) $actor_id,
			'actor_name' => $actor_name,
			'from_status' => $from_status,
			'to_status' => $to_status,
			'note' => $note,
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	public function get_logs($ticket_id)
	{
		$this->ensure_schema();
		return $this->db_support
			->select('ticket_logs.*')
			->from('ticket_logs')
			->where('ticket_logs.ticket_id', (int) $ticket_id)
			->order_by('ticket_logs.id', 'ASC')
			->get()
			->result_array();
	}

	public function create_attachment($ticket_id, $file_name, $file_path, $mime_type, $size)
	{
		$this->ensure_schema();
		$this->db_support->insert('ticket_attachments', array(
			'ticket_id' => (int) $ticket_id,
			'file_name' => $file_name,
			'file_path' => $file_path,
			'mime_type' => $mime_type,
			'size' => (int) $size,
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	public function get_attachments($ticket_id)
	{
		$this->ensure_schema();
		return $this->db_support
			->order_by('id', 'ASC')
			->get_where('ticket_attachments', array('ticket_id' => (int) $ticket_id))
			->result_array();
	}

	public function get_dashboard_summary()
	{
		$this->ensure_schema();
		$summary = array(
			'total' => 0,
			'menunggu' => 0,
			'diproses' => 0,
			'selesai' => 0,
		);

		$rows = $this->db_support
			->select('status, COUNT(*) AS total')
			->from('tickets')
			->group_by('status')
			->get()
			->result_array();

		foreach ($rows as $row) {
			$summary['total'] += (int) $row['total'];
			if ($row['status'] === 'Menunggu') {
				$summary['menunggu'] = (int) $row['total'];
			}
			if ($row['status'] === 'Diproses') {
				$summary['diproses'] = (int) $row['total'];
			}
			if ($row['status'] === 'Selesai') {
				$summary['selesai'] = (int) $row['total'];
			}
		}

		return $summary;
	}

	public function get_urgency_stats()
	{
		$this->ensure_schema();
		$rows = $this->db_support
			->select('urgency, COUNT(*) AS total')
			->from('tickets')
			->group_by('urgency')
			->get()
			->result_array();

		$stats = array(
			'Rendah' => 0,
			'Sedang' => 0,
			'Darurat' => 0,
		);

		foreach ($rows as $row) {
			$key = isset($row['urgency']) ? $row['urgency'] : '';
			if (isset($stats[$key])) {
				$stats[$key] = (int) $row['total'];
			}
		}

		return $stats;
	}

	public function get_top_categories($limit = 5, $start_date = NULL, $end_date = NULL)
	{
		$this->ensure_schema();
		$this->db_support
			->select('categories.name AS category_name, COUNT(tickets.id) AS total')
			->from('tickets')
			->join('categories', 'categories.id = tickets.category_id', 'left');

		$this->apply_created_at_range($start_date, $end_date);

		return $this->db_support
			->group_by('tickets.category_id')
			->order_by('total', 'DESC')
			->limit((int) $limit)
			->get()
			->result_array();
	}

	public function get_monthly_ticket_counts($start_date, $end_date, $group_by = 'month')
	{
		$this->ensure_schema();
		$allowed_groups = array('day', 'month', 'year');
		if (!in_array($group_by, $allowed_groups, TRUE)) {
			$group_by = 'month';
		}

		$format = '%Y-%m';
		if ($group_by === 'day') {
			$format = '%Y-%m-%d';
		} elseif ($group_by === 'year') {
			$format = '%Y';
		}

		$period_expr = sprintf("DATE_FORMAT(created_at, '%s')", $format);
		$query = $this->db_support
			->select($period_expr." AS period, COUNT(*) AS total", FALSE)
			->from('tickets');

		$this->apply_created_at_range($start_date, $end_date);

		$rows = $query
			->group_by($period_expr, FALSE)
			->order_by('period', 'ASC')
			->get()
			->result_array();

		$lookup = array();
		foreach ($rows as $row) {
			$lookup[$row['period']] = (int) $row['total'];
		}

		$result = array();
		$current = date('Y-m-d', strtotime($start_date));
		$end = date('Y-m-d', strtotime($end_date));

		if ($group_by === 'month') {
			$current = date('Y-m-01', strtotime($start_date));
			$end = date('Y-m-01', strtotime($end_date));
		} elseif ($group_by === 'year') {
			$current = date('Y-01-01', strtotime($start_date));
			$end = date('Y-01-01', strtotime($end_date));
		}

		if (strtotime($current) > strtotime($end)) {
			$current = $end;
		}

		while (strtotime($current) <= strtotime($end)) {
			$period = date('Y-m-d', strtotime($current));
			$label = date('d M Y', strtotime($period));
			if ($group_by === 'month') {
				$period = date('Y-m', strtotime($current));
				$label = date('M Y', strtotime($period.'-01'));
			} elseif ($group_by === 'year') {
				$period = date('Y', strtotime($current));
				$label = $period;
			}

			$result[] = array(
				'period' => $period,
				'label' => $label,
				'total' => isset($lookup[$period]) ? $lookup[$period] : 0,
			);

			if ($group_by === 'day') {
				$current = date('Y-m-d', strtotime($current.' +1 day'));
			} elseif ($group_by === 'year') {
				$current = date('Y-01-01', strtotime($current.' +1 year'));
			} else {
				$current = date('Y-m-01', strtotime($current.' +1 month'));
			}
		}

		if (empty($result)) {
			$period = date('Y-m-d', strtotime($end_date));
			$label = date('d M Y', strtotime($period));
			if ($group_by === 'month') {
				$period = date('Y-m', strtotime($end_date));
				$label = date('M Y', strtotime($period.'-01'));
			} elseif ($group_by === 'year') {
				$period = date('Y', strtotime($end_date));
				$label = $period;
			}
			$result[] = array(
				'period' => $period,
				'label' => $label,
				'total' => isset($lookup[$period]) ? $lookup[$period] : 0,
			);
		}

		return $result;
	}

	private function apply_created_at_range($start_date, $end_date)
	{
		if (!empty($start_date)) {
			$this->db_support->where('tickets.created_at >=', $start_date.' 00:00:00');
		}
		if (!empty($end_date)) {
			$this->db_support->where('tickets.created_at <=', $end_date.' 23:59:59');
		}
	}

	public function create_comment($ticket_id, $actor_id, $actor_name, $comment)
	{
		$this->ensure_schema();
		$this->db_support->insert('ticket_comments', array(
			'ticket_id' => (int) $ticket_id,
			'actor_id' => (int) $actor_id,
			'actor_name' => $actor_name,
			'comment' => $comment,
			'created_at' => date('Y-m-d H:i:s'),
		));
	}

	public function get_comments($ticket_id)
	{
		$this->ensure_schema();
		return $this->db_support
			->order_by('id', 'ASC')
			->get_where('ticket_comments', array('ticket_id' => (int) $ticket_id))
			->result_array();
	}

	private function ensure_schema()
	{
		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `categories` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`name` VARCHAR(120) NOT NULL,
				`is_active` TINYINT(1) NOT NULL DEFAULT 1,
				PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");

		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `tickets` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`ticket_no` VARCHAR(24) DEFAULT NULL,
				`user_id` INT NOT NULL,
				`reporter_identity` VARCHAR(100) NOT NULL,
				`reporter_name` VARCHAR(150) DEFAULT NULL,
				`title` VARCHAR(200) NOT NULL,
				`category_id` INT NOT NULL,
				`urgency` ENUM('Rendah','Sedang','Darurat') NOT NULL DEFAULT 'Sedang',
				`description` TEXT NOT NULL,
				`status` ENUM('Menunggu','Diproses','Selesai') NOT NULL DEFAULT 'Menunggu',
				`eta` DATETIME DEFAULT NULL,
				`admin_note` TEXT DEFAULT NULL,
				`created_at` DATETIME NOT NULL,
				`updated_at` DATETIME NOT NULL,
				`closed_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_ticket_no` (`ticket_no`),
				KEY `idx_tickets_user_status_created` (`user_id`,`status`,`created_at`),
				KEY `idx_tickets_reporter_identity` (`reporter_identity`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");

		$ticket_fields = $this->db_support->list_fields('tickets');
		if (!in_array('ticket_no', $ticket_fields, TRUE)) {
			$this->db_support->query("ALTER TABLE `tickets` ADD COLUMN `ticket_no` VARCHAR(24) DEFAULT NULL AFTER `id`");
		}
		$index_exists = $this->db_support->query("SHOW INDEX FROM `tickets` WHERE Key_name = 'uniq_ticket_no'")->row_array();
		if (!$index_exists) {
			$this->db_support->query("ALTER TABLE `tickets` ADD UNIQUE KEY `uniq_ticket_no` (`ticket_no`)");
		}
		$rows_missing = $this->db_support
			->select('id')
			->from('tickets')
			->group_start()
				->where('ticket_no IS NULL', NULL, FALSE)
				->or_where('ticket_no', '')
			->group_end()
			->limit(200)
			->get()
			->result_array();
		foreach ($rows_missing as $row_ticket) {
			$generated = 'TKT-'.strtoupper(substr(sha1((string) $row_ticket['id'].'-'.microtime(TRUE)), 0, 6));
			$this->db_support->where('id', (int) $row_ticket['id'])->update('tickets', array('ticket_no' => $generated));
		}

		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `ticket_logs` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`ticket_id` INT NOT NULL,
				`actor_id` INT NOT NULL,
				`actor_name` VARCHAR(150) DEFAULT NULL,
				`from_status` VARCHAR(20) NOT NULL,
				`to_status` VARCHAR(20) NOT NULL,
				`note` TEXT DEFAULT NULL,
				`created_at` DATETIME NOT NULL,
				PRIMARY KEY (`id`),
				KEY `idx_ticket_logs_ticket_created` (`ticket_id`,`created_at`),
				KEY `idx_ticket_logs_actor` (`actor_id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");

		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `ticket_attachments` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`ticket_id` INT NOT NULL,
				`file_name` VARCHAR(255) NOT NULL,
				`file_path` VARCHAR(255) NOT NULL,
				`mime_type` VARCHAR(100) DEFAULT NULL,
				`size` INT DEFAULT NULL,
				`created_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");

		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `ticket_comments` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`ticket_id` INT NOT NULL,
				`actor_id` INT NOT NULL,
				`actor_name` VARCHAR(150) DEFAULT NULL,
				`comment` TEXT NOT NULL,
				`created_at` DATETIME NOT NULL,
				PRIMARY KEY (`id`),
				KEY `idx_ticket_comments_ticket_created` (`ticket_id`,`created_at`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");

		$count = $this->db_support->query("SELECT COUNT(*) AS total FROM categories")->row_array();
		if (isset($count['total']) && (int) $count['total'] === 0) {
			$this->db_support->query("
				INSERT INTO `categories` (`name`, `is_active`) VALUES
				('Printer', 1),
				('Internet', 1),
				('Aplikasi mLite', 1),
				('PC', 1),
				('Lainnya', 1)
			");
		}
	}
}

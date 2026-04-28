<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends MY_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->ensure_table();
	}

	public function all_active()
	{
		$this->ensure_table();
		return $this->db_support
			->order_by('name', 'ASC')
			->get_where('categories', array('is_active' => 1))
			->result_array();
	}

	public function all()
	{
		$this->ensure_table();
		return $this->db_support
			->order_by('name', 'ASC')
			->get('categories')
			->result_array();
	}

	public function create($name, $is_active)
	{
		$this->ensure_table();
		$this->db_support->insert('categories', array(
			'name' => trim((string) $name),
			'is_active' => (int) $is_active,
		));
	}

	public function update($id, $name, $is_active)
	{
		$this->ensure_table();
		$this->db_support
			->where('id', (int) $id)
			->update('categories', array(
				'name' => trim((string) $name),
				'is_active' => (int) $is_active,
			));
	}

	public function delete($id)
	{
		$this->ensure_table();
		$id = (int) $id;
		if ($id <= 0) {
			return FALSE;
		}

		$is_used = $this->db_support
			->where('category_id', $id)
			->count_all_results('tickets');

		if ((int) $is_used > 0) {
			return FALSE;
		}

		$this->db_support->where('id', $id)->delete('categories');
		return TRUE;
	}

	private function ensure_table()
	{
		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `categories` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`name` VARCHAR(120) NOT NULL,
				`is_active` TINYINT(1) NOT NULL DEFAULT 1,
				PRIMARY KEY (`id`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");
	}
}

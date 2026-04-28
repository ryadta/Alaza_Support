<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_model extends MY_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function find_by_nip($nip)
	{
		return $this->find_by_identity($nip);
	}

	public function find_by_identity($identity)
	{
		$identity = trim((string) $identity);
		if ($identity === '') {
			return NULL;
		}

		$fields = $this->db_master->list_fields('mlite_users');
		$identity_columns = array('nip', 'nip_nim', 'username', 'email');

		$this->db_master->from('mlite_users');
		foreach ($identity_columns as $column) {
			if (in_array($column, $fields, TRUE)) {
				$this->db_master->or_where($column, $identity);
			}
		}

		$row = $this->db_master->limit(1)->get()->row_array();
		return $row ? $row : NULL;
	}

	public function verify_password($staff_row, $plain_password)
	{
		if (!is_array($staff_row) || !isset($staff_row['password'])) {
			return FALSE;
		}

		$stored_hash = (string) $staff_row['password'];
		$plain_password = (string) $plain_password;
		if ($stored_hash === '' || $plain_password === '') {
			return FALSE;
		}

		// Preferred: modern PHP password hashing.
		if (password_get_info($stored_hash)['algo'] !== 0) {
			return password_verify($plain_password, $stored_hash);
		}

		// Compatibility for legacy systems.
		if (hash_equals($stored_hash, $plain_password)) {
			return TRUE;
		}

		if (hash_equals($stored_hash, md5($plain_password))) {
			return TRUE;
		}

		if (hash_equals($stored_hash, sha1($plain_password))) {
			return TRUE;
		}

		return FALSE;
	}

	public function get_admin_users()
	{
		return $this->db_master
			->select('id, username, fullname, role')
			->from('mlite_users')
			->group_start()
				->where('role', 'admin')
				->or_where('role', 'it')
			->group_end()
			->get()
			->result_array();
	}
}

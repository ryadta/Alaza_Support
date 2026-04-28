<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends MY_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function find_local_by_nip($nip)
	{
		$staff = $this->db_master
			->get_where('mlite_users', array('username' => $nip), 1)
			->row_array();

		if (!$staff) {
			$staff = $this->db_master
				->get_where('mlite_users', array('email' => $nip), 1)
				->row_array();
		}

		if (!$staff) {
			return NULL;
		}

		return $this->map_master_user($staff);
	}

	public function sync_from_master($staff_row)
	{
		return $this->map_master_user($staff_row);
	}

	private function normalize_role($role)
	{
		$role = strtolower(trim((string) $role));
		if ($role === 'admin' || $role === 'it') {
			return 'admin';
		}
		return 'staff';
	}

	private function map_master_user($staff_row)
	{
		if (!is_array($staff_row) || empty($staff_row)) {
			return NULL;
		}

		$identity = '';
		if (!empty($staff_row['username'])) {
			$identity = $staff_row['username'];
		} elseif (!empty($staff_row['email'])) {
			$identity = $staff_row['email'];
		}

		if ($identity === '') {
			return NULL;
		}

		$display_name = !empty($staff_row['fullname']) ? $staff_row['fullname'] : $identity;

		return array(
			'id' => isset($staff_row['id']) ? (int) $staff_row['id'] : 0,
			'nip_nim' => $identity,
			'nama' => $display_name,
			'unit' => isset($staff_row['description']) ? (string) $staff_row['description'] : '',
			'role' => $this->normalize_role(isset($staff_row['role']) ? $staff_row['role'] : 'user'),
			'aktif' => 1,
		);
	}
}

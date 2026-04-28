<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Input $input
 */
class MY_Controller extends CI_Controller
{
	protected function current_user()
	{
		if (!$this->session->userdata('is_logged_in')) {
			return NULL;
		}

		return array(
			'user_id' => (int) $this->session->userdata('user_id'),
			'nip_nim' => (string) $this->session->userdata('nip_nim'),
			'nama' => (string) $this->session->userdata('nama'),
			'role' => (string) $this->session->userdata('role'),
		);
	}

	protected function require_login()
	{
		if (!$this->session->userdata('is_logged_in')) {
			$this->session->set_flashdata('error', 'Silakan login terlebih dahulu.');
			redirect('login');
		}
	}

	protected function require_admin()
	{
		$this->require_login();
		$role = (string) $this->session->userdata('role');
		if ($role !== 'admin' && $role !== 'it') {
			show_error('Akses ditolak.', 403);
		}
	}
}

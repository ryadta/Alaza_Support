<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property CI_Input $input
 * @property CI_Output $output
 * @property CI_Session $session
 * @property Staff_model $staff_model
 * @property User_model $user_model
 */
class Auth extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Staff_model', 'staff_model');
		$this->load->model('User_model', 'user_model');
		$this->load->library('session');
		$this->load->helper('url');
	}

	public function login()
	{
		if ($this->input->method(TRUE) === 'GET') {
			return $this->load->view('auth/login');
		}

		if ($this->input->method(TRUE) !== 'POST') {
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Method not allowed.',
			), 405);
		}

		$identity = trim((string) $this->input->post('identity', TRUE));
		if ($identity === '') {
			$identity = trim((string) $this->input->post('nip', TRUE));
		}

		if ($identity === '') {
			if (!$this->is_api_request()) {
				$this->session->set_flashdata('error', 'Identity wajib diisi.');
				redirect('login');
				return;
			}
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Identity wajib diisi (username/nip/email).',
			), 422);
		}

		$password = (string) $this->input->post('password');
		if ($password === '') {
			if (!$this->is_api_request()) {
				$this->session->set_flashdata('error', 'Password wajib diisi.');
				redirect('login');
				return;
			}
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Password wajib diisi.',
			), 422);
		}

		$staff = $this->staff_model->find_by_identity($identity);
		if (!$staff) {
			if (!$this->is_api_request()) {
				$this->session->set_flashdata('error', 'Akun tidak ditemukan.');
				redirect('login');
				return;
			}
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Akun tidak ditemukan di tabel master mlite_users.',
			), 404);
		}

		if (!$this->staff_model->verify_password($staff, $password)) {
			if (!$this->is_api_request()) {
				$this->session->set_flashdata('error', 'Password salah.');
				redirect('login');
				return;
			}
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Password salah.',
			), 401);
		}

		$user = $this->user_model->sync_from_master($staff);
		if (!$user) {
			if (!$this->is_api_request()) {
				$this->session->set_flashdata('error', 'Gagal sinkronisasi akun.');
				redirect('login');
				return;
			}
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Gagal sinkronisasi user ke database support.',
			), 500);
		}

		$this->session->set_userdata(array(
			'user_id' => (int) $user['id'],
			'nip_nim' => $user['nip_nim'],
			'nama' => $user['nama'],
			'role' => $user['role'],
			'is_logged_in' => TRUE,
		));

		if (!$this->is_api_request()) {
			$redirect_to = ($user['role'] === 'admin' || $user['role'] === 'it') ? 'admin/dashboard' : 'tickets';
			redirect($redirect_to);
			return;
		}

		return $this->json_response(array(
			'success' => TRUE,
			'message' => 'Login berhasil.',
			'data' => array(
				'user_id' => (int) $user['id'],
				'nip_nim' => $user['nip_nim'],
				'nama' => $user['nama'],
				'role' => $user['role'],
			),
		), 200);
	}

	public function me()
	{
		if (!$this->session->userdata('is_logged_in')) {
			return $this->json_response(array(
				'success' => FALSE,
				'message' => 'Unauthorized.',
			), 401);
		}

		return $this->json_response(array(
			'success' => TRUE,
			'data' => array(
				'user_id' => (int) $this->session->userdata('user_id'),
				'nip_nim' => $this->session->userdata('nip_nim'),
				'nama' => $this->session->userdata('nama'),
				'role' => $this->session->userdata('role'),
			),
		), 200);
	}

	public function logout()
	{
		$this->session->sess_destroy();
		if (!$this->is_api_request()) {
			redirect('login');
			return;
		}

		return $this->json_response(array(
			'success' => TRUE,
			'message' => 'Logout berhasil.',
		), 200);
	}

	private function is_api_request()
	{
		$accept = (string) $this->input->server('HTTP_ACCEPT');
		return strpos($accept, 'application/json') !== FALSE;
	}

	private function json_response($payload, $status_code)
	{
		return $this->output
			->set_status_header($status_code)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($payload));
	}
}

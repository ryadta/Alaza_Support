<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Setting_model $setting_model
 * @property CI_Upload $upload
 */
class Settings extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_admin();
		$this->load->model('Setting_model', 'setting_model');
	}

	public function index()
	{
		$data = array(
			'title' => 'Pengaturan Kop Laporan',
			'user' => $this->current_user(),
			'settings' => $this->setting_model->get_letterhead(),
		);
		$this->load->view('admin/settings', $data);
	}

	public function save()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/settings');
			return;
		}

		$current = $this->setting_model->get_letterhead();
		$payload = array(
			'org_name' => trim((string) $this->input->post('org_name', TRUE)),
			'org_address' => trim((string) $this->input->post('org_address', TRUE)),
			'org_phone' => trim((string) $this->input->post('org_phone', TRUE)),
			'org_email' => trim((string) $this->input->post('org_email', TRUE)),
			'org_website' => trim((string) $this->input->post('org_website', TRUE)),
			'org_logo_path' => $current['org_logo_path'],
			'smtp_host' => trim((string) $this->input->post('smtp_host', TRUE)),
			'smtp_port' => trim((string) $this->input->post('smtp_port', TRUE)),
			'smtp_user' => trim((string) $this->input->post('smtp_user', TRUE)),
			'smtp_pass' => trim((string) $this->input->post('smtp_pass', TRUE)),
			'smtp_crypto' => trim((string) $this->input->post('smtp_crypto', TRUE)),
			'smtp_from_email' => trim((string) $this->input->post('smtp_from_email', TRUE)),
			'smtp_from_name' => trim((string) $this->input->post('smtp_from_name', TRUE)),
		);

		if (!empty($_FILES['org_logo']['name'])) {
			$upload_dir = FCPATH.'uploads/settings/';
			if (!is_dir($upload_dir)) {
				@mkdir($upload_dir, 0755, TRUE);
			}

			$config = array(
				'upload_path' => $upload_dir,
				'allowed_types' => 'jpg|jpeg|png|gif|webp',
				'max_size' => 2048,
				'encrypt_name' => TRUE,
			);
			$this->load->library('upload', $config);
			if (!$this->upload->do_upload('org_logo')) {
				$this->session->set_flashdata('error', $this->upload->display_errors('', ''));
				redirect('admin/settings');
				return;
			}

			$file = $this->upload->data();
			$payload['org_logo_path'] = 'uploads/settings/'.$file['file_name'];
		}

		if ($payload['org_name'] === '') {
			$this->session->set_flashdata('error', 'Nama instansi wajib diisi.');
			redirect('admin/settings');
			return;
		}
		if ($payload['smtp_port'] === '' || !ctype_digit($payload['smtp_port'])) {
			$payload['smtp_port'] = '587';
		}
		if (!in_array(strtolower($payload['smtp_crypto']), array('tls', 'ssl', ''), TRUE)) {
			$payload['smtp_crypto'] = 'tls';
		}

		$this->setting_model->save_letterhead($payload);
		$this->session->set_flashdata('success', 'Pengaturan kop laporan berhasil disimpan.');
		redirect('admin/settings');
	}
}

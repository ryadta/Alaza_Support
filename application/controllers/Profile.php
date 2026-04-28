<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_login();
	}

	public function index()
	{
		$data = array(
			'title' => 'Profil',
			'user' => $this->current_user(),
		);
		$this->load->view('profile/index', $data);
	}
}

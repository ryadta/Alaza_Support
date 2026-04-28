<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Model extends CI_Model
{
	/**
	 * Main helpdesk database connection (alaza_support).
	 *
	 * @var CI_DB_query_builder|CI_DB_driver
	 */
	protected $db_support;

	/**
	 * Master clinic database connection (alaza_master).
	 *
	 * @var CI_DB_query_builder|CI_DB_driver
	 */
	protected $db_master;

	public function __construct()
	{
		parent::__construct();

		// default group -> alaza_support
		$this->db_support = $this->load->database('default', TRUE);

		// master group -> alaza_master
		$this->db_master = $this->load->database('master', TRUE);
	}
}

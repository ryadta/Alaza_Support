<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends MY_Model
{
	private $defaults = array(
		'org_name' => 'KLINIK ALAZA',
		'org_address' => 'Jln RH Fisabilillah Gg Pulaupandan KM 5 Atas Tanjungpinang',
		'org_phone' => '082385856660',
		'org_email' => 'mliteklinikalaza@gmail.com',
		'org_website' => 'www.klinikalaza.com',
		'org_logo_path' => 'assets/images/alaza-logo.png',
		'smtp_host' => '',
		'smtp_port' => '587',
		'smtp_user' => '',
		'smtp_pass' => '',
		'smtp_crypto' => 'tls',
		'smtp_from_email' => '',
		'smtp_from_name' => 'Alaza Support',
	);

	public function __construct()
	{
		parent::__construct();
		$this->ensure_schema();
	}

	public function get_letterhead()
	{
		$this->ensure_schema();
		$rows = $this->db_support
			->where_in('setting_key', array_keys($this->defaults))
			->get('app_settings')
			->result_array();

		$settings = $this->defaults;
		foreach ($rows as $row) {
			$key = (string) $row['setting_key'];
			if (array_key_exists($key, $settings)) {
				$settings[$key] = (string) $row['setting_value'];
			}
		}
		return $settings;
	}

	public function get_smtp_config()
	{
		$settings = $this->get_letterhead();
		$host = trim((string) $settings['smtp_host']);
		$user = trim((string) $settings['smtp_user']);
		$pass = trim((string) $settings['smtp_pass']);
		if ($host === '' || $user === '' || $pass === '') {
			return NULL;
		}

		$crypto = strtolower(trim((string) $settings['smtp_crypto']));
		if (!in_array($crypto, array('tls', 'ssl', ''), TRUE)) {
			$crypto = 'tls';
		}

		return array(
			'protocol' => 'smtp',
			'smtp_host' => $host,
			'smtp_port' => (int) $settings['smtp_port'] > 0 ? (int) $settings['smtp_port'] : 587,
			'smtp_user' => $user,
			'smtp_pass' => $pass,
			'smtp_crypto' => $crypto === '' ? NULL : $crypto,
			'smtp_timeout' => 20,
			'mailtype' => 'html',
			'charset' => 'utf-8',
			'newline' => "\r\n",
			'crlf' => "\r\n",
			'from_email' => trim((string) $settings['smtp_from_email']) !== '' ? trim((string) $settings['smtp_from_email']) : $user,
			'from_name' => trim((string) $settings['smtp_from_name']) !== '' ? trim((string) $settings['smtp_from_name']) : 'Alaza Support',
		);
	}

	public function save_letterhead($data)
	{
		$this->ensure_schema();
		foreach ($this->defaults as $key => $default_value) {
			if (!array_key_exists($key, $data)) {
				continue;
			}
			$value = trim((string) $data[$key]);
			$exists = $this->db_support->where('setting_key', $key)->count_all_results('app_settings') > 0;
			if ($exists) {
				$this->db_support->where('setting_key', $key)->update('app_settings', array(
					'setting_value' => $value,
					'updated_at' => date('Y-m-d H:i:s'),
				));
			} else {
				$this->db_support->insert('app_settings', array(
					'setting_key' => $key,
					'setting_value' => $value,
					'updated_at' => date('Y-m-d H:i:s'),
				));
			}
		}
	}

	private function ensure_schema()
	{
		$this->db_support->query("
			CREATE TABLE IF NOT EXISTS `app_settings` (
				`id` INT NOT NULL AUTO_INCREMENT,
				`setting_key` VARCHAR(100) NOT NULL,
				`setting_value` TEXT DEFAULT NULL,
				`updated_at` DATETIME DEFAULT NULL,
				PRIMARY KEY (`id`),
				UNIQUE KEY `uniq_setting_key` (`setting_key`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
		");
	}
}

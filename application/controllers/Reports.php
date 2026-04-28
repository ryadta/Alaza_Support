<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @property Ticket_model $ticket_model
 * @property Setting_model $setting_model
 * @property CI_Email $email
 */
class Reports extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->require_admin();
		$this->load->model('Ticket_model', 'ticket_model');
		$this->load->model('Setting_model', 'setting_model');
	}

	public function index()
	{
		$data = $this->build_report_data();
		$view_data = array(
			'title' => 'Laporan',
			'user' => $this->current_user(),
			'selected_start_date' => $data['selected_start_date'],
			'selected_end_date' => $data['selected_end_date'],
			'top_categories' => $data['top_categories'],
			'monthly_counts' => $data['monthly_counts'],
			'summary' => $data['summary'],
			'total_period' => $data['total_period'],
		);
		$this->load->view('admin/reports', $view_data);
	}

	public function export($format = '')
	{
		$format = strtolower(trim((string) $format));
		$data = $this->build_report_data();
		$settings = $this->setting_model->get_letterhead();
		$export_data = array(
			'title' => 'Laporan Tiket',
			'selected_start_date' => $data['selected_start_date'],
			'selected_end_date' => $data['selected_end_date'],
			'top_categories' => $data['top_categories'],
			'monthly_counts' => $data['monthly_counts'],
			'summary' => $data['summary'],
			'total_period' => $data['total_period'],
			'generated_at' => date('d-m-Y H:i:s'),
			'organization_name' => $settings['org_name'],
			'organization_address' => $settings['org_address'],
			'organization_phone' => $settings['org_phone'],
			'organization_email' => $settings['org_email'],
			'organization_website' => $settings['org_website'],
			'organization_logo' => $settings['org_logo_path'],
		);

		if ($format === 'excel') {
			$filename = 'laporan-tiket-'.$data['selected_start_date'].'_sd_'.$data['selected_end_date'].'.xls';
			header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
			header('Content-Disposition: attachment; filename="'.$filename.'"');
			$this->load->view('admin/reports_excel', $export_data);
			return;
		}

		if ($format === 'pdf') {
			$autoload_path = FCPATH.'vendor/autoload.php';
			if (!class_exists('\Dompdf\Dompdf') && file_exists($autoload_path)) {
				require_once $autoload_path;
			}

			if (!class_exists('\Dompdf\Dompdf')) {
				show_error('Library PDF tidak ditemukan. Jalankan "composer install" terlebih dahulu.', 500);
				return;
			}

			$html = $this->load->view('admin/reports_pdf', $export_data, TRUE);
			$dompdf = new \Dompdf\Dompdf(array('isRemoteEnabled' => TRUE));
			$dompdf->loadHtml($html);
			$dompdf->setPaper('A4', 'portrait');
			$dompdf->render();
			$dompdf->stream('laporan-tiket-'.$data['selected_start_date'].'_sd_'.$data['selected_end_date'].'.pdf', array('Attachment' => TRUE));
			return;
		}

		show_404();
	}

	public function send_email()
	{
		if ($this->input->method(TRUE) !== 'POST') {
			redirect('admin/reports');
			return;
		}

		$data = $this->build_report_data();
		$to = trim((string) $this->input->post('email_to', TRUE));
		$format = strtolower(trim((string) $this->input->post('format', TRUE)));
		if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
			$this->session->set_flashdata('error', 'Email tujuan tidak valid.');
			redirect('admin/reports?start_date='.rawurlencode($data['selected_start_date']).'&end_date='.rawurlencode($data['selected_end_date']));
			return;
		}
		if (!in_array($format, array('pdf', 'excel'), TRUE)) {
			$format = 'pdf';
		}

		$settings = $this->setting_model->get_letterhead();
		$smtp = $this->setting_model->get_smtp_config();
		if (!$smtp) {
			$this->session->set_flashdata('error', 'SMTP belum dikonfigurasi. Lengkapi di menu Pengaturan.');
			redirect('admin/reports?start_date='.rawurlencode($data['selected_start_date']).'&end_date='.rawurlencode($data['selected_end_date']));
			return;
		}

		$export_data = array(
			'title' => 'Laporan Tiket',
			'selected_start_date' => $data['selected_start_date'],
			'selected_end_date' => $data['selected_end_date'],
			'top_categories' => $data['top_categories'],
			'monthly_counts' => $data['monthly_counts'],
			'summary' => $data['summary'],
			'total_period' => $data['total_period'],
			'generated_at' => date('d-m-Y H:i:s'),
			'organization_name' => $settings['org_name'],
			'organization_address' => $settings['org_address'],
			'organization_phone' => $settings['org_phone'],
			'organization_email' => $settings['org_email'],
			'organization_website' => $settings['org_website'],
			'organization_logo' => $settings['org_logo_path'],
		);

		$basename = 'laporan-tiket-'.$data['selected_start_date'].'_sd_'.$data['selected_end_date'];
		if ($format === 'excel') {
			$attachment_data = $this->load->view('admin/reports_excel', $export_data, TRUE);
			$filename = $basename.'.xls';
			$mime = 'application/vnd.ms-excel';
		} else {
			$attachment_data = $this->build_pdf_output($export_data);
			if ($attachment_data === '') {
				$this->session->set_flashdata('error', 'Gagal membuat PDF. Pastikan Dompdf terpasang.');
				redirect('admin/reports?start_date='.rawurlencode($data['selected_start_date']).'&end_date='.rawurlencode($data['selected_end_date']));
				return;
			}
			$filename = $basename.'.pdf';
			$mime = 'application/pdf';
		}

		$mail_config = array(
			'protocol' => $smtp['protocol'],
			'smtp_host' => $smtp['smtp_host'],
			'smtp_port' => $smtp['smtp_port'],
			'smtp_user' => $smtp['smtp_user'],
			'smtp_pass' => $smtp['smtp_pass'],
			'smtp_timeout' => $smtp['smtp_timeout'],
			'charset' => $smtp['charset'],
			'mailtype' => $smtp['mailtype'],
			'newline' => $smtp['newline'],
			'crlf' => $smtp['crlf'],
		);
		if (!empty($smtp['smtp_crypto'])) {
			$mail_config['smtp_crypto'] = $smtp['smtp_crypto'];
		}

		$this->load->library('email', $mail_config);
		$this->email->clear(TRUE);
		$this->email->from($smtp['from_email'], $smtp['from_name']);
		$this->email->to($to);
		$this->email->subject('Laporan Tiket '.$data['selected_start_date'].' s/d '.$data['selected_end_date']);
		$this->email->message('<p>Terlampir laporan tiket format '.strtoupper($format).'.</p>');
		$this->email->attach($attachment_data, 'attachment', $filename, $mime);

		if ($this->email->send()) {
			$this->session->set_flashdata('success', 'Laporan berhasil dikirim ke email.');
			$this->session->set_flashdata('report_email_success', 'Email laporan berhasil dikirim ke '.$to.'.');
		} else {
			$this->session->set_flashdata('error', 'Gagal mengirim email laporan. Cek pengaturan SMTP.');
			$this->session->set_flashdata('report_email_error', 'Pengiriman email laporan gagal. Silakan cek SMTP Host, Port, User, Password, dan Crypto.');
		}
		redirect('admin/reports?start_date='.rawurlencode($data['selected_start_date']).'&end_date='.rawurlencode($data['selected_end_date']));
	}

	private function build_report_data()
	{
		$today = date('Y-m-d');
		$default_start = date('Y-m-d', strtotime('-6 months', strtotime($today)));
		$start_date = trim((string) $this->input->get('start_date', TRUE));
		$end_date = trim((string) $this->input->get('end_date', TRUE));

		$is_valid_start = (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $start_date);
		$is_valid_end = (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $end_date);

		if (!$is_valid_start) {
			$start_date = $default_start;
		}
		if (!$is_valid_end) {
			$end_date = $today;
		}
		if (strtotime($start_date) > strtotime($end_date)) {
			$tmp = $start_date;
			$start_date = $end_date;
			$end_date = $tmp;
		}

		$top_categories = $this->ticket_model->get_top_categories(10, $start_date, $end_date);
		$monthly_counts = $this->ticket_model->get_monthly_ticket_counts($start_date, $end_date);
		$summary = $this->ticket_model->get_dashboard_summary();

		$total_period = 0;
		foreach ($monthly_counts as $row) {
			$total_period += (int) $row['total'];
		}

		return array(
			'selected_start_date' => $start_date,
			'selected_end_date' => $end_date,
			'top_categories' => $top_categories,
			'monthly_counts' => $monthly_counts,
			'summary' => $summary,
			'total_period' => $total_period,
		);
	}

	private function build_pdf_output($export_data)
	{
		$autoload_path = FCPATH.'vendor/autoload.php';
		if (!class_exists('\Dompdf\Dompdf') && file_exists($autoload_path)) {
			require_once $autoload_path;
		}
		if (!class_exists('\Dompdf\Dompdf')) {
			return '';
		}

		$html = $this->load->view('admin/reports_pdf', $export_data, TRUE);
		$dompdf = new \Dompdf\Dompdf(array('isRemoteEnabled' => TRUE));
		$dompdf->loadHtml($html);
		$dompdf->setPaper('A4', 'portrait');
		$dompdf->render();
		return $dompdf->output();
	}
}

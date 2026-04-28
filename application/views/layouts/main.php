<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('partials/header', array('title' => $title, 'user' => $user)); ?>
<?php $this->load->view($content_view, isset($content_data) ? $content_data : array()); ?>
<?php $this->load->view('partials/footer'); ?>

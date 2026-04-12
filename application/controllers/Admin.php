<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('select_model');
		$this->load->model('create_model');
		if(empty($this->session->userdata('admin_user_data'))){
			redirect('/admin_login');
		}
	}

	public function index()
	{
		$data = array();
		$data['title'] = 'Dashboard';
		$data['body'] = $this->load->view('admin/dashboard', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}
	
	public function manage_user()
	{
		$data = array();
		$data['title'] = 'Manage User';
		$data['all_users'] = $this->select_model->get_all_users();
		$data['body'] = $this->load->view('admin/manage_user/manage_user', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function remove_user() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM users WHERE id='{$id}'");
		$this->session->set_flashdata('msg', 'User deleted successfully');
		redirect('admin/manage_user');
	}

	public function manage_category()
	{
		$data = array();
		$data['title'] = 'Manage Category';
		$data['category'] = $this->db->query("SELECT * FROM category")->result();
		$data['body'] = $this->load->view('admin/manage_category/manage_category', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_category()
	{
		$data = array(
			'category_name' => $this->input->post('category_name')
		);

		// dublicate check
		$cat_name = strtolower($this->input->post('category_name'));
		$chk_data = $this->db->query("SELECT * FROM category WHERE LOWER(`category_name`)='{$cat_name}'")->row();
		if(count($chk_data)) {
			$this->session->set_flashdata('error', 'Duplicate category detected');
			redirect('admin/manage_category');
		}
		
		$this->db->insert('category', $data);
		$this->session->set_flashdata('msg', 'Category Created Successfully...');
		redirect('admin/manage_category');
	}

	public function edit_category()
	{
		$category_name = $this->input->post('edit_category_name');
		$category_id = $this->input->post('edit_category_id');
		$data = array(
			'category_name' => $this->input->post('edit_category_name')
		);

		// dublicate check
		$cat_name = strtolower($this->input->post('edit_category_name'));
		$chk_data = $this->db->query("SELECT * FROM category WHERE LOWER(`category_name`)='{$cat_name}'")->row();
		if(count($chk_data)) {
			$this->session->set_flashdata('error', 'Duplicate category detected');
			redirect('admin/manage_category');
		}
		
		$this->db->query("UPDATE category SET category_name='{$category_name}' WHERE id='{$category_id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Category Updated Successfully...');
		redirect('admin/manage_category');
	}

	public function create_word()
	{
		$data = array(
			'word_name' => strtolower($this->input->post('word_name')),
			'created_at' => now()
		);

		// dublicate check
		$word_name = strtolower($this->input->post('word_name'));
		$chk_data = $this->db->query("SELECT * FROM words WHERE LOWER(`word_name`)='{$word_name}'")->row();
		if(count($chk_data)) {
			$this->session->set_flashdata('error', 'Duplicate word detected');
			redirect('admin/manage_words');
		}
		
		$this->db->insert('words', $data);
		$this->session->set_flashdata('msg', 'Word Created Successfully...');
		redirect('admin/manage_words');
	}

	public function manage_adsense() {
		$data = array();
		$data['title'] = "Manage Adsense";

		if($this->input->post('submit')) {
			if(empty($this->input->post('link_url_1')) || empty($this->input->post('link_url_2'))) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect('admin/manage_adsense');
			}

			$this->db->query("UPDATE adsense SET link_url='{$this->input->post('link_url_1')}' WHERE id=1");
			$this->db->query("UPDATE adsense SET link_url='{$this->input->post('link_url_2')}' WHERE id=2");
			$this->session->set_flashdata('msg', 'Link updated successfully');
			redirect('admin/manage_adsense');
		}

		$data['body'] = $this->load->view('admin/additional/manage_adsense', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function manage_sponsor() {
		$data = array();
		$data['title'] = "Manage Sponsor";
		$data['get_data'] = $this->db->query("SELECT * FROM sponsor_data")->result();
		$data['body'] = $this->load->view('admin/additional/manage_sponsor', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_sponsor() {
		$data = array();
		$data['title'] = "Create Sponsor";
		$data['all_survey'] = $this->db->query("SELECT * FROM survey")->result();

		if($this->input->post('submit')) {
			$survey_id = $this->input->post('survey_id');
			$sponsor_title = $this->input->post('sponsor_title');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/create_sponsor/';

			if(!$upload || empty($sponsor_title)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/sponsor/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : "";

	        $papana = array(
	        	'survey_id'		=> $survey_id,
	        	'sponsor_title' => $sponsor_title,
	        	'upload_file'	=> $attachment,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('sponsor_data', $papana);
			$this->session->set_flashdata('msg', 'Sponsor created successfully');
			redirect('admin/manage_sponsor');
			
		}
		
		$data['body'] = $this->load->view('admin/additional/create_sponsor', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_sponsor() {
		$id = $this->uri->segment(3);
		$data = array();
		$data['title'] = "Create Sponsor";
		$data['get_data'] = $this->db->query("SELECT * FROM sponsor_data WHERE id='{$id}'")->row();
		$data['all_survey'] = $this->db->query("SELECT * FROM survey")->result();

		if($this->input->post('submit')) {
			$sponsor_title = $this->input->post('sponsor_title');
			$survey_id = $this->input->post('survey_id');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/edit_sponsor/'.$id;

			if(empty($sponsor_title)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/sponsor/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['get_data']->upload_file;

	        $papana = array(
	        	'survey_id'		=> $survey_id,
	        	'sponsor_title' => $sponsor_title,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('sponsor_data', $papana);
			$this->session->set_flashdata('msg', 'Sponsor updated successfully');
			redirect('admin/manage_sponsor');
			
		}

		$data['body'] = $this->load->view('admin/additional/edit_sponsor', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_sponsor() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM sponsor_data WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Sponsor deleted successfully');
		redirect('admin/manage_sponsor');
	}

	public function paypal_settings() {
		$data = array();
		$data['title'] = "Paypal Settings";
		$data['get_record'] = $this->db->query("SELECT * FROM paypal_settings LIMIT 1")->row();

		if($this->input->post('submit')) {
			$paypal_url = $this->input->post('paypal_url');
			$business_email = $this->input->post('business_email');
			$currency = $this->input->post('currency');
			$return_url = $this->input->post('return_url');
			$red = 'admin/paypal_settings/';
			$id = $data['get_record']->id;

	        $papana = array(
	        	'paypal_url' => $paypal_url,
	        	'business_email' => $business_email,
	        	'currency' => $currency,
	        	'return_url' => $return_url
	        );

			$this->db->where('id', $id);
			$this->db->update('paypal_settings', $papana);
			$this->session->set_flashdata('msg', 'Settings updated successfully');
			redirect('admin/paypal_settings');
			
		}
		
		$data['body'] = $this->load->view('admin/additional/paypal_settings', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function manage_flag_questions() {
		$data = array();
		$data['title'] = 'Flag Questions';
		$data['all_cat'] = $this->db->query("SELECT * FROM category")->result();
		$data['get_record'] = $this->db->query("SELECT * FROM user_questions WHERE status=0")->result();
		$data['body'] = $this->load->view('admin/manage_question/manage_flag_questions', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function change_category() {
		$this->db->query("UPDATE user_questions SET category_id='{$this->input->post('category_name')}' WHERE id='{$this->input->post('question_id')}'");
		$this->session->set_flashdata('msg', 'Question category changed Successfully');
		redirect('admin/manage_flag_questions');
	}

	public function question_flag_details() {
		$question_id = $this->uri->segment(3);
		$data = array();
		$data['title'] = 'Flag Questions';
		$data['get_record'] = $this->db->query("SELECT * FROM question_report_data WHERE question_id='{$question_id}'")->result();
		$data['body'] = $this->load->view('admin/manage_question/question_flag_details', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function update_question_flag_status() {
		$id = $this->uri->segment(4);
		$this->db->query("UPDATE user_questions SET status=1 WHERE id='{$id}'");
		$this->db->query("DELETE FROM question_report_data WHERE question_id='{$id}'");
		$this->session->set_flashdata('msg', 'Question activated Successfully');
		redirect('admin/manage_flag_questions');
	}

	public function delete_question_flag() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM user_questions WHERE id='{$id}'");
		$this->db->query("DELETE FROM question_report_data WHERE question_id='{$id}'");
		$this->session->set_flashdata('msg', 'Question deleted Successfully');
		redirect('admin/manage_flag_questions');
	}
	
	public function manage_survey()
	{
		$data = array();
		$data['title'] = 'Manage Survey';
		// $data['all_survey'] = $this->select_model->get_all_survey();
		$data['all_survey'] = $this->db->query("SELECT * FROM survey ORDER BY id DESC")->result();
		$data['body'] = $this->load->view('admin/manage_question/manage_survey', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}
	
	public function manage_question_set()
	{
		$data = array();
		$data['title'] = 'Manage Question Set';
		$data['all_survey'] = $this->select_model->get_all_survey();
		// dd($data['all_survey']);
		$data['body'] = $this->load->view('admin/manage_question/manage_question_set', $data, TRUE); 
		$this->load->view('admin/common/admin_master', $data);
	}

	public function manage_questions()
	{
		$data = array();
		$data['title'] = 'Manage Question Set';
		$data['all_survey'] = $this->select_model->get_all_survey();
		$data['get_record'] = $this->db->query("SELECT * FROM question_bank")->result();
		$data['body'] = $this->load->view('admin/manage_question/manage_questions', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}
	
	public function manage_advertisement()
	{
		$data = array();
		$data['title'] = 'Manage Advertisement';
		$data['all_advertisement'] = $this->select_model->get_all_advertisement();
		// dd($data);
		$data['body'] = $this->load->view('admin/advertisement/manage_advertisement', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function manage_words() {
		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM words")->result();
		$data['body'] = $this->load->view('admin/advertisement/manage_words', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_add() {
		$data = array();
		$data['category'] = $this->db->query("SELECT * FROM category")->result();

		if($this->input->post('submit')) {

			/*$name = $this->input->post('name');
			$company_name = $this->input->post('company_name');
			$phone = $this->input->post('phone');
			$email = $this->input->post('email');
			$url = $this->input->post('url');*/

			$add_type = $this->input->post('add_type'); // -- conditional
			if($add_type == "bannerad") {
				if(!$_FILES['upload_file']['name']) {
					$this->session->set_flashdata('error', 'Your select banner add, so you must upload a banner file.');
					redirect('create_add');
					return;
				}
			}

			$name_of_advertiser = $this->input->post('name_of_advertiser');
			$advertiser_company = $this->input->post('advertiser_company');
			$add_description = $this->input->post('add_description');
			$add_website = $this->input->post('add_website'); // -- conditional

			$add_space = implode(",", $this->input->post('add_space'));
			$selectcat = implode(",", $this->input->post('selectcat'));
			$addurarion = $this->input->post('addurarion');
			$add_expire_date = date("Y-m-d", strtotime("+ $addurarion"));
			// dd($add_expire_date);

			$is_ann = ($this->input->post('is_ann')) ? $this->input->post('is_ann') : 0;
			$upload = $_FILES['upload_file']['name'];
			$red = 'create_add/';
	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/advertisement/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : "";

			if($add_type == "bannerad") {
				$data = array(
					'name' => 'Admin',
					'company_name' => 'Admin',
					/*'phone' => $phone,
					'email' => $email,
					'url' => $url,*/
					'add_type' => $add_type,
					'name_of_advertiser' => $name_of_advertiser,
					'advertiser_company' => $advertiser_company,
					'add_description' => $add_description,
					'add_website' => $add_website,
					'add_space' => $add_space,
					'selectcat' => $selectcat,
					'addurarion' => $addurarion,
					'add_expire_date' => $add_expire_date,
					'attachment' => $attachment
				);
			}
			else if($add_type == "textonly") {
				$data = array(
					'name' => 'Admin',
					'company_name' => 'Admin',
					/*'phone' => $phone,
					'email' => $email,
					'url' => $url,*/
					'add_type' => $add_type,
					'name_of_advertiser' => $name_of_advertiser,
					'advertiser_company' => $advertiser_company,
					'add_description' => $add_description,
					'add_website' => $add_website,
					'add_space' => $add_space,
					'selectcat' => $selectcat,
					'addurarion' => $addurarion,
					'add_expire_date' => $add_expire_date,
					'attachment' => $attachment
				);
			}
			$this->create_model->insert_to_advertisement($data);
			$this->session->set_flashdata('msg', 'Advertise request created Successfully');
			redirect($red);

		}

		$data['body'] = $this->load->view('admin/advertisement/create_add', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}
	
	public function delete_ad($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('advertisement');
		
		redirect('admin/manage_advertisement');
	}
	
	public function manage_advertisement_price()
	{
		$data = array();
		$data['title'] = 'Manage Advertisement Price';
		$data['body'] = $this->load->view('admin/advertisement/manage_add_price', $data, TRUE); 
		$this->load->view('admin/common/admin_master', $data);
	}

	public function manage_winners()
	{
		$data = array();
		$data['title'] = 'Manage Result';
		$data['all_winners'] = $this->select_model->select_winners(1);
		$data['body'] = $this->load->view('admin/result/manage_winners', $data, TRUE); 
		$this->load->view('admin/common/admin_master', $data);
	}

	public function view_questions() {
		$data = array();
		$id = $this->uri->segment(2);
		$data['get_record'] = $this->db->query("SELECT * FROM question_bank WHERE SURVEY_ID='{$id}'")->result();
		$data['survey_id'] = $id;
		$data['survey_data'] = $this->db->query("SELECT * FROM survey WHERE id='{$id}'")->row();
		$data['body'] = $this->load->view('admin/manage_question/view_questions', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function view_winners() {
		$data = array();
		$survey_id = $this->uri->segment(2);
		$data['get_record'] = $this->db->query("SELECT u.username, u.email, e.* FROM exam AS e INNER JOIN users AS u ON e.USER_ID=u.id WHERE e.SURVEY_ID='{$survey_id}' ORDER BY e.MARK_OBTAINED DESC, e.TIME_END ASC LIMIT 3")->result();
		$data['survey_data'] = $this->db->query("SELECT * FROM survey WHERE id='{$survey_id}'")->row();
		$data['survey_id'] = $survey_id;
		$data['body'] = $this->load->view('admin/manage_question/view_winners', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function update_text_pricing() {

		$data_1 = array(
			'id' => 1,
			'_15_days' 		=> $this->input->post('_15_days_home_page'),
			'_30_days'		=> $this->input->post('_30_days_home_page'),
			'_60_days'		=> $this->input->post('_60_days_home_page'),
			'_90_days'		=> $this->input->post('_90_days_home_page'),
			'created_at'	=> now()
		);
		$data_2 = array(
			'id' => 2,
			'_15_days' 		=> $this->input->post('_15_days_most_active_questions'),
			'_30_days'		=> $this->input->post('_30_days_most_active_questions'),
			'_60_days'		=> $this->input->post('_60_days_most_active_questions'),
			'_90_days'		=> $this->input->post('_90_days_most_active_questions'),
			'created_at'	=> now()
		);

		$data_3 = array(
			'id' => 3,
			'_15_days' 		=> $this->input->post('_15_days_unanswered_questions'),
			'_30_days'		=> $this->input->post('_30_days_unanswered_questions'),
			'_60_days'		=> $this->input->post('_60_days_unanswered_questions'),
			'_90_days'		=> $this->input->post('_90_days_unanswered_questions'),
			'created_at'	=> now()
		);

		$this->db->where('id', $data_1['id']);
		$this->db->update('text_page_price', $data_1);
		$this->db->where('id', $data_2['id']);
		$this->db->update('text_page_price', $data_2);
		$this->db->where('id', $data_3['id']);
		$this->db->update('text_page_price', $data_3);
		$this->session->set_flashdata('msg', 'Text page pricing updated successfully');
		redirect('admin/manage_advertisement_price');

	}

	public function update_banner_pricing() {

		$data_1 = array(
			'id' => 1,
			'_15_days' 		=> $this->input->post('_15_days_home_page'),
			'_30_days'		=> $this->input->post('_30_days_home_page'),
			'_60_days'		=> $this->input->post('_60_days_home_page'),
			'_90_days'		=> $this->input->post('_90_days_home_page'),
			'created_at'	=> now()
		);
		$data_2 = array(
			'id' => 2,
			'_15_days' 		=> $this->input->post('_15_days_most_active_questions'),
			'_30_days'		=> $this->input->post('_30_days_most_active_questions'),
			'_60_days'		=> $this->input->post('_60_days_most_active_questions'),
			'_90_days'		=> $this->input->post('_90_days_most_active_questions'),
			'created_at'	=> now()
		);

		$data_3 = array(
			'id' => 3,
			'_15_days' 		=> $this->input->post('_15_days_unanswered_questions'),
			'_30_days'		=> $this->input->post('_30_days_unanswered_questions'),
			'_60_days'		=> $this->input->post('_60_days_unanswered_questions'),
			'_90_days'		=> $this->input->post('_90_days_unanswered_questions'),
			'created_at'	=> now()
		);

		$this->db->where('id', $data_1['id']);
		$this->db->update('banner_page_price', $data_1);
		$this->db->where('id', $data_2['id']);
		$this->db->update('banner_page_price', $data_2);
		$this->db->where('id', $data_3['id']);
		$this->db->update('banner_page_price', $data_3);
		$this->session->set_flashdata('msg', 'Banner page pricing updated successfully');
		redirect('admin/manage_advertisement_price');

	}

	public function manage_user_questions() {
		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM user_questions")->result();

		if($this->input->post('submit')) {
			$question = $this->input->post('question');
			$ip_address = $this->input->post('ip_address');

			if($question && $ip_address) {
				$data['get_record'] = $this->db->query("SELECT * FROM user_questions WHERE question_desc LIKE '%{$question}%' AND user_ip='{$ip_address}'")->result();
			}
			else if($question) {
				$data['get_record'] = $this->db->query("SELECT * FROM user_questions WHERE question_desc LIKE '%{$question}%'")->result();
			}
			else if($ip_address) {
				$data['get_record'] = $this->db->query("SELECT * FROM user_questions WHERE user_ip='{$ip_address}'")->result();
			}
		}
		$data['body'] = $this->load->view('admin/additional/manage_user_questions', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);	

	}

	public function manage_user_answers() {

		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM user_answer")->result();

		if($this->input->post('submit')) {
			$answer = $this->input->post('answer');
			$ip_address = $this->input->post('ip_address');

			if($answer && $ip_address) {
				$data['get_record'] = $this->db->query("SELECT * FROM user_answer WHERE answer LIKE '%{$answer}%' AND user_ip='{$ip_address}'")->result();
			}
			else if($answer) {
				$data['get_record'] = $this->db->query("SELECT * FROM user_answer WHERE answer LIKE '%{$answer}%'")->result();
			}
			else if($ip_address) {
				$data['get_record'] = $this->db->query("SELECT * FROM user_answer WHERE user_ip='{$ip_address}'")->result();
			}
		}
		$data['body'] = $this->load->view('admin/additional/manage_user_answers', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);	

	}

	// signals
	public function manage_signals() {
		$data = array();
		$data['title'] = "Manage Signals";
		$data['get_data'] = $this->db->query("SELECT * FROM signals")->result();
		$data['body'] = $this->load->view('admin/signals/manage_signals', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_signals() {

		$data = array();
		$data['title'] = "Create Signals";
		// $data['get_record'] = $this->db->query("SELECT * FROM currency WHERE currency_name NOT IN(SELECT currency_name FROM signals)")->result();
		$data['get_record'] = $this->db->query("SELECT * FROM currency")->result();

		if($this->input->post('submit')) {
			$currency_name = $this->input->post('currency_name');
			$description = $this->input->post('description');
			$signal_direction = $this->input->post('signal_color');
			$signal_value = $this->input->post('signal_value');
			$entry_price = $this->input->post('entry_price');
			$stop_loss = $this->input->post('stop_loss');
			$take_profit = $this->input->post('take_profit');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/create_signals/';

			/*if(!$upload || empty($signal_direction) || empty($signal_value)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}*/

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/signals/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : "";

	        $created_at = now();
	        $papana = array(
	        	'currency_name'		=> $currency_name,
	        	'description' => $description,
	        	'signal_value' => $signal_value,
	        	'entry_price' => $entry_price,
	        	'stop_loss' => $stop_loss,
	        	'take_profit' => $take_profit,
	        	'signal_color' => $signal_direction,
	        	'upload_file'	=> $attachment,
	        	'created_at'	=> now(),
	        	'status'		=> $this->input->post('status')
	        );
	        $this->db->insert('signals', $papana);


	        // -- mail start
	        $logo = base_url() . 'assets/web/images/logo.png';
	        $url = base_url();
	        $signal_color = ($signal_direction=='BUY') ? "green" : "red";

	        $all_signals = $this->db->query("SELECT u.email FROM user_signals as us INNER JOIN users as u on u.id=us.user_id WHERE us.signal_id='{$currency_name}'")->result();

	        foreach($all_signals as $val) {

		$html =<<< HTML_MESSAGE

<html>
<head>
<title></title>
</head>
<body style="font-family: 'Open Sans', sans-serif; font-size: 16px;	line-height: 26px;	color: #666;">
	<div class="template-wrapper" style="padding: 100px 0;">
		<div class="email-template" style="	max-width: 700px; padding: 30px; margin: 0 auto;">
			<div class="template-logo" style="margin-bottom: 20px; background: #00584d; padding: 10px;">
				<a href="#" style="display: inline-block; background: #00584d">
					<img src="{$logo}" alt="" style="width: 180px;">
				</a>
			</div>

			<div class="template-contant">
				<a href="" class="closed" style="color: #222; font-weight: 700;	font-size: 18px; text-decoration: underline !important;	position: relative;	display: inline-block;	padding-bottom: 5px; text-decoration: none;	margin-bottom: 10px;">{$signal_value}</a>
				
				<ul class="email-info" style="margin-bottom: 20px; padding: 0; list-style: none;">
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Asset: <span style="margin-left: 10px; font-weight: 500;">{$currency_name}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Time: <span style="margin-left: 10px; font-weight: 500;">{$created_at}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Action: <span style="margin-left: 10px; font-weight: 500;color:{$signal_color}">{$signal_direction}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Entry Price: <span style="margin-left: 10px;	font-weight: 500;">{$entry_price}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Stop Loss: <span style="margin-left: 10px; font-weight: 500;">{$stop_loss}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Take Profit: <span style="margin-left: 10px;	font-weight: 500;">{$take_profit}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Status: <span style="margin-left: 10px;	font-weight: 500;">{$this->input->post('status')}</span></li>
				</ul>

				<a href="{$url}" class="see-template" style="color: #ff8623;	font-weight: 700;font-size: 20px; position: relative;	display: inline-block;padding-bottom: 5px;text-decoration: underline !important; margin-bottom: 10px;">See All Active Forex Signals here >></a>
				

				<div class="regards">
					<p style="color: #545454">
						Our success depends on your success,<br>
						Born2trading Team
					</p>
				</div><!-- /.regards -->
			</div><!-- /.template-contant -->

			<div class="email-footer" style="color: #444;  font-size: 12px;  text-align: center; line-height: 18px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">

				<p>
					Trading spot foreign currencies (“forex”), indices, commodities or futures contract is not appropriate for all investors, 
					and the risks of trading can be substantial. You should carefully consider whether trading is right for you in light of your
					particular circumstances and financial resources. By acknowledging this statement and contracting for the services provided
					by Born2Trading.com (“B2T”), you acknowledge that you have not sought advice from B2T regarding the appropriateness of trading
					for you, and B2T has not provided any such advice to you.
				</p>

				<p>
					You agree and acknowledge further that the trading signals provided to you by B2T (trading signals) are not, and are not 
					intended to be, an offer or solicitation to enter into any trading transaction, or any type of trading or investment advice,
					recommendation or strategy. You acknowledge that it is solely your decision to determine which, if any, B2T trading signals 
					to use for trading (whether actual or simulated) at a Retail Foreign Exchange Dealer, Futures Commission Merchant or other 
					financial institution (collectively referred to as “Financial Institution”), and whether to send all, some, or none of the B2T
					trading signals to such Financial Institution for execution.
				</p>

				<p>
					You understand that past performance associated with any trading signals offered by B2T, whether actual, hypothetical or 
					historically “back-tested” is neither necessarily indicative of nor a guarantee of future performance or success.
				</p>

				<p>
					Trading B2T signals may result in the total loss of the funds that you deposit at a Financial Institution, and you may incur
					losses in excess of your deposits. Leverage can work against you as well as for you, and can lead to large losses as well as 
					gains. Moreover, funds held at such Financial Institution are typically not guaranteed or insured against misappropriation or
					the bankruptcy of the Financial Institution. You should only trade with funds that you can afford to lose.
				</p>

				<p>
					Based on the foregoing, you agree that you shall not seek to hold B2T responsible for any losses associated with any trading
					signals provided to you by B2T. In the event that any claims, suits, actions, damages, liabilities, obligations, losses, or
					expenses (including reasonable attorneys’ fees) arise out of or relate to the relationship between B2T and you, and/or any 
					trading signals provided by B2T to you, you agree to indemnify and hold B2T harmless therefrom.
				</p>

				<p class="text-center footer-text-st">
					THIS BRIEF STATEMENT CANNOT DISCLOSE ALL THE RISKS AND OTHER ASPECTS OF THE MARKETS. YOU SHOULD CONSULT WITH YOUR FINANCIAL
					ADVISOR PRIOR TO TRADING OF ANY MARKETS.
				</p>
			</div><!-- /.email-footer -->
		</div><!-- /.email-template -->


	</div><!-- /.template-wrapper -->
</body>
</html>
HTML_MESSAGE;

// $headers  = "From: Born2trading\r\n";
$headers  = 'From: trading-alerts@born2trading.com' . "\r\n";
$headers  .= 'Reply-To: trading-alerts@born2trading.com' . "\r\n";
$headers .= "Content-type: text/html\r\n";
			mail($val->email, "New Signal Alert", $html, $headers);

	        }
	        // -- mail end

			$this->session->set_flashdata('msg', 'Signals created successfully');
			redirect('admin/manage_signals');
			
		}
		
		$data['body'] = $this->load->view('admin/signals/create_signals', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_signals() {
		$id = $this->uri->segment(3);
		$data = array();
		$data['title'] = "Edit Signals";
		$data['get_data'] = $this->db->query("SELECT * FROM signals WHERE id='{$id}'")->row();
		$data['get_record'] = $this->db->query("SELECT * FROM currency")->result();

		if($this->input->post('submit')) {
			$currency_name = $this->input->post('currency_name');
			$description = $this->input->post('description');
			$signal_value = $this->input->post('signal_value');
			$entry_price = $this->input->post('entry_price');
			$stop_loss = $this->input->post('stop_loss');
			$take_profit = $this->input->post('take_profit');
			$signal_direction = $this->input->post('signal_color');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/edit_signals/'.$id;

			/*if(empty($signal_direction) || empty($signal_value)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}*/

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/signals/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['get_data']->upload_file;

	        $papana = array(
	        	'currency_name' => $currency_name,
	        	'description'		=> $description,
	        	'signal_value' => $signal_value,
	        	'entry_price' => $entry_price,
	        	'stop_loss' => $stop_loss,
	        	'take_profit' => $take_profit,
	        	'signal_color' => $signal_direction,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> $this->input->post('status')
	        );
			$this->db->where('id', $id);
			$this->db->update('signals', $papana);

	        // -- mail start
	        $logo = base_url() . 'assets/web/images/logo.png';
	        $url = base_url();
	        $signal_color = ($signal_direction=='BUY') ? "green" : "red";
	        $created_at = now();

	        $all_signals = $this->db->query("SELECT u.email FROM user_signals as us INNER JOIN users as u on u.id=us.user_id WHERE us.signal_id='{$currency_name}'")->result();

	        foreach($all_signals as $val) {

		$html =<<< HTML_MESSAGE

<html>
<head>
<title></title>
</head>
<body style="font-family: 'Open Sans', sans-serif; font-size: 16px;	line-height: 26px;	color: #666;">
	<div class="template-wrapper" style="padding: 100px 0;">
		<div class="email-template" style="	max-width: 700px; padding: 30px; margin: 0 auto;">
			<div class="template-logo" style="margin-bottom: 20px; background: #00584d; padding: 10px;">
				<a href="#" style="display: inline-block; background: #00584d">
					<img src="{$logo}" alt="" style="width: 180px;">
				</a>
			</div>

			<div class="template-contant">
				<a href="" class="closed" style="color: #222; font-weight: 700;	font-size: 18px; text-decoration: underline !important;	position: relative;	display: inline-block;	padding-bottom: 5px; text-decoration: none;	margin-bottom: 10px;">{$signal_value}</a>
				
				<ul class="email-info" style="margin-bottom: 20px; padding: 0; list-style: none;">
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Asset: <span style="margin-left: 10px; font-weight: 500;">{$currency_name}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Time: <span style="margin-left: 10px; font-weight: 500;">{$created_at}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Action: <span style="margin-left: 10px; font-weight: 500;color:{$signal_color}">{$signal_direction}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Entry Price: <span style="margin-left: 10px;	font-weight: 500;">{$entry_price}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Stop Loss: <span style="margin-left: 10px; font-weight: 500;">{$stop_loss}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Take Profit: <span style="margin-left: 10px;	font-weight: 500;">{$take_profit}</span></li>
					<li style="	line-height: 30px; font-weight: 600; color: #3a3a3a;">Status: <span style="margin-left: 10px;	font-weight: 500;">{$this->input->post('status')}</span></li>
				</ul>

				<a href="{$url}" class="see-template" style="color: #ff8623;	font-weight: 700;font-size: 20px; position: relative;	display: inline-block;padding-bottom: 5px;text-decoration: underline !important; margin-bottom: 10px;">See All Active Forex Signals here >></a>
				

				<div class="regards">
					<p style="color: #545454">
						Our success depends on your success,<br>
						Born2trading Team
					</p>
				</div><!-- /.regards -->
			</div><!-- /.template-contant -->

			<div class="email-footer" style="color: #444;  font-size: 12px;  text-align: center; line-height: 18px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee;">

				<p>
					Trading spot foreign currencies (“forex”), indices, commodities or futures contract is not appropriate for all investors, 
					and the risks of trading can be substantial. You should carefully consider whether trading is right for you in light of your
					particular circumstances and financial resources. By acknowledging this statement and contracting for the services provided
					by Born2Trading.com (“B2T”), you acknowledge that you have not sought advice from B2T regarding the appropriateness of trading
					for you, and B2T has not provided any such advice to you.
				</p>

				<p>
					You agree and acknowledge further that the trading signals provided to you by B2T (trading signals) are not, and are not 
					intended to be, an offer or solicitation to enter into any trading transaction, or any type of trading or investment advice,
					recommendation or strategy. You acknowledge that it is solely your decision to determine which, if any, B2T trading signals 
					to use for trading (whether actual or simulated) at a Retail Foreign Exchange Dealer, Futures Commission Merchant or other 
					financial institution (collectively referred to as “Financial Institution”), and whether to send all, some, or none of the B2T
					trading signals to such Financial Institution for execution.
				</p>

				<p>
					You understand that past performance associated with any trading signals offered by B2T, whether actual, hypothetical or 
					historically “back-tested” is neither necessarily indicative of nor a guarantee of future performance or success.
				</p>

				<p>
					Trading B2T signals may result in the total loss of the funds that you deposit at a Financial Institution, and you may incur
					losses in excess of your deposits. Leverage can work against you as well as for you, and can lead to large losses as well as 
					gains. Moreover, funds held at such Financial Institution are typically not guaranteed or insured against misappropriation or
					the bankruptcy of the Financial Institution. You should only trade with funds that you can afford to lose.
				</p>

				<p>
					Based on the foregoing, you agree that you shall not seek to hold B2T responsible for any losses associated with any trading
					signals provided to you by B2T. In the event that any claims, suits, actions, damages, liabilities, obligations, losses, or
					expenses (including reasonable attorneys’ fees) arise out of or relate to the relationship between B2T and you, and/or any 
					trading signals provided by B2T to you, you agree to indemnify and hold B2T harmless therefrom.
				</p>

				<p class="text-center footer-text-st">
					THIS BRIEF STATEMENT CANNOT DISCLOSE ALL THE RISKS AND OTHER ASPECTS OF THE MARKETS. YOU SHOULD CONSULT WITH YOUR FINANCIAL
					ADVISOR PRIOR TO TRADING OF ANY MARKETS.
				</p>
			</div><!-- /.email-footer -->
		</div><!-- /.email-template -->


	</div><!-- /.template-wrapper -->
</body>
</html>
HTML_MESSAGE;

			// $headers  = "From: Born2trading\r\n";
			$headers  = 'From: trading-alerts@born2trading.com' . "\r\n";
			$headers  .= 'Reply-To: trading-alerts@born2trading.com' . "\r\n";
			$headers .= "Content-type: text/html\r\n";
			mail($val->email, "{$currency_name} Updated", $html, $headers);

	        }
	        // -- mail end


			$this->session->set_flashdata('msg', 'Signals updated successfully');
			redirect('admin/manage_signals');
			
		}

		$data['body'] = $this->load->view('admin/signals/edit_signals', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_signals() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM signals WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Signal deleted successfully');
		redirect('admin/manage_signals');
	}

	// blogs
	public function manage_blogs() {
		$data = array();
		$data['title'] = "Manage Blogs";
		$data['get_data'] = $this->db->query("SELECT blogs.*, category.category_name FROM blogs INNER JOIN category ON category.id=blogs.category_id")->result();
		$data['body'] = $this->load->view('admin/blogs/manage_blogs', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_blog() {
		$data = array();
		$data['title'] = "Create Blog";
		$data['categories'] = $this->db->query("SELECT * FROM category WHERE status=1")->result();

		if($this->input->post('submit')) {
			$blog_name = $this->input->post('blog_name');
			$description = $this->input->post('description');
			$category_id = $this->input->post('category_id');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/create_blog/';

			/*if(!$upload || empty($description)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}*/

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/blogs/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : "";

	        $papana = array(
	        	'category_id' => $category_id,
	        	'blog_name'		=> $blog_name,
	        	'description' => $description,
	        	'upload_file'	=> $attachment,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('blogs', $papana);
			$this->session->set_flashdata('msg', 'Blogs created successfully');
			redirect('admin/manage_blogs');
			
		}
		
		$data['body'] = $this->load->view('admin/blogs/create_blog', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_blog() {
		$id = $this->uri->segment(3);
		$data = array();
		$data['title'] = "Edit Blog";
		$data['get_data'] = $this->db->query("SELECT blogs.*, category.category_name FROM blogs INNER JOIN category ON category.id=blogs.category_id WHERE blogs.id='{$id}'")->row();
		$data['categories'] = $this->db->query("SELECT * FROM category WHERE status=1")->result();
		// dd($data['get_data']);

		if($this->input->post('submit')) {
			$category_id = $this->input->post('category_id');
			$blog_name = $this->input->post('blog_name');
			$description = $this->input->post('description');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/edit_blog/'.$id;

			/*if(empty($blog_name) || empty($description)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}*/

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/blogs/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['get_data']->upload_file;

	        $papana = array(
	        	'category_id' => $category_id,
	        	'blog_name' => $blog_name,
	        	'description'		=> $description,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('blogs', $papana);
			$this->session->set_flashdata('msg', 'Blogs updated successfully');
			redirect('admin/manage_blogs');
			
		}

		$data['body'] = $this->load->view('admin/blogs/edit_blog', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_blog() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM blogs WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Blog deleted successfully');
		redirect('admin/manage_blogs');
	}

	public function privacy_policy() {
		$data = array();
		$data['get_data'] = $this->db->query("SELECT * FROM cms_pages WHERE page_type='privacy_policy'")->row();

		if($this->input->post('submit')) {

			$page_title = $this->input->post('page_title');
			$description = $this->input->post('description');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/privacy_policy';

			if(empty($page_title) || empty($description)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext =  strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/cms_pages/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['get_data']->upload_file;

	        $papana = array(
	        	'page_title' => $page_title,
	        	'description'		=> $description,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('page_type', 'privacy_policy');
			$this->db->update('cms_pages', $papana);
			$this->session->set_flashdata('msg', 'Page updated successfully');
			redirect('admin/privacy_policy');

		}

		$data['body'] = $this->load->view('admin/cms_pages/privacy_policy', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function terms_and_conditions() {

		$data = array();
		$data['get_data'] = $this->db->query("SELECT * FROM cms_pages WHERE page_type='terms_and_conditions'")->row();

		if($this->input->post('submit')) {

			$page_title = $this->input->post('page_title');
			$description = $this->input->post('description');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/terms_and_conditions';

			if(empty($page_title) || empty($description)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/cms_pages/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['get_data']->upload_file;

	        $papana = array(
	        	'page_title' => $page_title,
	        	'description'		=> $description,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('page_type', 'terms_and_conditions');
			$this->db->update('cms_pages', $papana);
			$this->session->set_flashdata('msg', 'Page updated successfully');
			redirect('admin/terms_and_conditions');

		}

		$data['body'] = $this->load->view('admin/cms_pages/terms_and_conditions', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function manage_broker_accounts() {
		$data = array();
		$edit_id = $this->uri->segment(2);
		// dd($edit_id);
		$data['get_data'] = $this->db->query("SELECT mba.*, u.username FROM manage_broker_accounts mba INNER JOIN users u ON u.id=mba.user_id")->result();
		$data['users'] = $this->db->query("SELECT * FROM users")->result();

		if($edit_id) {
			$data['get_record'] = $this->db->query("SELECT * FROM manage_broker_accounts WHERE id='{$edit_id}'")->row();
		}

		if($this->input->post('submit')) {

			$user_id = $this->input->post('user_id');
			$account_name = $this->input->post('account_name');
			$password = $this->input->post('password');
			$red = 'manage_broker_accounts';

			if(empty($user_id) || empty($account_name) || empty($password)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

			if($edit_id) {
		        $papana2 = array(
		        	'user_id' => $user_id,
		        	'account_name'		=> $account_name,
		        	'password'	=> $password,
		        	'created_at'	=> now(),
		        	'status'		=> 1
		        );
				$this->db->where('id', $edit_id);
				$this->db->update('manage_broker_accounts', $papana2);
				$this->session->set_flashdata('msg', 'Broker updated successfully');
			}
			else {
		        $papana = array(
		        	'user_id' => $user_id,
		        	'account_name'		=> $account_name,
		        	'password'	=> $password,
		        	'updated_at'	=> now(),
		        	'status'		=> 1
		        );
				$this->db->insert('manage_broker_accounts', $papana);
				$this->session->set_flashdata('msg', 'Broker updated successfully');
			}


			redirect('manage_broker_accounts');

		}

		$data['body'] = $this->load->view('admin/cms_pages/manage_broker_accounts', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	// subcriptions plans
	public function manage_plan() {
		$data = array();
		$data['title'] = "Manage Plans";
		$data['get_data'] = $this->db->query("SELECT * FROM subscription_plan")->result();
		$data['body'] = $this->load->view('admin/plan/manage_plan', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_plan() {
		$data = array();
		$data['title'] = "Create Plan";

		if($this->input->post('submit')) {
			$plan_name = $this->input->post('plan_name');
			$plan_value = $this->input->post('plan_value');
			$expire_days = $this->input->post('expire_days');
			$plan_description = $this->input->post('plan_description');

			if(empty($plan_name) || empty($plan_description) || empty($plan_value)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect('create_plan');
			}

	        $papana = array(
	        	'plan_name'		=> $plan_name,
	        	'plan_value'		=> $plan_value,
	        	'expire_days'		=> $expire_days,
	        	'plan_description' => $plan_description,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('subscription_plan', $papana);
			$this->session->set_flashdata('msg', 'Subscription plan created successfully');
			redirect('admin/manage_plan');
			
		}
		
		$data['body'] = $this->load->view('admin/plan/create_plan', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_plan() {
		$id = $this->uri->segment(2);
		// dd($id);
		$data = array();
		$data['title'] = "Edit Plan";
		$data['get_data'] = $this->db->query("SELECT * FROM subscription_plan WHERE id='{$id}'")->row();
		// dd($data['get_data']);

		if($this->input->post('submit')) {
			$plan_name = $this->input->post('plan_name');
			$plan_value = $this->input->post('plan_value');
			$expire_days = $this->input->post('expire_days');
			$plan_description = $this->input->post('plan_description');
			$red = 'edit_plan/'.$id;

			if(empty($plan_name) || empty($plan_description) || empty($plan_value)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        $papana = array(
	        	'plan_name' => $plan_name,
	        	'plan_value' => $plan_value,
	        	'expire_days' => $expire_days,
	        	'plan_description'		=> $plan_description,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('subscription_plan', $papana);
			$this->session->set_flashdata('msg', 'Subscription plan updated successfully');
			redirect('admin/manage_plan');
			
		}

		$data['body'] = $this->load->view('admin/plan/edit_plan', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_plan() {
		$id = $this->uri->segment(2);
		$this->db->query("DELETE FROM subscription_plan WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Plan deleted successfully');
		redirect('admin/manage_plan');
	}

	// faq
	public function manage_faq() {
		$data = array();
		$data['title'] = "Manage FAQ";
		$data['get_data'] = $this->db->query("SELECT * FROM faq")->result();
		$data['body'] = $this->load->view('admin/faq/manage_faq', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_faq() {
		$data = array();
		$data['title'] = "Create FAQ";

		if($this->input->post('submit')) {
			$question = $this->input->post('question');
			$answer = $this->input->post('answer');

			if(empty($question) || empty($answer)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect('create_faq');
			}

	        $papana = array(
	        	'question'		=> $question,
	        	'answer'		=> $answer,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('faq', $papana);
			$this->session->set_flashdata('msg', 'FAQ created successfully');
			redirect('admin/manage_faq');
			
		}
		
		$data['body'] = $this->load->view('admin/faq/create_faq', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_faq() {
		$id = $this->uri->segment(2);
		$data = array();
		$data['title'] = "Edit FAQ";
		$data['get_data'] = $this->db->query("SELECT * FROM faq WHERE id='{$id}'")->row();
		// dd($data['get_data']);

		if($this->input->post('submit')) {
			$question = $this->input->post('question');
			$answer = $this->input->post('answer');
			$red = 'edit_faq/'.$id;

			if(empty($question) || empty($answer)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        $papana = array(
	        	'question'		=> $question,
	        	'answer'		=> $answer,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('faq', $papana);
			$this->session->set_flashdata('msg', 'FAQ updated successfully');
			redirect('admin/manage_faq');
			
		}

		$data['body'] = $this->load->view('admin/faq/edit_faq', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_faq() {
		$id = $this->uri->segment(2);
		$this->db->query("DELETE FROM faq WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'FAQ deleted successfully');
		redirect('admin/manage_faq');
	}

	// testimonial
	public function manage_testimonial() {
		$data = array();
		$data['title'] = "Manage Testimonial";
		$data['get_data'] = $this->db->query("SELECT * FROM testimonial")->result();
		$data['body'] = $this->load->view('admin/testimonial/manage_testimonial', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_testimonial() {
		$data = array();
		$data['title'] = "Create Testimonial";

		if($this->input->post('submit')) {
			$author = $this->input->post('author');
			$description = $this->input->post('description');

			if(empty($author) || empty($description)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect('create_testimonial');
			}

	        $papana = array(
	        	'page_name'		=> $this->input->post('page_name'),
	        	'author'		=> $author,
	        	'description'		=> $description,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('testimonial', $papana);
			$this->session->set_flashdata('msg', 'Testimonial created successfully');
			redirect('admin/manage_testimonial');
			
		}
		
		$data['body'] = $this->load->view('admin/testimonial/create_testimonial', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_testimonial() {
		$id = $this->uri->segment(2);
		$data = array();
		$data['title'] = "Edit Testimonial";
		$data['get_data'] = $this->db->query("SELECT * FROM testimonial WHERE id='{$id}'")->row();
		// dd($data['get_data']);

		if($this->input->post('submit')) {
			$author = $this->input->post('author');
			$description = $this->input->post('description');
			$red = 'edit_testimonial/'.$id;

			if(empty($author) || empty($description)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        $papana = array(
	        	'page_name'		=> $this->input->post('page_name'),
	        	'author'		=> $author,
	        	'description'		=> $description,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('testimonial', $papana);
			$this->session->set_flashdata('msg', 'Testimonial updated successfully');
			redirect('admin/manage_testimonial');
			
		}

		$data['body'] = $this->load->view('admin/testimonial/edit_testimonial', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_testimonial() {
		$id = $this->uri->segment(2);
		$this->db->query("DELETE FROM testimonial WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Testimonial deleted successfully');
		redirect('admin/manage_testimonial');
	}

	// banner
	public function manage_banner() {
		$data = array();
		$data['title'] = "Manage Banner";
		$data['get_data'] = $this->db->query("SELECT * FROM banner")->result();
		$data['body'] = $this->load->view('admin/banner/manage_banner', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_banner() {
		$data = array();
		$data['title'] = "Create Banner";

		if($this->input->post('submit')) {
			$title = $this->input->post('title');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/create_banner/';

			if(!$upload || empty($title)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/banner/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : "";

	        $papana = array(
	        	'title'		=> $title,
	        	'upload_file'	=> $attachment,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('banner', $papana);
			$this->session->set_flashdata('msg', 'Banner created successfully');
			redirect('admin/manage_banner');
			
		}
		
		$data['body'] = $this->load->view('admin/banner/create_banner', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_banner() {
		$id = $this->uri->segment(3);
		$data = array();
		$data['title'] = "Edit Banner";
		$data['get_data'] = $this->db->query("SELECT * FROM banner WHERE id='{$id}'")->row();

		if($this->input->post('submit')) {
			$title = $this->input->post('title');
			$upload = $_FILES['upload_file']['name'];
			$red = 'admin/edit_banner/'.$id;

			if(empty($title)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $ext = strtolower($ext);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/banner/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['get_data']->upload_file;

	        $papana = array(
	        	'title' => $title,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('banner', $papana);
			$this->session->set_flashdata('msg', 'Banner updated successfully');
			redirect('admin/manage_banner');
			
		}

		$data['body'] = $this->load->view('admin/banner/edit_banner', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_banner() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM banner WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Banner deleted successfully');
		redirect('admin/manage_banner');
	}

	public function financial_report() {
		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM subscription_data")->result();
		// $data['get_record'] = array();

		if($this->input->post('submit')) {
			$from_date = date("Y-m-d", strtotime($this->input->post('from_date')));
			$to_date = date("Y-m-d", strtotime($this->input->post('to_date')));

			if($from_date && $to_date) {
				$data['get_record'] = $this->db->query("SELECT * FROM subscription_data WHERE created_at BETWEEN '{$from_date}' AND '{$to_date}'")->result();
			}
		}
		$data['body'] = $this->load->view('admin/additional/financial_report', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);	
	}

	// signals
	public function manage_currency() {
		$data = array();
		$data['title'] = "Manage Currency";
		$data['get_data'] = $this->db->query("SELECT * FROM currency")->result();
		$data['body'] = $this->load->view('admin/currency/manage_currency', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function create_currency() {
		$data = array();
		$data['title'] = "Create Currency";
		$data['get_record'] = $this->db->query("SELECT * FROM currency")->result();

		if($this->input->post('submit')) {
			$currency_name = $this->input->post('currency_name');
			$icon = $this->input->post('icon');
			$red = 'admin/create_currency/';

	        $papana = array(
	        	'currency_name'		=> $currency_name,
	        	'icon' => $icon,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('currency', $papana);
			$this->session->set_flashdata('msg', 'Currency created successfully');
			redirect('admin/manage_currency');
			
		}
		
		$data['body'] = $this->load->view('admin/currency/create_currency', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function edit_currency() {
		$id = $this->uri->segment(3);
		$data = array();
		$data['title'] = "Edit Currency";
		$data['get_data'] = $this->db->query("SELECT * FROM currency WHERE id='{$id}'")->row();
		// $data['get_record'] = $this->db->query("SELECT * FROM currency")->result();

		if($this->input->post('submit')) {
			$currency_name = $this->input->post('currency_name');
			$icon = $this->input->post('icon');
			$red = 'admin/edit_currency/'.$id;

	        $papana = array(
	        	'currency_name' => $currency_name,
	        	'icon'		=> $icon,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('currency', $papana);
			$this->session->set_flashdata('msg', 'Currency updated successfully');
			redirect('admin/manage_currency');
			
		}

		$data['body'] = $this->load->view('admin/currency/edit_currency', $data, TRUE);
		$this->load->view('admin/common/admin_master', $data);
	}

	public function delete_currency() {
		$id = $this->uri->segment(3);
		$this->db->query("DELETE FROM currency WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Currency deleted successfully');
		redirect('admin/manage_currency');
	}
	
}
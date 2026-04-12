<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Create extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('create_model');
		$this->load->library('stripegateway');
	}

	public function create_user()
	{
		$ip = $_SERVER['REMOTE_ADDR'];
		
		$json_data = file_get_contents("http://apinotes.com/ipaddress/ip.php?ip=$ip");
		$ip_data = json_decode($json_data, TRUE);
		if ($ip_data['status'] == 'success') {
			$country = $ip_data['country_name'];
			$city = $ip_data['region_name'];
		}

		// duplicate email check
		$mail_chk = $this->create_model->duplicate_user($this->input->post('email'));
		$_SESSION['username'] = $this->input->post('username');
		$_SESSION['email'] = $this->input->post('email');
		if($mail_chk == false) {
			$this->session->set_flashdata('error', 'This mail already used, please give another mail');
			redirect('user-registation');
			return;
		}

		// username chk
		$user_chk = $this->db->query("SELECT * FROM users WHERE username='{$this->input->post('username')}'")->row();
		if(count($user_chk)) {
			$this->session->set_flashdata('error', 'This username already used, please give another username');
			redirect('user-registation');
			return;
		}

		if($this->input->post('password') !== $this->input->post('confirm_password')) {
			$this->session->set_flashdata('error', 'Password & confirm password did not matched');
			redirect('user-registation');
			return;
		}
		$data = array(
			// 'full_name' => $this->input->post('full_name'),
			'username' => $this->input->post('username'),
			'email' => $this->input->post('email'),
			'password' => md5($this->input->post('password')),
			'ip_address' => $ip,
			'location' => $city . ', ' . $country,
		);
		
		$msg = "Hello " . $data['username'];
		$msg.="\n\nThank you for registration Please click link below to active your account\n\n";
		$msg.= base_url('active-user?email=') . $data['email'];
		$msg = wordwrap($msg,70);
		mail($data['email'],"Welcome Mail",$msg);

		$this->create_model->save_user($data);
		// $_SESSION['full_name'] = "";
		$_SESSION['username'] = "";
		$_SESSION['email'] = "";
		$this->session->set_flashdata('msg', 'User Created Successfully...');
		redirect('user-login');
	}
	
	public function create_survey()
	{
		$survey_title = $this->input->post('survey_title');
		$survey_start_date = date("Y-m-d", strtotime($this->input->post('survey_start_date')));
		$survey_time = $this->input->post('survey_time').":00";
		$survey_start_date = $survey_start_date . " " . $survey_time;
		$survey_duration = $this->input->post('survey_duration');

		// check dublicacy
		$papana_title = strtolower($survey_title);
		$prev_survey = $this->db->query("SELECT * FROM survey WHERE LOWER(survey_title)='{$survey_title}'")->result();
		// dd($this->db->last_query());
		if(count($prev_survey)) {
			$this->session->set_flashdata('error', 'Duplicate survey title');
			redirect('admin/manage_survey');
		}

		// existing survey
		$ex_survey = $this->db->query("SELECT * FROM survey WHERE status=1")->result();
		if(count($ex_survey)) {
			$this->session->set_flashdata('error', 'Previous survey did not finished yet');
			redirect('admin/manage_survey');
		}

		$data = array(
			'survey_title' => $survey_title,
			'survey_start_date' => $survey_start_date,
			'survey_duration' => $survey_duration,
		);
		$this->create_model->save_survey($data);
		$this->session->set_flashdata('msg', 'Survey Created Successfully...');
		redirect('admin/manage_survey');
	}
	
	public function create_question_set()
	{
		$survey_id = $this->input->post('survey_id');
		$question = $this->input->post('question_title');
		$option = $this->input->post('answer_option');
		$option_1 = $option[0];
		$option_2 = $option[1];
		$option_3 = $option[2];
		$option_4 = $option[3];
		$option_5 = $option[4];
		$option_6 = $option[5];
		if(!$this->input->post('is_answer')) {
			$this->session->set_flashdata('error', 'Please select an answer');
			redirect('view_questions/'.$survey_id);
		}

		$answer = implode(",", $this->input->post('is_answer'));
		$question_data = array(
			'SURVEY_ID' => $survey_id,
			'QUESTION' => $question,
			'OPTION_1' => $option_1,
			'OPTION_2' => $option_2,
			'OPTION_3' => $option_3,
			'OPTION_4' => $option_4,
			'OPTION_5' => $option_5,
			'OPTION_6' => $option_6,
			'ANSWER' => $answer,
			'CREATED_DATE' => now(),
			'STATUS' => 7
		);
		$this->db->insert('question_bank', $question_data);
		
		$this->session->set_flashdata('msg', 'Question Created Successfully...');
		redirect('view_questions/'.$survey_id);
	}
	
	public function create_ad()
	{
		$data = array(
			'name' 		=> $this->input->post('name'),
			'companyname' 	=> $this->input->post('companyname'),
			'phonenumber' 	=> $this->input->post('phonenumber'),
			'emailaddress' 	=> $this->input->post('emailaddress'),
			'url' 		=> $this->input->post('url'),
			'generalpage' 	=> $this->input->post('generalpage'),
			'selectpage' 	=> $this->input->post('selectpage'),
			'addurarion' 	=> $this->input->post('addurarion'),
		);
		
		$addType = $this->input->post('adtype');
		if($addType == 'textonly'){
			$data['projectdescription'] = $this->input->post('projectdescription');		
		}else{
			$name = $_FILES["adimage"]["name"];
			$data['adimage'] = $name;
			$target_dir = "uploads/advertisement/";
			$target_file = $target_dir . basename($_FILES["adimage"]["name"]);
			move_uploaded_file($_FILES["adimage"]["tmp_name"], $target_file);
		}
		
		$this->create_model->save_advertisement($data);
		$this->session->set_flashdata('msg', 'Advertisement Created Successfully...');
		redirect('welcome/create_advertisement');
	}
	
	public function create_user_question()
	{

		if(!isset($this->session->user_data->id)) {
			$this->session->set_flashdata('error', 'Please login to ask a question');
			redirect('/');
		}
		// activation chk
		$active_info = $this->db->query("SELECT status FROM users WHERE id='{$this->session->user_data->id}'")->row()->status;
		if($active_info == 0) {
			$_SESSION['user_data'] = "";
			$this->session->set_flashdata('error', 'You are just logged out');
			redirect('/');
		}

		$user_id = $this->session->user_data->id;
		$question_title = $this->input->post('question_title');
		$question_desc = $this->input->post('question_desc');
		$category = $this->input->post('category');
		$upload = $_FILES['upload_file']['name'];

		// if(!$question_title || !$question_desc || !$category) {
		if(!$question_desc || !$category) {
			// $this->session->set_flashdata('error', 'Category, Question title & description are required');
			$this->session->set_flashdata('error', 'Category & description are required');
			redirect('create-question');
		}

        if($upload) {
            $filename = $_FILES['upload_file']['name'];
            $ext = pathinfo($filename, PATHINFO_EXTENSION);
            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
            if(!in_array($ext, $accept_files)) {
				$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
				redirect('create-question');
            }
            $destination = "uploads/question/". $filename;
            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
        }
        $attachment = ($upload) ? $upload : "";
		$data = array(
			'user_id' => $user_id,
			'category_id'	=> $category,
			'question_title'=> $question_title,
			'question_desc'	=> $question_desc,
			'attachment'	=> $attachment,
			'user_ip'		=> $_SERVER['REMOTE_ADDR']
		);
		$this->create_model->save_user_question($data);
		$this->session->set_flashdata('msg', 'Question created Successfully');
		redirect('welcome/create_question');
	}
	
	public function create_user_answer()
	{
		$data = array(
			'user_id' => 1,
			'question_id' => 1,
			'answer' => $this->input->post('answer'),
		);
		$this->create_model->save_user_answer($data);
		redirect('welcome/create_question');
	}

	public function payment_data() {
		$amount = $_POST['amount'];
		$description = $_POST['description'];
		$token = $_POST['stripeToken'];
		$id = $_POST['id'];
		$this->stripegateway->get_charge($token);
		$papana = 'payment_notification/'.$id;

		redirect($papana);
	}

}

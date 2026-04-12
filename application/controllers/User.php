<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('user_model');
	}
	
	public function authenticate()
	{
		$data = array();
		$data['email'] = $this->input->post('email');
		$data['password'] = $this->input->post('password');

		if(!$data['email'] || !$data['password']) {
			$this->session->set_flashdata('error', 'Email & Password fields are required');
			redirect('login');
		}
		$result = $this->user_model->authentication($data);
		
		if(count($result) > 0){    
		     $this->session->set_userdata('user_data', $result);
		     redirect('user_panel');
		}
		else {
		     $this->session->set_flashdata('error', 'Invalid Crediantials');
		     redirect('login');
		}
	}	
	
	public function forgot_password_action()
    	{
    		$email = $this->input->post('email');

		$result = $this->user_model->get_user_by_email($email);

		if(count($result) > 0)
		{
				
			$msg = base_url('welcome/reset_password/') . $result->id;
			mail($email,"Password Reset",$msg);
			
			$this->session->set_flashdata('msg', 'Please check your email');
			redirect('welcome/forgot_password');
		}
		else
		{
			$this->session->set_flashdata('error', 'No user found');
			redirect('welcome/forgot_password');
		}
    	}
	
   	public function reset_password_action() {
    	$uid = $this->input->post('uid');
    	$new_password = $this->input->post('new_password');

		// password chk
	    if($new_password !== $this->input->post('conf_password')) {
			$this->session->set_flashdata('error', 'New password & confirm password did not match');
			redirect('welcome/reset_password/'.$uid);
	    }

	    if (strlen($new_password) < 8) {
	        // $errors[] = "Password too short!";
			$this->session->set_flashdata('error', 'Password too short!');
			redirect('welcome/reset_password/'.$uid);
	    }

	    if (!preg_match("#[0-9]+#", $new_password)) {
	        // $errors[] = "Password must include at least one number!";
			$this->session->set_flashdata('error', 'Password must include at least one number!');
			redirect('welcome/reset_password/'.$uid);
	    }

	    if (!preg_match("#[a-zA-Z]+#", $new_password)) {
	        // $errors[] = "Password must include at least one letter!";
			$this->session->set_flashdata('error', 'Password must include at least one letter!');
			redirect('welcome/reset_password/'.$uid);
	    }

	    if( !preg_match('@[^\w]@', $new_password) ) {
			$this->session->set_flashdata('error', 'Password must include at least one special character!');
			redirect('welcome/reset_password/'.$uid);
	    }

	    if( !preg_match('/[A-Z]/', $new_password) ) {
			$this->session->set_flashdata('error', 'Password must include at least one capital letter!');
			redirect('welcome/reset_password/'.$uid);
	    }

    	$data = array(
		'password'=>md5($new_password)
		);

		$this->db->where('id', $uid);
		$this->db->update('users', $data);
		
		$this->session->set_flashdata('msg', 'Password changed successfully');
		redirect('login');
    	}
    	
    	public function active_user()
    	{
    		$email = $_GET['email'];
    		
    		$this->db->where('email', $email);
    		$this->db->update('users', $data=array('status'=>1));
    		
    		$this->session->set_flashdata('msg', 'Account activated');
			redirect('login');
    	}
	
	public function logout()
	{
		$this->session->sess_destroy();
		$this->session->set_flashdata('msg', 'Logged Out Successfully');
		redirect( '/' );
	}
}
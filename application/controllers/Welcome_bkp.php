<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index() {
		// $this->load->view('welcome_message');
		$data = array();
		$this->load->view('web/index', $data);
	}
	
	public function login() {
		$data = array();
		$this->load->view('web/login', $data);
	}

	public function signup() {

		$data = array();
		$data['plans'] = $this->db->query("SELECT * FROM subscription_plan")->result();

		if($this->input->post('submit')) {
			$first_name = $this->input->post('first_name');
			$last_name = $this->input->post('last_name');
			$username = $this->input->post('username');
			$email = $this->input->post('email');
			$password = $this->input->post('password');
			$confirm_password = $this->input->post('confirm_password');
			$plan_id = $this->input->post('plan_id');

			if(empty($first_name) || empty($last_name) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect('signup');
			}

			// mail check
			$mail_chk = $this->db->query("SELECT * FROM users WHERE email='{$email}'")->row();
			if(count($mail_chk)) {
				$this->session->set_flashdata('error', 'This email already used.');
				redirect('signup');
			}

			// password chk
			if($password != $confirm_password) {
				$this->session->set_flashdata('error', 'Password & confirm password didn\'t match');
				redirect('signup');
			}

			$plan_amount = $this->db->query("SELECT plan_value FROM subscription_plan WHERE id='{$plan_id}'")->row();
			if(count($plan_amount)) {
				$plan_amount = $plan_amount->plan_value;
			}
			else {
				$plan_amount = 0;
			}

	    	$created_at = date("Y-m-d", strtotime(now()));
	    	$get_data = $this->db->query("SELECT * FROM subscription_plan WHERE id='{$plan_id}'")->row();
	    	$expire_date = date("Y-m-d", strtotime($created_at . "+{$get_data->expire_days} days"));

	        $papana = array(
	        	'first_name'		=> $first_name,
	        	'last_name'		=> $last_name,
	        	'username'		=> $username,
	        	'email'		=> $email,
	        	'password' => md5($password),
	        	'plan_id' => $plan_id,
	        	'plan_amount' => $plan_amount,
	        	'expire_date' => $expire_date,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('users', $papana);
	        $last_id = $this->db->insert_id();
			$data = array();
			$data['ad_id_sess'] = $last_id;
			$data['price'] = $this->input->post('plan_id');
			$this->session->set_userdata('ad_id_sess', $last_id);
			// $data['settings'] = $this->db->query("SELECT * FROM paypal_settings LIMIT 1")->row();
			$this->load->view('ad-paypal-form', $data);
			
		}

		$data['body'] = $this->load->view('web/signup', $data);

	}

	public function signup_step_2() {
		$id = $this->uri->segment(2);
		dd($id);
	}

	public function payment_notification() {
		$id = $this->uri->segment(2);
		$response = $_REQUEST;
		// dd($response);
		$str = "";
		foreach($response as $key => $val) {
			// echo $key . " - " . $val . "\r\n";
			$str .= $key . " - " . $val . "\r\n";
		}
		// dd($str);
		$red = 'signup/';
		$this->db->query("UPDATE users SET payment_status=1, payment_response='{$str}' WHERE id='{$id}'");

		/*$get_email = $this->db->query("SELECT email FROM advertisement WHERE id='{$id}'")->row();
		$get_email = $get_email->email;

		
		$msg_body = "Dear User, Your advertisement posted to our site successfully. It will be activated after admin varifications. Thank you";
		mail($get_email,"Advertisement Posted !!",$msg_body);*/
		$this->session->set_flashdata('msg', 'Account created Successfully. Please login to the panel');
		redirect($red);
	}

	public function about() {
		$data = array();
		$this->load->view('web/about', $data);
	}

	public function how_it_works() {
		$data = array();
		$this->load->view('web/how_it_works', $data);
	}

	public function contact() {
		$data = array();
		$this->load->view('web/contact', $data);
	}

	public function contact_submission() {
		// dd($_POST);
		$name = $this->input->post('name');
		$email = $this->input->post('email');
		$message = $this->input->post('message');

		$msg = "Name: " . $name;
		$msg.="\n\nEmail: '{$email}'\n\n";
		$msg.="\n\nMessage: '{$message}'\n\n";
		$msg = wordwrap($msg,70);
		mail('mh.developer.me@gmail.com', "Contact Email", $msg);
		$this->session->set_flashdata('msg', 'Thank you! Your message has been sent successfully.');
		redirect('contact');

	}

	public function blog() {
		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM blogs")->result();
		$this->load->view('web/blog', $data);
	}

	public function view_blog() {
		$id = $this->uri->segment(2);
		$data['get_record'] = $this->db->query("SELECT * FROM blogs WHERE id='{$id}'")->row();
		$this->load->view('web/view_blog', $data);
	}

	public function admin_login()
	{
		$this->load->view('admin/login');
	}

	public function create_member() {
		$data = array();
		$data['plans'] = $this->db->query("SELECT * FROM subscription_plan")->result();

		if($this->input->post('submit')) {
			$username = $this->input->post('username');
			$email = $this->input->post('email');
			$password = $this->input->post('password');
			$confirm_password = $this->input->post('confirm_password');
			$plan_id = $this->input->post('plan_id');

			if(empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect('create_plan');
			}
			$plan_amount = $this->db->query("SELECT plan_value FROM subscription_plan WHERE id='{$plan_id}'")->row();
			if(count($plan_amount)) {
				$plan_amount = $plan_amount->plan_value;
			}
			else {
				$plan_amount = 0;
			}

	        $papana = array(
	        	'username'		=> $username,
	        	'email'		=> $email,
	        	'password' => md5($password),
	        	'plan_id' => $plan_id,
	        	'plan_amount' => $plan_amount,
	        	'created_at'	=> now(),
	        	'status'		=> 1
	        );
	        $this->db->insert('users', $papana);
	        $last_id = $this->db->insert_id();
			$data = array();
			$data['ad_id_sess'] = $last_id;
			$data['price'] = $this->input->post('plan_id');
			$this->session->set_userdata('ad_id_sess', $last_id);
			// $data['settings'] = $this->db->query("SELECT * FROM paypal_settings LIMIT 1")->row();
			$this->load->view('ad-paypal-form', $data);
			
		}

		$data['body'] = $this->load->view('create_member', $data);
	}

	public function user_panel() {
		$access = $this->session->userdata['user_data']->user_status;
		if(!$access) {
			redirect( '/' );
		}

		$data = array();
		$data['title'] = 'User Dashboard';
		$data['body'] = $this->load->view('web/user_panel/dashboard', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
	}

	public function user_logout() {
		$this->session->sess_destroy();
		$this->session->set_flashdata('msg', 'Logged Out Successfully');
		redirect( '/' );
	}

	public function user_profile() {
		$access = $this->session->userdata['user_data']->user_status;
		if(!$access) {
			redirect( '/' );
		}

		$user_id = $this->session->userdata['user_data']->id;
		$data = array();
		$data['user_data'] = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();

		if($this->input->post('submit')) {
			$username = $this->input->post('username');
			$location = $this->input->post('location');
			$upload = $_FILES['upload_file']['name'];
			$red = 'user_profile';

			if(empty($username) || empty($location)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}

	        if($upload) {
	            $filename = $_FILES['upload_file']['name'];
	            $ext = pathinfo($filename, PATHINFO_EXTENSION);
	            $accept_files = ["jpeg", "jpg", "png", "bmp", "gif"];
	            if(!in_array($ext, $accept_files)) {
					$this->session->set_flashdata('error', 'Invalid file extension. permitted file is .jpg, .jpeg & .png');
					redirect($red);
	            }
	            $destination = "uploads/user_profile/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['user_data']->upload_file;

	        $papana = array(
	        	'username' => $username,
	        	'location' => $location,
	        	'upload_file'	=> $attachment,
	        	'updated_at'	=> now(),
	        	'status'		=> 1
	        );
			$this->db->where('id', $user_id);
			$this->db->update('users', $papana);
			$this->session->set_flashdata('msg', 'Profile updated successfully');
			redirect('user_profile');
			
		}

		$data['body'] = $this->load->view('web/user_panel/user_profile', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
	}

	public function payment_form() {
		$data = array();
		$this->load->view('web/payment_form', $data);
	}

	public function signal_dashboard() {
		$data = array();
    	$user_id = $this->session->userdata['user_data']->id;
    	$user_data = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();
    	$created_at = date("Y-m-d", strtotime($user_data->created_at));
    	$expire_date = $user_data->expire_date;
		$earlier = new DateTime( date("Y-m-d") );
		$later = new DateTime($expire_date);
		$left_days = $later->diff($earlier)->format("%a");
		$invert = $later->diff($earlier)->invert;
		if($invert == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}

		$data['green_data'] = $this->db->query("SELECT * FROM signals WHERE signal_color='green'")->result();
		$data['red_data'] = $this->db->query("SELECT * FROM signals WHERE signal_color='red'")->result();
		$data['body'] = $this->load->view('web/user_panel/signal_dashboard', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
	}
                        
    public function economic_calendar() {
    	$data = array();

    	$user_id = $this->session->userdata['user_data']->id;
    	$user_data = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();
    	$created_at = date("Y-m-d", strtotime($user_data->created_at));
    	$expire_date = $user_data->expire_date;
		$earlier = new DateTime( date("Y-m-d") );
		$later = new DateTime($expire_date);
		$left_days = $later->diff($earlier)->format("%a");
		$invert = $later->diff($earlier)->invert;
		if($invert == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}

		$data['body'] = $this->load->view('web/user_panel/economic_calendar', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
    }

    public function billing_address() {

		$access = $this->session->userdata['user_data']->user_status;
		if(!$access) {
			redirect( '/' );
		}

		$user_id = $this->session->userdata['user_data']->id;
		$data = array();
		$data['user_data'] = $this->db->query("SELECT * FROM billing_address WHERE user_id='{$user_id}'")->row();
		// dd($data['user_data']);

		if($this->input->post('submit')) {
			$address_1 = $this->input->post('address_1');
			$address_2 = $this->input->post('address_2');
			$city = $this->input->post('city');
			$state = $this->input->post('state');
			$zip_code = $this->input->post('zip_code');
			$country = $this->input->post('country');
			$red = 'billing_address';

			/*if(empty($address_1) || empty($address_2)) {
				$this->session->set_flashdata('error', 'All fields are required');
				redirect($red);
			}*/

			if($data['user_data']) {
		        $papana = array(
		        	'address_1' => $address_1,
		        	'address_2' => $address_2,
		        	'city' => $city,
		        	'state' => $state,
		        	'zip_code' => $zip_code,
		        	'country' => $country,
		        	'updated_at'	=> now(),
		        	'status'		=> 1
		        );
			}
			else {
		        $papana = array(
		        	'user_id'	=> $user_id,
		        	'address_1' => $address_1,
		        	'address_2' => $address_2,
		        	'city' => $city,
		        	'state' => $state,
		        	'zip_code' => $zip_code,
		        	'country' => $country,
		        	'updated_at'	=> now(),
		        	'status'		=> 1
		        );
			}

	        if($data['user_data']) {
				$this->db->where('user_id', $user_id);
				$this->db->update('billing_address', $papana);
				$this->session->set_flashdata('msg', 'Billing address updated successfully');
				redirect('billing_address');
	        }
	        else {
				$this->db->insert('billing_address', $papana);
				$this->session->set_flashdata('msg', 'Billing address created successfully');
				redirect('billing_address');
	        }
			
		}

		$data['body'] = $this->load->view('web/user_panel/billing_address', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);

    }

    public function forex_news() {

		$access = $this->session->userdata['user_data']->user_status;
		if(!$access) {
			redirect( '/' );
		}

    	$data = array();

    	$user_id = $this->session->userdata['user_data']->id;
    	$user_data = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();
    	$created_at = date("Y-m-d", strtotime($user_data->created_at));
    	$expire_date = $user_data->expire_date;
		$earlier = new DateTime( date("Y-m-d") );
		$later = new DateTime($expire_date);
		$left_days = $later->diff($earlier)->format("%a");
		$invert = $later->diff($earlier)->invert;
		if($invert == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}

		$data['body'] = $this->load->view('web/user_panel/forex_news', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
    }

    public function subscription_data() {

		$access = $this->session->userdata['user_data']->user_status;
		if(!$access) {
			redirect( '/' );
		}

    	$data = array();
    	$user_id = $this->session->userdata['user_data']->id;
    	$user_data = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();
    	$plan_id = $user_data->plan_id;
    	$created_at = date("Y-m-d", strtotime($user_data->created_at));
    	$data['get_data'] = $this->db->query("SELECT * FROM subscription_plan WHERE id='{$plan_id}'")->row();
    	// $data['expire_date'] = date("Y-m-d", strtotime($created_at . "+{$data['get_data']->expire_days} days"));
    	$data['expire_date'] = $user_data->expire_date;
		$earlier = new DateTime( date("Y-m-d") );
		$later = new DateTime($data['expire_date']);
		$left_days = $later->diff($earlier)->format("%a");
		$invert = $later->diff($earlier)->invert;

    	$data['plan_id'] = $plan_id;
    	$data['left_days'] = $left_days;
    	$data['invert'] = $invert;
    	$data['get_record'] = $this->db->query("SELECT * FROM subscription_plan")->result();
		$data['body'] = $this->load->view('web/user_panel/subscription_data', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
    }

    public function unsubscribe_package() {
    	$user_id = $this->session->userdata['user_data']->id;
    	$this->db->query("UPDATE users SET plan_id=0 WHERE id='{$user_id}'");
		$this->session->set_flashdata('msg', 'Your package unsubscribe successfully');
		redirect('subscription_data');
    }

    public function buy_subscription() {

		$access = $this->session->userdata['user_data']->user_status;
		if(!$access) {
			redirect( '/' );
		}
    	
    	$pack_id = $this->uri->segment(2);
    	$user_id = $this->session->userdata['user_data']->id;
    	$data['get_data'] = $this->db->query("SELECT * FROM subscription_plan WHERE id='{$pack_id}'")->row();
    	$data['pack_type'] = $data['get_data']->plan_value;
    	$data['pack_id'] = $pack_id;

    	if($this->input->post('submit')) {
    		$pack_id = $this->input->post('pack_id');
    		$payment_type = "Free";
    		if($this->input->post('payment_type')) {
    			$payment_type = $this->input->post('payment_type');
    		}

			$papana = array(
				'plan_id'		=> $pack_id,
				'payment_type'	=> $payment_type
			);

    		if($payment_type != "Free") {
				$this->db->where('id', $user_id);
				$this->db->update('users', $papana);

				dd($papana['payment_type']);
				if($papana['payment_type'] == "paypal") {

					$data = array();
					$data['ad_id_sess'] = $user_id;
					$data['price'] = $this->input->post('plan_id');
					$this->session->set_userdata('ad_id_sess', $user_id);
					$this->load->view('web/user_panel/ad-paypal-form', $data);

				}
				else if($papana['payment_type'] == "stripe") {
					dd("Stripe data");
				}

				$this->session->set_flashdata('msg', 'Your package activated successfully');
				redirect('subscription_data');
    		}
    		else if($payment_type == "Free") {
				$this->db->where('id', $user_id);
				$this->db->update('users', $papana);
				$this->session->set_flashdata('msg', 'Your package activated successfully');
				redirect('subscription_data');
    		}
    		
    	}

		$data['body'] = $this->load->view('web/user_panel/buy_subscription', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
    }

	public function subscription_payment_notification() {
		$id = $this->uri->segment(2);
		$response = $_REQUEST;
		// dd($response);
		$str = "";
		foreach($response as $key => $val) {
			// echo $key . " - " . $val . "\r\n";
			$str .= $key . " - " . $val . "\r\n";
		}
		// dd($str);
		$red = 'subscription_data/';
		$this->db->query("UPDATE users SET payment_status=1, payment_response='{$str}' WHERE id='{$id}'");

		/*$get_email = $this->db->query("SELECT email FROM advertisement WHERE id='{$id}'")->row();
		$get_email = $get_email->email;

		
		$msg_body = "Dear User, Your advertisement posted to our site successfully. It will be activated after admin varifications. Thank you";
		mail($get_email,"Advertisement Posted !!",$msg_body);*/
		$this->session->set_flashdata('msg', 'Subscription updated Successfully');
		redirect($red);
	}

	public function forgot_password() {

		$data = array();

		if($this->input->post('submit')) {

			$email = $this->input->post('email');
			$result = $this->db->query("SELECT * FROM users WHERE email='{$email}'")->row();

			if(count($result)) {
				$msg = base_url('welcome/reset_password/') . $result->id;
				mail($email,"Password Reset",$msg);
				$this->session->set_flashdata('msg', 'Please check your email');
				redirect('welcome/forgot_password');
			}
			else {
				$this->session->set_flashdata('error', 'No user found');
				redirect('welcome/forgot_password');
			}

		}

		$this->load->view('web/forgot_password', $data);

	}

	public function reset_password($uid) {
    	$data = array();
		$data['title'] = 'Reset Password';
		$data['uid'] = $uid;

		if($this->input->post('submit')) {
			dd("H");
		}

		$this->load->view('web/reset_password', $data);
	}

}
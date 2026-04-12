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
		// dd("bubu");
		$data = array();
		$data['banner'] = $this->db->query("SELECT * FROM banner")->row();
		$data['testimonial'] = $this->db->query("SELECT * FROM testimonial")->result();
		// dd($data['testimonial']);
		$this->load->view('web/index', $data);
	}

	public function education() {
		$data = array();
		$this->load->view('web/education', $data);
	}

	public function funded_trader() {
		$data = array();
		$this->load->view('web/funded_trader', $data);
	}
	
	public function login() {
		$data = array();
		$this->load->view('web/login', $data);
	}

	public function signup() {

		$data = array();
		$data['plans'] = $this->db->query("SELECT * FROM subscription_plan")->result();

		if($this->input->post('submit')) {
			if(!$_POST['g-recaptcha-response']) {
				$this->session->set_flashdata('error', 'Google captcha failed');
				redirect('signup');
				return;
			}

			$first_name = $this->input->post('first_name');
			$last_name = $this->input->post('last_name');
			$email = $this->input->post('email');
			$phone = $this->input->post('phone');
			$password = $this->input->post('password');
			$confirm_password = $this->input->post('confirm_password');

			// set session
			$_SESSION['email'] = $this->input->post('email');
			$_SESSION['phone'] = $this->input->post('phone');
			$_SESSION['first_name'] = $this->input->post('first_name');
			$_SESSION['last_name'] = $this->input->post('last_name');

			if(empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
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

		    if (strlen($password) < 8) {
		        // $errors[] = "Password too short!";
				$this->session->set_flashdata('error', 'Password too short!');
				redirect('signup');
		    }

		    if (!preg_match("#[0-9]+#", $password)) {
		        // $errors[] = "Password must include at least one number!";
				$this->session->set_flashdata('error', 'Password must include at least one number!');
				redirect('signup');
		    }

		    if (!preg_match("#[a-zA-Z]+#", $password)) {
		        // $errors[] = "Password must include at least one letter!";
				$this->session->set_flashdata('error', 'Password must include at least one letter!');
				redirect('signup');
		    }

		    if( !preg_match('@[^\w]@', $password) ) {
				$this->session->set_flashdata('error', 'Password must include at least one special character!');
				redirect('signup');
		    }

		    if( !preg_match('/[A-Z]/', $password) ) {
				$this->session->set_flashdata('error', 'Password must include at least one capital letter!');
				redirect('signup');
		    }

		    /*$link = base_url('active-user?email=') . $email;
		    $url = "<a target='_blank' href='".$link."'>$link</a>";

			$msg = "Hello " . $first_name . ",\n\n";
			$msg .= "Welcome to Born2Trading.\n\n";
			$msg .= "<a target='_blank' href='".base_url('active-user?email=') . $email."'>";
			$msg.="\n\nThank you for registration Please click link below to active your account\n\n";
			$msg.= base_url('active-user?email=') . $email;
			$msg .= "</a>";
			$msg .= $url;
			$msg = wordwrap($msg,70);*/
			

			$msg = "";
			// $msg .= "Hello " . $first_name . ",\n\n";
			$msg .= "<h1>Welcome to born2trading</h1>";
			$msg .= "To activate you free account please click on the activation link to confirm your email address. <br/>";
			// $msg.="Thank you for registration Please click link below to active your account\n\n";
			$msg.= "To see our all trading alerts please subscribe premium service <br/>";
			$msg.= base_url('active-user?email=') . $email . " <br/>";
			$msg .= "Our success depends on your success, <br/>";
			$msg .= "Born2trading Team";

			// $headers  = "From: Born2trading\r\n";
			$headers  = 'From: support@born2trading.com' . "\r\n";
			$headers  .= 'Reply-To: support@born2trading.com' . "\r\n";
			$headers .= "Content-type: text/html\r\n";

			mail($email,"Account Confirmation Mail",$msg, $headers);

			// -- html email start

	        $logo = base_url() . 'assets/web/images/logo.png';
	        $url = base_url();

		$html =<<< HTML_MESSAGE

<html>
<head>
<title></title>
</head>
<body style="font-family: 'Open Sans', sans-serif; font-size: 16px;	line-height: 26px;	color: #666;">
	<div class="template-wrapper" style="padding: 100px 0;">
		<div class="email-template" style="	max-width: 700px; padding: 30px; margin: 0 auto; -webkit-box-shadow: 0px 10px 48px -15px rgba(210, 212, 211,0.75);-moz-box-shadow: 0px 10px 48px -15px rgba(210, 212, 211,0.75);box-shadow: 0px 10px 48px -15px rgba(210, 212, 211,0.75);">
			<div class="template-logo" style="margin-bottom: 20px; background: #00584d; padding: 10px;">
				<a href="#" style="display: inline-block; background: #00584d">
					<img src="logo.png" alt="" style="width: 180px;">
				</a>
			</div>

			<div class="template-contant">
				<h1 style="color: #666;	font-weight: 700;font-size: 30px; text-align:center; margin:50px 0 40px;">Welcome to born2trading</h1>
				

				<p style="color: #545454">To activate you free account please click on the activation link to confirm your email address.</p>
				<a href="#" class="see-template" style="color: #ff8623;	font-weight: 700;font-size: 20px; position: relative;	display: inline-block;padding-bottom: 5px;text-decoration: underline !important; margin-bottom: 10px;">To see our all trading alerts please subscribe premium service here >></a>
				

				<div class="regards" style=" border:1px solid #E0AF3F;border-right: 1px solid #E0AF3F; text-align:center; width:40%; padding:0px 10px 15px; margin-top:50px;">
					<p style="color: #545454; font-size:14px;">
						Our success depends on your success,<br>
						Born2trading Team
					</p>
					<a href="#" style="display: inline-block; ">
					<img src="logo.png" alt="" style="width: 180px;">
				</a>
				</div><!-- /.regards -->
			</div><!-- /.template-contant -->

			<div class="email-footer" style="color: #444;  font-size: 12px;  text-align: center; line-height: 18px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #eee; ">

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

/*$headers  = "From: Born2trading\r\n";
$headers .= "Content-type: text/html\r\n";
			mail($val->email, "New Signal Alert", $html, $headers);*/

			// -- html email end

	        $papana = array(
	        	'first_name'		=> $first_name,
	        	'last_name'		=> $last_name,
	        	'email'		=> $email,
	        	'phone'		=> $phone,
	        	'password' => md5($password),
	        	'ip_address' => $_SERVER['REMOTE_ADDR'],
	        	'status'	=> 0,
	        	'created_at'	=> now()
	        );
	        $this->db->insert('users', $papana);
	        $last_id = $this->db->insert_id();

	        // del session
			$_SESSION['email'] = "";
			$_SESSION['phone'] = "";
			$_SESSION['first_name'] = "";
			$_SESSION['last_name'] = "";

			redirect('signup_step_2/'.$last_id);
			return;
		}

		$data['body'] = $this->load->view('web/signup', $data);

	}

	public function my_path() {
		$url = base_url() . 'login';
		$this->session->set_flashdata('msg', 'Thank you for registration. Account created Successfully. A confirmation link send to user email address for verify. After verification you can access to the website.');
		redirect($url);
	}

	public function signup_step_2() {

		$id = $this->uri->segment(2);
		$data = array();

		// for the suggestion of new requirements
		// 1.	Please remove option to buy subscription during create the profile.


		// $this->db->query("UPDATE users SET status=1 WHERE id='{$id}' LIMIT 1");
		$this->session->set_flashdata('msg', 'Thank you for registration. Account created Successfully. A confirmation link send to user email address for verify. After verification you can access to the website.');
		$url = base_url() . 'my_path';
		redirect($url);
		return;

		// end new section


		$data['plans'] = $this->db->query("SELECT * FROM subscription_plan")->result();
		if($this->input->post('submit')) {
			$plan_id = $this->input->post('plan_id');
			$payment_type = $this->input->post('payment_type');
			// dd($plan_id);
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
	        	'plan_id' => $plan_id,
	        	'plan_amount' => $plan_amount,
	        	'expire_date' => $expire_date,
	        	'created_at'	=> now(),
	        	// 'status'		=> 1
	        );
			$this->db->where('id', $id);
			$this->db->update('users', $papana);
	        $last_id = $id;

			$data = array();
			$data['ad_id_sess'] = $last_id;
			$data['price'] = $plan_amount;
			$data['plan_description'] = $get_data->plan_description;

	        if($payment_type == "paypal") {
	        	// dd($data);
				$this->session->set_userdata('ad_id_sess', $last_id);
				$this->load->view('ad-paypal-form', $data);
	        }
	        else if($payment_type == "stripe") {
	        	// dd($data);
	        	$this->load->view('web/payment_form', $data);
	        	return;
	        }

		}
		$data['body'] = $this->load->view('web/signup_step_2', $data);

	}

	public function payment_notification() {
		$id = $this->uri->segment(2);
		$user_data = $this->db->query("SELECT * FROM users WHERE id='{$id}'")->row();
		$email = $user_data->email;
		$response = $_REQUEST;
		$str = "";
		foreach($response as $key => $val) {
			$str .= $key . " - " . $val . "\r\n";
		}

		$red = 'login/';
		$this->db->query("UPDATE users SET status=1, payment_status=1, payment_response='{$str}' WHERE id='{$id}'");

		$papana = array(
			'user_id'		=> $id,
			'plan_id'		=> $user_data->plan_id,
			'amount'		=> $user_data->plan_amount,
			'response_data'	=> $str,
			'created_at'	=> now(),
			'status'		=> 1
		);
		$this->db->insert('subscription_data', $papana);

			$msg = "";
			$msg .= "<h1>Thank you for subscribe our premium service.</h1>";
			$msg.= "Trading alerts are provided via email and What’s up notifications.  <br/>";
			$msg.= "Please make sure you have what’s up application installed on your phone.  <br/>";
			$msg.= "We highly recommended reading “how it works” on our website. <br/>";
			// $msg.= base_url('active-user?email=') . $email . " <br/>";
			$msg .= "Our success depends on your success, <br/>";
			$msg .= "Born2trading Team";

			// $headers  = "From: Born2trading\r\n";
			$headers  = 'From: support@born2trading.com' . "\r\n";
			$headers  .= 'Reply-To: support@born2trading.com' . "\r\n";
			$headers .= "Content-type: text/html\r\n";

			mail($email,"Payment Confirmation Mail",$msg, $headers);

		$this->session->set_flashdata('msg', 'Account/Subscription completed Successfully.');
		redirect($_SERVER['HTTP_REFERER']);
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
		mail('info@born2trading.com', "Contact Email", $msg);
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
		$category_name = "";
		$cat_data = $this->db->query("SELECT category_name FROM category WHERE id='{$data['get_record']->category_id}'")->row();
		if(count($cat_data)) {
			$category_name = $cat_data->category_name;
		}
		$data['category_name'] = $category_name;
		$data['get_data'] = $this->db->query("SELECT * FROM blogs WHERE id NOT IN($id)")->result();
		$this->load->view('web/view_blog', $data);
	}

	public function papana() {
		$this->load->view('web/papana');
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

    	$user_id = $this->session->userdata['user_data']->id;
    	$user_data = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();
    	$data['is_subscribed'] = true;

    	$created_at = date("Y-m-d", strtotime($user_data->created_at));
    	$expire_date = $user_data->expire_date;
		$earlier = new DateTime( date("Y-m-d") );
		$later = new DateTime($expire_date);
		$left_days = $later->diff($earlier)->format("%a");
		$invert = $later->diff($earlier)->invert;
		if($invert == 0) {
			$data['is_subscribed'] = false;
		}
		else if($user_data->plan_id == 0) {
			$data['is_subscribed'] = false;
		}

		$data['title'] = 'User Dashboard';
		$data['signal_data'] = $this->db->query("SELECT * FROM signals ORDER BY id DESC LIMIT 5")->result();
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
			$phone = $this->input->post('phone');
			$upload = $_FILES['upload_file']['name'];
			$red = 'user_profile';

			/*if(empty($username) || empty($location)) {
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
	            $destination = "uploads/user_profile/". $filename;
	            move_uploaded_file($_FILES['upload_file']['tmp_name'], $destination);
	        }
	        $attachment = ($upload) ? $upload : $data['user_data']->upload_file;

	        $papana = array(
	        	// 'username' => $username,
	        	'location' => $location,
	        	'phone' => $phone,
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

	public function user_faq() {
		$data = array();
		$data['get_data'] = $this->db->query("SELECT * FROM faq")->result();
		$this->load->view('web/user_faq', $data);
	}

	public function signal_dashboard() {
		$data = array();
    	$user_id = $this->session->userdata['user_data']->id;
    	$user_data = $this->db->query("SELECT * FROM users WHERE id='{$user_id}'")->row();

    	$data['is_subscribed'] = true;
    	$created_at = date("Y-m-d", strtotime($user_data->created_at));
    	$expire_date = $user_data->expire_date;
		$earlier = new DateTime( date("Y-m-d") );
		$later = new DateTime($expire_date);
		$left_days = $later->diff($earlier)->format("%a");
		$invert = $later->diff($earlier)->invert;
		if($invert == 0) {
			$data['is_subscribed'] = false;
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}
		else if($user_data->plan_id == 0) {
			$data['is_subscribed'] = false;
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}

		/*$data['signal_data'] = $this->db->query("SELECT * FROM signals ORDER BY id DESC LIMIT 2")->result();
		$data['body'] = $this->load->view('web/user_panel/signal_dashboard', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);*/


		$url_prefix = base_url();
		$this->load->database();
		$orderby = 'ORDER BY signals.id DESC';
		$groupby = null;
		$where = '';
		$page_index = 0;
		$no_of_record = 5;
		$limit = ' LIMIT '.$no_of_record;
		$filter_by = 'Last Created';
		$data['pager'] = null;
		$criteria = $this->uri->segment(2);
		$key = $this->uri->segment(3);
		if ($criteria == 'page') {
			$page_index = (int)$key;
			$page_index < 0 ? $page_index=0 : $page_index=$page_index;
		}

		$initialSQL = "
		SELECT  * FROM signals ";

		# default
		$sql = $initialSQL . $where . $groupby . $orderby . $limit;

		# only for pager
		if( $criteria == 'page' ){
			if( !isset($_SESSION['sql']) || !$_SESSION['sql'] ){
				$sql = $sql;
			}
			$limit = sprintf("LIMIT %d, %d", $page_index, $no_of_record);		# this is to avoid SQL Injection
			$sql = substr($_SESSION['sql'], 0, strpos($_SESSION['sql'],'LIMIT'));
			$sql = $sql . $limit;
		}

		# load all records
		if( !$this->input->post('filter') ){
			$count_data = $this->db->query( substr($sql,0,strpos($sql,'LIMIT')) );
			$count_data = $count_data->result();
			$data['pager'] = $this->webspice->pager( count($count_data), $no_of_record, $page_index, $url_prefix.'signal_dashboard/page/', 10 );
		}

		$_SESSION['sql'] = $sql;
		$_SESSION['filter_by'] = $filter_by;
		$result = $this->db->query($sql)->result();

		$data['get_record'] = $result;
		$data['filter_by'] = $filter_by;

		// dd($data['get_record']);

		// $this->load->view('admin_new/buyer/manage_buyer', $data);
		$data['body'] = $this->load->view('web/user_panel/signal_dashboard', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);







	}


	public function my_signals() {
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
		else if($user_data->plan_id == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}

		$data['currency_data'] = $this->db->query("SELECT * FROM currency")->result();
		// dd($data['currency_data']);
		$user_id = $this->session->userdata['user_data']->id;
		$user_signals = $this->db->query("SELECT * FROM user_signals WHERE user_id='{$user_id}'")->result();

		$data['has_signal'] = "No";
		if(count($user_signals)) {
			$data['has_signal'] = "Yes";
		}
		else {
			// -- insert all signal to user
			$all_currency_data = array();
			// dd($data['currency_data']);
			foreach($data['currency_data'] as $val) {
				$all_currency_data[] = $val->currency_name;
			}
			// dd($all_currency_data);
			$sql = "
			INSERT INTO user_signals
			(user_id, signal_id, created_at, status)
			VALUES
			( ?, ?, ?, 1 )";
			for($i=0; $i<count($all_currency_data); $i++) {
				$this->db->query($sql, array($user_id, $all_currency_data[$i], now()));
			}

		}

		$all_signals = array();
		foreach($user_signals as $v) {
			$all_signals[] = $v->signal_id;
		}
		$data['all_signals'] = $all_signals;


		if($this->input->post('submit')) {
			$signal_data = $_POST['signal_data'];
			// dd($_POST['signal_data']);

			// del prev signals
			$this->db->query("DELETE FROM user_signals WHERE user_id='{$user_id}'");

			$sql = "
			INSERT INTO user_signals
			(user_id, signal_id, created_at, status)
			VALUES
			( ?, ?, ?, 1 )";
			for($i=0; $i<count($signal_data); $i++) {
				$this->db->query($sql, array($user_id, $signal_data[$i], now()));
			}
			$this->session->set_flashdata('msg', 'Signal saved successfully');
			redirect('my_signals');

		}

		$data['body'] = $this->load->view('web/user_panel/my_signals', $data, TRUE);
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

		// as client request to free user should see forex_news
		/*if($invert == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}
		else if($user_data->plan_id == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}*/

		$data['body'] = $this->load->view('web/user_panel/economic_calendar', $data, TRUE);
		$this->load->view('web/user_panel/admin_master', $data);
    }

    public function billing_address() {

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
		else if($user_data->plan_id == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}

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

		// as client request to free user should see forex_news 
		/*if($invert == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}
		else if($user_data->plan_id == 0) {
			$this->session->set_flashdata('error', 'You are not subscribed');
			redirect('user_panel');
		}*/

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
    	
    	$data['subscription_date'] = $this->db->query("SELECT * FROM subscription_data WHERE user_id='{$user_id}'")->row();
    	if(count($data['subscription_date'])) {
    		$data['subscription_date'] = $data['subscription_date']->created_at;
    	}
    	else {
    		$data['subscription_date'] = "";
    	}
    	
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
    		$plan_id = $this->input->post('pack_id');
    		$payment_type = "Free";
    		if($this->input->post('payment_type')) {
    			$payment_type = $this->input->post('payment_type');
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
	        	'plan_id' => $plan_id,
	        	'plan_amount' => $plan_amount,
	        	'expire_date' => $expire_date,
	        	'created_at'	=> now(),
	        	// 'status'		=> 1
	        );
			$this->db->where('id', $user_id);
			$this->db->update('users', $papana);
	        $last_id = $user_id;

			$data = array();
			$data['ad_id_sess'] = $last_id;
			$data['price'] = $plan_amount;
			$data['plan_description'] = $get_data->plan_description;

	        if($payment_type == "paypal") {
	        	// dd($data);
				$this->session->set_userdata('ad_id_sess', $last_id);
				$this->load->view('ad-paypal-form2', $data);
				return;
	        }
	        else if($payment_type == "stripe") {
	        	// dd($data);
	        	$this->load->view('web/payment_form2', $data);
	        	return;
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

				$headers  = 'From: support@born2trading.com' . "\r\n";
				$headers  .= 'Reply-To: support@born2trading.com' . "\r\n";
				$headers .= "Content-type: text/html\r\n";

				mail($email, "Password Reset", $msg, $headers);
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

	public function terms_of_use() {
		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM cms_pages WHERE page_type='terms_and_conditions'")->row();
		$this->load->view('web/terms_of_use', $data);
	}

	public function privacy() {
		$data = array();
		$data['get_record'] = $this->db->query("SELECT * FROM cms_pages WHERE page_type='privacy_policy'")->row();
		$this->load->view('web/privacy', $data);
	}

}
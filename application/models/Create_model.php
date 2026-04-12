<?php
class Create_model extends CI_Model {

	public function save_user($data){
		$this->db->insert('users', $data);
	}
	
	public function save_survey($data){
		$this->db->insert('survey', $data);
	}
	
	public function save_question($data){
		$this->db->insert('questions', $data);
		$insert_id = $this->db->insert_id();
		
		return $insert_id;
	}

	public function insert_to_advertisement($data) {
		$this->db->insert('advertisement', $data);
		$insert_id = $this->db->insert_id();
		
		return $insert_id;
	}
	
	public function save_question_options($data){
		$this->db->insert('question_options', $data);
	}
	
	public function save_advertisement($data){
		$this->db->insert('advertisement', $data);
	}
	
	public function save_user_question($data){
		$this->db->insert('user_questions', $data);
	}
	
	public function save_user_answer($data){
		$this->db->insert('user_answer', $data);
	}

	public function duplicate_user($email) {
		$mail_chk = $this->db->query("SELECT * FROM users WHERE email='{$email}'")->row();
		if(count($mail_chk)) {
			return false;
		}
		return true;
	}

}
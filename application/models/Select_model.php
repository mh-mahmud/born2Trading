<?php
class Select_model extends CI_Model {

	public function get_all_users(){
		$this->db->select('*');
		$this->db->from('users');
		$query = $this->db->get();
		$result = $query->result();
		
		return $result;
	}
	
	public function get_all_survey(){
		$this->db->select('*');
		$this->db->where('status', 1);
		$this->db->from('survey');
		$query = $this->db->get();
		$result = $query->result();
		
		return $result;
	}

	public function all_questions() {
		// $query = $this->db->query("SELECT * FROM user_questions ORDER by created_at DESC");
		$query = $this->db->query("SELECT user_questions.* FROM user_questions INNER JOIN category ON user_questions.category_id=category.id WHERE category.status=1 AND user_questions.status=1 ORDER by user_questions.created_at DESC");
		// dd($query->result());
		return $query->result();
	}

	public function single_question($id) {
		$this->db->select('*');
		$this->db->from('user_questions');
		$this->db->where('id', $id);
		$query = $this->db->get();
		return $query->row();
	}

	public function single_question_answers($id) {
		/*$this->db->select('*');
		$this->db->from('user_answer');
		$this->db->where('question_id', $id);
		$thid->db->and_where('status', 1);
		dd("Hello");
		$query = $this->db->get();
		return $query->result();*/

		$query = $this->db->query("SELECT * FROM user_answer WHERE question_id='{$id}' AND status=1");
		return $query->result();
	}
	
	public function get_all_questions(){
		$this->db->select('survey.survey_title, questions.id, questions.question_title, question_options.answer_option');
		$this->db->where('survey.id', 1);
		$this->db->where('questions.survey_id=survey.id');
		$this->db->where('question_options.question_id=questions.id');
		$this->db->from('survey');
		$query = $this->db->get();
		$result = $query->result();
		
		return $result;
	}
	
	public function get_all_advertisement(){
		$this->db->select('*');
		$this->db->from('advertisement');
		$query = $this->db->get();
		$result = $query->result();
		
		return $result;
	}
	
	public function select_winners($survey_id){
		$this->db->select('*');
		$this->db->where('survey_id', $survey_id);
		$this->db->order_by('result', 'DESC');
		$this->db->order_by('duration', 'ASC');
		$this->db->limit(3);
		$this->db->from('quiz_result');
		$query = $this->db->get();
		$result = $query->result();
		
		return $result;
	}

	public function search_data($search_data) {
		$get_record = $this->db->query("SELECT * FROM user_questions WHERE question_title LIKE '%{$search_data}%'")->result();
		if(count($get_record)) {
			return $get_record;
		}
		return false;
	}

	public function all_questions_cat_wise($id) {
		$this->db->select('*');
		$this->db->from('user_questions');
		$this->db->where('category_id', $id);
		$this->db->where('status', 1);
		$query = $this->db->get();
		$query = $query->result();
		if(count($query)) {
			return $query;
		}
		return false;
	}

	public function unanswered_questions() {
		$query = $this->db->query("SELECT * FROM user_questions WHERE id NOT IN(SELECT question_id FROM user_answer GROUP By question_id) AND status=1 ORDER BY id DESC")->result();
		if(count($query)) {
			return $query;
		}
		return false;
	}

	public function active_questions() {
		$query = $this->db->query("SELECT * FROM user_questions WHERE id IN(SELECT question_id FROM user_answer GROUP By question_id) AND status=1 ORDER BY tot_answers DESC")->result();
		if(count($query)) {
			return $query;
		}
		return false;
	}
	
	public function get_question_detail($id){
		$this->db->select('*');
		$this->db->where('id', $id);
		$this->db->from('user_questions');
		$query = $this->db->get();
		$result = $query->row();
		
		$data = array('view'=>$result->view+1);
	
		$this->db->where('id', $result->id);
		$this->db->update('user_questions', $data);
		
		return $result;
	}
	
	/*public function project_comment_by_id($id){
		$this->db->select('admin.full_name, project_comment.created_at, project_comment.comment');
		$this->db->join('admin', 'project_comment.user_id = admin.id'); 
		$this->db->where('project_comment.project_id', $id);
		$query = $this->db->get('project_comment');
		return $query->result();
	}*/
	
}
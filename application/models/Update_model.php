<?php
class Update_model extends CI_Model {

	public function user_status_update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('users', $data);
	}
	
	public function ad_status_update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('advertisement', $data);
	}
	
	public function advertisement_pricing_update($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('advertisement_price', $data);
	}

	public function advertisement_pricing_update_new($data)
	{
		$this->db->where('id', $data['id']);
		$this->db->update('advertisement_price', $data);
	}
	
	public function question_like_dislike_update($id, $type){
		$this->db->select($type);
		$this->db->where('id', $id);
		$this->db->from('user_questions');
		$query = $this->db->get();
		$result = $query->row();
		
		if($type == 'like'){
			$data = array('like'=>$result->like+1);
		}else{
			$data = array('dislike'=>$result->dislike+1);
		}
	
		$this->db->where('id', $id);
		$this->db->update('user_questions', $data);
		
		return $data;
	}

}
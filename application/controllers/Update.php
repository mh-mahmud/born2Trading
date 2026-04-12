<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Update extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();
		$this->load->model('update_model');
	}

	public function update_user_status($status, $id)
	{
		$data = array(
			'id' => $id,
			'status' => $status,
		);
		$this->update_model->user_status_update($data);
		redirect('admin/manage_user');
	}

	public function update_category_status($status, $id)
	{
		$data = array(
			'id' => $id,
			'status' => $status,
		);
		$this->db->where('id', $data['id']);
		$this->db->update('category', $data);
		redirect('admin/manage_category');
	}

	public function update_word_status($status, $id)
	{
		$data = array(
			'id' => $id,
			'status' => $status,
		);
		$this->db->where('id', $data['id']);
		$this->db->update('words', $data);
		redirect('admin/manage_words');
	}

	public function delete_category($id)
	{
		$data = array(
			'id' => $id,
		);
		$this->db->where('id', $data['id']);
		$this->db->delete('category', $data);
		$this->session->set_flashdata('msg', 'Category deleted successfully');
		redirect('admin/manage_category');
	}

	public function delete_word($id)
	{
		$data = array(
			'id' => $id,
		);
		$this->db->where('id', $data['id']);
		$this->db->delete('words', $data);
		$this->session->set_flashdata('msg', 'Word deleted successfully');
		redirect('admin/manage_words');
	}
	
	public function update_ad_status($status, $id)
	{
		$data = array(
			'id' => $id,
			'status' => $status,
			'start_from' => date('m/d/Y h:i:s')
		);
		
		$this->update_model->ad_status_update($data);
		redirect('admin/manage_advertisement');
	}
	
	public function update_advertisement_pricing()
	{
		$data = array(
			'id' => $this->input->post('row_id'),
			'one_month' => $this->input->post('one_month'),
			'three_months' => $this->input->post('three_months'),
			'six_months' => $this->input->post('six_months'),
			'one_year' => $this->input->post('one_year'),
			'add_type' => $this->input->post('add_type'),
		);
		
		$this->update_model->advertisement_pricing_update($data);
		redirect('admin/manage_advertisement_price');
	}

	public function update_advertisement_page_pricing()
	{
		$data_1 = array(
			'id' => 1,
			'home_page' => $this->input->post('home_page_text'),
			'active_questions' => $this->input->post('active_page_text'),
			'unanswered_questions' => $this->input->post('unanswer_page_text')
		);
		$data_2 = array(
			'id' => 2,
			'home_page' => $this->input->post('home_page_banner'),
			'active_questions' => $this->input->post('active_page_banner'),
			'unanswered_questions' => $this->input->post('unanswer_page_text')
		);

		$this->db->where('id', $data_1['id']);
		$this->db->update('add_page_price', $data_1);
		$this->db->where('id', $data_2['id']);
		$this->db->update('add_page_price', $data_2);
		redirect('admin/manage_advertisement_price');
	}

	public function update_advertisement_pricing_new() {
		$query_type = $this->input->post('query_type');
		$add_type = $this->input->post('add_type');
		$category_id = $this->input->post('category_id');
		$one_month = $this->input->post('one_month');
		$three_months = $this->input->post('three_months');
		$six_months = $this->input->post('six_months');
		$one_year = $this->input->post('one_year');
		$data = array(
			'add_type' => $add_type,
			'category_id' => $category_id,
			'one_month' => $one_month,
			'three_months' => $three_months,
			'six_months' => $six_months,
			'one_year' => $one_year
		);

		if($query_type == "update_this") {
			$this->db->where('category_id', $category_id);
			$this->db->where('add_type', $add_type);
			$this->db->update('advertisement_price', $data);
		}
		else if($query_type == "insert_this") {
			$this->db->insert('advertisement_price', $data);
		}
		redirect('admin/manage_advertisement_price');
	}
	
	public function ad_expire()
	{
		$this->db->select('*');
		$this->db->from('advertisement');
		$query = $this->db->get();
		$result = $query->result();
		
		foreach($result as $val)
		{
		//echo $val->duration+strtotime($val->start_from) . ' ' . strtotime(date('m/d/Y h:i:s'));
			if($val->duration+strtotime($val->start_from) < strtotime(date('m/d/Y h:i:s')))
			{
				$data = array(
					'id' => $val->id,
					'status' => 0,
				);
	
				$this->update_model->ad_status_update($data);
			}
		}
	}
}

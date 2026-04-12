<div class="row">
		<h2 class="page-header">Manage Winners</h2>
</div>
<!-- /.row -->
<div class="row">

<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th>Winner Name</th>
			<th style="width: 30%">Survey Title</th>
			<th>Point</th>
			<th>Duration</th>
			<th>Created</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($all_winners as $key=>$winner){ ?>
			<tr>
				<td><?php echo $key+1; ?></td>
				<td><?php 
					$this->db->select('full_name');
					$this->db->where('id', $winner->user_id);
					$this->db->from('users');
					$query = $this->db->get();
					$result = $query->row();
					
					echo $result->full_name; 
				?></td>
				<td><?php 
					$this->db->select('survey_title');
					$this->db->where('id', $winner->survey_id);
					$this->db->from('survey');
					$query = $this->db->get();
					$result = $query->row();
					
					echo $result->survey_title; ?></td>
				<td style="font-weight: bold"><?php echo $winner->result; ?></td>
				<td><?php echo number_format((($winner->duration/1000)/60), 2); ?> Min</td>
				<td><?php echo date('d M, Y', strtotime($winner->created_at)); ?></td>
			</tr>
		<?php } ?>
	</tbody>
</table>
</div>

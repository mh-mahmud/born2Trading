<div class="row">
		<h3 class="page-header">Manage User Questions</h2>

		<form method="POST" action="">

		    <div class="form-group col-md-4">
		      <label for="question">Question</label>
		      <input type="text" class="form-control" id="question" name="question" />
		    </div>
		    <div class="form-group col-md-3">
		      <label for="ip_address">IP Address</label>
		      <input type="text" class="form-control" id="ip_address" name="ip_address" />
		    </div>
		    <div class="form-group col-md-2">
		      <label for="word_name">&nbsp;</label>
		      <input type="submit" name="submit" value="Submit" class="form-control btn btn-primary">
		    </div>

		</form>

</div>
<!-- /.row -->
<div class="row">
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th width="40%">Question</th>
			<th>Category</th>
			<th>User</th>
			<th>User IP</th>
			<th>Like</th>
			<th>Dislike</th>
			<th>View</th>
			<th>Total Answers</th>
			<th>Created at</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$i=1;
			foreach($get_record as $val) {
				$user_data = $this->db->query("SELECT * FROM users WHERE id='{$val->user_id}'")->row();
				$category = $this->db->query("SELECT * FROM category WHERE id='{$val->category_id}'")->row();

		?>
		<tr>
			<td><?php echo $i; ?></td>
			<td><?php echo $val->question_desc ?></td>
			<td><?php echo $category->category_name; ?></a></td>
			<td><?php echo $user_data->username; ?></td>
			<td><?php echo $val->user_ip; ?></td>
			<td><?php echo $val->like; ?></td>
			<td><?php echo $val->dislike; ?></td>
			<td><?php echo $val->view; ?></td>
			<td><?php echo $val->tot_answers; ?></td>
			<td><?php echo date("Y-m-d", strtotime($val->created_at)) ?></td>
		</tr>
		<?php $i++; } ?>
	</tbody>
</table>
</div>

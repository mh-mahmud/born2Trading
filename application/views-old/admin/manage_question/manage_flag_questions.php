<div class="row">
		<h2 class="page-header">Manage Flag Questions</h2>
</div>
			<?php if($this->session->flashdata('msg')){ ?>
		                <div class="col-md-12 alert-success" style="padding: 15px;">
					<?php echo $this->session->flashdata('msg'); ?>
				</div>
			  <?php } ?>

			  <?php if($this->session->flashdata('error')){ ?>
		                <div class="col-md-12 alert-warning" style="padding: 15px;">
					<?php echo $this->session->flashdata('error'); ?>
				</div>
			  <?php } ?><br /><br />
<!-- /.row -->

<div class="row">
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th style="width: 30%">Question Details</th>
			<th>Category</th>
			<th>Created By</th>
			<!-- <th>Email</th> -->
			<th>Status</th>
			<th>Date</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php
			foreach($get_record as $key=>$val) {
				$user_data = $this->db->query("SELECT * FROM users WHERE id='{$val->user_id}'")->row();
				$category = $this->db->query("SELECT * FROM category WHERE id='{$val->category_id}'")->row();
		?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $val->question_desc; ?></td>
			<td><a data-cat-name="<?php echo $category->category_name; ?>" data-cat-id="<?php echo $category->id; ?>" data-question-id="<?php echo $val->id; ?>" class="cat-details" href="#"><?php echo $category->category_name; ?></a></td>
			<td><?php echo $user_data->username; ?></td>
			<!-- <td><?php //echo $user_data->email; ?></td> -->
			<td style="font-weight: bold"><?php echo ($val->status==1)? '<span style="color: green">Active</span>':'<span style="color: red">Inactive</span>'; ?></td>
			<td><?php echo date('d M, Y', strtotime($val->created_at)); ?></td>
			<td>
				<?php if($val->status==0){ ?>
					<a href="<?php echo base_url('admin/update_question_flag_status/1/' . $val->id); ?>">
						<button class="btn btn-xs btn-success">Active</button>
					</a>
				<?php }else{ ?>
					<a href="<?php echo base_url('admin/update_question_flag_status/0/' . $val->id); ?>">
						<button class="btn btn-xs btn-warning">Deactive</button>
					</a>
				<?php } ?>
					<a href="<?php echo base_url('admin/delete_question_flag/' . $val->id); ?>">
						<button class="btn btn-xs btn-danger">Delete</button>
					</a>
					<a href="<?php echo base_url('admin/question_flag_details/' . $val->id); ?>">
						<button class="btn btn-xs btn-info">View Flagged By</button>
					</a>
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>
</div>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
         <form method="post" action="<?php echo base_url('change_category'); ?>">
         <input type="hidden" name="question_id" id="question_id">
	    <div class="form-group">
	      <label for="word_name">Category Name:</label>
	      <select name="category_name" class="form-control" id="category_name" required>
	      	<?php foreach($all_cat as $cat) : ?>
	      		<option value="<?php echo $cat->id; ?>"><?php echo $cat->category_name; ?></option>
	      	<?php endforeach; ?>
	      </select>

	    </div>
	    <div class="form-group">
	    	<button type="submit" class="btn btn-success pull-right">Submit</button>
	    	<p>&nbsp;</p>
	    </div>
	 </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

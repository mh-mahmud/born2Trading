<div class="row">
		<h2 class="page-header">Manage Sponsor</h2>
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
<!-- Trigger the modal with a button -->
<p style="margin-bottom: 10px">
	<a class="btn btn-success" href="<?php echo base_url('admin/create_sponsor') ?>">Create Sponsor</a>
</p>

<div class="row">
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th>Survey Name</th>
			<th>Title</th>
			<th>Upload File</th>
			<th>Created</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($get_data as $key=>$val){ ?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td>
				<?php
					$survey_name = $this->db->query("SELECT survey_title FROM survey WHERE id='{$val->survey_id}'")->row();
					if(count($survey_name)) {
						echo $survey_name->survey_title;
					}
				?>
			</td>
			<td><?php echo $val->sponsor_title; ?></td>
			<td>
				<img width="100" src="<?php echo base_url(); ?>uploads/sponsor/<?php echo $val->upload_file; ?>">
			</td>
			<td><?php echo date('d M, Y', strtotime($val->created_at)); ?></td>
			<td>
				<a class="edit-val" href="<?php echo base_url('admin/edit_sponsor/' . $val->id); ?>">
					<button class="btn btn-sm btn-primary">Edit</button>
				</a>
				<a href="<?php echo base_url('admin/delete_sponsor/' . $val->id); ?>">
					<button class="btn btn-sm btn-warning">Delete</button>
				</a>
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>
</div>

<!-- Create Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <!-- <h4 class="modal-title">Create Survey</h4> -->
      </div>
      <div class="modal-body">
         <form method="post" action="<?php echo base_url('create_category'); ?>">
	    <div class="form-group">
	      <label for="email">Category Name:</label>
	      <input type="text" class="form-control" id="category_name" name="category_name" placeholder="Category Name" required />
	    </div>
	    <div class="form-group">
	    	<button type="submit" class="btn btn-success pull-right">Submit</button>
	    	<!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> -->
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

<!-- Edit Modal -->
<div id="editModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <!-- <h4 class="modal-title">Create Survey</h4> -->
      </div>
      <div class="modal-body">
        <form method="post" action="<?php echo base_url('admin/edit_category'); ?>">
        	<input type="hidden" id="edit_category_id" name="edit_category_id">
	    <div class="form-group">
	      <label for="email">Category Name:</label>
	      <input type="text" class="form-control" id="edit_category_name" name="edit_category_name" placeholder="Category Name" required />
	    </div>
	    <div class="form-group">
	    	<button type="submit" class="btn btn-success pull-right">Submit</button>
	    	<!-- <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button> -->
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
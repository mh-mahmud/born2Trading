<div class="row">
		<h2 class="page-header">View Question Flagged By</h2>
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

<a class="btn btn-danger" href="<?php echo base_url(); ?>manage_flag_questions">Go Back</a><br><br>

<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th>Created By</th>
			<th>Email</th>
			<th>IP</th>
			<th>Report Status</th>
			<th>Date</th>
		</tr>
	</thead>
	<tbody>
		<?php
			foreach($get_record as $key=>$val) {
				$user_data = $this->db->query("SELECT * FROM users WHERE id='{$val->user_id}'")->row();
		?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $user_data->username; ?></td>
			<td><?php echo $user_data->email; ?></td>
			<td><?php echo $val->ip_address; ?></td>
			<td style="font-weight: bold"><label class="label label-danger"><?php echo $val->report_status; ?></label></td>
			<td><?php echo date('d M, Y', strtotime($val->created_at)); ?></td>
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
         <form method="post" action="<?php echo base_url('create_word'); ?>">
	    <div class="form-group">
	      <label for="word_name">Word Name:</label>
	      <input type="text" class="form-control" id="word_name" name="word_name" placeholder="Word Name" required />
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

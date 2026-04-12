<div class="row">
		<h2 class="page-header">Manage Words</h2>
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
	<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">Add Words</button>
</p>
<!-- <div class="row">
	<a class="btn btn-primary" href="<?php //echo base_url('create_category'); ?>"><i class="fa fa-plus"></i> Create Category</a>
</div><br> -->
<div class="row">
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th style="width: 30%">Word Name</th>
			<th>Status</th>
			<th>Created</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($get_record as $key=>$val){ ?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $val->word_name; ?></td>
			<td style="font-weight: bold"><?php echo ($val->status==1)? '<span style="color: green">Active</span>':'<span style="color: red">Inactive</span>'; ?></td>
			<td><?php echo date('d M, Y', strtotime($val->created_at)); ?></td>
			<td>
				<?php if($val->status==0){ ?>
					<a href="<?php echo base_url('update/update_word_status/1/' . $val->id); ?>">
						<button class="btn btn-sm btn-success">Active</button>
					</a> 
				<?php }else{ ?>
					<a href="<?php echo base_url('update/update_word_status/0/' . $val->id); ?>">
						<button class="btn btn-sm btn-danger">Deactive</button>
					</a>
				<?php } ?>
					<a href="<?php echo base_url('update/delete_word/' . $val->id); ?>">
						<button class="btn btn-sm btn-warning">Delete</button>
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

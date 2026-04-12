<div class="row">
		<h2 class="page-header">Manage Survey</h2>
</div>
<!-- /.row -->
<div class="row">

                <?php if($this->session->flashdata('msg')){ ?>
                            <div class="col-md-12 alert-success" style="padding: 15px;">
                        <?php echo $this->session->flashdata('msg'); ?>
                    </div><br />
                <?php } ?>

                <?php if($this->session->flashdata('error')){ ?>
                            <div class="col-md-12 alert-warning" style="padding: 15px;">
                        <?php echo $this->session->flashdata('error'); ?>
                    </div><br />
                <?php } ?>

<!-- Trigger the modal with a button -->
<p style="margin-bottom: 10px">
	<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">Create Survey</button>
</p>

<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th style="width: 30%">Survey Title</th>
			<th>Start Date</th>
			<th>Duration</th>
			<th>Created</th>
			<th>Status</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($all_survey as $key=>$survey){ ?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $survey->survey_title; ?></td>
			<td><?php echo date('d M, Y g.iA', strtotime($survey->survey_start_date)); ?></td>
			<td style="font-weight: bold"><?php echo $survey->survey_duration; ?> Min</td>
			<td><?php echo date('d M, Y', strtotime($survey->created_at)); ?></td>
			<td style="font-weight: bold"><?php echo ($survey->status==1)? '<span style="color: green">Active</span>':'<span style="color: red">Finished</span>'; ?></td>
			<td>
				<a class="btn btn-primary btn-xs" href="<?php echo base_url('view_questions/'.$survey->id); ?>">Questions</a>
				<a class="btn btn-success btn-xs" href="<?php echo base_url('view_winners/'.$survey->id); ?>">Winners</a>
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
        <h4 class="modal-title">Create Survey</h4>
      </div>
      <div class="modal-body">
         <form method="post" action="<?php echo base_url('create/create_survey'); ?>">
	    <div class="form-group">
	      <label for="email">Survey Title:</label>
	      <input type="text" class="form-control" id="survey_title" name="survey_title" placeholder="Survey Title" required autocomplete="off" />
	    </div>
	    <div class="col-md-8" style="padding-left: 0px">
		    <div class="form-group">
		      <label for="pwd">Survey Start Date:</label>
		      <input type="text" class="form-control" id="survey_start_date" name="survey_start_date" placeholder="Survey Start Date" required autocomplete="off" />
		    </div>
	    </div>
	    <div class="col-md-4" style="padding-right: 0px">
		    <div class="form-group">
		      <label for="pwd">Time:</label>
		      <select class="form-control" name="survey_time" required>
		      	<option value="00:00">00:00</option>
		      	<option value="00:30">00:30</option>
		      	<option value="01:00">01:00</option>
		      	<option value="01:30">01:30</option>
		      	<option value="02:00">02:00</option>
		      	<option value="02:30">02:30</option>
		      	<option value="03:00">03:00</option>
		      	<option value="03:30">03:30</option>
		      	<option value="04:00">04:00</option>
		      	<option value="04:30">04:30</option>
		      	<option value="05:00">05:00</option>
		      	<option value="05:30">05:30</option>
		      	<option value="06:00">06:00</option>
		      	<option value="06:30">06:30</option>
		      	<option value="07:00">07:00</option>
		      	<option value="07:30">07:30</option>
		      	<option value="08:00">08:00</option>
		      	<option value="08:30">08:30</option>
		      	<option value="09:00">09:00</option>
		      	<option value="09:30">09:30</option>
		      	<option value="10:00">10:00</option>
		      	<option value="10:30">10:30</option>
		      	<option value="11:00">11:00</option>
		      	<option value="11:30">11:30</option>
		      	<option value="12:00">12:00</option>
		      	<option value="12:30">12:30</option>
		      	<option value="13:00">13:00</option>
		      	<option value="13:30">13:30</option>
		      	<option value="14:00">14:00</option>
		      	<option value="14:30">14:30</option>
		      	<option value="15:00">15:00</option>
		      	<option value="15:30">15:30</option>
		      	<option value="16:00">16:00</option>
		      	<option value="16:30">16:30</option>
		      	<option value="17:00">17:00</option>
		      	<option value="17:30">17:30</option>
		      	<option value="18:00">18:00</option>
		      	<option value="18:30">18:30</option>
		      	<option value="19:00">19:00</option>
		      	<option value="19:30">19:30</option>
		      	<option value="20:00">20:00</option>
		      	<option value="20:30">20:30</option>
		      	<option value="21:00">21:00</option>
		      	<option value="22:00">22:00</option>
		      	<option value="22:30">2:30</option>
		      	<option value="23:00">23:00</option>
		      	<option value="23:30">23:30</option>
		      </select>
		    </div>
	    </div>
	    <div class="form-group">
	      <label for="pwd">Survey Duration:</label>
	      <input type="text" class="form-control" id="survey_duration" name="survey_duration" placeholder="Survey Duration" required autocomplete="off" />
	    </div>
	    <div class="form-group">
	    	<button type="submit" class="btn btn-success pull-right">Submit</button>
	    </div>
	 </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

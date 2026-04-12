<div class="row">
		<h2 class="page-header">Manage Question Set</h2>
</div>
<!-- /.row -->
<div class="row">
<p style="margin-bottom: 10px">
	<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">Create Question</button>
</p>

<p style="margin-bottom: 10px; font-weight: bold; font-size: 22px">

</p>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th>Survey Name</th>
			<th style="width: 30%">Question Title</th>
			<th>Options</th>
			<th>Answer</th>
			<th>Created at</th>
		</tr>
		<?php $i=1; foreach($get_record as $val) : ?>
			<tr>
				<td><?php echo $i; ?></td>
				<td>
					<?php
						$name = $this->db->query("SELECT survey_title FROM survey WHERE id='{$val->SURVEY_ID}'")->row();
						if(count($name)) {
							echo $name->survey_title;
						}
					?>
				</td>
				<td><?php echo $val->QUESTION; ?></td>
				<td>
					<?php
						echo $val->OPTION_1 . "<br />";
						echo $val->OPTION_2 . "<br />";
						echo $val->OPTION_3 . "<br />";
						echo $val->OPTION_4 . "<br />";
						echo $val->OPTION_5 . "<br />";
						echo $val->OPTION_6 . "<br />";
					?>
				</td>
				<td>
					<?php
						switch ($val->ANSWER) {
							case '1':
								echo $val->OPTION_1;
								break;
							case '2':
								echo $val->OPTION_2;
								break;
							case '3':
								echo $val->OPTION_3;
								break;
							case '4':
								echo $val->OPTION_4;
								break;
							case '5':
								echo $val->OPTION_5;
								break;
							case '6':
								echo $val->OPTION_6;
								break;
						}
					?>
				</td>
				<td><?php echo $val->CREATED_DATE; ?></td>
			</tr>
		<?php $i++; endforeach; ?>
	</thead>
	<tbody>
		<tr>

		</tr>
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
	        <form method="post" action="<?php echo base_url('create/create_question_set'); ?>">
				<div class="form-group">
				  <label for="email">Survey Title:</label>
				  <select class="form-control" name="survey_id" id="survey_id" required>
					<option value="">---Select Serve---</option>
					<?php foreach($all_survey as $key=>$survey){ ?>
						<option value="<?php echo $survey->id; ?>"><?php echo $survey->survey_title; ?></option>
					<?php } ?>
				  </select>
				</div>
				<div class="form-group">
				  <label for="pwd">Question Title:</label>
				  <input type="text" class="form-control" id="question_title" name="question_title" placeholder="Question Title"/>
				</div>
				<div class="form-group">
				<!-- <p class="btn btn-success" onclick="myFunction()">+</p> -->
				  <table id="option_table" class="table table-bordered" cellspacing="0" width="100%">
					<tr>
						<td><input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option one"/></td>
						<td><input type="checkbox" name="is_answer[]" value="1"/> Is Answer</td>
					</tr>
					<tr>
						<td><input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option two"/></td>
						<td><input type="checkbox" name="is_answer[]" value="2"/> Is Answer</td>
					</tr>
					<tr>
						<td><input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option three"/></td>
						<td><input type="checkbox" name="is_answer[]" value="3"/> Is Answer</td>
					</tr>
					<tr>
						<td><input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option four"/></td>
						<td><input type="checkbox" name="is_answer[]" value="4"/> Is Answer</td>
					</tr>
					<tr>
						<td><input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option five"/></td>
						<td><input type="checkbox" name="is_answer[]" value="5"/> Is Answer</td>
					</tr>
					<tr>
						<td><input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option six"/></td>
						<td><input type="checkbox" name="is_answer[]" value="6"/> Is Answer</td>
					</tr>
				  </table>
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
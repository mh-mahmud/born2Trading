<div class="row">
		<h2 class="page-header">Manage Question Set</h2>
</div>
<!-- /.row -->
<div class="row">
<p style="margin-bottom: 10px">
	<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal">Create Question</button>
</p>
<?php
$this->db->select('*');
$this->db->where('status', 1);
$this->db->from('survey');
$query = $this->db->get();
$survey = $query->row();
?>

<p style="margin-bottom: 10px; font-weight: bold; font-size: 22px">
	<?php echo $survey->survey_title; ?>
</p>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Sl</th>
			<th style="width: 30%">Question Title</th>
			<th>Options</th>
			<th>Answer</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$this->db->select('*');
		$this->db->where('survey_id', $survey->id);
		$this->db->from('questions');
		$query = $this->db->get();
		$questions = $query->result();
		// dd($questions);
		foreach($questions as $key=>$question){ ?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $question->question_title; ?></td>
			<td>
				<?php
				$this->db->select('*');
				$this->db->where('question_id', $question->id);
				$this->db->from('question_options');
				$query = $this->db->get();
				$question_options = $query->result();
				foreach($question_options as $key=>$option){  
					echo $key+1 . '. ' . $option->answer_option . '<br>'; 
				} ?>
			</td>
			<td>
				<?php
				$this->db->select('*');
				$this->db->where('question_id', $question->id);
				$this->db->where('is_answer', 1);
				$this->db->from('question_options');
				$query = $this->db->get();
				$question_options = $query->result();
				foreach($question_options as $key=>$option){  
					echo $key+1 . '. ' . $option->answer_option . '<br>'; 
				} ?>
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
<script>
function myFunction() {
    var table = document.getElementById("option_table");
    var row = table.insertRow(0);
    var cell1 = row.insertCell(0);
    var cell2 = row.insertCell(1);
    var papana = 1;
    cell1.innerHTML = '<input type="text" class="form-control" id="answer_option" name="answer_option[]" placeholder="Option"/>';
    cell2.innerHTML = '<input type="checkbox" name="is_answer" value="1"/> Is Answer';
}
</script>

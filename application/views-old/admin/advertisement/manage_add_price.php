<div class="row">
		<h2 class="page-header">Manage Advertisement Pricing</h2>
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


<h4>Text Page Pricing</h4>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Page Name</th>
			<th>15 Days</th>
			<th>30 Days</th>
			<th>60 Days</th>
			<th>90 Days</th>
		</tr>
	</thead>
	<tbody>
		<form method="post" action="<?php echo base_url('admin/update_text_pricing'); ?>">
			<?php 
			$page_data = $this->db->query("SELECT * FROM text_page_price")->result();
			foreach($page_data as $page) { ?>

				<tr>
					<td><?php echo ucwords(str_replace("_", " ", $page->page_name)); ?></td>
					<td><input type="text" class="form-control" name="_15_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_15_days; ?>"/></td>
					<td><input type="text" class="form-control" name="_30_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_30_days; ?>"/></td>
					<td><input type="text" class="form-control" name="_60_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_60_days; ?>"/></td>
					<td><input type="text" class="form-control" name="_90_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_90_days; ?>"/></td>
				</tr>

			<?php } ?>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td><input type="submit" class="btn btn-primary" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>
			</tr>
		</form>
	</tbody>
</table>
<hr />

<h4>Banner Page Pricing</h4>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th>Page Name</th>
			<th>15 Days</th>
			<th>30 Days</th>
			<th>60 Days</th>
			<th>90 Days</th>
		</tr>
	</thead>
	<tbody>
		<form method="post" action="<?php echo base_url('admin/update_banner_pricing'); ?>">
			<?php 
			$page_data = $this->db->query("SELECT * FROM banner_page_price")->result();
			foreach($page_data as $page) { ?>

				<tr>
					<td><?php echo ucwords(str_replace("_", " ", $page->page_name)); ?></td>
					<td><input type="text" class="form-control" name="_15_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_15_days; ?>"/></td>
					<td><input type="text" class="form-control" name="_30_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_30_days; ?>"/></td>
					<td><input type="text" class="form-control" name="_60_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_60_days; ?>"/></td>
					<td><input type="text" class="form-control" name="_90_days_<?php echo $page->page_name; ?>" value="<?php echo $page->_90_days; ?>"/></td>
				</tr>

			<?php } ?>
			<tr>
				<td></td>
				<td></td>
				<td></td>
				<td></td>
				<td><input type="submit" class="btn btn-warning" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>
			</tr>
		</form>
	</tbody>
</table>
<hr />



<h4>Text Advertisement</h4>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th style="width: 30%">Category Name</th>
			<th>One Month</th>
			<th>Three Months</th>
			<th>Six Months</th>
			<th>One Year</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$type_one_result = $this->db->query("SELECT * FROM category")->result();
		foreach($type_one_result as $type_one_val) { ?>

			<form method="post" action="<?php echo base_url('update/update_advertisement_pricing_new'); ?>">

			<?php
				$papana_val = $this->db->query("SELECT * FROM advertisement_price WHERE category_id='{$type_one_val->id}' AND add_type=1")->row();
				if(count($papana_val)) {
					$one_month = $papana_val->one_month;
					$three_months = $papana_val->three_months;
					$six_months = $papana_val->six_months;
					$one_year = $papana_val->one_year;
					echo '<input type="hidden" name="query_type" value="update_this">';
				}
				else {
					$one_month = "";
					$three_months = "";
					$six_months = "";
					$one_year = "";
					echo '<input type="hidden" name="query_type" value="insert_this">';
				}
			?>

				<input type="hidden" name="add_type" value="1"/>
				<input type="hidden" name="category_id" value="<?php echo $type_one_val->id; ?>"/>
				<tr>
					<td><?php echo $type_one_val->category_name; ?></td>
					<td><input type="text" class="form-control" name="one_month" value="<?php echo $one_month; ?>"/></td>
					<td><input type="text" class="form-control" name="three_months" value="<?php echo $three_months; ?>"/></td>
					<td><input type="text" class="form-control" name="six_months" value="<?php echo $six_months; ?>"/></td>
					<td><input type="text" class="form-control" name="one_year" value="<?php echo $one_year; ?>"/></td>
					<td>
						<button class="btn btn-success">Update</button>
					</td>
				</tr>
			</form>

		<?php } ?>
	</tbody>
</table>
<hr/>

<h4>Banner Advertisement</h4>
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th style="width: 30%">Category Name</th>
			<th>One Month</th>
			<th>Three Months</th>
			<th>Six Months</th>
			<th>One Year</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php 
		$type_one_result = $this->db->query("SELECT * FROM category")->result();
		foreach($type_one_result as $type_one_val) { ?>

			<form method="post" action="<?php echo base_url('update/update_advertisement_pricing_new'); ?>">

			<?php
				$papana_val = $this->db->query("SELECT * FROM advertisement_price WHERE category_id='{$type_one_val->id}' AND add_type=2")->row();
				if(count($papana_val)) {
					$one_month = $papana_val->one_month;
					$three_months = $papana_val->three_months;
					$six_months = $papana_val->six_months;
					$one_year = $papana_val->one_year;
					echo '<input type="hidden" name="query_type" value="update_this">';
				}
				else {
					$one_month = "";
					$three_months = "";
					$six_months = "";
					$one_year = "";
					echo '<input type="hidden" name="query_type" value="insert_this">';
				}
			?>

				<input type="hidden" name="add_type" value="2"/>
				<input type="hidden" name="category_id" value="<?php echo $type_one_val->id; ?>"/>
				<tr>
					<td><?php echo $type_one_val->category_name; ?></td>
					<td><input type="text" class="form-control" name="one_month" value="<?php echo $one_month; ?>"/></td>
					<td><input type="text" class="form-control" name="three_months" value="<?php echo $three_months; ?>"/></td>
					<td><input type="text" class="form-control" name="six_months" value="<?php echo $six_months; ?>"/></td>
					<td><input type="text" class="form-control" name="one_year" value="<?php echo $one_year; ?>"/></td>
					<td>
						<button class="btn btn-success">Update</button>
					</td>
				</tr>
			</form>

		<?php } ?>
	</tbody>
</table>
<hr/>


</div>

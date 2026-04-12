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

<div class="row">
		<h2 class="page-header">Manage Adsense</h2>
</div>
<!-- /.row -->
<div class="row">


<!-- <h4>Page Advertisement Pricing</h4> -->
<table id="example" class="table table-bordered" cellspacing="0" width="100%">
	<thead>
		<tr>
			<th style="width: 30%">#</th>
			<th>Adsense URL</th>
		</tr>
	</thead>
	<tbody>
		<form method="post" action="">
			<?php $page_data = $this->db->query("SELECT * FROM adsense")->result(); if(count($page_data)) : ?>

				<tr>
					<td>Link 1</td>
					<td><textarea rows="10" cols="50" class="form-control" name="link_url_1"><?php echo $page_data[0]->link_url; ?></textarea></td>
				</tr>
				<tr>
					<td>Link 2</td>
					<td><textarea rows="10" cols="50" class="form-control" name="link_url_2"><?php echo $page_data[1]->link_url; ?></textarea></td>
				</tr>
				<tr>
					<td></td>
					<td><input type="submit" class="btn btn-danger" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>
				</tr>
			<?php endif; ?>
		</form>
	</tbody>
</table>
<hr />

</div>

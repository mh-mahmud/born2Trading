<script src='http://cdn.tinymce.com/4/tinymce.min.js'></script>

  <script>

  tinymce.init({

  	selector: '#description',

  	height: 400,

  });

  </script>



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

		<h2 class="page-header">Terms &amp; Condiitons</h2>

</div>

<!-- /.row -->

<div class="row">





<!-- <h4>Page Advertisement Pricing</h4> -->

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<tbody>

		<form method="post" action="" enctype="multipart/form-data">



				<tr>

					<td>Page Type</td>

					<td>

						<input disabled type="text" class="form-control" name="page_type" value="<?php echo $get_data->page_type; ?>">

					</td>

				</tr>



				<tr>

					<td>Page Title</td>

					<td>

						<input required type="text" class="form-control" name="page_title" value="<?php echo $get_data->page_title; ?>">

					</td>

				</tr>



				<tr>

					<td>Description</td>

					<td>

						<textarea rows="10" class="form-control" id="description" name="description" required><?php echo $get_data->description; ?></textarea>

					</td>

				</tr>



				<!-- <tr>

					<td>Upload File</td>

					<td>

						<input type="file" name="upload_file" class="form-control">

						<p>

							<?php //if($get_data->upload_file) : ?>

								<img width="100" src="<?php //echo base_url(); ?>uploads/cms_pages/<?php //echo $get_data->upload_file; ?>">

							<?php //endif; ?>

						</p>

					</td>

				</tr> -->

				<tr>

					<td></td>

					<td><input type="submit" class="btn btn-danger" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>

				</tr>

		</form>

	</tbody>

</table>

<hr />



</div>


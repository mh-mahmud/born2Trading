<script src='http://cdn.tinymce.com/4/tinymce.min.js'></script>
  <script>
  tinymce.init({
  	selector: '#description',
  	height: 500,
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

		<h2 class="page-header">Edit Blog</h2>

</div>

<!-- /.row -->

<div class="row">



<!-- <h4>Page Advertisement Pricing</h4> -->

<table id="example" class="table table-bordered" cellspacing="0" width="100%">

	<tbody>

		<form method="post" action="" enctype="multipart/form-data">



				<tr>

					<td>Category Name</td>

					<td>

						<select class="form-control" name="category_id">

							<?php foreach($categories as $cat) : ?>

								<option <?php echo ($cat->id==$get_data->category_id) ? "selected" : ""; ?> value="<?php echo $cat->id; ?>"><?php echo $cat->category_name; ?></option>

							<?php endforeach; ?>

						</select>

					</td>

				</tr>



				<tr>

					<td>Blog Title</td>

					<td>

						<input type="text" class="form-control" name="blog_name" value="<?php echo $get_data->blog_name; ?>">

					</td>

				</tr>



				<tr>

					<td>Description</td>

					<td>

						<textarea id="description" rows="10" class="form-control" name="description"><?php echo $get_data->description; ?></textarea>

					</td>

				</tr>



				<tr>

					<td>Upload File</td>

					<td>

						<input type="file" name="upload_file" class="form-control">

						<p>

							<img width="100" src="<?php echo base_url(); ?>uploads/blogs/<?php echo $get_data->upload_file; ?>">

						</p>

					</td>

				</tr>

				<tr>

					<td></td>

					<td><input type="submit" class="btn btn-danger" name="submit" value="&nbsp;&nbsp;submit&nbsp;&nbsp;"></td>

				</tr>

		</form>

	</tbody>

</table>

<hr />



</div>


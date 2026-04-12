<div class="row">
	<h2 class="page-header">Manage Advertisement</h2>
	<a href="<?php echo base_url(); ?>create_add" class="btn btn-primary">Create Advertisement</a><br /><br>
</div>

<!-- /.row -->
<div class="row">
<table id="example" class="table table-bordered table-responsive" cellspacing="0" style="max-width:600px !important">
	<thead>
		<tr>
			<th>Sl</th>
			<th>Name</th>
			<th>Company Name</th>
			<th>Phone</th>
			<th>Email</th>
			<th>URL</th>
			<th>Add Type</th>
			<th>Image</th>
			<th>Name of Advertiser</th>
			<th>Advertiser Company</th>
			<th>Description</th>
			<th>Website</th>
			<th>Add Space</th>
			<th>Categories</th>
			<th>Duration</th>
			<th>Created</th>
			<th>Status</th>
			<th>Action</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach($all_advertisement as $key=>$advertisement){ ?>
		<tr>
			<td><?php echo $key+1; ?></td>
			<td><?php echo $advertisement->name; ?></td>
			<td><?php echo $advertisement->company_name; ?></td>
			<td><?php echo $advertisement->phone; ?></td>
			<td><?php echo $advertisement->email; ?></td>
			<td><?php echo $advertisement->url; ?></td>
			<td><?php echo $advertisement->add_type; ?></td>
			<td>
				<?php if($advertisement->attachment) : ?>
					<a target="_blank" href="<?php echo base_url() ?>uploads/advertisement/<?php echo $advertisement->attachment; ?>"><img width="100" height="50" src="<?php echo base_url() ?>uploads/advertisement/<?php echo $advertisement->attachment; ?>"></a>
				<?php endif; ?>
			</td>
			<td><?php echo $advertisement->name_of_advertiser; ?></td>
			<td><?php echo $advertisement->advertiser_company; ?></td>
			<td><?php echo $advertisement->add_description; ?></td>
			<td><?php echo $advertisement->add_website; ?></td>
			<td><?php echo $advertisement->add_space; ?></td>
			<td>
				<?php
					$all_cat = explode(",", $advertisement->selectcat);
					foreach($all_cat as $cat) {
						$cat_name = $this->db->query("SELECT category_name FROM category WHERE id='{$cat}'")->row();
						if(count($cat_name)) {
							echo $cat_name->category_name . "<br />";
						}
					}
				?>
			</td>
			<td><?php echo $advertisement->addurarion; ?></td>
			<td><?php echo date('d M, Y', strtotime($advertisement->created_at)); ?></td>
			<td style="font-weight: bold"><?php echo ($advertisement->status==1)? '<span style="color: green">Active</span>':'<span style="color: red">Inactive</span>'; ?></td>
			<td>
				<?php if($advertisement->status==0){ ?>
					<a href="<?php echo base_url('update/update_ad_status/1/' . $advertisement->id); ?>">
						<button class="btn btn-sm btn-success">Active</button>
					</a> 
				<?php }else{ ?>
					<a href="<?php echo base_url('update/update_ad_status/0/' . $advertisement->id); ?>">
						<button class="btn btn-sm btn-danger">Deactive</button>
					</a>
				<?php } ?>
					<a href="<?php echo base_url('admin/delete_ad/' . $advertisement->id); ?>">
						<button class="btn btn-sm btn-danger">Delete</button>
					</a>
			</td>
		</tr>
		<?php } ?>
	</tbody>
</table>
</div>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Born to Trading</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?php echo base_url('assets/admin/vendor/bootstrap/css/bootstrap.min.css'); ?>" rel="stylesheet">

    <!-- MetisMenu CSS -->
    <link href="<?php echo base_url('assets/admin/vendor/metisMenu/metisMenu.min.css'); ?>" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?php echo base_url('assets/admin/dist/css/sb-admin-2.css'); ?>" rel="stylesheet">

    <!-- Morris Charts CSS -->
    <link href="<?php echo base_url('assets/admin/vendor/morrisjs/morris.css'); ?>" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?php echo base_url('assets/admin/vendor/font-awesome/css/font-awesome.min.css'); ?>" rel="stylesheet" type="text/css">
    
    <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/admin/lightbox.css">
    <!---Datepicker-->
    <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="//jqueryui.com/resources/demos/style.css">


    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>

                <a class="navbar-brand" href="<?php echo base_url(); ?>">
                    <img width="160" src="<?php echo base_url(); ?>assets/web/images/logo.png">
                </a>

            </div>
            <!-- /.navbar-header -->

            <ul class="nav navbar-top-links navbar-right">
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-envelope fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-messages">
                        <li>
                            <a href="#">
                                <div>
                                    <strong>John Smith</strong>
                                    <span class="pull-right text-muted">
                                        <em>Yesterday</em>
                                    </span>
                                </div>
                                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eleifend...</div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <strong>John Smith</strong>
                                    <span class="pull-right text-muted">
                                        <em>Yesterday</em>
                                    </span>
                                </div>
                                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eleifend...</div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <strong>John Smith</strong>
                                    <span class="pull-right text-muted">
                                        <em>Yesterday</em>
                                    </span>
                                </div>
                                <div>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque eleifend...</div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a class="text-center" href="#">
                                <strong>Read All Messages</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- /.dropdown-messages -->
                </li>
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-tasks fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-tasks">
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Task 1</strong>
                                        <span class="pull-right text-muted">40% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
                                            <span class="sr-only">40% Complete (success)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Task 2</strong>
                                        <span class="pull-right text-muted">20% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100" style="width: 20%">
                                            <span class="sr-only">20% Complete</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Task 3</strong>
                                        <span class="pull-right text-muted">60% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%">
                                            <span class="sr-only">60% Complete (warning)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <p>
                                        <strong>Task 4</strong>
                                        <span class="pull-right text-muted">80% Complete</span>
                                    </p>
                                    <div class="progress progress-striped active">
                                        <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100" style="width: 80%">
                                            <span class="sr-only">80% Complete (danger)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a class="text-center" href="#">
                                <strong>See All Tasks</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- /.dropdown-tasks -->
                </li>
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-bell fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-alerts">
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-comment fa-fw"></i> New Comment
                                    <span class="pull-right text-muted small">4 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-twitter fa-fw"></i> 3 New Followers
                                    <span class="pull-right text-muted small">12 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-envelope fa-fw"></i> Message Sent
                                    <span class="pull-right text-muted small">4 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-tasks fa-fw"></i> New Task
                                    <span class="pull-right text-muted small">4 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="#">
                                <div>
                                    <i class="fa fa-upload fa-fw"></i> Server Rebooted
                                    <span class="pull-right text-muted small">4 minutes ago</span>
                                </div>
                            </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a class="text-center" href="#">
                                <strong>See All Alerts</strong>
                                <i class="fa fa-angle-right"></i>
                            </a>
                        </li>
                    </ul>
                    <!-- /.dropdown-alerts -->
                </li>
                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">
                        <li><a href="#"><i class="fa fa-user fa-fw"></i> User Profile</a>
                        </li>
                        <li><a href="#"><i class="fa fa-gear fa-fw"></i> Settings</a>
                        </li>
                        <li class="divider"></li>
                        <li><a href="<?php echo base_url('login/logout'); ?>"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->

            <div class="navbar-default sidebar" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form">
                                &nbsp;<br>&nbsp;<br>&nbsp;
                                <!-- <input type="text" class="form-control" placeholder="Search...">
                                <span class="input-group-btn">
                                <button class="btn btn-default" type="button">
                                    <i class="fa fa-search"></i>
                                </button>
                                </span> -->
                            </div>
                            <!-- /input-group -->
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin'); ?>"><i class="fa fa-home"></i> Dashboard</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_currency'); ?>"><i class="fa fa-money"></i> Products</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_signals'); ?>"><i class="fa fa-pencil"></i> Signals</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_blogs'); ?>"><i class="fa fa-pencil"></i> Blogs</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_broker_accounts'); ?>"><i class="fa fa-pencil"></i> Broker Accounts</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_faq'); ?>"><i class="fa fa-pencil"></i> FAQ</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_testimonial'); ?>"><i class="fa fa-pencil"></i> Testimonial</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_banner'); ?>"><i class="fa fa-pencil"></i> Manage Banner</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/manage_plan'); ?>"><i class="fa fa-pencil"></i> Subscription Plans</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-question-circle"></i> CMS Pages<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url('admin/privacy_policy'); ?>">Privacy Policy</a></li>
                                <li><a href="<?php echo base_url('terms_and_conditions'); ?>">Terms &amp; Conditions</a></li>
                            </ul>
                        </li>
                        <!-- <li>
                            <a href="<?php //echo base_url('admin/manage_category'); ?>"><i class="fa fa-user"></i> Manage Category</a>
                        </li> -->
                        <li>
                            <a href="<?php echo base_url('admin/paypal_settings'); ?>"><i class="fa fa-cog"></i> Paypal Settings</a>
                        </li>  
                        <li>
                            <a href="<?php echo base_url('admin/manage_user'); ?>"><i class="fa fa-user"></i> Manage User</a>
                        </li>
                        <li>
                            <a href="<?php echo base_url('admin/financial_report'); ?>"><i class="fa fa-bug"></i> Financial Report</a>
                        </li>
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        </nav>

        <div id="page-wrapper">
            <?php echo $body; ?>
        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="<?php echo base_url('assets/admin/vendor/jquery/jquery.min.js'); ?>"></script>
    
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?php echo base_url('assets/admin/vendor/bootstrap/js/bootstrap.min.js'); ?>"></script>

    <!-- Metis Menu Plugin JavaScript -->
    <script src="<?php echo base_url('assets/admin/vendor/metisMenu/metisMenu.min.js'); ?>"></script>

    <!-- Morris Charts JavaScript -->
    <script src="<?php echo base_url('assets/admin/vendor/raphael/raphael.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/admin/vendor/morrisjs/morris.min.js'); ?>"></script>
    <script src="<?php echo base_url('assets/admin/data/morris-data.js'); ?>"></script>

    <!-- Custom Theme JavaScript -->
    <script src="<?php echo base_url('assets/admin/dist/js/sb-admin-2.js'); ?>"></script>

    <!-- for add create -->
    <script type="text/javascript" src="<?php echo base_url('assets/web/js/custom.js'); ?>"></script>
    <script type="text/javascript" src="<?php echo base_url(); ?>assets/admin/lightbox.js"></script>
<script>
  $( function() {
	$( "#survey_start_date" ).datepicker({
	   changeMonth: true,
	   changeYear: true
	});
	
	$( "#deadline" ).datepicker({
	   changeMonth: true,
	   changeYear: true
	});
});

</script>

<script>
    $(".select_duration").on("click", function() {
        var select_duration = $(this).val();
        if(select_duration == "15 days") {
            select_duration = "one_month";
        }
        else if(select_duration == "30 days") {
            select_duration = "three_months";
        }
        else if(select_duration == "60 days") {
            select_duration = "six_months";
        }
        else if(select_duration == "90 days") {
            select_duration = "one_year";
        }
        var add_type = $('input[name=add_type]:checked').val();
        if(add_type == "textonly") {
            add_type = 1;
        }
        else if(add_type == "bannerad") {
            add_type = 2;
        }
        var page_name = $('input[name=add_space]:checked').val();
        var all_cats = [];
        var url_prefix = "<?php echo base_url(); ?>";
        $("input:checkbox[class=cats]:checked").each(function(){
            all_cats.push($(this).val());
        });

        // ajax request
        $.ajax({
            type: "POST",
            url: url_prefix + 'advertisement_pricing',
            data: {
                select_duration: select_duration,
                add_type: add_type,
                page_name: page_name,
                all_cats: all_cats
            },
            success: function(data) {
                var my_data = JSON.parse(data);
                $("#total_price").text("$"+my_data.tot_pricing);
            }
        });

    });
</script>

<script>
    $(".edit-cat").on("click", function(e) {
        e.preventDefault();

        var edit_cat_id = $(this).attr("data-cat-id");
        var edit_cat_name = $(this).attr("data-cat-name");
        $("#edit_category_id").val(edit_cat_id);
        $("#edit_category_name").val(edit_cat_name);

        $("#editModal").modal();
    });
</script>

<script>
    $("a.cat-details").on("click", function(e) {
        e.preventDefault();
        var question_id = $(this).attr("data-question-id");
        var data_cat_id = $(this).attr("data-cat-id");
        $("#question_id").val(question_id);
        $("#category_name option[value='"+data_cat_id+"']").attr('selected', 'selected');

        $("#myModal").modal();
    });
</script>

<script>
$(document).ready(function(){ 
      $( ".datepicker" ).datepicker(); 
});
</script>

<script>
    $("#signals-status").on("change", function() {
        var val = $(this).val();
        if(val=='Cancel' || val=='Take Profit' || val=='Stop Loss') {
            $('#closed-td').slideDown(700);
        }
        else {
            $('#closed-td').slideUp(700);
        }
    });
</script>

</body>

</html>
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Dashboard</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-comments fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $tot_users = $this->db->query("SELECT count(*) AS tot_users FROM users")->row();
                                            if(count($tot_users)) {
                                                echo $tot_users->tot_users;
                                            }
                                        ?>
                                    </div>
                                    <div>Total User</div>
                                </div>
                            </div>
                        </div>
                        <!-- <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-tasks fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $from_date = date("Y-m-d") . " 00:00:00";
                                            $to_date = date("Y-m-d") . " 23:59:59";
                                            $tot_users = $this->db->query("SELECT count(*) AS tot_users FROM users WHERE created_at BETWEEN '{$from_date}' AND '{$to_date}'")->row();
                                            if(count($tot_users)) {
                                                echo $tot_users->tot_users;
                                            }
                                        ?>
                                    </div>
                                    <div>Monthly User</div>
                                </div>
                            </div>
                        </div>
                        <!-- <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-yellow">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-shopping-cart fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $from_date = date("Y-01-01") . " 00:00:00";
                                            $to_date = date("Y-12-31") . " 23:59:59";
                                            // dd($from_date);
                                            $tot_users = $this->db->query("SELECT count(*) AS tot_users FROM users WHERE created_at BETWEEN '{$from_date}' AND '{$to_date}'")->row();
                                            if(count($tot_users)) {
                                                echo $tot_users->tot_users;
                                            }
                                        ?>
                                    </div>
                                    <div>Yearly Users</div>
                                </div>
                            </div>
                        </div>
                        <!-- <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a> -->
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-red">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-support fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $tot_amount = $this->db->query("SELECT SUM(amount) AS tot_amount FROM subscription_data")->row();
                                            if(count($tot_amount)) {
                                                echo $tot_amount->tot_amount;
                                            }
                                        ?>
                                    </div>
                                    <div>Total Sale</div>
                                </div>
                            </div>
                        </div>
                        <!-- <a href="#">
                            <div class="panel-footer">
                                <span class="pull-left">View Details</span>
                                <span class="pull-right"><i class="fa fa-arrow-circle-right"></i></span>
                                <div class="clearfix"></div>
                            </div>
                        </a> -->
                    </div>
                </div>
            </div>
            <!-- /.row -->


            <!-- /.row -->
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-bar-chart-o fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $singals = $this->db->query("SELECT count(*) AS singals FROM signals")->row();
                                            if(count($singals)) {
                                                echo $singals->singals;
                                            }
                                        ?>
                                    </div>
                                    <div>Total Signals</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-info">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-bar-chart-o fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $from_date = date('Y-m-01');
                                            $to_date = date('Y-m-t');
                                            $last_month_signals = $this->db->query("SELECT count(*) AS last_month_signals FROM signals WHERE created_at BETWEEN '{$from_date}' AND '{$to_date}'")->row();
                                            if(count($last_month_signals)) {
                                                echo $last_month_signals->last_month_signals;
                                            }
                                        ?>
                                    </div>
                                    <div>Last Month Signals</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <div class="row">
                                <div class="col-xs-3">
                                    <i class="fa fa-bar-chart-o fa-5x"></i>
                                </div>
                                <div class="col-xs-9 text-right">
                                    <div class="huge">
                                        <?php
                                            $from_date = date('Y-01-01');
                                            $to_date = date('Y-12-31');
                                            $last_month_signals = $this->db->query("SELECT count(*) AS last_month_signals FROM signals WHERE created_at BETWEEN '{$from_date}' AND '{$to_date}'")->row();
                                            if(count($last_month_signals)) {
                                                echo $last_month_signals->last_month_signals;
                                            }
                                        ?>
                                    </div>
                                    <div>Yearly Signals</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /.row -->
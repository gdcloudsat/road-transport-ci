<nav class="navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0;background:#7571f9;" >
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a style="color:#fff;" class="navbar-brand" href="<?php echo base_url(); ?>Dashboard">Maa Mangala Road Transport

                </a>
            </div>
            <!-- /.navbar-header -->

            <ul class="nav navbar-top-links navbar-right">

                <!-- /.dropdown -->

                <!-- /.dropdown -->

                <!-- /.dropdown -->
                <li class="dropdown">
                    <a class="dropdown-toggle" data-toggle="dropdown" href="#">
                        <i class="fa fa-user fa-fw"></i> <?php echo $_SESSION['mangala_name'];?> <i class="fa fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-user">

                        <li><a href="<?php echo base_url(); ?>Login/change_pass"><i class="fa fa-user fa-fw"></i> Change Password</a>
                        </li
                        <li class="divider"></li>
                        <li><a href="<?php echo base_url(); ?>Login/logout"><i class="fa fa-sign-out fa-fw"></i> Logout</a>
                        </li>
                    </ul>
                    <!-- /.dropdown-user -->
                </li>
                <!-- /.dropdown -->
            </ul>
            <!-- /.navbar-top-links -->

            <div class="navbar-default sidebar" role="navigation" style="background:#7571f9;">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">

                        <li>
                            <a href="<?php echo base_url(); ?>Dashboard"><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
                        </li>
                        <?php
                        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_master']==1){
                        ?>
                         <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i> Master<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url(); ?>Master/bank_master">Bank Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/branch_master">Branch Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/company_master">Company Master</a></li>
                                <!--<li><a href="<?php echo base_url(); ?>Master/district_master">District Master</a></li>-->
                                <li><a href="<?php echo base_url(); ?>Master/employee_master">Employee Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/particular_master">Particular Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/anx_particular_master">Anexture Particular Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/party_master">Party Master</a></li>
                               <!-- <li><a href="<?php echo base_url(); ?>Master/state_master">State Master</a></li>-->
                                <li><a href="<?php echo base_url(); ?>Master/truck_master">Truck Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/truck_type_master">Truck Type Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/unit_master">Unit Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/user_master">User Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/fuel_master">Fuel Master</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/loading_unloading_master">Loading Unloading Point</a></li>
                                <li><a href="<?php echo base_url(); ?>Master/route_master">Route Master</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Transport Managment<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_route_access']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/route_access_managment">Route Access Managment</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_truck']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/booking_truck">Booking Truck</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_followup']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/booking_followup">Booking Followup</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_lr_manage']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/lr_manage_new">LR Manage</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_genrate_anexture']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/genrate_anexture">Genrate Anexture</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_genrate_invoice']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/genrate_invoice">Genrate Invoice</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_booking_history']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/closed_booking">Booking History</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Food/disp_fooding">Employee Fooding</a></li>
                                <?php
                                }
                                ?>
                                <li><a href="<?php echo base_url(); ?>Food/fooding_payment">Fooding Payment</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        
                        

                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Advt Managment<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Transport/booking_advt">Booking Advt</a></li>
                                <li><a href="<?php echo base_url(); ?>Transport/transporter_list">Transporter List</a></li>
                                 <?php
                                 }
                                 ?>
                                <li><a href="<?php echo base_url(); ?>Transport/branch_advt">Branch Advt</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>

                        
                        
                        
                        
                        
                        <?php
                        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_vechicle_managment']==1){
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Vechicle Managment<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">

                                <li><a href="<?php echo base_url(); ?>Vechicle/vech_expence">Vechicle Expences</a></li>
                                <li><a href="<?php echo base_url(); ?>Vechicle/vech_maintenance">Vechicle Maintenance</a></li>

                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                        <?php
                        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_salary_managment']==1){
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Salary Managment<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url(); ?>Salary/attendance_entry">Attendance Entry</a></li>
                                <li><a href="<?php echo base_url(); ?>Salary/day_wise_attendance">Day Wise Attendance</a></li>
                                <li><a href="<?php echo base_url(); ?>Salary/month_wise_attendance">Month Wise Attendance</a></li>
                                <li><a href="<?php echo base_url(); ?>Salary/process_salary">Process Salary</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                        <?php
                        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_bill_managment']==1){
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Bill Managment<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url(); ?>Bill/party_invoice">Party Invoice</a></li>
                                <li><a href="<?php echo base_url(); ?>Bill/company_invoice">Company Invoice</a></li>
                                <li><a href="<?php echo base_url(); ?>Bill/freight_difference">Freight Difference</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                        <?php
                        if($_SESSION['mangala_user_type']=='superadmin'){
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Admin Transfer<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url(); ?>Adm_tarns/party_invoice">Party Payment</a></li>
                                <li><a href="<?php echo base_url(); ?>Adm_tarns/transfer_branch">Transfer to Branch</a></li>
                                <li><a href="<?php echo base_url(); ?>Account/admin_cash">Admin Cash</a></li>
                                <li><a href="<?php echo base_url(); ?>Account/salary_withdraw">Salary Withdraw</a></li>
                                <li><a href="<?php echo base_url(); ?>Account/bank_trasaction">Bank Transaction</a></li>
                                <li><a href="<?php echo base_url(); ?>Transport/edit_annexture">Edit Invoice</a></li>
                                <li><a href="<?php echo base_url(); ?>Transport/edit_lrno">Edit LR No</a></li>
                                <li><a href="<?php echo base_url(); ?>Account/cap_entry">Capital Entry</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Account Managment<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_ledger']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Account/ledger">Ledger</a></li>
                                <?php
                                }
                                ?>
                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_transfer_to_branch']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Account/transfer_to_branch">Transfer To Branch</a></li>
                                <?php
                                }
                                ?>

                                <?php
                                if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_expences_entry']==1){
                                ?>
                                <li><a href="<?php echo base_url(); ?>Account/exp_entry">Expences Entry</a></li>
                                <?php
                                }
                                ?>

                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'){
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Loan Management<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url(); ?>Loan/loan_list">Loan List</a></li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                        <?php
                        if($_SESSION['mangala_user_type']=="admin"||$_SESSION['mangala_user_type']=='superadmin'||$_SESSION['mangala_per_reports']==1){
                        ?>
                        <li>
                            <a href="#"><i class="fa fa-cog fa-fw"></i>Reports<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li><a href="<?php echo base_url(); ?>Reports/gross_pl_report">Gross Profit/Loss</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/adv_payment_report">Advance Payment Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/lr_tracking">LR Tracking</a></li>
                                
                                <li><a href="<?php echo base_url(); ?>Reports/company_itr">Comapny IT Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/party_itr">Party IT Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/own_itr">Own Truck IT Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/salary_report">Salary Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/ofc_exp_report">Office Expence Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/gst_file_report">GST File</a></li>
                                
                                
                                
                                <!--
                                <li><a href="<?php echo base_url(); ?>Reports/gst_file">GST File</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/party_transaction_report">Party wise Transaction Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/company_transaction_report">Company wise Transaction Report</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/company_payment_report">Company Payment Report</a></li>

                                <li><a href="<?php echo base_url(); ?>Reports/own_truck_pl_report">Own Truck Net Profit/Loss</a></li>
                                <li><a href="<?php echo base_url(); ?>Reports/company_pl_report">Company Profit/Loss</a></li>-->

                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <?php
                        }
                        ?>
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        </nav>


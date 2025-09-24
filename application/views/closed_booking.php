<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

     <?php $this->load->view('header');?>
        <!-- DataTables CSS -->
    <link href="<?php echo base_url(); ?>css/dataTables.bootstrap.css" rel="stylesheet">

    <!-- DataTables Responsive CSS -->
    <link href="<?php echo base_url(); ?>css/dataTables.responsive.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>css/select2.min.css" rel="stylesheet" >

    <style>
     .gp{
      margin-top:10px;
     }
    </style>

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
   <?php $this->load->view('head');?>

   <div id="page-wrapper">

            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Booking History</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Booking History
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <?php

                              if(isset($green_alert))
                              {
                            ?>
                            <div class="alert alert-success alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?php echo $green_alert;?>
                            </div>
                            <?php
                              }
                              if(isset($info_alert))
                              {
                            ?>
                            <div class="alert alert-info alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?php echo $info_alert;?>
                            </div>
                            <?php
                              }
                              if(isset($red_alert))
                              {
                            ?>
                            <div class="alert alert-danger alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?php echo $red_alert;?>
                            </div>
                            <?php
                              }
                            ?>
                            <div style="width:100%;overflow-x:scroll">
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Primary LR No</th>
                                        <th>LR Date</th>
                                        <th>Shipment No</th>
                                        <th>Waybill Date & Time</th>
                                        <th>Company Name</th>
                                        <th>Loading Point</th>
                                        <th>Unloading Point</th>
                                        <th>Truck Size</th>
                                        <th>Truck Type</th>
                                        <th>Driver</th>
                                        <th>Driver Number</th>
                                        <th>Party</th>
                                        <th>Fuel Advance</th>
                                        <th>Handling</th>
                                        <th>Own Expence</th>
                                        <th>Party Freight</th>
                                        <th>Company Freight</th>
                                        <th>Party Advance</th>
                                        <th>Units</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        if($row->own_party_truck==1){
                                         $own_party="Own Truck";
                                        }
                                        else{
                                         $own_party="Party Truck";
                                        }
                                        echo "<tr>
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->primary_lr."</td>
                                               <td>".$row->lr_date."</td>
                                               <td>".$row->shipment_no."</td>
                                               <td>".$row->waybill_no."</td>
                                               <td>".$row->company_name."</td>
                                               <td>".$row->loading_point."</td>
                                               <td>".$row->unloading_point."</td>
                                               <td>".$row->truck_type."</td>
                                               <td>$own_party</td>
                                               <td>".$row->driver_name."</td>
                                               <td>".$row->driver_number."</td>
                                               <td>".$row->party_name."</td>
                                               <td>".$row->fuel_advance."</td>
                                               <td>".$row->own_handling_charge."</td>
                                               <td>".$row->own_exp_charge."</td>
                                               <td>".$row->party_freight."</td>
                                               <td>".$row->companyfreight."</td>
                                               <td>".$row->advance."</td>
                                               <td></td>
                                               <td>
                                               <div class=\"btn-group\">
                                                <button data-toggle=\"dropdown\" class=\"btn btn-primary dropdown-toggle\">Action <span class=\"caret\"></span></button>
											    <ul class=\"dropdown-menu\">
                                                  <li><a href=\"".base_url()."Transport/booking_truck_bill/".$row->id."\" target=\"_BLANK\">Generate Slip</a></li>
												  <!--<li><a href=\"".base_url()."Transport/booking_truck/lrcl/".$row->id."\">Manage</a></li>-->
                                                </ul>
											   </div>
                                               </td>
                                             </tr>";

                                      $sl++;
                                      }
                                    ?>

                                </tbody>
                            </table>
                            <div>
                            <!-- /.table-responsive -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>

        </div>

   <?php $this->load->view('foot');?>
    <!-- DataTables JavaScript -->
    <script src="<?php echo base_url(); ?>js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>js/dataTables.bootstrap.min.js"></script>
    <script src="<?php echo base_url(); ?>js/dataTables.responsive.js"></script>
     <script>
    $(document).ready(function() {
        $('#dataTables-example').DataTable({

        });
    });
    </script>
    	<script src="<?php echo base_url(); ?>js/select2.full.min.js"></script>
	<script type="text/javascript">
	$(document).ready(function() {
	  $(".selectbox").select2();
	});
	</script>
</body>

</html>

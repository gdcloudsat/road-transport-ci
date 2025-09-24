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
    <script>
    function select_truck_size(route_id){
      var xmlhttp;
      if (window.XMLHttpRequest)
      {// code for IE7+, Firefox, Chrome, Opera, Safari
      xmlhttp=new XMLHttpRequest();
      }
      else
      {// code for IE6, IE5
      xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }
      xmlhttp.onreadystatechange=function()
      {

      if (xmlhttp.readyState==4 && xmlhttp.status==200)
      {
      document.getElementById("truck_size_div").innerHTML = xmlhttp.responseText;
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Transport/get_truck_size/"+route_id,true);
      xmlhttp.send();
     }
    </script>
</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
   <?php $this->load->view('head');?>

   <div id="page-wrapper">

            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Branch Advt</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Branch Advt
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                             <?php

                              if(isset($_SESSION['green_alert']))
                              {
                            ?>
                            <div class="alert alert-success alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?php
                                  echo $_SESSION['green_alert'];
                                  unset($_SESSION['green_alert']);
                                ?>
                            </div>
                            <?php
                              }
                            ?>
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

                            <?php
                            if(isset($query)){
                            ?>
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>LR Date</th>
                                        <th>Company</th>
                                        <th>Loading Point</th>
                                        <th>Unloading Point</th>
                                        <th>Truck Type</th>
                                        <th>Party Freight</th>
                                        <th>Advance</th>
                                        <th>Driver Name</th>
                                        <th>Driver No</th>
                                        <th>Truck No</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        $styl="";
                                        if($row->status==1){
                                         $styl="background:#fee";
                                        }
                                        if($row->bid_status==3){
                                         $truck_no="XXXXXXXXXXXX";
                                        }
                                        else{
                                         $truck_no=$row->truck_no;
                                        }
                                        echo "<tr style=\"$styl\">
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->lr_date."</td>
                                               <td>".$row->company_name."</td>
                                               <td>".$row->loading_point."</td>
                                               <td>".$row->unloading_point."</td>
                                               <td>".$row->truck_type."</td>
                                               <td>".$row->bd_party_freight."</td>
                                               <td>".$row->bd_advance."</td>
                                               <td>".$row->driver_name."</td>
                                               <td>".$row->driver_no."</td>
                                               <td>".$truck_no."</td>
                                               <td>";
                                              if($row->bid_status==3){
                                               echo "<button class=\"btn\" style=\"background:#52CDF5;\"  data-toggle=\"modal\" data-target=\"#get_entry$sl\">Get Entry</button>";
                                              }
                                              if($row->bid_status==5){
                                               echo "<form action=\"\" method=\"post\"><input type=\"hidden\" name=\"bid_sl\" value=\"".$row->bid_sl."\" required><button class=\"btn\" style=\"background:#FF88C4;\" name=\"verfy_truck\" value=\"1\">Verify Truck</button></form>";
                                              }
                                              if($row->bid_status==6){
                                               echo "<form action=\"\" method=\"post\"><input type=\"hidden\" name=\"bid_sl\" value=\"".$row->bid_sl."\" required><input type=\"hidden\" name=\"advt_id\" value=\"".$row->advt_id."\" required><button class=\"btn\" style=\"background:#008484;\" name=\"confirm_Booking\" value=\"1\">Confirm Booking</button></form>";
                                               //echo "<button class=\"btn\" style=\"background:#008484;\"  data-toggle=\"modal\" data-target=\"#con_book$sl\">Confirm Booking</button>";
                                              }

                                                 ?>
                           <!--<div class="modal fade" id="con_book<?php echo $sl; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Confirm</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">


                                          <div class="form-group col-lg-6">
                                            <label>Shipment No.</label>
                                            <input class="form-control" name="shipment_no"  required>
                                            <input type="hidden" name="advt_id" value="<?php echo $row->advt_id;?>" required>

                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Waybill Date & Time</label>
                                            <input class="form-control" name="waybill_no"  required>
                                          </div>


                                          <button class="btn btn-primary">Confirm</button>
                                        </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>

                                </div>

                            </div>  -->
                            <div class="modal fade" id="get_entry<?php echo $sl; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Truck No Confirmation</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-lg-6">
                                            <label>Truck No</label>
                                            <input class="form-control" name="truck_no_verify"  required>
                                            <input type="hidden" name="advt_id" value="<?php echo $row->advt_id;?>" required>
                                            <input type="hidden" name="bid_sl" value="<?php echo $row->bid_sl;?>" required>
                                          </div>
                                          <button class="btn btn-primary">Confirm</button>
                                        </form>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                                                 <?php
                                          echo "</td>
                                             </tr>";

                                      $sl++;
                                      }
                                    ?>

                                </tbody>
                            </table>
                            <?php
                            }
                            ?>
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
            responsive: true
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

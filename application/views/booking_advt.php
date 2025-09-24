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
     function set_truck_list(truck_type){
      route_id=document.getElementById("admin_route").value;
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
      document.getElementById("party_freight").value = xmlhttp.responseText;
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Transport/get_dparty_freight/"+route_id+"/"+truck_type,true);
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
                    <h1 class="page-header">Booking Advt</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Advt</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Advt</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-lg-6">
                                            <label>Select Route</label>
                                            <select class="form-control" name="admin_route" id="admin_route" onchange="select_truck_size(this.value)">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query1->result() as $row1){
                                                  echo "<option value=\"".$row1->id."\">".$row1->description."</option>";
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6" id="truck_size_div">
                                            <label>Truck Size</label>
                                            <select class="form-control" name="truck_size">
                                                <option value=""></option>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Booking Date</label>
                                            <input type="date" class="form-control" name="lr_date"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Party Freight</label>
                                            <input type="text" class="form-control" name="party_freight" id="party_freight"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Advance</label>
                                            <input type="text" class="form-control" name="advance"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Non Refundable Handling</label>
                                            <input type="text" class="form-control" name="non_refundable_handling"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>From Date</label>
                                            <input type="date" class="form-control" name="from_date"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>To Date</label>
                                            <input type="date" class="form-control" name="to_date"  required>
                                          </div>

                                          <button class="btn btn-primary">Add Advt</button>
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
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Booking Advt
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
                                        <th>Non Refundable Handling</th>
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
                                        echo "<tr style=\"$styl\">
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->lr_date."</td>
                                               <td>".$row->company_name."</td>
                                               <td>".$row->loading_point."</td>
                                               <td>".$row->unloading_point."</td>
                                               <td>".$row->truck_type."</td>
                                               <td>".$row->party_freight."</td>
                                               <td>".$row->advance."</td>
                                               <td>".$row->non_refund_handling."</td>
                                               <td><a href=\"".base_url()."Transport/bid_list/".$row->id."\" target=\"_BLANK\"><button class=\"btn\" style=\"background:#008484;\" >Bid List</button></a></td>
                                             </tr>";

                                      $sl++;
                                      }
                                    ?>

                                </tbody>
                            </table>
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

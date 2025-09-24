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
                    <h1 class="page-header">Gross Profit/Loss</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Gross Profit/Loss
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
                            <form action="" method="post">
                            <div class="col-lg-12">
                               <div class="form-group col-lg-2">
                                <label>From Date</label>
                                <input type="date" class="form-control" name="filter_from_date"  >
                               </div>
                               <div class="form-group col-lg-2">
                                <label>To Date</label>
                                <input type="date" class="form-control" name="filter_to_date"  >
                               </div>
                               <div class="form-group col-lg-2">
                                <label>Profit/Loss</label>
                                <select class="form-control" name="filter_type"  >
                                  <option></option>
                                  <option>Profit</option>
                                  <option>Loss</option>
                                </select>
                               </div>
                               <div class="form-group col-lg-2">
                                <label>Party/Own</label>
                                <select class="form-control" name="truck_type"  >
                                  <option></option>
                                  <option value="2">Party</option>
                                  <option value="1">Own</option>
                                </select>
                               </div>
                               <div class="form-group col-lg-2">
                                <label>Company</label>
                                <select class="form-control" name="company"  >
                                  <option></option>
                                  <?php
                                  foreach($q->result() as $r){
                                   echo "<option value='".$r->id."'>".$r->company_name."</option>";
                                  }
                                  ?>
                                </select>
                               </div>
                               <div class="form-group col-lg-2" style="margin-top:24px;">
                                  <button class="btn btn-primary" name="filter" value="1">Filter</button>
                               </div>
                            </div>
                            </form>
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>sl</th>
                                        <th>LR Date</th>
                                        <th>LR No</th>
                                        <th>Truck no</th>
                                        <th>Loading Point</th>
                                        <th>Unloading Point</th>
                                        <th>Truck Size</th>
                                        <th>Truck Type</th>
                                        <th>Company Freight</th>
                                        <th>Party Freight</th>
                                        <th>Own VehicleExpence</th>
                                        <th>Gross Profit/Loss</th>
                                        <!--<th>Action</th>-->
                                    </tr>
                                </thead>
                                <tbody>
                                  <?php
                                   $sl=1;
                                   $ttl_companyfreight=0;
                                   $ttl_party_freight=0;
                                   $ttl_own_exp=0;
                                   $ttl_profit=0;
                                   foreach($query->result() as $row){
                                   $own_exp=$row->fuel_advance+$row->own_handling_charge+$row->own_exp_charge;
                                   if($row->party_freight==0){
                                    $profit=$row->companyfreight-$own_exp;
                                   }
                                   else{
                                    $profit=$row->companyfreight-$row->party_freight;
                                   }
                                   if($profit>=0){
                                   $clr="color:#0a0;";
                                   }
                                   else{
                                   $clr="color:#a00;";
                                   }
                                   if($row->own_party_truck==1){
                                    $t_type="Own Truck";
                                   }
                                   else{
                                    $t_type="Party Truck";
                                   }
                                   if(isset($filter_type)&&$filter_type=='Profit'&&$profit>=0){
                                   $ttl_companyfreight=$ttl_companyfreight+$row->companyfreight;
                                   $ttl_party_freight=$ttl_party_freight+$row->party_freight;
                                   $ttl_own_exp=$ttl_own_exp+$own_exp;
                                   $ttl_profit=$ttl_profit+$profit;

                                     echo "
                                          <tr style=\"$clr\">
                                             <td>$sl</td>
                                             <td>".$row->lr_date."</td>
                                             <td>".$row->lr_no."</td>
                                             <td>".$row->truck_no."</td>
                                             <td>".$row->loading_point."</td>
                                             <td>".$row->unloading_point."</td>
                                             <td>".$row->truck_size."</td>
                                             <td>".$t_type."</td>
                                             <td>".$row->companyfreight."</td>
                                             <td>".$row->party_freight."</td>
                                             <td>$own_exp</td>
                                             <td>$profit</td>
                                          </tr>
                                          ";
                                    $sl++;
                                    }
                                   elseif(isset($filter_type)&&$filter_type=='Loss'&&$profit<0){
                                   $ttl_companyfreight=$ttl_companyfreight+$row->companyfreight;
                                   $ttl_party_freight=$ttl_party_freight+$row->party_freight;
                                   $ttl_own_exp=$ttl_own_exp+$own_exp;
                                   $ttl_profit=$ttl_profit+$profit;

                                     echo "
                                          <tr style=\"$clr\">
                                             <td>$sl</td>
                                             <td>".$row->lr_date."</td>
                                             <td>".$row->lr_no."</td>
                                             <td>".$row->truck_no."</td>
                                             <td>".$row->loading_point."</td>
                                             <td>".$row->unloading_point."</td>
                                             <td>".$row->truck_size."</td>
                                             <td>".$t_type."</td>
                                             <td>".$row->companyfreight."</td>
                                             <td>".$row->party_freight."</td>
                                             <td>$own_exp</td>
                                             <td>$profit</td>
                                          </tr>
                                          ";
                                    $sl++;
                                    }
                                    elseif(!isset($filter_type)){
                                     $ttl_companyfreight=$ttl_companyfreight+$row->companyfreight;
                                   $ttl_party_freight=$ttl_party_freight+$row->party_freight;
                                   $ttl_own_exp=$ttl_own_exp+$own_exp;
                                   $ttl_profit=$ttl_profit+$profit;

                                     echo "
                                          <tr style=\"$clr\">
                                             <td>$sl</td>
                                             <td>".$row->lr_date."</td>
                                             <td>".$row->lr_no."</td>
                                             <td>".$row->truck_no."</td>
                                             <td>".$row->loading_point."</td>
                                             <td>".$row->unloading_point."</td>
                                             <td>".$row->truck_size."</td>
                                             <td>".$t_type."</td>
                                             <td>".$row->companyfreight."</td>
                                             <td>".$row->party_freight."</td>
                                             <td>$own_exp</td>
                                             <td>$profit</td>
                                          </tr>
                                          ";
                                    $sl++;
                                    }
                                   }
                                  ?>
                                </tbody>
                            </table>
                            <div style="font-weight:bold;">Total Company Freight: <?php echo $ttl_companyfreight;?></div>
                            <div style="font-weight:bold;">Total Party Freight: <?php echo $ttl_party_freight;?></div>
                            <div style="font-weight:bold;">Total Own Vehicle Expence: <?php echo $ttl_own_exp;?></div>
                            <div style="font-weight:bold;">Total Gross Profit/Loss: <?php echo $ttl_profit;?></div>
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

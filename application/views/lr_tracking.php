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
                    <h1 class="page-header">LR Tracking</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          LR Tracking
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
                            <div style="clear:both;"></div>
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>sl</th>
                                        <th>Company Name</th>
                                        <th>LR Date</th>
                                        <th>LR No</th>
                                        <th>Loading</th>
                                        <th>Unloading</th>
                                        <th>Company Invoice</th>
                                        <th>Company Freight</th>
                                        <th>Company Payment</th>
                                        <th>Party Invoice</th>
                                        <th>Party Freight</th>
                                        <th>Party Freight-Advance</th>
                                        <th>Party Payment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  <?php
                                      $sl=1;
                                      $ttl_com_inv_amt=0;
                                      $ttl_lr_amount=0;
                                    foreach($query->result() as $row){
                                     $ttl_com_inv_amt=$ttl_com_inv_amt+$row->com_inv_amt;
                                     $ttl_lr_amount=$ttl_lr_amount+$row->lr_amount;
                                     if($row->rec_status==1){
                                      $rec_status="Recieved";
                                     }
                                     else{
                                      $rec_status="Not Recieved";
                                     }
                                     if($row->pay_status==1){
                                      $pay_status="Paid";
                                     }
                                     else{
                                      $pay_status="Not Paid";
                                     }
                                     $bal=$row->lr_amount-$row->advance;
                                     echo "
                                           <tr>
                                             <td>$sl</td>
                                             <td>".$row->company_name."</td>
                                             <td>".$row->lr_date."</td>
                                             <td>".$row->lr_no."</td>
                                             <td>".$row->loading_point."</td>
                                             <td>".$row->unloading_point."</td>
                                             <td>".$row->com_inv_id."</td>
                                             <td>".$row->com_inv_amt."</td>
                                             <td>".$rec_status."</td>
                                             <td>".$row->invoice_id."</td>
                                             <td>".$row->lr_amount."</td>
                                             <td>".$bal."</td>
                                             <td>".$pay_status."</td>

                                           </tr>
                                          ";
                                     $sl++;
                                    }
                                   ?>
                                </tbody>
                            </table>
                            <div style="font-weight:bold;">Total Company Freight: <?php echo $ttl_com_inv_amt;?></div>
                            <div style="font-weight:bold;">Total Party Freight: <?php echo $ttl_lr_amount;?></div>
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

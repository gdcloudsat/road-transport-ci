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
                    <h1 class="page-header">Freight Difference</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Freight Difference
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
                                        <th>sl</th>
                                        <th>Company Name</th>
                                        <th>LR Date</th>
                                        <th>LR No</th>
                                        <th>Shipment No</th>
                                        <th>INV No</th>
                                        <th>Loading</th>
                                        <th>Unloading</th>
                                        <th>Anexture Amount</th>
                                        <th>Invoice Amount</th>
                                        <th>Difference</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  <?php
                                      $sl=1;

                                    foreach($query->result() as $row){
                                      $diff=$row->anexture_amount-$row->com_inv_amt;
                                     echo "
                                           <tr>
                                             <td>$sl</td>
                                             <td>".$row->company_name."</td>
                                             <td>".$row->lr_date."</td>
                                             <td>".$row->lr_no."</td>
                                             <td>".$row->shipment_no."</td>
                                             <td>".$row->com_inv_id."</td>
                                             <td>".$row->loading_point."</td>
                                             <td>".$row->unloading_point."</td>
                                             <td>".$row->anexture_amount."</td>
                                             <td>".$row->com_inv_amt."</td>
                                             <td>$diff</td>
                                             <td>".$row->remark."</td>
                                           </tr>
                                          ";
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

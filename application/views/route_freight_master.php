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
                    <h1 class="page-header">Route Master</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Edit Route Freight Master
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
                           <?php
                           foreach($query->result() as $row){
                           ?>
                           <form role="form" action="" method="post">
                              <div class="form-group col-md-12">
                                 <label>Route Name: <?php echo $row->description;?></label>
                                 <input type="hidden" name="route_freight_id" value="<?php echo $row->id;?>" required>
                              </div>
                              <div class="form-group col-md-6">
                                 <label>Truck Type</label>
                                 <select class="form-control" name="truck_type">
                                    <option value=""></option>
                                    <?php
                                    foreach($query4->result() as $row4){
                                     if($row4->id==$row->truck_type_id){
                                     echo "<option value=\"".$row4->id."\" selected>".$row4->truck_type."</option>";
                                     }
                                     else{
                                     echo "<option value=\"".$row4->id."\">".$row4->truck_type."</option>";
                                     }
                                    }
                                    ?>
                                 </select>
                              </div>
                              <div class="form-group col-md-6">
                                 <label>Freight Amount</label>
                                 <input class="form-control" name="freight_amount" value="<?php echo $row->freight_amount;?>" required>
                              </div>

                              <div class="form-group col-md-6">
                                 <label>Non Refund Handling</label>
                                 <input class="form-control" name="non_refund_handling"  value="<?php echo $row->non_refund_handling;?>" required>
                              </div>
                              <div class="form-group col-md-6">
                                 <label>Default Party Feight</label>
                                 <input class="form-control" name="party_freight"  value="<?php echo $row->default_party_freight;?>" required>
                              </div>
                              <div style="clear:both;"></div>
                              <button class="btn btn-primary">Save</button>
                            </form>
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

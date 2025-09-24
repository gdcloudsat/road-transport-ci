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
                    <h1 class="page-header">Edit Invoice</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Edit Invoice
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
                              <?php
                               $sl=1;
                               foreach($query->result() as $row){
                               ?>
                               <div class="form-group col-lg-6">
                                <label><?php echo $row->particular_name;?></label>
                                <input type="hidden" name="anx_real_id<?php echo $sl;?>" value="<?php echo $row->id;?>">
                                <input type="text" class="form-control" name="anx_amt<?php echo $sl;?>" value="<?php echo $row->lr_amount;?>" required>
                               </div>
                               <?php
                               $sl++;
                               }
                              ?>
                              <input type="hidden" name="parti_count" value="<?php echo $sl;?>">




                              <div style="clear:both;"></div>
                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="file_submit" value="1" style="margin-top:25px;">Save</button>
                              </div>
                            </div>
                            </form>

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

    function upload_lr(id){
     $("#uploadlr_div").html("");
     $.ajax({
	       type:'post',
	       url:'<?php echo base_url()?>Transport/uploadlr',
	       data:{"id":id},
	       success: function (status)
	       {
            $("#uploadlr_div").html(status);
           }
        });
    }
    function set_charge(id){
     $("#charge_div").html("");
     $.ajax({
	       type:'post',
	       url:'<?php echo base_url()?>Transport/set_charge',
	       data:{"id":id},
	       success: function (status)
	       {
            $("#charge_div").html(status);
           }
        });
    }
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

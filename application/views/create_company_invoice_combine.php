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
                    <h1 class="page-header">Genrate Company Invoice</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Genrate Company Invoice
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
                            <?php
                            if(isset($query)){
                            ?>
                            <div style="margin:20px;">Anexture ID: <?php echo $anx_id;?></div>
                            <form action="" method="post">
                            <input type="hidden" name="anx_id_data" value="<?php echo $anx_id;?>">
                            <div class="col-md-4" style="margin:10px;">
                            <input type="date" class="form-control " name="com_inv_date" required>
                            </div>
                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Select</th>
                                        <th>LR No</th>
                                        <th>Unloading Point</th>
                                        <th>Units</th>
                                        <?php
                                         foreach($query1->result() as $rw){
                                          echo "<th>".$rw->particular_name."</th>";
                                         }
                                        ?>
                                        <th>Remark</th>
                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;

                                   foreach($query->result() as $row){
                                   $ttl=0;
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><input type="checkbox" name="selectedanx<?php echo $sl;?>" value="<?php echo $row->booking_id;?>"></td>
                                        <td><?php echo $row->lr_str;?></td>
                                        <td><?php echo $row->unloading_point;?></td>
                                        <td><?php echo $row->unit_str;?></td>
                                        <?php
                                         foreach($query1->result() as $rw){
                                          $particular_name=$rw->particular_name;
                                          $com_type=$rw->com_type;
                                          if($com_type=='P'){
                                           $ttl=$ttl+$row->$particular_name;
                                          }
                                          if($com_type=='N'){
                                           $ttl=$ttl-$row->$particular_name;
                                          }
                                         echo "<td><input class=\"form-control\" type=\"text\" name=\"input_part_".$particular_name."$sl\" value=\"".$row->$particular_name."\"></td>";
                                         }
                                        ?>
                                        <td><input type="text" class="form-control" name="remark<?php echo $sl;?>" required></td>
                                    </tr>
                                   <?php
                                   $sl++;
                                   }
                                  ?>


                                </tbody>
                            </table>
                               <input type="hidden" name="gen_count" value="<?php echo $sl;?>">
                              <div class="col-lg-12">
                               <div class="form-group col-lg-4">

                               </div>
                               <div class="col-lg-4">
                                 <button class="btn btn-primary"  style="margin-top:25px;" name="gen_submit" value="1">Generate Invoice</button>
                               </div>
                             </div>
                            </form>
                            <?php
                            }
                            ?>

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

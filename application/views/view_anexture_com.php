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
                    <h1 class="page-header">View Combine Anexture</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                                  <a href="<?php echo base_url();?>Transport/view_anexture_ind" class="btn btn-primary" style="float:right;margin:4px;" >Individual Anexture</a>
                                  <a href="<?php echo base_url();?>Transport/view_anexture_com" class="btn btn-primary" style="float:right;margin:4px;" >Combine Anexture</a>
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          View Combine Anexture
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

                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Anexture Date</th>
                                        <th>Anexture</th>

                                        <?php
                                         foreach($query1->result() as $rw){
                                          echo "<th>".$rw->particular_name."</th>";
                                         }
                                        ?>
                                        <th>Total Amount</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;
                                   if(isset($query)){
                                   foreach($query->result() as $row){
                                   $ttl=0;
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><?php echo $row->anx_date;?></td>
                                        <td><?php echo $row->anexture_id;?></td>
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
                                         echo "<td>".$row->$particular_name."</td>";
                                         }
                                        ?>
                                        <td><?php echo $ttl;?></td>
                                        <td>
                                         <?php
                                          if($row->com_inv_id==""){
                                         ?>
                                          <a href="<?php echo base_url();?>Transport/anexture_com_export_excel/<?php echo $row->anexture_id;?>" class="btn btn-primary" style="margin:4px;" >Export</a>
                                          <a href="<?php echo base_url();?>Transport/create_company_invoice_combine/<?php echo $row->anexture_id;?>" target="_BLANK" class="btn btn-primary" style="margin:4px;" >Generate Invoice</a>
                                         <?php
                                         }
                                         else{
                                          echo "Invoice Generated";
                                         }
                                         ?>
                                        </td>
                                    </tr>
                                   <?php
                                   $sl++;
                                   }}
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

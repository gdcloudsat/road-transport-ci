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
                    <h1 class="page-header">Attendance Entry</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Attendance Entry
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
                              <div class="form-group col-lg-6">
                                <label>Date</label>
                                <input type="date" class="form-control" name="att_date"  required>
                              </div>
                              <div class="form-group col-lg-6">
                                <button class="btn btn-primary" name="date_submit" style="margin-top:25px;">Show</button>
                              </div>
                            </div>
                            </form>
                            <?php
                            if(isset($query))
                            {
                            ?>
                            <div style="width:100%;overflow-x:scroll">
                            <form action="" method="post">
                            <input type="hidden" name="at_date" value="<?php echo $att_date;?>">
                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Employee Name</th>
                                        <th>Attendance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php
                                    $sl=1;
                                    foreach($query->result() as $row)
                                    {
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row->emp_name;?><input type="hidden" name="emp<?php echo $sl;?>" value="<?php echo $row->id;?>"></td>
                                        <td>
                                          <input type="radio" name="pre<?php echo $sl;?>" value="1" checked> Present
                                          <input type="radio" name="pre<?php echo $sl;?>" value="2"> Absent
                                          <input type="radio" name="pre<?php echo $sl;?>" value="3"> On Leave
                                        </td>
                                    </tr>
                                   <?php
                                   $sl++;
                                   }
                                   ?>
                                </tbody>
                            </table>
                            <div class="col-lg-12">
                               <div class="form-group col-lg-4">
                                 <input type="hidden" name="get_count" value="<?php echo $sl;?>">
                               </div>
                               <div class="col-lg-4">
                                 <button class="btn btn-primary"  style="margin-top:25px;" name="save_submit" value="1">save</button>
                               </div>
                             </div>
                            </form>
                            <div>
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

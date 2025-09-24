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
                    <h1 class="page-header">Transporter List</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Transporter</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Transporter</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-md-12">
                                            <label>Transporter Name</label>
                                            <input type="text" class="form-control" name="transporter_name"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Driver Name</label>
                                            <input type="text" class="form-control" name="driver_name"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Driver Mobile</label>
                                            <input type="text" class="form-control" name="driver_mobile"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Password</label>
                                            <input type="text" class="form-control" name="pass"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Truck No</label>
                                            <input type="text" class="form-control" name="truck_no"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Address</label>
                                            <input type="text" class="form-control" name="address"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Pan No</label>
                                            <input type="text" class="form-control" name="pan_no"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Aadhar No</label>
                                            <input type="text" class="form-control" name="aadhar_no"  required>
                                          </div>
                                          <button class="btn btn-primary">Add Transporter</button>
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
                          Transporter List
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
                                        <th>Transporter Name</th>
                                        <th>Driver Name</th>
                                        <th>Driver Mobile</th>
                                        <th>Truck No</th>
                                        <th>Address</th>
                                        <th>Pan No</th>
                                        <th>Aadhar No</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        $styl="";
                                        if($row->status==2){
                                         $styl="background:#fee";
                                        }
                                        echo "<tr style=\"$styl\">
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->transporter_name."</td>
                                               <td>".$row->driver_name."</td>
                                               <td>".$row->driver_mobile."</td>
                                               <td>".$row->truck_no."</td>
                                               <td>".$row->address."</td>
                                               <td>".$row->pan_no."</td>
                                               <td>".$row->aadhar_no."</td>
                                               <td>";
                                         echo "<a href=\"".base_url()."Transport/transporter_list/rest_pass/".$row->sl."\"><button class=\"btn btn-success\" >Reset</button></a>";
                                         if($row->status==0){
                                           echo "<a href=\"".base_url()."Transport/transporter_list/approve/".$row->sl."\"><button class=\"btn btn-success\" >Approve</button></a>";
                                         }
                                         if($row->status==1){
                                           echo "<a href=\"".base_url()."Transport/transporter_list/block/".$row->sl."\"><button class=\"btn btn-danger\" ><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         elseif($row->status==2){
                                           echo "<a href=\"".base_url()."Transport/transporter_list/unblock/".$row->sl."\"><button class=\"btn btn-info\" ><i class=\"fa fa-undo\" aria-hidden=\"true\"></i></button></a>";
                                         }

                                         echo "</td>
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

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
                    <h1 class="page-header">Genrate Anexture</h1>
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
                          Genrate Anexture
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
                                <input type="date" class="form-control" name="from_date"  required>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>To Date</label>
                                <input type="date" class="form-control" name="to_date"  required>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Company</label>
                                <select class="form-control" name="company" >
                                  <option value="" selected disabled>Select Company</option>
                                  <?php
                                   foreach($query_com->result() as $row_com){
                                    echo "<option value=\"".$row_com->id."\">".$row_com->company_name."</option>";
                                   }
                                  ?>
                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Anexture Type</label>
                                <select class="form-control" name="anx_type" >
                                  <option value="" selected disabled></option>
                                  <?php
                                   foreach($query1->result() as $row1){
                                    echo "<option value=\"".$row1->id."\">".$row1->particular_name."</option>";
                                   }
                                  ?>
                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                 <label>Generation Type</label>
                                 <select class="form-control" name="gen_type" required>
                                  <option value="" selected disabled></option>
                                  <option value="1">Individual</option>
                                  <option value="2">Combine</option>
                                </select>
                               </div>
                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="file_submit" style="margin-top:25px;">Show</button>
                              </div>
                            </div>
                            </form>
                            <div style="width:100%;overflow-x:scroll">
                            <?php
                            if(isset($query)){
                            ?>
                            <form action="" method="post">
                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Select</th>
                                        <th>LR No</th>
                                        <th>Loading</th>
                                        <th>Unloading</th>
                                        <th>Particular</th>
                                        <th>Anexture Amount</th>
                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;

                                   foreach($query->result() as $row){
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><input type="checkbox" name="selectedanx<?php echo $sl;?>" value="<?php echo $row->id;?>"></td>
                                        <td><?php echo $row->lr_str;?></td>
                                        <td><?php echo $row->loading_point;?></td>
                                        <td><?php echo $row->unloading_point;?></td>
                                        <td><?php echo $row->particular_name;?></td>
                                        <td><input type="text" class="form-control" name="anx_amt<?php echo $sl;?>" value="<?php echo $row->anexture_amount;?>"></td>
                                    </tr>
                                   <?php
                                   $sl++;
                                   }
                                  ?>


                                </tbody>
                            </table>
                               <input type="hidden" name="gen_count" value="<?php echo $sl;?>">
                               <input type="hidden" name="gen_type" value="1">
                              <div class="col-lg-12">
                               <div class="form-group col-lg-4">

                               </div>
                               <div class="col-lg-4">
                                 <button class="btn btn-primary"  style="margin-top:25px;" name="gen_submit" value="1">Generate Report</button>
                               </div>
                             </div>
                            </form>
                            <?php
                            }
                            ?>
                            <?php
                            if(isset($query_one)){
                            ?>
                            <form action="" method="post">
                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Select</th>
                                        <th>LR No</th>
                                        <th>Loading</th>
                                        <th>Unloading</th>
                                        <th>Particular</th>
                                        <?php
                                         foreach($query1->result() as $rw){
                                          echo "<th>".$rw->particular_name."</th>";
                                         }
                                        ?>

                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;

                                   foreach($query_one->result() as $row){
                                      $is_ind=0;
                                      foreach($query1->result() as $rw){
                                          $particular_name=$rw->particular_name;
                                          $particular_name_gen=$particular_name."gen";
                                          if($row->$particular_name_gen==1){
                                            $is_ind=1;
                                          }
                                      }
                                    if($is_ind==0){
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><input type="checkbox" name="selectedanx<?php echo $sl;?>" value="<?php echo $row->booking_id;?>"></td>
                                        <td><?php echo $row->lr_str;?></td>
                                        <td><?php echo $row->loading_point;?></td>
                                        <td><?php echo $row->unloading_point;?></td>
                                        <td><?php echo $row->particular_name;?></td>
                                        <?php
                                         foreach($query1->result() as $rw){
                                          $particular_name=$rw->particular_name;
                                          echo "<td><input class=\"form-control\" type=\"text\" name=\"p".$rw->id."inf$sl\" value=\"".$row->$particular_name."\"></td>";
                                         }
                                        ?>
                                    </tr>
                                   <?php
                                   }
                                   $sl++;
                                   }
                                  ?>


                                </tbody>
                            </table>
                               <input type="hidden" name="gen_count" value="<?php echo $sl;?>">
                               <input type="hidden" name="gen_type" value="2">
                              <div class="col-lg-12">
                               <div class="form-group col-lg-4">

                               </div>
                               <div class="col-lg-4">
                                 <button class="btn btn-primary"  style="margin-top:25px;" name="gen_submit" value="1">Generate Report</button>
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

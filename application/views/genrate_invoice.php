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
    <script>
     function set_ttl_value(id_val){

      if(document.getElementById("selectedanx"+id_val).checked == true){

       document.getElementById("ttl_span").innerHTML= parseFloat(document.getElementById("ttl_span").innerHTML) + parseFloat(document.getElementById("ttl"+id_val).value);
      }
      else{

       document.getElementById("ttl_span").innerHTML= parseFloat(document.getElementById("ttl_span").innerHTML) - parseFloat(document.getElementById("ttl"+id_val).value);
      }
     }
    </script>
</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
   <?php $this->load->view('head');?>

   <div id="page-wrapper">

            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Genrate Invoice</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                                  <a href="<?php echo base_url();?>Transport/view_invoice_com" class="btn btn-primary" style="float:right;margin:4px;" >View Invoice</a>
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Genrate Invoice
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
                                <label>Select Month</label>
                                <select class="form-control" name="month"  required>
                                  <option value="" disabled selected>Select Month</option>
                                  <option value="1">January</option>
                                  <option value="2">February</option>
                                  <option value="3">March</option>
                                  <option value="4">April</option>
                                  <option value="5">May</option>
                                  <option value="6">June</option>
                                  <option value="7">July</option>
                                  <option value="8">August</option>
                                  <option value="9">September</option>
                                  <option value="10">October</option>
                                  <option value="11">November</option>
                                  <option value="12">December</option>
                                </select>
                              </div>
                              <div class="form-group col-lg-4">
                                <label>Select Party</label>
                                <select class="form-control" name="party"  required>
                                  <option value="" disabled selected>Select Party</option>
                                  <?php
                                  foreach($query2->result() as $row){
                                   echo "<option value=\"".$row->id."\">".$row->party_name."</option>";
                                  }
                                  ?>

                                </select>
                              </div>

                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="file_submit" style="margin-top:25px;">Show</button>
                              </div>
                            </div>
                            </form>
                            <div style="width:100%;overflow-x:scroll">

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
                                        <th>Party Name</th>
                                        <th>Loading</th>
                                        <th>Unloading</th>
                                        <?php
                                         foreach($query1->result() as $rw){
                                          echo "<th>".$rw->particular_name."</th>";
                                         }
                                        ?>
                                        <th>Total</th>
                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;

                                   foreach($query_one->result() as $row){
                                    $ttl=0;
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><input type="checkbox" name="selectedanx<?php echo $sl;?>" id="selectedanx<?php echo $sl;?>" onclick="set_ttl_value('<?php echo $sl;?>')" value="<?php echo $row->booking_id;?>"></td>
                                        <td><?php echo $row->lr_str;?></td>
                                        <td><?php echo $row->party_name;?></td>
                                        <td><?php echo $row->loading_point;?></td>
                                        <td><?php echo $row->unloading_point;?></td>
                                        <?php
                                         foreach($query1->result() as $rw){
                                          $particular_name=$rw->particular_name;
                                          $party_type=$rw->party_type;
                                          if($party_type=='P'){
                                          $ttl=$ttl+$row->$particular_name;
                                          }
                                          if($party_type=='N'){
                                          $ttl=$ttl-$row->$particular_name;
                                          }
                                          echo "<td>".$row->$particular_name."</td>";
                                         }
                                        ?>
                                        <td><?php echo $ttl;?><input type="hidden" id="ttl<?php echo $sl;?>" value="<?php echo $ttl;?>"></td>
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
                                 <button class="btn btn-primary"  style="margin-top:25px;" name="gen_submit" value="1">Generate Report</button>
                               </div>
                               <div class="col-lg-4">
                                 Total Amount: <span id="ttl_span">0</span>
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

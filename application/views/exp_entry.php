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
                    <h1 class="page-header">Expence Entry</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Expence Entry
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
                              <div class="form-group col-lg-2" id="branch_div">
                                <label>Branch</label>
                                <select class="form-control" name="branch">
                                  <option value="" disabled selected>Select Branch</option>
                                  <?php
                                  if($_SESSION['mangala_user_type']=='admin'){
                                  ?>
                                  <option value="admin">Admin</option>
                                  <?php
                                  }
                                  ?>
                                  <?php
                                   foreach($q3->result() as $r3){
                                    if($_SESSION['mangala_user_type']=='admin'){
                                    echo "<option value=\"".$r3->id."\">".$r3->branch."</option>";
                                    }
                                    if($_SESSION['mangala_user_type']=='user'&&$_SESSION['mangala_branch_id']==$r3->id){
                                    echo "<option value=\"".$r3->id."\">".$r3->branch."</option>";
                                    }
                                   }
                                  ?>

                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Amount</label>
                                <input type="text" class="form-control" name="amount"  required>
                              </div>
                              <div class="form-group col-lg-6">
                                <label>Remark</label>
                                <input type="text" class="form-control" name="remark"  required>
                              </div>
                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="date_submit" style="margin-top:25px;">Save</button>
                              </div>
                            </div>
                            </form>
                            <?php
                            if(isset($query1))
                            {
                            ?>
                            <div style="width:100%;overflow-x:scroll">

                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Date</th>
                                        <th>Deatils</th>
                                        <th>Branch</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php

                                    $sl=1;
                                    $ttl=0;
                                    foreach($query1->result() as $row1)
                                    {
                                    if($row1->from_type=='1'){
                                     $exp_by="Admin";
                                    }
                                    else{
                                     $exp_by=$row1->branch_name;
                                    }
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row1->date;?></td>
                                        <td><?php echo $row1->remark;?></td>
                                        <td><?php echo $exp_by;?></td>
                                        <td>
                                          <?php
                                           if($row1->from_type==1||$row1->from_type==4){
                                            echo $row1->amount;
                                            $ttl=$ttl+$row1->amount;
                                           }
                                           else{
                                            echo "0";
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row1->from_type==1||$row1->from_type==4){
                                            echo "0";
                                           }
                                           else{
                                             echo $row1->amount;
                                             $ttl=$ttl-$row1->amount;
                                           }
                                          ?>
                                        </td>


                                    </tr>
                                   <?php
                                   $sl++;
                                   }
                                   ?>



                                </tbody>
                            </table>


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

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

                    <h1 class="page-header">Bank Trasaction</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addnewcity">Book Now</button>
                    <div class="modal fade" id="addnewcity" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog" >
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Booking Now</h4>
                                        </div>
                                        <div class="modal-body">


                                        <form role="form" action="" method="post">
                                           <div class="form-group col-lg-6" >
                                             <label>Account</label>
                                             <select class="form-control" name="account">
                                               <option value="" disabled selected>Select Account</option>
                                                <?php
                                                 foreach($q4->result() as $r4){
                                                  echo "<option value=\"".$r4->id."\">".$r4->bank_name."</option>";
                                                 }
                                                ?>
                                             </select>
                                           </div>
                                           <div class="form-group col-lg-6" >
                                             <label>Transaction Type</label>
                                             <select class="form-control" name="tran_type">
                                               <option value="" disabled selected>Select Type</option>
                                               <option value="deposite">Deposite</option>
                                               <option value="withdraw">Withdraw</option>
                                             </select>
                                           </div>
                                           <div class="form-group col-lg-6">
                                             <label>Amount</label>
                                             <input type="text" class="form-control" name="amount"  required>
                                           </div>
                                           <div class="form-group col-lg-6">
                                             <label>Remark</label>
                                             <input type="text" class="form-control" name="remark"  required>
                                           </div>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Save</button>
                                        </form>


										<div style="clear:both;"></div>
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
                          Bank Trasaction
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
                              <div class="form-group col-lg-2" >
                                <label>Account</label>
                                <select class="form-control" name="disp_account">
                                  <option value="" disabled selected>Select Account</option>
                                  <?php
                                   foreach($q4->result() as $r4){
                                    echo "<option value=\"".$r4->id."\">".$r4->bank_name."</option>";
                                   }
                                  ?>

                                </select>
                              </div>

                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="date_submit" style="margin-top:25px;">Display</button>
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
                                        <th>Account</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Closeing</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php

                                    $sl=1;
                                    $ttl=0;
                                    $ttl_debit=0;
                                    $ttl_credit=0;
                                    foreach($query1->result() as $row1)
                                    {
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row1->date;?></td>
                                        <td>
                                           <?php echo $row1->remark;?>

                                        </td>
                                        <td>
                                           <?php
                                           if($row1->from_type=='7'){
                                             echo $row1->account1;
                                           }
                                           if($row1->to_type=='7'){
                                             echo $row1->account2;
                                           }
                                           ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row1->from_type!='7'){
                                            echo "0";
                                           }
                                           else{
                                             echo $row1->amount;
                                             $ttl=$ttl-$row1->amount;
                                             $ttl_debit=$ttl_debit+$row1->amount;
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row1->to_type=='7'){
                                            echo $row1->amount;
                                            $ttl=$ttl+$row1->amount;
                                            $ttl_credit=$ttl_credit+$row1->amount;
                                           }
                                           else{
                                            echo "0";
                                           }
                                          ?>
                                        </td>
                                        <td><?php echo $ttl;?></td>
                                    </tr>
                                   <?php
                                   $sl++;
                                   }
                                   ?>
                                   <tr>
                                     <td></td>
                                     <td></td>
                                     <td></td>
                                     <td style="font-weight:bold;"><?php echo $ttl_debit;?></td>
                                     <td style="font-weight:bold;"><?php echo $ttl_credit;?></td>
                                     <td style="font-weight:bold;"><?php echo $ttl;?></td>
                                   </tr>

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

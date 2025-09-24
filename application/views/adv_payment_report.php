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
                    <h1 class="page-header">Advance Payment</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Advance Payment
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
                                <input type="date" class="form-control" name="filter_from_date"  >
                               </div>
                               <div class="form-group col-lg-2">
                                <label>To Date</label>
                                <input type="date" class="form-control" name="filter_to_date"  >
                               </div>
                               <div class="form-group col-lg-2">
                                <label>Company</label>
                                <select class="form-control" name="company"  >
                                  <option></option>
                                  <?php
                                  foreach($q->result() as $r){
                                   echo "<option value='".$r->id."'>".$r->company_name."</option>";
                                  }
                                  ?>
                                </select>
                               </div>
                               <div class="form-group col-lg-2">
                                <label>Party</label>
                                <select class="form-control" name="party"  >
                                  <option></option>
                                  <?php
                                  foreach($q1->result() as $r1){
                                   echo "<option value='".$r1->id."'>".$r1->party_name."</option>";
                                  }
                                  ?>
                                </select>
                               </div>
                               <div class="form-group col-lg-2" style="margin-top:24px;">
                                  <button class="btn btn-primary" name="filter" value="1">Filter</button>
                               </div>
                            </div>
                            </form>
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th>sl</th>
                                        <th>LR Date</th>
                                        <th>LR No</th>
                                        <th>Loading Point</th>
                                        <th>Unloading Point</th>
                                        <th>Party Name</th>
                                        <th>Party Freight</th>
                                        <th>Advance</th>
                                        <th>Balance</th>
                                        <!--<th>Action</th>-->
                                    </tr>
                                </thead>
                                <tbody>
                                  <?php
                                   $sl=1;
                                   $ttl_party_freight=0;
                                   $ttl_advance=0;
                                   $ttl_bal=0;
                                   foreach($query->result() as $row){
                                     $bal=$row->party_freight-$row->advance;
                                     $ttl_party_freight=$ttl_party_freight+$row->party_freight;
                                     $ttl_advance=$ttl_advance+$row->advance;
                                     $ttl_bal=$ttl_bal+$bal;
                                     echo "
                                          <tr >
                                             <td>$sl</td>
                                             <td>".$row->lr_date."</td>
                                             <td>".$row->lr_no."</td>
                                             <td>".$row->loading_point."</td>
                                             <td>".$row->unloading_point."</td>
                                             <td>".$row->party_name."</td>
                                             <td>".$row->party_freight."</td>
                                             <td>".$row->advance."</td>
                                             <td>$bal</td>
                                          </tr>
                                          ";
                                    $sl++;
                                   }
                                  ?>
                                </tbody>
                            </table>
                            <div style="font-weight:bold;">Total Party Freight: <?php echo $ttl_party_freight;?></div>
                            <div style="font-weight:bold;">Total Advance: <?php echo $ttl_advance;?></div>
                            <div style="font-weight:bold;">Total Balance: <?php echo $ttl_bal;?></div>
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

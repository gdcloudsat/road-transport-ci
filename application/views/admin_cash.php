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
       function select_type(mode){
           if(mode=="2"){
             document.getElementById('bank_div').style.display="block";
           }
           else{
             document.getElementById('bank_div').style.display="none";
           }
       }
       function show_bal(bank_id){
       var xmlhttp;
      if (window.XMLHttpRequest)
      {// code for IE7+, Firefox, Chrome, Opera, Safari
      xmlhttp=new XMLHttpRequest();
      }
      else
      {// code for IE6, IE5
      xmlhttp=new ActiveXObject("Microsoft.XMLHTTP");
      }
      xmlhttp.onreadystatechange=function()
      {

      if (xmlhttp.readyState==4 && xmlhttp.status==200)
      {
      document.getElementById("own_bank").innerHTML = xmlhttp.responseText;
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Bill/get_bank_bal/"+bank_id,true);
      xmlhttp.send();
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
                    <h1 class="page-header">Branch Transfer</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Branch Transfer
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
                            <?php
                            if(isset($qr))
                            {
                            ?>
                             <table style="width:50%;">
                               <tr>
                                 <th style="padding:5px;">Branch Name</th>
                                 <th style="padding:5px;">Balance</th>
                               </tr>
                               <?php
                                foreach($qr->result() as $rw){
                                 echo "<tr>
                                        <td style=\"padding:5px;\">".$rw->branch."</td>
                                        <td style=\"padding:5px;\">".$rw->closeing."</td>
                                       </tr>";
                                }
                               ?>
                             </table>
                             <br/><br/><br/>
                            <?php
                            }
                            ?>

                            <div id="own_bank" style="color:#a00;"></div>

                            <div style="width:100%;overflow-x:scroll">

                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Date</th>
                                        <th>Deatils</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Closing</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php

                                    $sl=1;
                                    $ttl=0;

                                    foreach($query->result() as $row1)
                                    {

                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row1->date;?></td>
                                        <td><?php echo $row1->remark;?></td>

                                        <td>
                                          <?php
                                           if($row1->from_type==1){
                                            echo $row1->amount;
                                            $ttl=$ttl-$row1->amount;
                                           }
                                           else{
                                            echo "0";
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row1->to_type==1){
                                            echo $row1->amount;
                                            $ttl=$ttl+$row1->amount;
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

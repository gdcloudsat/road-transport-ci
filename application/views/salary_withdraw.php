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
                    <h1 class="page-header">Salary Withdraw</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Salary Withdraw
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
                                <label>Employee</label>
                                <select class="form-control" name="employee" onchange="disp_data(this.value)">
                                  <option value="" disabled selected>Select Employee</option>
                                  <?php
                                   foreach($q4->result() as $r4){
                                    echo "<option value=\"".$r4->id."\">".$r4->emp_name."</option>";
                                   }
                                  ?>

                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Amount</label>
                                <input type="text" class="form-control" name="amount"  required>
                              </div>
                              <div class="form-group col-lg-4">
                                <label>Remark</label>
                                <input type="text" class="form-control" name="remark"  required>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Select Year</label>
                                <select class="form-control" name="year"  >
                                  <option value="" disabled selected>Select Year</option>
                                  <option value="2020">2020</option>
                                  <option value="2021">2021</option>
                                  <option value="2022">2022</option>
                                  <option value="2023">2023</option>
                                  <option value="2024">2024</option>
                                  <option value="2025">2025</option>
                                  <option value="2026">2026</option>
                                  <option value="2027">2027</option>
                                  <option value="2028">2028</option>
                                  <option value="2029">2029</option>
                                  <option value="2030">2030</option>
                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Select Month</label>
                                <select class="form-control" name="month"  >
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
                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="date_submit" style="margin-top:25px;">Save</button>
                              </div>
                            </div>
                            <div id="disp_emp_data"></div>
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
                                        <th>Employee</th>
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
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row1->date;?></td>
                                        <td><?php echo $row1->remark;?></td>
                                        <td><?php echo $row1->emp_name;?></td>
                                        <td>
                                          <?php
                                           if($row1->from_type==1){
                                            echo "0";
                                           }
                                           else{
                                             echo $row1->amount;
                                             $ttl=$ttl-$row1->amount;
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row1->from_type==1){
                                            echo $row1->amount;
                                            $ttl=$ttl+$row1->amount;
                                           }
                                           else{
                                            echo "0";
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
     function disp_data(emp_id){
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

      document.getElementById("disp_emp_data").innerHTML = xmlhttp.responseText;
      }
      }

      xmlhttp.open("GET","<?php echo base_url();?>Account/get_emp_dtls/"+emp_id,true);
      xmlhttp.send();
     }
    </script>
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

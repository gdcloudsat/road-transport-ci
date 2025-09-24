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
     function set_option(val){
      if(val=="1"){
        document.getElementById("company_div").style.display="";
        document.getElementById("party_div").style.display="none";
        document.getElementById("branch_div").style.display="none";
        document.getElementById("employee_div").style.display="none";
      }
      else if(val=="2"){
        document.getElementById("company_div").style.display="none";
        document.getElementById("party_div").style.display="";
        document.getElementById("branch_div").style.display="none";
        document.getElementById("employee_div").style.display="none";
      }
      else if(val=="3"){
        document.getElementById("company_div").style.display="none";
        document.getElementById("party_div").style.display="none";
        document.getElementById("branch_div").style.display="";
        document.getElementById("employee_div").style.display="none";
      }
      else if(val=="4"){
        document.getElementById("company_div").style.display="none";
        document.getElementById("party_div").style.display="none";
        document.getElementById("branch_div").style.display="none";
        document.getElementById("employee_div").style.display="";
      }
      else{
       document.getElementById("company_div").style.display="none";
        document.getElementById("party_div").style.display="none";
        document.getElementById("branch_div").style.display="none";
        document.getElementById("employee_div").style.display="none";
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
                    <h1 class="page-header">Ledger</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Ledger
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
                            <div class="col-lg-6">
                              <label>Your Current Balance:</label> <span style="color:#0a0;"><?php echo $closeing_bal; ?></span>
                            </div>
                            <div class="col-lg-6">
                              <label>Outstanding Salary:</label> <span style="color:#0a0;"><?php echo $outstanding_sal; ?></span>
                            </div>
                            <form action="" method="post">
                            <div class="col-lg-12">
                              <div class="form-group col-lg-2">
                                <label>From</label>
                                <input type="date" class="form-control" name="from_date"  required>

                              </div>
                              <div class="form-group col-lg-2">
                                <label>To</label>
                                <input type="date" class="form-control" name="to_date"  required>

                              </div>
                              <div class="form-group col-lg-2">
                                <label>Ledger Type</label>
                                <select class="form-control" name="ledger_type" onchange="set_option(this.value)"  required>
                                  <option value="" disabled selected>Select Type</option>
                                  <?php
                                  if($_SESSION['mangala_user_type']=='admin'){
                                  ?>
                                  <option value="1">Company</option>
                                  <option value="2">Party</option>
                                  <option value="3">Branch</option>
                                  <option value="4">Salary</option>
                                  <option value="house_rent">House Rent</option>
                                  <option value="other_exp">Other Expences</option>
                                  <?php
                                  }
                                  if($_SESSION['mangala_user_type']=='user'){
                                  ?>
                                  <option value="3">Branch</option>
                                  <?php
                                  }
                                  ?>
                                </select>
                              </div>
                              <div class="form-group col-lg-2" id="company_div" style="display:none;">
                                <label>Company</label>
                                <select class="form-control" name="company" >
                                  <option value="" disabled selected>Select Company</option>
                                  <?php
                                   foreach($q1->result() as $r1){
                                    echo "<option value=\"".$r1->id."\">".$r1->company_name."</option>";
                                   }
                                  ?>

                                </select>
                              </div>
                              <div class="form-group col-lg-2" id="party_div" style="display:none;">
                                <label>Party</label>
                                <select class="form-control" name="party">
                                  <option value="" disabled selected>Select Party</option>
                                  <?php
                                   foreach($q2->result() as $r2){
                                    echo "<option value=\"".$r2->id."\">".$r2->party_name."</option>";
                                   }
                                  ?>

                                </select>
                              </div>
                              <div class="form-group col-lg-2" id="branch_div" style="display:none;">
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
                              <div class="form-group col-lg-2" id="employee_div" style="display:none;">
                                <label>Employee</label>
                                <select class="form-control" name="employee">
                                  <option value="" disabled selected>Select Employee</option>
                                  <?php
                                   foreach($q4->result() as $r4){
                                    echo "<option value=\"".$r4->id."\">".$r4->emp_name."</option>";
                                   }
                                  ?>

                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="date_submit" style="margin-top:25px;">Show</button>
                              </div>
                            </div>
                            </form>
                            <?php
                            if(isset($query1)||isset($query2)||isset($query3)||isset($query4))
                            {
                            ?>
                            <div style="width:100%;overflow-x:scroll">

                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Date</th>
                                        <th>Deatils</th>
                                        <th>Identification</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Closing</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <?php
                                   if(isset($query1))
                                   {
                                    $sl=1;
                                    $ttl=0;
                                    foreach($query1->result() as $row1)
                                    {
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row1->date;?></td>
                                        <td>
                                           For Invoice: <?php echo $row1->identity;?><br/>
                                           <?php
                                            if($row1->tran_type==1){
                                             echo "Transaction Type: Cash<br/>";
                                            }
                                            if($row1->tran_type==2){
                                             echo "Transaction Type: NEFT/RTGS<br/> Transaction No: ".$row1->tran_id;
                                            }
                                            if($row1->tran_type==3){
                                             echo "Transaction Type: CHK<br/> CHK No: ".$row1->chk_no."<br/> CHK Date: ".$row1->chk_date;
                                            }
                                            if($row1->remark!=""){
                                             echo $row1->remark;
                                            }
                                           ?>
                                        </td>
                                        <td><?php echo $company_name;?></td>
                                        <td>
                                          <?php
                                           if($row1->from_type==2){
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
                                           if($row1->from_type==2){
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
                                   }}
                                   ?>
                                   
                                   
                                   
                                  <?php
                                  if(isset($query2))
                                   {
                                    $sl=1;
                                    $ttl=0;
                                    foreach($query2->result() as $row2)
                                    {
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row2->date;?></td>
                                        <td>
                                           For Invoice: <?php echo $row2->identity;?><br/>
                                           <?php
                                            if($row2->tran_type==1){
                                             echo "Transaction Type: Cash<br/>";
                                            }
                                            if($row2->tran_type==2){
                                             echo "Transaction Type: NEFT/RTGS<br/> Transaction No: ".$row2->tran_id;
                                            }
                                            if($row2->tran_type==3){
                                             echo "Transaction Type: CHK<br/> CHK No: ".$row2->chk_no."<br/> CHK Date: ".$row2->chk_date;
                                            }
                                            if($row2->remark!=""){
                                             echo $row2->remark;
                                            }
                                           ?>
                                        </td>
                                        <td><?php echo $party_name;?></td>
                                        <td>
                                          <?php
                                           if($row2->from_type==3){
                                            echo $row2->amount;
                                            $ttl=$ttl-$row2->amount;
                                           }
                                           else{
                                            echo "0";
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row2->from_type==3){
                                            echo "0";
                                           }
                                           else{
                                             echo $row2->amount;
                                             $ttl=$ttl+$row2->amount;
                                           }
                                          ?>
                                        </td>
                                        <td><?php echo $ttl;?></td>

                                    </tr>
                                   <?php
                                   $sl++;
                                   }}
                                   ?>
                                   
                                   
                                   
                                   
                                   
                                  <?php
                                  if(isset($query3))
                                   {
                                    $sl=1;
                                    $ttl=0;
                                    foreach($query3->result() as $row3)
                                    {
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row3->date;?></td>
                                        <td>
                                           <?php echo $row3->remark." ".$row3->identity;?>
                                        </td>
                                        <td><?php echo $branch;?></td>
                                        <td>
                                          <?php
                                           if($row3->from_type==4){
                                             echo $row3->amount;
                                             $ttl=$ttl-$row3->amount;
                                           }
                                           else{
                                             echo "0";
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row3->to_type==4){
                                            echo $row3->amount;
                                            $ttl=$ttl+$row3->amount;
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
                                   }}
                                   ?>
                                   
                                   
                                   
                                   <?php
                                  if(isset($query4))
                                   {
                                    $sl=1;
                                    $ttl=0;
                                    foreach($query4->result() as $row4)
                                    {
                                   ?>
                                    <tr>
                                        <td style="display:none;"></td>
                                        <td><?php echo $row4->date;?></td>
                                        <td>
                                           <?php echo $row4->remark;?>
                                        </td>
                                        <td><?php echo $emp_name;?></td>
                                        <td>
                                          <?php
                                           if($row4->from_type==5){
                                            echo $row4->amount;
                                            $ttl=$ttl-$row4->amount;
                                           }
                                           else{
                                            echo "0";
                                           }
                                          ?>
                                        </td>
                                        <td>
                                          <?php
                                           if($row4->from_type==5){
                                            echo "0";
                                           }
                                           else{
                                             echo $row4->amount;
                                             $ttl=$ttl+$row4->amount;
                                           }
                                          ?>
                                        </td>
                                        <td><?php echo $ttl;?></td>

                                    </tr>
                                   <?php
                                   $sl++;
                                   }}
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

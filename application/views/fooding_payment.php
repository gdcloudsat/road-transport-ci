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
                    <h1 class="page-header">Fooding Payment</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Fooding Payment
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

                               <div class="form-group col-lg-4">
                                <label>Employee</label>
                                <select class="form-control" name="employee"  >
                                  <option></option>
                                  <?php
                                  foreach($q->result() as $r){
                                   echo "<option value='".$r->id."'>".$r->emp_name."</option>";
                                  }
                                  ?>
                                </select>
                               </div>
                               <div class="form-group col-lg-2">
                                <label>Select Year</label>
                                <select class="form-control" name="year"  required>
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
                              <div class="form-group col-lg-4">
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
                               <div class="form-group col-lg-2" style="margin-top:24px;">
                                  <button class="btn btn-primary" name="filter" value="1">Display</button>
                               </div>
                            </div>
                            </form>

                            <?php
                            if(isset($last_date)){
                            ?>
                            <input type="hidden" name="emp_tbl" value="<?php echo $employee;?>">
                            <input type="hidden" name="year_tbl" value="<?php echo $year;?>">
                            <input type="hidden" name="month_tbl" value="<?php echo $month;?>">
                            <table border="1" style="width:60%;">
                             <tr>
                             <?php
                             for($i=1;$i<=$last_date;$i++){
                              if($i<10){
                               $j="0".$i;
                              }
                              else{
                               $j=$i;
                              }
                              if($sta[$i]==1){
                               $clr="background:#f00;";
                               $sit="Not Paid";
                              }
                              elseif($sta[$i]==2){
                               $clr="background:#0a0;";
                               $sit="Paid";
                              }
                              else{
                               $clr="background:#000;";
                               $sit="No Entry";
                              }
                              if($sta[$i]==1){
                              echo "<td id=\"red$i\" style=\"padding:15px;text-align:center;color:#fff;$clr\"><a href=\"javascript:void(0)\" onclick=\"pay_fooding('$employee','$year-$month-$j','$i')\">$i<br><br>$sit</a></td>";
                              }
                              else{
                              echo "<td style=\"padding:15px;text-align:center;color:#fff;$clr\">$i<br><br>$sit</td>";
                              }
                              if($i%7==0){
                               echo "</tr><tr>";
                              }
                             }
                             ?>
                             </td>
                            </table>

                            <?php
                            }
                            ?>
                            <div id="myModal" class="modal fade" role="dialog">
                              <div class="modal-dialog">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    <h4 class="modal-title">Confirm OTP</h4>
                                  </div>
                                  <div class="modal-body">
                                    <div class="form-group col-lg-6">
                                       <label>OTP</label>
                                       <input class="form-control" id="otp"  required>
                                       <input type="hidden" id="emp_id" required>
                                       <input type="hidden" id="date"  required>
                                       <input type="hidden" id="rlo"  required>
                                       <input type="hidden" id="clr_id"  required>
                                    </div>
                                    <div class="form-group col-lg-6" style="clear:both;">
                                      <label>Your OTP</label>
                                      <div id="disp_otp"></div>
                                    </div>
                                  </div>
                                  <div class="modal-footer">
                                    <button type="button" class="btn btn-info" onclick="check_otp()">save</button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                  </div>
                                </div>
                              </div>
                            </div>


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
     function pay_fooding(emp,date,id){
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
      document.getElementById("rlo").value=xmlhttp.responseText;
      document.getElementById("emp_id").value=emp;
      document.getElementById("date").value=date;
      document.getElementById("clr_id").value=id;
      document.getElementById("disp_otp").innerHTML=xmlhttp.responseText;


      $("#myModal").modal();

      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Food/update_payment/"+emp+"/"+date,true);
      xmlhttp.send();
     }
     function check_otp(){
       if(document.getElementById("rlo").value==document.getElementById("otp").value){
         emp=document.getElementById("emp_id").value;
         date=document.getElementById("date").value;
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
          $("#myModal").modal("hide");
          td_id=document.getElementById("clr_id").value
          document.getElementById("red"+td_id).style.backgroundColor = "#0a0";
         }
         }
         xmlhttp.open("GET","<?php echo base_url();?>Food/payment_done/"+emp+"/"+date,true);
         xmlhttp.send();
       }
       else{
        alert("Invalid OTP");
       }
     }
    </script>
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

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
             document.getElementById('tran_id_div').style.display="block";
           }
           else{
             document.getElementById('bank_div').style.display="none";
             document.getElementById('tran_id_div').style.display="none";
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
                    <h1 class="page-header">Vechicle Expences</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Expences</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Expences</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-md-6">
                                            <label>Truck</label>
                                            <select class="form-control" name="truck">
                                                <option value=""></option>
                                                <?php
                                                foreach($query1->result() as $row1){
                                                ?>
                                                <option value="<?php echo $row1->id;?>"><?php echo $row1->truck_number;?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Expence Type</label>
                                            <select class="form-control" name="exp_type">
                                                <option value=""></option>
                                                <?php
                                                foreach($query2->result() as $row2){
                                                ?>
                                                <option value="<?php echo $row2->id;?>"><?php echo $row2->particular_name;?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>From Date</label>
                                            <input type="date" class="form-control" name="from_date"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>To Date</label>
                                            <input type="date" class="form-control" name="to_date"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Amount</label>
                                            <input type="text" class="form-control" name="amount"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Mode</label>
                                            <select class="form-control" name="mode" onchange="select_type(this.value)" required>
                                               <option value=""></option>
                                               <option value="1">Cash</option>
                                               <option value="2">NEFT/RTGS</option>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6" id="bank_div" style="display:none;">
                                            <label>Bank</label>
                                            <select class="form-control" name="bank" id="bank" onchange="show_bal(this.value)" >
                                               <option value=""></option>
                                               <?php
                                                foreach($query3->result() as $row3){
                                                 echo "<option value=\"".$row3->id."\">".$row3->bank_name."</option>";
                                                }
                                               ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6" id="tran_id_div" style="display:none;">
                                            <label>Transaction ID</label>
                                            <input type="text" class="form-control" name="tran_id" id="tran_id">
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Remark</label>
                                            <input type="text" class="form-control" name="remark"  required>
                                          </div>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Add Expences</button>

                                        </form>
                                        <div id="own_bank" style="color:#a00;"></div>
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
                          Vechicle Expences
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
                                        <th>Truck No</th>
                                        <th>Truck Name</th>
                                        <th>Expence Type</th>
                                        <th>Amount</th>
                                        <th>Valid From</th>
                                        <th>Valid To</th>
                                        <th>Remark</th>
                                        <!--<th>Action</th>-->
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        echo "<tr>
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->truck_number."</td>
                                               <td>".$row->truck_name."</td>
                                               <td>".$row->particular_name."</td>
                                               <td>".$row->amount."</td>
                                               <td>".$row->valid_form."</td>
                                               <td>".$row->valid_upto."</td>
                                               <td>".$row->info."</td>
                                               <!--<td><button class=\"btn btn-warning\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button></td>-->
                                             </tr>";
                                          echo " <div class=\"modal fade\" id=\"editvecexp$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Edit Expences</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">
                                                  <div class=\"form-group col-md-6\">
                                                  <label>Truck</label>
                                                  <input type=\"hidden\" name=\"exp_id\" value=\"".$row->id."\"  required>
                                                  <select class=\"form-control\" name=\"edit_truck\">
                                                  <option value=\"\"></option>";
                                                  foreach($query1->result() as $row1){
                                                    if($row->truck_number==$row1->truck_number){
                                                      echo "<option value=\"".$row1->id."\" selected>".$row1->truck_number."</option>";
                                                    }
                                                    else{
                                                      echo "<option value=\"".$row1->id."\">".$row1->truck_number."</option>";
                                                    }
                                                  }
                                            echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                  <label>Expence Type</label>
                                                  <select class=\"form-control\" name=\"edit_exp_type\">
                                                  <option value=\"\"></option>";
                                                  foreach($query2->result() as $row2){
                                                   if($row->expence_id==$row2->id){
                                                     echo "<option value=\"".$row2->id."\" selected>".$row2->particular_name."</option>";
                                                   }
                                                   else{
                                                     echo "<option value=\"".$row2->id."\">".$row2->particular_name."</option>";
                                                   }
                                                  }
                                            echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                  <label>From Date</label>
                                                  <input type=\"date\" class=\"form-control\" name=\"edit_from_date\" value=\"".$row->valid_form."\" required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                  <label>To Date</label>
                                                  <input type=\"date\" class=\"form-control\" name=\"edit_to_date\" value=\"".$row->valid_upto."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                  <label>Amount</label>
                                                  <input class=\"form-control\" name=\"edit_amount\" value=\"".$row->amount."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                  <label>Remark</label>
                                                  <input class=\"form-control\" name=\"edit_remark\" value=\"".$row->info."\"  required>
                                                 </div>
                                                 <button class=\"btn btn-primary\">Save Expence</button>
                                               </form>
                                               <div style=\"clear:both;\"></div>
                                             </div>
                                             <div class=\"modal-footer\">
                                                <button type=\"button\" class=\"btn btn-default\" data-dismiss=\"modal\">Close</button>
                                             </div>
                                           </div>
                                             <!-- /.modal-content -->
                                         </div>
                                            <!-- /.modal-dialog -->
                                       </div>";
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

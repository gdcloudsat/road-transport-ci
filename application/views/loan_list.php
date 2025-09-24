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
      function select_loan_type(loan_type){
        if(loan_type=="1"){
         document.getElementById("emi_amount_div").style.display="block";
         document.getElementById("emi_date_div").style.display="block";
         document.getElementById("interest_rate_div").style.display="none";
         document.getElementById("tenure_div").style.display="none";
        }
        else{
         document.getElementById("emi_amount_div").style.display="none";
         document.getElementById("emi_date_div").style.display="none";
         document.getElementById("interest_rate_div").style.display="block";
         document.getElementById("tenure_div").style.display="block";
        }
      }
      function show_bal(bank_id,sl){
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

      document.getElementById("own_bank"+sl).innerHTML = xmlhttp.responseText;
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
                    <h1 class="page-header">Loan List</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Loan</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Loan</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-md-6">
                                            <label>Loan Provider Name</label>
                                            <input type="text" class="form-control" name="provider"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Loan No</label>
                                            <input type="text" class="form-control" name="loan_no"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Loan Amount</label>
                                            <input type="text" class="form-control" name="loan_amount"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Loan Date</label>
                                            <input type="date" class="form-control" name="date"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Loan Type</label>
                                            <select class="form-control" name="loan_type" onchange="select_loan_type(this.value)" required>
                                              <option value="" selected disabled></option>
                                              <option value="1">EMI</option>
                                              <option value="2">Normal</option>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6" id="emi_amount_div" style="display:none;">
                                            <label>EMI Amount</label>
                                            <input type="text" class="form-control" name="emi_amount"  >
                                          </div>
                                          <div class="form-group col-md-6" id="emi_date_div" style="display:none;">
                                            <label>EMI Date</label>
                                            <input type="date" class="form-control" name="emi_date"  >
                                          </div>
                                          <div class="form-group col-md-6" id="interest_rate_div" style="display:none;">
                                            <label>Interest Rate</label>
                                            <input type="text" class="form-control" name="interest_rate"  >
                                          </div>
                                          <div class="form-group col-md-6" id="tenure_div" style="display:none;">
                                            <label>Loan Periods (Months)</label>
                                            <input type="text" class="form-control" name="tenure"  >
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Remark</label>
                                            <textarea class="form-control" name="remark"  required></textarea>
                                          </div>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Add Loan</button>

                                        </form>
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
                          Loan List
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
                                        <th>Provider</th>
                                        <th>Loan No</th>
                                        <th>Loan Amount</th>
                                        <th>Date</th>
                                        <th>Loan Type</th>
                                        <th>EMI Amount</th>
                                        <th>EMI Date</th>
                                        <th>Interest Rate</th>
                                        <th>Periods</th>
                                        <th>Balance Amount</th>
                                        <th>Remark</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        if($row->loan_type==1){
                                         echo $loan_type="EMI";
                                        }
                                        if($row->loan_type==2){
                                         echo $loan_type="Normal";
                                        }
                                        if($row->emi_amount>0){
                                        $rest_no_of_emi=$row->bal_amount/$row->emi_amount;
                                        }
                                        else{
                                        $rest_no_of_emi=0;
                                        }
                                        echo "<tr>
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->provider."</td>
                                               <td>".$row->loan_no."</td>
                                               <td>".$row->loan_amount."</td>
                                               <td>".$row->date."</td>
                                               <td>".$loan_type."</td>
                                               <td>".$row->emi_amount."</td>
                                               <td>".$row->emi_date."</td>
                                               <td>".$row->interest_rate."</td>
                                               <td>".$row->tenure."</td>
                                               <td>".$row->bal_amount."</td>
                                               <td>".$row->remark."</td>
                                               <td>
                                               <div class=\"btn-group\">
                                                  <button data-toggle=\"dropdown\" class=\"btn btn-primary dropdown-toggle\">Action <span class=\"caret\"></span></button>
											      <ul class=\"dropdown-menu\">";
											 if($row->loan_type==1){
                                              echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#payemi$sl\">Pay EMI</a></li>";
                                             }
                                             if($row->loan_type==2){
                                              echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#payloan$sl\">Repay Loan</a></li>";
                                             }
                                            echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#loanledger$sl\">Loan Ledger</a></li>
                                                  </ul>
											   </div>
                                               </td>
                                              </tr>";
                                 echo " <div class=\"modal fade\" id=\"loanledger$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Loan Ledger</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                               <div class=\"col-md-12\">";
                                               echo "<div class=\"col-md-4\" style=\"font-weight:bold;\">Date</div>";
                                               echo "<div class=\"col-md-4\" style=\"font-weight:bold;\">Amount</div>";
                                               echo "<div class=\"col-md-4\" style=\"font-weight:bold;\">Remark</div>";
                                               foreach($query4->result() as $row4){
                                                if(($row4->from_type=='9'&&$row4->from_info==$row->id)||($row4->to_type=='9'&&$row4->to_info==$row->id)){
                                                echo "<div class=\"col-md-4\">".$row4->date."</div>";
                                                echo "<div class=\"col-md-4\">".$row4->amount."</div>";
                                                echo "<div class=\"col-md-4\">".$row4->remark."</div>";
                                                echo "<div style=\"clear:both;\"></div>";
                                                }
                                               }
                                          echo "</div>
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
                                 echo " <div class=\"modal fade\" id=\"payemi$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Pay EMI</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">
                                                 <input type=\"hidden\"  name=\"loan_id\" value=\"".$row->id."\">
                                                 <div class=\"form-group col-md-4\">
                                                  <label>EMI Amount</label>
                                                  <div>".$row->emi_amount."</div>
                                                  <input type=\"hidden\" class=\"form-control\" name=\"emi_amount\" value=\"".$row->emi_amount."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-4\">
                                                  <label>Balance Amount</label>
                                                  <div>".$row->bal_amount."</div>
                                                 </div>
                                                 <div class=\"form-group col-md-4\">
                                                  <label>No Of EMI</label>
                                                  <div>$rest_no_of_emi</div>
                                                 </div>
                                                 <div class=\"form-group col-md-6\" id=\"bank_div\">
                                                  <label>Bank</label>
                                                  <select class=\"form-control\" name=\"bank\" id=\"bank\" onchange=\"show_bal(this.value,'$sl')\" >
                                                    <option value=\"\"></option>";
                                                    foreach($query3->result() as $row3){
                                                     echo "<option value=\"".$row3->id."\">".$row3->bank_name."</option>";
                                                    }
                                            echo "</select>
                                                 </div>

                                                 <div class=\"form-group col-md-6\">
                                                  <label>&nbsp;</label>
                                                  <div id=\"own_bank$sl\" style=\"color:#a00;\"></div>
                                                 </div>
                                                 <div class=\"form-group col-md-12\" >
                                                  <label>Remark</label>
                                                  <textarea class=\"form-control\" name=\"remark\" id=\"remark\"  > </textarea>
                                                 </div>
                                                 <div style=\"clear:both;\"></div>
                                                 <button class=\"btn btn-primary\" name=\"emi_submit\" value=\"1\">Pay EMI</button>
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
                                   echo " <div class=\"modal fade\" id=\"payloan$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Pay Loan</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">
                                                 <input type=\"hidden\"  name=\"loan_id\" value=\"".$row->id."\">
                                                 <div class=\"form-group col-md-6\">
                                                  <label>Total Loan Amount</label>
                                                  <div>".$row->loan_amount."</div>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                  <label>Balance Amount</label>
                                                  <div>".$row->bal_amount."</div>
                                                 </div>
                                                 <div class=\"form-group col-md-6\" id=\"bank_div\">
                                                  <label>Paying Amount</label>
                                                  <input type=\"text\" class=\"form-control\" name=\"payment_amount\"   required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\" id=\"bank_div\">
                                                  <label>Bank</label>
                                                  <select class=\"form-control\" name=\"bank\" id=\"bank\" onchange=\"show_bal(this.value,'$sl')\" >
                                                    <option value=\"\"></option>";
                                                    foreach($query3->result() as $row3){
                                                     echo "<option value=\"".$row3->id."\">".$row3->bank_name."</option>";
                                                    }
                                            echo "</select>
                                                 </div>

                                                 <div class=\"form-group col-md-6\">
                                                  <label>&nbsp;</label>
                                                  <div id=\"own_bank$sl\" style=\"color:#a00;\"></div>
                                                 </div>
                                                 <div class=\"form-group col-md-12\" >
                                                  <label>Remark</label>
                                                  <textarea class=\"form-control\" name=\"remark\" id=\"remark\"  > </textarea>
                                                 </div>
                                                 <div style=\"clear:both;\"></div>
                                                 <button class=\"btn btn-primary\" name=\"repay_submit\" value=\"1\">Repay Loan</button>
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

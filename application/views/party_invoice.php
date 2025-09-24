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
     function disp_type_dtls(type,sl){
      if(type=='1'){
       document.getElementById("tran_id_div"+sl).style.display="none";
       document.getElementById("chk_dt_div"+sl).style.display="none";
       document.getElementById("chk_no_div"+sl).style.display="none";
       document.getElementById("bank_div"+sl).style.display="none";
      }
      if(type=='2'){
       document.getElementById("tran_id_div"+sl).style.display="block";
       document.getElementById("chk_dt_div"+sl).style.display="none";
       document.getElementById("chk_no_div"+sl).style.display="none";
       document.getElementById("bank_div"+sl).style.display="block";
      }
      if(type=='3'){
       document.getElementById("tran_id_div"+sl).style.display="none";
       document.getElementById("chk_dt_div"+sl).style.display="block";
       document.getElementById("chk_no_div"+sl).style.display="block";
       document.getElementById("bank_div"+sl).style.display="block";
      }
     }
     function chk_value(sl){
       if(parseFloat(document.getElementById("amount"+sl).value)>parseFloat(document.getElementById("real_amount"+sl).value)){
        alert("Amount Cannot be greater than payable Amount");
        return false;
       }
       else{
         return true;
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
                    <h1 class="page-header">View Invoice</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          View Invoice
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

                            <div style="width:100%;overflow-x:scroll">

                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Invoice Date</th>
                                        <th>Party Name</th>
                                        <th>Invoice</th>
                                        <th>Total Amount</th>

                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;
                                   if(isset($query)){
                                   foreach($query->result() as $row){
                                   $real_amt=$row->ttl_amt-$row->paid_amt;
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><?php echo $row->inv_date;?></td>
                                        <td><?php echo $row->party_name;?></td>
                                        <td><?php echo $row->invoice_id;?></td>
                                        <td><?php echo $row->ttl_amt;?></td>

                                        <td>
                                          <a href="<?php echo base_url();?>Transport/print_invoice/<?php echo $row->invoice_id;?>" target="_BLANK" class="btn btn-primary" style="margin:4px;" >Print</a>
                                          <a href="#" data-toggle="modal" data-target="#paybill<?php echo $sl;?>" class="btn btn-primary" style="margin:4px;" >Pay Bill</a>
                                        </td>
                                    </tr>
                                   <?php
                                   echo " <div  class=\"modal fade\" id=\"paybill$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Pay Bill</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                              <form role=\"form\" action=\"".base_url()."Bill/party_invoice\"  method=\"post\" >
                                                <div class=\"col-lg-12\">
                                                   <div class=\"col-lg-6\">Paid Amount: ".$row->paid_amt."</div>
                                                   <div class=\"col-lg-6\">Pay Amount: ".$real_amt."</div>
                                                </div>
                                                <div class=\"col-lg-12\">
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Amount</label>
                                                      <input type=\"hidden\" class=\"form-control\" name=\"inv_id\" value=\"".$row->invoice_id."\" required>
                                                      <input class=\"form-control\" name=\"amount\" id=\"amount$sl\" value=\"".$real_amt."\" required>
                                                      <input type=\"hidden\" class=\"form-control\" id=\"real_amount$sl\" name=\"real_amount\" value=\"".$real_amt."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Payment Type</label>
                                                      <select class=\"form-control\" name=\"pay_type\" onchange=\"disp_type_dtls(this.value,'$sl')\"  required>
                                                         <option value=\"\" disabled selected>Select Payment Type</option>
                                                         <option value=\"1\">Cash</option>
                                                         <option value=\"2\">NEFT/RTGS</option>
                                                         <option value=\"3\">Cheque</option>
                                                      </select>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\" id=\"bank_div$sl\" style=\"display:none;\">
                                                      <label>Bank</label>
                                                      <select class=\"form-control\" name=\"bank_id\" onchange=\"show_bal(this.value)\">
                                                        <option></option>";
                                                        foreach($query2->result() as $row2){
                                                          echo "<option value=\"".$row2->id."\">".$row2->bank_name."(".$row2->account_no.")</option>";
                                                        }
                                                 echo "</select>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\" id=\"tran_id_div$sl\" style=\"display:none;\">
                                                      <label>Transaction ID</label>
                                                      <input class=\"form-control\" name=\"tran_id\" value=\"\" >
                                                    </div>
                                                    <div class=\"form-group col-lg-6\" id=\"chk_dt_div$sl\" style=\"display:none;\">
                                                      <label>Cheque Date</label>
                                                      <input type=\"date\" class=\"form-control\" name=\"chk_dt\" value=\"\" >
                                                    </div>
                                                    <div class=\"form-group col-lg-6\" id=\"chk_no_div$sl\" style=\"display:none;\">
                                                      <label>Cheque No</label>
                                                      <input class=\"form-control\" name=\"chk_no\" value=\"\" >
                                                    </div>
                                                </div>

                                                <div style=\"clear:both;\"></div>
                                                <button class=\"btn btn-primary\" name=\"anxlist_submit\" value=\"1\" onclick=\"return chk_value('$sl')\">Save</button>
                                               </form>
                                               <div style=\"clear:both;\"></div>
                                               <div id=\"own_bank\" style=\"color:#a00;\"></div>
                                               <div id=\"party_bank\" style=\"color:#0a0;\">
                                                Party Account Number : ".$row->party_account_no."<br/>
                                                Party Bank : ".$row->party_bank."<br/>
                                                Party IFSC Code : ".$row->party_IFSC."<br/>
                                                Party Account Holder : ".$row->party_holder_name."<br/>
                                               </div>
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
                                   }}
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

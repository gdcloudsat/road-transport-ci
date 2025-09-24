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
       document.getElementById("bank_div"+sl).style.display="block";
       document.getElementById("chk_dt_div"+sl).style.display="none";
       document.getElementById("chk_no_div"+sl).style.display="none";

      }
      if(type=='3'){
       document.getElementById("tran_id_div"+sl).style.display="none";
       document.getElementById("bank_div"+sl).style.display="block";
       document.getElementById("chk_dt_div"+sl).style.display="block";
       document.getElementById("chk_no_div"+sl).style.display="block";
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
                    <h1 class="page-header">View Company Invoice</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          View Company Invoice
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
                                        <th>Company Name</th>
                                        <th>Invoice</th>
                                        <th>Total Amount</th>
                                        <th>Diduction</th>
                                        <th>Extra Diduction</th>
                                        <th>Remark</th>
                                        <th>Type</th>

                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>
                                   <?php
                                   $sl=1;
                                   if(isset($query)){
                                   foreach($query->result() as $row){
                                   $real_amt=$row->ttl_amt-$row->paid_amt;
                                   $real_amt=$real_amt+$row->tax-($row->tds_value+$row->discount_value);
                                   ?>
                                    <tr>
                                        <td style="display:none;"><?php echo $sl;?></td>
                                        <td><?php echo $row->anx_date;?></td>
                                        <td><?php echo $row->company_name;?></td>
                                        <td><?php echo $row->com_inv_id;?></td>
                                        <td><?php echo $row->ttl_amt;?></td>
                                        <td><?php echo $row->tds_value+$row->discount_value;?></td>
                                        <td><?php echo $row->ddit+$row->tit+$row->non_rep+$row->other;?></td>
                                        <td><?php echo $row->extra_remark;?></td>
                                        <td><?php if($row->gen_type==1){echo "Individual";}else{echo "Combine";}?></td>

                                        <td>
                                          <?php
                                          if($row->gen_type==1){
                                          ?>
                                           <a href="<?php echo base_url();?>Transport/print_cominvoice_ind_ex/<?php echo $row->com_inv_id;?>" target="_BLANK" class="btn btn-primary" style="margin:4px;" >Export</a>
                                          <?php
                                          }else{
                                          ?>
                                           <a href="<?php echo base_url();?>Transport/print_cominvoice_ex/<?php echo $row->com_inv_id;?>" target="_BLANK" class="btn btn-primary" style="margin:4px;" >Export</a>
                                          <?php
                                          }
                                          ?>
                                          <a href="#" data-toggle="modal" data-target="#deductions<?php echo $sl;?>" class="btn btn-primary" style="margin:4px;" >Deductions</a>
                                          <a href="#" data-toggle="modal" data-target="#extdeductions<?php echo $sl;?>" class="btn btn-primary" style="margin:4px;" >Extra Deductions</a>


                                          <a href="#" data-toggle="modal" data-target="#paybill<?php echo $sl;?>" class="btn btn-primary" style="margin:4px;" >Recieve Bill</a>
                                        </td>
                                    </tr>
                                   <?php
                                   echo " <div  class=\"modal fade\" id=\"deductions$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Deductions</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                              <form role=\"form\" action=\"".base_url()."Bill/company_invoice\"  method=\"post\" >

                                                <div class=\"col-lg-12\">
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>TDS</label>
                                                      <input type=\"hidden\" class=\"form-control\" name=\"inv_id\" value=\"".$row->com_inv_id."\" required>
                                                      <input class=\"form-control\" name=\"tds\" id=\"tds$sl\" value=\"".$row->tds_value."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Discount</label>
                                                      <input class=\"form-control\" name=\"discount\" id=\"discount$sl\" value=\"".$row->discount_value."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Tax</label>
                                                      <input class=\"form-control\" name=\"tax\" id=\"tax$sl\" value=\"".$row->tax."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>GSTIN</label>
                                                      <input class=\"form-control\" name=\"gstin\" id=\"gstin$sl\" value=\"".$row->gstin."\" required>
                                                    </div>

                                                </div>

                                                <div style=\"clear:both;\"></div>
                                                <button class=\"btn btn-primary\" name=\"anxlist_submit\" value=\"1\">Save</button>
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
                                   echo " <div  class=\"modal fade\" id=\"extdeductions$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Extra Deductions</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                              <form role=\"form\" action=\"".base_url()."Bill/company_invoice\"  method=\"post\" >

                                                <div class=\"col-lg-12\">
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>DDIT/LIT</label>
                                                      <input type=\"hidden\" class=\"form-control\" name=\"inv_id\" value=\"".$row->com_inv_id."\" required>
                                                      <input class=\"form-control\" name=\"ddit\" id=\"tds$sl\" value=\"".$row->ddit."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>TIT</label>
                                                      <input class=\"form-control\" name=\"tit\" id=\"discount$sl\" value=\"".$row->tit."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Non Replcement</label>
                                                      <input class=\"form-control\" name=\"non_rep\" id=\"discount$sl\" value=\"".$row->non_rep."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Other</label>
                                                      <input class=\"form-control\" name=\"other\" id=\"discount$sl\" value=\"".$row->other."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-12\">
                                                      <label>Remark</label>
                                                      <input class=\"form-control\" name=\"remark\" id=\"remark$sl\" value=\"".$row->extra_remark."\" required>
                                                    </div>
                                                </div>

                                                <div style=\"clear:both;\"></div>
                                                <button class=\"btn btn-primary\" name=\"anxlist_submit\" value=\"1\">Save</button>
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
                                   echo " <div  class=\"modal fade\" id=\"paybill$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Recieve Bill</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                              <form role=\"form\" action=\"".base_url()."Bill/company_invoice\"  method=\"post\" >
                                                <div class=\"col-lg-12\">
                                                   <div class=\"col-lg-6\">Recieved Amount: ".$row->paid_amt."</div>
                                                   <div class=\"col-lg-6\">Recievable Amount: ".$real_amt."</div>
                                                </div>
                                                <div class=\"col-lg-12\">
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Amount</label>
                                                      <input type=\"hidden\" class=\"form-control\" name=\"inv_id\" value=\"".$row->com_inv_id."\" required>
                                                      <input class=\"form-control\" name=\"amount\" id=\"amount$sl\" value=\"".$real_amt."\" required>
                                                      <input type=\"hidden\" class=\"form-control\" id=\"real_amount$sl\" name=\"real_amount\" value=\"".$real_amt."\" required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Recieve Type</label>
                                                      <select class=\"form-control\" name=\"pay_type\" onchange=\"disp_type_dtls(this.value,'$sl')\"  required>
                                                         <option value=\"\" disabled selected>Select Payment Type</option>
                                                         <option value=\"1\">Cash</option>
                                                         <option value=\"2\">NEFT/RTGS</option>
                                                         <option value=\"3\">Cheque</option>
                                                      </select>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\" id=\"bank_div$sl\" style=\"display:none;\">
                                                      <label>Bank</label>
                                                      <select class=\"form-control\" name=\"bank_id\" >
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
                                                <button class=\"btn btn-primary\" name=\"anxlist_submit\" value=\"1\">Save</button>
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

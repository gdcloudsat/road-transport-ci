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
                    <h1 class="page-header">Booking Followup</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Booking Followup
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
                            <table width="100%" class="table table-striped table-bordered table-hover" id="dataTables-example">
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Primary LR No</th>
                                        <th>LR Date</th>
                                        <th>Shipment No</th>
                                        <th>Waybill Date & Time</th>
                                        <th>Company Name</th>
                                        <th>Loading Point</th>
                                        <th>Unloading Point</th>
                                        <th>Truck Size</th>
                                        <th>Truck Type</th>
                                        <th>Driver</th>
                                        <th>Driver Number</th>
                                        <th>Party</th>
                                        <th>Fuel Advance</th>
                                        <th>Non Refundable Handling</th>
                                        <th>Refundable Handling</th>
                                        <th>Party Freight</th>
                                        <th>Party Advance</th>
                                        <th>Units</th>
                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        if($row->own_party_truck==1){
                                         $own_party="Own Truck";
                                        }
                                        else{
                                         $own_party="Party Truck";
                                        }
                                        echo "<tr>
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->lr_str."</td>
                                               <td>".$row->lr_date."</td>
                                               <td>".$row->shipment_no."</td>
                                               <td>".$row->waybill_no."</td>
                                               <td>".$row->company_name."</td>
                                               <td>".$row->loading_point."</td>
                                               <td>".$row->unloading_point."</td>
                                               <td>".$row->truck_type."</td>
                                               <td>$own_party</td>
                                               <td>".$row->driver_name."</td>
                                               <td>".$row->driver_number."</td>
                                               <td>".$row->party_name."</td>
                                               <td>".$row->fuel_advance."</td>
                                               <td>".$row->own_handling_charge."</td>
                                               <td>".$row->refundable_handling."</td>
                                               <td>".$row->party_freight."</td>
                                               <td>".$row->advance."</td>
                                               <td>".$row->unit_str."</td>
                                               <td>
                                               <div class=\"btn-group\">
                                                <button data-toggle=\"dropdown\" class=\"btn btn-primary dropdown-toggle\">Action <span class=\"caret\"></span></button>
											    <ul class=\"dropdown-menu\">
												  <li><a href=\"#\" data-toggle=\"modal\" data-target=\"#followup$sl\" >Follow Up</a></li>
                                                  <li><a href=\"".base_url()."Transport/booking_truck_bill/".$row->id."\" target=\"_BLANK\">Generate Slip</a></li>";
                                                if($row->deperature_date_time=="0000-00-00 00:00:00"){
                                                 echo "<li><a href=\"javascript:void(0)\">Followup Close</a></li>";
                                                }
                                                else{
												 echo "<li><a href=\"".base_url()."Transport/booking_followup/lrcl/".$row->id."\">Followup Close</a></li>";
                                                }
                                            echo "</ul>
											   </div>
                                               </td>
                                             </tr>";
                                        echo " <div  class=\"modal fade\" id=\"followup$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\" style=\"width:90%;\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Followup Details</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                             <form role=\"form\" action=\"".base_url()."Transport/booking_followup\"  method=\"post\">

                                               <div class=\"col-lg-12\">
                                                  <div class=\"form-group col-lg-6\">
                                                  <label>Main Depart Date</label>
                                                  <input type=\"hidden\"  name=\"update_booking_id\" value=\"".$row->id."\">
                                                  <input type=\"date\" class=\"form-control\" name=\"main_dep_date\" value=\"".date('Y-m-d',strtotime($row->deperature_date_time))."\" required>
                                                  </div>
                                                  <div class=\"form-group col-lg-6\">
                                                  <label>Main Depart Time</label>
                                                  <input type=\"time\" class=\"form-control\" name=\"main_dep_time\" value=\"".date('H:i:s',strtotime($row->deperature_date_time))."\" required>
                                                  </div>
                                               </div>
                                               <div class=\"col-lg-12\">
                                                  <div class=\"col-md-1\" style=\"font-weight: 700;\">LR No</div>
                                                  <div class=\"col-md-1\" style=\"font-weight: 700;\">Unloading</div>
                                                  <div class=\"col-md-2\" style=\"font-weight: 700;\">Arival Date</div>
                                                  <div class=\"col-md-2\" style=\"font-weight: 700;\">Arival Time</div>
                                                  <div class=\"col-md-2\" style=\"font-weight: 700;\">Depart Date</div>
                                                  <div class=\"col-md-2\" style=\"font-weight: 700;\">Depart Time</div>
                                                  <div class=\"col-md-1\" style=\"font-weight: 700;\">Detention</div>
                                                  <div class=\"col-md-1\" style=\"font-weight: 700;\">TIT</div>";
                                                  $srl=1;
                                                  foreach($query1->result() as $row1){
                                                   if($row1->booking_id==$row->id){
                                                   if($row1->arrival_date_time=="0000-00-00 00:00:00"){
                                                     $arv_date="";
                                                   }
                                                   else{
                                                    $arv_date=date('Y-m-d',strtotime($row1->arrival_date_time));
                                                   }
                                                   if($row1->arrival_date_time=="0000-00-00 00:00:00"){
                                                     $arv_time="";
                                                   }
                                                   else{
                                                    $arv_time=date('H:i:s',strtotime($row1->arrival_date_time));
                                                   }
                                                   if($row1->deperature_date_time=="0000-00-00 00:00:00"){
                                                     $dep_date="";
                                                   }
                                                   else{
                                                    $dep_date=date('Y-m-d',strtotime($row1->deperature_date_time));
                                                   }
                                                   if($row1->deperature_date_time=="0000-00-00 00:00:00"){
                                                     $dep_time="";
                                                   }
                                                   else{
                                                    $dep_time=date('H:i:s',strtotime($row1->deperature_date_time));
                                                   }
                                                   if($row1->arrival_date_time!="0000-00-00 00:00:00" && $row1->deperature_date_time!="0000-00-00 00:00:00"){
                                                    $start_date = new DateTime($row1->arrival_date_time);
                                                    $since_start = $start_date->diff(new DateTime($row1->deperature_date_time));
                                                    $detention=$since_start->d." days<br/>".$since_start->h." hours<br/>".$since_start->i." minutes<br/>".$since_start->s." seconds";
                                                   }
                                                   else{
                                                    $detention="";
                                                   }
                                                   if($row1->arrival_date_time!="0000-00-00 00:00:00" && $row->deperature_date_time!="0000-00-00 00:00:00"){
                                                    $start_date = new DateTime($row->deperature_date_time);
                                                    $since_start = $start_date->diff(new DateTime($row1->arrival_date_time));
                                                    $tit=$since_start->d." days<br/>".$since_start->h." hours<br/>".$since_start->i." minutes<br/>".$since_start->s." seconds";
                                                   }
                                                   else{
                                                    $tit="";
                                                   }
                                                  echo "<div class=\"col-md-1\">".$row1->lr_no."<input type=\"hidden\"  name=\"lr_no$srl\" value=\"".$row1->lr_no."\"></div>
                                                        <div class=\"col-md-1\">".$row1->point_name."</div>
                                                        <div class=\"col-md-2\"><input type=\"date\" class=\"form-control\" name=\"arv_date$srl\" value=\"".$arv_date."\"></div>
                                                        <div class=\"col-md-2\"><input type=\"time\" class=\"form-control\" name=\"arv_time$srl\" value=\"".$arv_time."\"></div>
                                                        <div class=\"col-md-2\"><input type=\"date\" class=\"form-control\" name=\"dep_date$srl\" value=\"".$dep_date."\"></div>
                                                        <div class=\"col-md-2\"><input type=\"time\" class=\"form-control\" name=\"dep_time$srl\" value=\"".$dep_time."\"></div>
                                                        <div class=\"col-md-1\">$detention</div>
                                                        <div class=\"col-md-1\">$tit</div>
                                                        <div style=\"clear:both;\"></div>";
                                                   $srl++;
                                                   }
                                                  }
                                                  echo "
                                               </div>
                                               <input type=\"hidden\"  name=\"lr_count\" value=\"".$srl."\">
                                               <button class=\"btn btn-primary\" name=\"date_time_submit\" value=\"1\">Save Followup</button>
                                               <div style=\"clear:both;\"></div>

                                               </form>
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

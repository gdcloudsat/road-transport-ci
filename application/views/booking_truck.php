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
     function disp_truck_details(val){

      if(val=="1"){
        document.getElementById('own_truck').style.display="block";
        document.getElementById('party_truck').style.display="none";
      }
      else{
       document.getElementById('party_truck').style.display="block";
       document.getElementById('own_truck').style.display="none";
      }
     }
     function select_truck_size(route_id){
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
      document.getElementById("truck_size_div").innerHTML = xmlhttp.responseText;
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Transport/get_truck_size/"+route_id,true);
      xmlhttp.send();
     }
     function show_calc(truck_id){

       document.getElementById("disp_fule_dtls").innerHTML ="";
       route_id=document.getElementById("admin_route").value;
       truck_size_id=document.getElementById("truck_size_id").value;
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
        data=xmlhttp.responseText.split("#");
        document.getElementById("disp_fule_dtls").innerHTML = data[0];
        document.getElementById("fuel_adv1").value = data[1];
        document.getElementById("fuel_adv1_dis").value = data[1];
        document.getElementById("hand_charge1").value = data[2];
        document.getElementById("hand_charge1_show").value = data[2];

        //alert(data[2]);


      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Transport/get_fuel_dtls/"+route_id+"/"+truck_id+"/"+truck_size_id,true);
      xmlhttp.send();
     }
     function set_truck_list(truck_type){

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
        document.getElementById("truck_number1_div").innerHTML = xmlhttp.responseText;
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Transport/set_truck_list/"+truck_type,true);
      xmlhttp.send();
     }
     
     
     function select_truck_size1(acc_id){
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
      document.getElementById("truck_size_div").innerHTML = xmlhttp.responseText;
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>Transport/get_truck_size1/"+acc_id,true);
      xmlhttp.send();
     }
     function show_calc1(truck_id){

       document.getElementById("disp_fule_dtls").innerHTML ="";
       acc_id=document.getElementById("user_route").value;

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

      document.getElementById("disp_fule_dtls").innerHTML = xmlhttp.responseText;
      }
      }

      xmlhttp.open("GET","<?php echo base_url();?>Transport/get_fuel_dtls1/"+acc_id+"/"+truck_id,true);
      xmlhttp.send();
     }
     function is_valid_amount(){
       document.getElementById("user_submit").disbaled=true;
       ttl_amt=0;
       branch_cur_bal=parseFloat(document.getElementById("branch_cur_bal").value);
       owner_type=parseFloat(document.getElementById("owner_type").value);
       if(owner_type==1){
       fuel_adv1=parseFloat(document.getElementById("fuel_adv1").value);
       hand_charge1=parseFloat(document.getElementById("hand_charge1").value);
       exp_charge1=parseFloat(document.getElementById("exp_charge1").value);
       ttl_amt=fuel_adv1+hand_charge1+exp_charge1;
       }
       else{
       advance2=parseFloat(document.getElementById("advance2").value);
       hand_charge2=parseFloat(document.getElementById("hand_charge2").value);
       ttl_amt=advance2+hand_charge2;
       }
       alert(ttl_amt);
       if(branch_cur_bal>ttl_amt){
        return true;
       }
       else{
        alert("Amount Greater Than Current Balance.");
        return false;
       }
     }
     function check_sq(bs){
      ttl=parseFloat(document.getElementById("lr_count"+bs).value);
      var seq=new Array();
      for(var i=1;i<ttl;i++){
       seq[i] = 0;
      }
      for(var i=1;i<ttl;i++){
       if(document.getElementById("s"+bs+"s"+i)){
          d=document.getElementById("s"+bs+"s"+i).value;
          //alert(d);
          seq[d] = d;
       }
      }
      for(var i=1;i<ttl;i++){
       //alert(seq[i]);
       if(seq[i]=='0'){
         alert("Nisa khaiki kama karani. "+i+" kain?");
         return false;
       }
      }
      return true;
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
                    <h1 class="page-header">Truck Booking</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <?php
                    if($_SESSION['mangala_user_type']=="admin"){
                    ?>
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addnewcity">Book Now</button>
                    <div class="modal fade" id="addnewcity" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg" style="width:80%;">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Booking Now</h4>
                                        </div>
                                        <div class="modal-body">
										<div class="col-md-6" style="border-right:1px solid #888;">
                                        <!--
                                        <div class="col-lg-4" style="margin:20px;font-weight:700;">
                                         Upcoming LR No: <?php echo $new_lr_str; ?>
                                        </div>
                                        <div class="col-lg-4" style="margin:20px;font-weight:700;">
                                         Your Current Balance: <span style="color:#0a0;"><?php echo $closeing_bal; ?></span>
                                        </div> -->
                                        <div style="clear:both;"></div>
                                        <form role="form" action="<?php echo base_url(); ?>Transport/booking_truck" method="post">
                                          <div class="form-group col-lg-6">
                                            <label>Select Route</label>
                                            <select class="form-control" name="admin_route" id="admin_route" onchange="select_truck_size(this.value)">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query1->result() as $row1){
                                                  echo "<option value=\"".$row1->id."\">".$row1->description."</option>";
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Branch & Truck Text</label>
                                            <input class="form-control" name="shipment_no"  required>
                                            <input type="hidden" class="form-control" name="waybill_no"  required>
                                          </div>

                                          <div class="form-group col-lg-6" id="truck_size_div">
                                            <label>Truck Size</label>
                                            <select class="form-control" name="truck_size" onchange="set_truck_list(this.value)">
                                                <option value=""></option>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Owner Type</label>
                                            <select class="form-control" name="owner_type" onchange="disp_truck_details(this.value)">
                                                <option value="" selected disabled></option>
                                                <option value="1">Own Truck</option>
                                                <option value="2">Party Truck</option>
                                            </select>
                                          </div>
                                          <div id="own_truck" style="display:none;">
                                          
                                           <div class="form-group col-lg-6" id="truck_number1_div">
                                            <label>Truck Number</label>
                                            <select class="form-control" name="truck_number1" onchange="show_calc(this.value)">
                                                <option value=""></option>

                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Driver</label>
                                            <select class="form-control" name="driver1">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query5->result() as $row5){
                                                  echo "<option value=\"".$row5->id."\">".$row5->emp_name."</option>";
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Fuel Advance</label>
                                            <input type="hidden" class="form-control" id="fuel_adv1_dis" disabled>
                                            <input type="text" class="form-control" name="fuel_adv1" id="fuel_adv1"  >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Non Refundable Handling</label>
                                            <input type="hidden" class="form-control" id="hand_charge1_show" disabled>
                                            <input type="text" class="form-control" name="hand_charge1" id="hand_charge1" >
                                            <input type="hidden" class="form-control" name="exp_charge1"  value="0">
                                          </div>

                                          <div class="form-group col-lg-6">
                                            <label>Driver Number</label>
                                            <input class="form-control" name="driver_number1"  >
                                          </div>
                                          </div>
                                          
                                          
                                          <div id="party_truck" style="display:none;">
                                          <div class="form-group col-lg-6">
                                            <label>Party Name</label>
                                            <select class="form-control" name="party2">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query6->result() as $row6){
                                                  echo "<option value=\"".$row6->id."\">".$row6->party_name."</option>";
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Party Freight</label>
                                            <input class="form-control" name="party_freight2"  >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Truck Number</label>
                                            <input class="form-control" name="truck_number2"  >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Advance</label>
                                            <input class="form-control" name="advance2"  >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Handling Charge</label>
                                            <input class="form-control" name="hand_charge2" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Driver Number</label>
                                            <input class="form-control" name="driver_number2" >
                                          </div>
                                          </div>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Save</button>
                                        </form>
                                        <p style="color:#a00;font-weight:bold;">Please Submit Fooding Details After Booking Truck <a style="color:#00a" href="<?php echo base_url()?>Food/disp_fooding" target="_BLANK">Click Here</a></p>
                                        </div>
										<div class="col-md-6" id="disp_fule_dtls"></div>
										<div style="clear:both;"></div>
									    </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                    <?php
                    }
                    ?>

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Truck Booking
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <?php

                              if(isset($_SESSION['green_alert']))
                              {
                            ?>
                            <div class="alert alert-success alert-dismissable">
                                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                <?php echo $_SESSION['green_alert'];unset($_SESSION['green_alert']); ?>
                            </div>
                            <?php
                              }
                            ?>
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
                                        <th>Truck No</th>
                                        <th>Get Entry</th>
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
                                         $truck_no=$row->party_truck_number1;
                                        }
                                        else{
                                         $own_party="Party Truck";
                                         $truck_no=$row->party_truck_number;
                                        }
                                        if($row->get_entry_status==0){
                                         $gt_ent="No";
                                        }
                                        else{
                                         $gt_ent="Yes";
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
                                               <td>".$truck_no."</td>
                                               <td>".$gt_ent."</td>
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
											    <ul class=\"dropdown-menu\">";
                                            if($row->get_entry_status==0){
                                             echo "<li><a href=\"".base_url()."Transport/booking_truck/get_entry/".$row->booking_id."\">Get Entry</a></li>";
                                            }
                                            if($row->get_entry_status==1&&$row->dep_status==0){

                                            echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#sethandle$sl\">Set Handling</a></li>";
                                            echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#createlr$sl\">Create LR</a></li>";

											}
											if($row->get_entry_status==1&&$row->dep_status==1){
											echo "<li><a href=\"".base_url()."Transport/booking_truck_unittruck/".$row->booking_id."\">Unit Entry</a></li>";
                                            if($_SESSION['mangala_user_type']=="admin"){
                                            echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#edit_book$sl\" >Edit</a></li>";
                                            }
                                            if($_SESSION['mangala_user_type']=="admin"){
                                            echo "<li><a href=\"".base_url()."Transport/booking_truck/del/".$row->booking_id."\">Delete</a></li>";
                                            }
                                            }
											if($row->get_entry_status==1&&$row->dep_status==2){
											echo "<li><a href=\"".base_url()."Transport/booking_truck_bill/".$row->booking_id."\" target=\"_BLANK\">Generate Slip</a></li>
                                                  <li><a href=\"".base_url()."Transport/booking_truck/fol/".$row->booking_id."\">Follow-up</a></li>";
											}
											echo "
                                                </ul>
											   </div>";
											   
								echo " <div class=\"modal fade\" id=\"createlr$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Create LR</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                              <div class=\"col-lg-12\" style=\"font-weight:700;color:#0a0;\">
                                                Upcoming LR No: $new_lr_str
                                              </div>
                                               <form role=\"form\" action=\"".base_url()."Transport/booking_truck\"  method=\"post\" onsubmit=\"return check_sq('$sl')\">
                                                 <input type=\"hidden\"  name=\"status_booking_id\" value=\"".$row->booking_id."\">
                                                 <div class=\"col-lg-12\">
                                                    <div class=\"col-lg-4\" style=\"font-weight: 700;\">Unloading Point</div>
                                                    <div class=\"col-lg-4\" style=\"font-weight: 700;\">LR No</div>
                                                    <div class=\"col-lg-4\" style=\"font-weight: 700;\">Sequence</div>";
                                                    $srl=1;
                                                    foreach($query7->result() as $row7){
                                                    if($row7->booking_id==$row->booking_id){
                                                      echo "<div class=\"col-lg-4\" >".$row7->point_name."</div>
                                                            <div class=\"col-lg-4\" >".$row7->lr_no."</div>
                                                            <div class=\"col-lg-4\" >&nbsp;<input type=\"hidden\" name=\"bklistid$srl\" value=\"".$row7->id."\">";
                                                      if($row7->lr_no==""){
                                                      echo "<input type=\"text\" id=\"s$sl"."s"."$srl\" name=\"seq$srl\" autocomplete=\"off\" required>";
                                                      }
                                                      echo "</div>";
                                                    $srl++;
                                                    }
                                                    }
                                           echo "</div>
                                                <input type=\"hidden\" id=\"lr_count$sl\"  name=\"lr_count\" value=\"".$srl."\">
                                               <button class=\"btn btn-primary\" name=\"lr_create_submit\" value=\"1\" onclick=\"return check_sq('$sl')\">Save</button>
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
                                 echo " <div class=\"modal fade\" id=\"sethandle$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog \">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Set Handling</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                               <div class=\"col-lg-12\" style=\"font-weight:700;color:#0a0;\">
                                                Upcoming LR No: $new_lr_str
                                               </div>
                                               <form role=\"form\" action=\"".base_url()."Transport/booking_truck\"  method=\"post\" >
                                                 <input type=\"hidden\"  name=\"status_booking_id\" value=\"".$row->booking_id."\">
                                                 <div class=\"col-lg-12\">
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Refundable Handling</label>
                                                      <input class=\"form-control\" name=\"refund_handling\"  required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Shipment No</label>
                                                      <input class=\"form-control\" name=\"shipment_no\"  required>
                                                    </div>
                                                    <div class=\"form-group col-lg-6\">
                                                      <label>Waybill Date</label>
                                                      <input class=\"form-control\" name=\"waybill_no\"  required>
                                                    </div>
                                                    <div class=\"form-group col-lg-12\" style=\"padding:20px;\">
                                                       <button class=\"btn btn-primary\" name=\"set_handling\" value=\"1\">Save</button>
                                                    </div>
                                                 </div>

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
                                       
                                          echo "</td>
                                             </tr>";
                                       ?>
                               <div class="modal fade" id="edit_book<?php echo $sl; ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog ">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Edit Booking</h4>
                                        </div>
                                        <div class="modal-body">


                                        <form role="form" action="<?php echo base_url(); ?>Transport/booking_truck" method="post">

                                          <div class="form-group col-lg-6">
                                            <label>Shipment No.</label>
                                            <input type="hidden" name="booking_id" value="<?php echo $row->id;?>" required>
                                            <input type="hidden" name="own_part_truck_type" value="<?php echo $row->own_party_truck;?>" required>
                                            <input class="form-control" name="edit_shipment_no"  required>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Waybill Date & Time</label>
                                            <input class="form-control" name="edit_waybill_no" value="<?php echo $row->waybill_no;?>"  required>
                                          </div>

                                          <div class="form-group col-lg-6" id="truck_size_div">
                                            <label>Truck Size</label>
                                            <select class="form-control" name="edit_truck_size">
                                                <option value=""></option>
                                                <?php

                                                 foreach($query9->result() as $row9){
                                                  if($row->route_id==$row9->route_id){
                                                   if($row9->id==$row->truck_type_id){
                                                     echo "<option value=\"".$row9->id."\" selected>".$row9->truck_type."</option>";
                                                   }
                                                   else{
                                                     echo "<option value=\"".$row9->id."\">".$row9->truck_type."</option>";
                                                   }
                                                  }

                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <?php
                                           if($row->own_party_truck==1){
                                          ?>
                                          <div >

                                           <div class="form-group col-lg-6">
                                            <label>Truck Number</label>
                                            <select class="form-control" name="edit_truck_number1" onchange="show_calc1(this.value)">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query4->result() as $row4){
                                                  if($row->party_truck_number==$row4->id){
                                                    echo "<option value=\"".$row4->id."\" selected>".$row4->truck_number."</option>";
                                                  }
                                                  else{
                                                    echo "<option value=\"".$row4->id."\">".$row4->truck_number."</option>";
                                                  }
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Driver</label>
                                            <select class="form-control" name="edit_driver1">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query5->result() as $row5){
                                                  if($row->driver_id==$row5->id){
                                                    echo "<option value=\"".$row5->id."\" selected>".$row5->emp_name."</option>";
                                                  }
                                                  else{
                                                    echo "<option value=\"".$row5->id."\">".$row5->emp_name."</option>";
                                                  }
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Fuel Advance</label>
                                            <input class="form-control" name="edit_fuel_adv1"  value="<?php echo $row->fuel_advance;?>" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Handling Charge</label>
                                            <input class="form-control" name="edit_hand_charge1"  value="<?php echo $row->own_handling_charge;?>" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Expences Charge</label>
                                            <input class="form-control" name="edit_exp_charge1"  value="<?php echo $row->own_exp_charge;?>" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Driver Number</label>
                                            <input class="form-control" name="edit_driver_number1" value="<?php echo $row->driver_number;?>" >
                                          </div>
                                          </div>
                                          <?php
                                          }
                                          ?>
                                          <?php
                                           if($row->own_party_truck==2){
                                          ?>
                                          <div>
                                          <div class="form-group col-lg-6">
                                            <label>Party Name</label>
                                            <select class="form-control" name="edit_party2">
                                                <option value=""></option>
                                                <?php
                                                 foreach($query6->result() as $row6){
                                                  if($row->party_id==$row6->id){
                                                    echo "<option value=\"".$row6->id."\" selected>".$row6->party_name."</option>";
                                                  }
                                                  else{
                                                    echo "<option value=\"".$row6->id."\">".$row6->party_name."</option>";
                                                  }
                                                 }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Party Freight</label>
                                            <input class="form-control" name="edit_party_freight2"  value="<?php echo $row->party_freight;?>" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Truck Number</label>
                                            <input class="form-control" name="edit_truck_number2"  value="<?php echo $row->party_truck_number;?>" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Advance</label>
                                            <input class="form-control" name="edit_advance2"  value="<?php echo $row->advance;?>" >
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Handling Charge</label>
                                            <input class="form-control" name="edit_hand_charge2"  value="<?php echo $row->own_handling_charge;?>">
                                          </div>
                                          <div class="form-group col-lg-6">
                                            <label>Driver Number</label>
                                            <input class="form-control" name="edit_driver_number2"  value="<?php echo $row->driver_number;?>">
                                          </div>
                                          </div>
                                          <?php
                                          }
                                          ?>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary" name="edit_sub" value="1">Save</button>
                                        </form>

										<div style="clear:both;"></div>
									    </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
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

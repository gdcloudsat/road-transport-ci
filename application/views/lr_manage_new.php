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
      function set_rest_data(){
        alert("done");

        row_cnt=document.getElementById("row_cnt").value;
        //alert(row_cnt);
        for(i=1;parseFloat(row_cnt)>i;i++){
          booking_id=document.getElementById("booking_id"+i).value;
          route_id=document.getElementById("route_id"+i).value;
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
              alert(xmlhttp.responseText);
			  document.getElementById("lrno"+i).innerHTML=xmlhttp.responseText;
            }
           }
           //alert("<?php echo base_url();?>Transport/get_lr_no_ajaxbased/"+booking_id);
           xmlhttp.open("GET","<?php echo base_url();?>Transport/get_lr_no_ajaxbased/"+booking_id,true);
           xmlhttp.send();
        }
      }
    </script>

</head>

<body >

    <div id="wrapper">

        <!-- Navigation -->
   <?php $this->load->view('head');?>

   <div id="page-wrapper">

            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">LR Manage</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          LR Manage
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
                             if(isset($_SESSION['mangala_from_date'])&&isset($_SESSION['mangala_to_date'])&&isset($_SESSION['mangala_company'])){
                            ?>
                            <form action="" method="post">
                            <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="reset_filter" value="1" style="margin-top:25px;">Reset Filter</button>
                            </div>
                            </form>
                            <?php
                             }
                             else{
                            ?>
                            <form action="" method="post">
                            <div class="col-lg-12">
                              <div class="form-group col-lg-2">
                                <label>From Date</label>
                                <input type="date" class="form-control" name="from_date"  required>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>To Date</label>
                                <input type="date" class="form-control" name="to_date"  required>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Company</label>
                                <select class="form-control" name="company" >
                                  <option value="" selected disabled>Select Company</option>
                                  <?php
                                   foreach($query_com->result() as $row_com){
                                    echo "<option value=\"".$row_com->id."\">".$row_com->company_name."</option>";
                                   }
                                  ?>
                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Party</label>
                                <select class="form-control" name="party" >
                                  <option value="" selected disabled>Select Party</option>
                                  <?php
                                   foreach($query_party->result() as $row_party){
                                    echo "<option value=\"".$row_party->id."\">".$row_party->party_name."</option>";
                                   }
                                  ?>
                                </select>
                              </div>


                              <div class="form-group col-lg-2">
                                <button class="btn btn-primary" name="file_submit" style="margin-top:25px;">Show</button>
                              </div>
                            </div>
                            </form>
                            <?php
                            }
                            ?>
                            <div style="width:100%;overflow-x:scroll">
                            <table width="100%" class="table table-striped table-bordered table-hover" >
                                <thead>
                                    <tr>
                                        <th style="display:none;">sl</th>
                                        <th>Primary LR No</th>
                                        <th>LR Date</th>
                                        <th>Shipment No</th>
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
                                        if($row->lr_slip_up==1){
                                         $clr="color:#0a0;";
                                        }
                                        else{
                                         $clr="color:#000;";
                                        }
                                        /*<td>".$row->loading_point."</td>
                                               <td>".$row->unloading_point."</td>*/
                                        echo "<tr style=\"$clr\">
                                               <td style=\"display:none;\">$sl<input type=\"hidden\" id=\"booking_id$sl\" value=\"".$row->id."\"><input type=\"hidden\" id=\"route_id$sl\" value=\"".$row->route_id."\"></td>
                                               <td>".$row->lr_str."</td>
                                               <td>".$row->lr_date."</td>
                                               <td>".$row->shipment_no."</td>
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
											    <ul class=\"dropdown-menu\">";

											echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#uploadlrcopy\" onclick=\"upload_lr('".$row->id."')\">Upload LR Copy</a></li>
												  <li><a href=\"#\" data-toggle=\"modal\" data-target=\"#lrcharge\" onclick=\"set_charge('".$row->id."')\">Manage Charges</a></li>
                                                  <li><a href=\"".base_url()."Transport/booking_truck_bill/".$row->id."\" target=\"_BLANK\">Generate Slip</a></li>";
                                            //if($row->dep_status>=1){
											echo "<li><a href=\"".base_url()."Transport/lr_manage/percl/".$row->id."\">Close LR</a></li>";
											//}
                                            echo "</ul>
											   </div>
                                               </td>
                                             </tr>";
                                      $sl++;
                                      }
                                    ?>

                                </tbody>
                            </table>
                            <input type="hidden" id="row_cnt" value="<?php echo $sl;?>">
                            <div>
                            <!-- /.table-responsive -->
                            <?php
                            echo " <div  class=\"modal fade\" id=\"lrcharge\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\" style=\"width:90%;\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Manage Charges</h4>
                                             </div>
                                             <div class=\"modal-body\" id=\"charge_div\">



                                             </div>
                                             <div class=\"modal-footer\">
                                                <button type=\"button\" class=\"btn btn-default\" data-dismiss=\"modal\">Close</button>
                                             </div>
                                           </div>
                                             <!-- /.modal-content -->
                                         </div>
                                            <!-- /.modal-dialog -->
                                       </div>";
                              echo " <div  class=\"modal fade\" id=\"uploadlrcopy\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\" style=\"width:90%;\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Upload LR Copy</h4>
                                             </div>
                                             <div class=\"modal-body\" id=\"uploadlr_div\">

                                             </div>
                                             <div class=\"modal-footer\">
                                                <button type=\"button\" class=\"btn btn-default\" data-dismiss=\"modal\">Close</button>
                                             </div>
                                           </div>
                                             <!-- /.modal-content -->
                                         </div>
                                            <!-- /.modal-dialog -->
                                       </div>";
                              ?>

                              <ul class="pagination flex-wrap">
                                <?php
                                 for($i=1;$i<$ttl_page_cnt;$i++){
                                  if($i==$current_page){
                                   echo "<li class=\"active\"><a href=\"".base_url()."Transport/lr_manage_new/$i\">$i</a></li>";
                                  }
                                  else{
                                   echo "<li><a href=\"".base_url()."Transport/lr_manage_new/$i\">$i</a></li>";
                                  }
                                 }
                                ?>
                              </ul>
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

    function upload_lr(id){
     $("#uploadlr_div").html("");
     $.ajax({
	       type:'post',
	       url:'<?php echo base_url()?>Transport/uploadlr',
	       data:{"id":id},
	       success: function (status)
	       {
            $("#uploadlr_div").html(status);
           }
        });
    }
    function set_charge(id){
     $("#charge_div").html("");
     $.ajax({
	       type:'post',
	       url:'<?php echo base_url()?>Transport/set_charge',
	       data:{"id":id},
	       success: function (status)
	       {
            $("#charge_div").html(status);
           }
        });
    }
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

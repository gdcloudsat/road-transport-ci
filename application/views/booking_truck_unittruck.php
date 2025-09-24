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
     td{
      padding:5px;
     }
    </style>
    <script>
    row_count=1;
     function set_unit_dtls()
	   {
         if(document.getElementById("lr_no").value=="")
         {
          alert("Please Select Lr No");
          return false;
         }
         else if(document.getElementById("unit_type").value=="")
         {
          alert("Please Select Unit Type");
          return false;
         }
         else if(document.getElementById("quntity").value=="")
         {
          alert("Please Enter Quntity");
          return false;
         }
         else if(document.getElementById("weight").value=="")
         {
          alert("Please Enter Weight");
          return false;
         }

         else if(document.getElementById("amount").value=="")
         {
          alert("Please Enter Amount");
          return false;
         }
         else
         {
            row_count=document.getElementById("unit_count").value;

            var table = document.getElementById("unit_table");
            var row = table.insertRow(-1);
            row.setAttribute("id", row.rowIndex, 0);
	        var cell1 = row.insertCell(0);
	        var cell2 = row.insertCell(1);
	        var cell3 = row.insertCell(2);
	        var cell4 = row.insertCell(3);
	        var cell5 = row.insertCell(4);
	        var cell6 = row.insertCell(5);
	        var cell7 = row.insertCell(6);
	        
            var_count1="rowlrno"+row_count;
            var_count2="rowunit"+row_count;
            var_count3="rowqun"+row_count;
            var_count4="rowwei"+row_count;
            var_count5="rowrate"+row_count;
            var_count6="rowamt"+row_count;

            var lr_no=document.getElementById("lr_no").value;
            var lr_no_options = document.getElementById("lr_no").getElementsByTagName("option");
            var lr_no_optionHTML = lr_no_options[document.getElementById("lr_no").selectedIndex].innerHTML;

            var unit_type=document.getElementById("unit_type").value;
            var unit_type_options = document.getElementById("unit_type").getElementsByTagName("option");
            var unit_type_optionHTML = unit_type_options[document.getElementById("unit_type").selectedIndex].innerHTML;

            var quntity=document.getElementById("quntity").value;
            var weight=document.getElementById("weight").value;
            var rate=document.getElementById("rate").value;
            var amount=document.getElementById("amount").value;

            cell1.innerHTML = lr_no_optionHTML+"<input type=hidden name='"+var_count1+"' value='"+lr_no+"'>";
            cell2.innerHTML = unit_type_optionHTML+"<input type=hidden name='"+var_count2+"' value='"+unit_type+"'>";
            cell3.innerHTML = quntity+"<input type=hidden name='"+var_count3+"' value='"+quntity+"'>";
            cell4.innerHTML = weight+"<input type=hidden name='"+var_count4+"' value='"+weight+"'>";
            cell5.innerHTML = rate+"<input type=hidden name='"+var_count5+"' value='"+rate+"'>";
            cell6.innerHTML = amount+"<input type=hidden name='"+var_count6+"' value='"+amount+"'>";
            
            delete_var="onclick=delete_table_row('"+row.rowIndex+"')";
			cell7.innerHTML = '<a class="btn btn-info" '+delete_var+' style="border: 0px;padding: 3px 5px; color: #fff; background-color: #A00; border-color: #761c19; border-radius: 4px; margin-right: 2px;border-radius: 4px; margin-right: 1px;"><i class="material-icons">delete</i></a>';
            row_count++;
            document.getElementById("lr_no").value="";
            document.getElementById("unit_type").value="";
            document.getElementById("quntity").value="";
            document.getElementById("weight").value="";
            document.getElementById("rate").value="";
            document.getElementById("amount").value="";
            document.getElementById("unit_count").value=parseInt(document.getElementById("unit_count").value)+1;


         }
       }
       function delete_table_row(val)
		{
          document.getElementById("unit_count").value=parseInt(document.getElementById("unit_count").value)-1;
		  var row = document.getElementById(val);
		  row.deleteCell(0);
		  row.deleteCell(0);
		  row.deleteCell(0);
		  row.deleteCell(0);
		  row.deleteCell(0);
		  row.deleteCell(0);
          row.deleteCell(0);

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
                    <h1 class="page-header">Unit Entry</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <a href="<?php echo base_url();?>Transport/booking_truck"><button type="button" class="btn btn-primary" style="float:right;" > Back To truck Booking</button></a>
                    <div class="panel panel-default">

                        <div class="panel-heading">
                         Unit Entry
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
                            <form role="form" action=""  method="post">

                            <div class="col-lg-12">
                              <div class="form-group col-lg-2">
                                <label>Unloading Point</label>
                                <select class="form-control" id="lr_no">
                                  <option value=""></option>
                                  <?php
                                   foreach($query2->result() as $row2){
                                    echo "<option value=\"".$row2->id."\">".$row2->unloading_point."</option>";
                                   }
                                  ?>
                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Unit Type</label>
                                <select class="form-control" id="unit_type">
                                  <option value=""></option>
                                  <?php
                                   foreach($query1->result() as $row1){
                                    echo "<option value=\"".$row1->id."\">".$row1->unit."</option>";
                                   }
                                  ?>
                                </select>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Quntity</label>
                                <input class="form-control" id="quntity"/>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Weight</label>
                                <input class="form-control" id="weight"/>
                              </div>
                              <div class="form-group col-lg-1">
                                <label>Rate</label>
                                <input class="form-control" id="rate"/>
                              </div>
                              <div class="form-group col-lg-2">
                                <label>Amount</label>
                                <input class="form-control" id="amount"/>
                              </div>

                              <a href="javacript:void(0)" class="btn btn-primary col-lg-1" style="margin-top: 25px;" onclick="return set_unit_dtls()">Add</a>
                            </div>

                            <div style="width:100%;overflow-x:scroll">
                            <table width="100%" id="unit_table">
                                <thead>
                                    <tr>
                                        <th>Unloading Point</th>
                                        <th>Unit Type</th>
                                        <th>Quntity</th>
                                        <th>Weight</th>
                                        <th>Rate</th>
                                        <th>Amount</th>

                                        <th>Action</th>
                                    </tr>

                                </thead>
                                <tbody>
                                  <?php
                                  $sl=1;
                                  foreach($query->result() as $row){
                                  ?>
                                  <tr id="<?php echo $sl;?>">
                                        <td><?php echo $row->lr_no;?><input type="hidden" name="rowlrno<?php echo $sl;?>" value="<?php echo $row->lr_id;?>"></td>
                                        <td><?php echo $row->unit;?><input type="hidden" name="rowunit<?php echo $sl;?>" value="<?php echo $row->unit_type;?>"></td>
                                        <td><?php echo $row->quntity;?><input type="hidden" name="rowqun<?php echo $sl;?>" value="<?php echo $row->quntity;?>"></td>
                                        <td><?php echo $row->weight;?><input type="hidden" name="rowwei<?php echo $sl;?>" value="<?php echo $row->weight;?>"></td>

                                        <td><?php echo $row->rate;?><input type="hidden" name="rowrate<?php echo $sl;?>" value="<?php echo $row->rate;?>"></td>
                                        <td><?php echo $row->amount;?><input type="hidden" name="rowamt<?php echo $sl;?>" value="<?php echo $row->amount;?>"></td>
                                        <td><a class="btn btn-info" onclick=delete_table_row('<?php echo $sl;?>') style="border: 0px;padding: 3px 5px; color: #fff; background-color: #A00; border-color: #761c19; border-radius: 4px; margin-right: 2px;border-radius: 4px; margin-right: 1px;"><i class="material-icons">delete</i></a></td>
                                  </tr>
                                  <?php
                                  $sl++;
                                  }
                                  ?>


                                </tbody>
                            </table>
                            <div>
                            <input type="hidden" name="unit_count" id="unit_count" value="<?php echo $sl;?>">
                            <input type="hidden"  name="status_booking_id" value="<?php echo $booking_id;?>">
                            <button class="btn btn-primary col-lg-2" style="margin-top: 25px;margin-left:40%;" name="unit_submit" value="1">Save</button>
                            </form>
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

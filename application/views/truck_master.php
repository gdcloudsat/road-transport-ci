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
                    <h1 class="page-header">Truck Master</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Truck</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Truck</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">

                                          <div class="form-group col-md-6">
                                            <label>Truck Name</label>
                                            <input type="text" class="form-control" name="truck_name"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Truck Number</label>
                                            <input type="text" class="form-control" name="truck_number"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Chechis Number</label>
                                            <input type="text" class="form-control" name="chechis_number"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Truck Type</label>
                                            <select class="form-control" name="type_id"  required>
                                              <option value="" selected disabled></option>
                                              <?php
                                               foreach($query1->result() as $row1){
                                                 echo "<option value=\"".$row1->id."\">".$row1->truck_type."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Registration Date</label>
                                            <input type="date" class="form-control" name="register_date"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Per KM Price</label>
                                            <input type="text" class="form-control" name="per_km_price"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Mileage</label>
                                            <input type="text" class="form-control" name="mileage"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Tyre Longivity</label>
                                            <input type="text" class="form-control" name="tyre_longivity"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>No of Wheels</label>
                                            <input type="text" class="form-control" name="no_of_wheels"  required>
                                          </div>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Add Truck</button>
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
                          Truck Master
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
                                        <th>Truck Name</th>
                                        <th>Truck Number</th>
                                        <th>Chechis Number</th>
                                        <th>Truck Type</th>
                                        <th>Registration Date</th>
                                        <th>Per KM Price</th>
                                        <th>Tyre Longivity</th>
                                        <th>No of Wheels</th>
                                        <th>Mileage</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        $styl="";
                                        if($row->status==1){
                                         $styl="background:#fee";
                                        }
                                        echo "<tr style=\"$styl\">
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->truck_name."</td>
                                               <td>".$row->truck_number."</td>
                                               <td>".$row->truck_chechis_number."</td>
                                               <td>".$row->truck_type."</td>
                                               <td>".$row->truck_register_date."</td>
                                               <td>".$row->truck_per_km_price."</td>
                                               <td>".$row->truck_tyre_longivity."</td>
                                               <td>".$row->truck_no_of_wheels."</td>
                                               <td>".$row->mileage."</td>
                                               <td>";
                                         if($row->status==0){
                                           echo "<button class=\"btn btn-warning\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button>
                                                 <a href=\"".base_url()."Master/truck_master/block/".$row->id."\"><button class=\"btn btn-danger\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         else{
                                           echo "<a href=\"".base_url()."Master/truck_master/unblock/".$row->id."\"><button class=\"btn btn-info\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-undo\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         echo "</td>
                                             </tr>";
                                          echo " <div class=\"modal fade\" id=\"editvecexp$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Edit Truck</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">

                                                 <div class=\"form-group col-md-6\">
                                                 <label>Truck Name</label>
                                                 <input type=\"hidden\" class=\"form-control\" name=\"edit_id\" value=\"".$row->id."\"  required>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_truck_name\" value=\"".$row->truck_name."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Truck Number</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_truck_number\" value=\"".$row->truck_number	."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Chechis Number</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_chechis_number\" value=\"".$row->truck_chechis_number."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Truck Type</label>
                                                 <select class=\"form-control\" name=\"edit_truck_type\"  required>
                                                 <option value=\"\" selected disabled></option>";
                                                 foreach($query1->result() as $row1){
                                                  if($row1->id==$row->truck_type_id){
                                                   echo "<option value=\"".$row1->id."\" selected>".$row1->truck_type."</option>";
                                                  }
                                                  else{
                                                   echo "<option value=\"".$row1->id."\">".$row1->truck_type."</option>";
                                                  }
                                                 }
                                           echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Registration Date</label>
                                                 <input type=\"date\" class=\"form-control\" name=\"edit_register_date\" value=\"".$row->truck_register_date."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Per KM Price</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_per_km_price\" value=\"".$row->truck_per_km_price."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Tyre Longivity</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_tyre_longivity\" value=\"".$row->truck_tyre_longivity."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>No of Wheels</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_no_of_wheels\" value=\"".$row->truck_no_of_wheels."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Mileage</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_mileage\" value=\"".$row->mileage."\"  required>
                                                 </div>
                                                 <div style=\"clear:both;\"></div>
                                                 <button class=\"btn btn-primary\">Save Truck</button>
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

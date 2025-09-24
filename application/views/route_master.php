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
                    <h1 class="page-header">Route Master</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addnewcity">Add Route Master</button>
                    <div class="modal fade" id="addnewcity" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Route Master</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="<?php echo base_url(); ?>Master/route_master" method="post">
                                          <div class="form-group">
                                            <label>Route Name</label>
                                            <input class="form-control" name="route_name"  required>
                                          </div>

                                          <div class="form-group">
                                            <label>Company</label>
                                            <select class="form-control" name="company">
                                                <option value=""></option>
                                                <?php
                                                foreach($query1->result() as $row1){
                                                ?>
                                                <option value="<?php echo $row1->id;?>"><?php echo $row1->company_name;?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                          </div>
                                          <div class="form-group">
                                            <label>Total Distance (Km)</label>
                                            <input class="form-control" name="route_distance"  required>
                                          </div>
                                          <button class="btn btn-primary">Add Route</button>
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
                          Route Master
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
                                        <th>Route Name</th>
                                        <th>Company Name</th>
                                        <th>Distance</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        echo "<tr>
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->description."</td>
                                               <td>".$row->company_name."</td>
                                               <td>".$row->route_distance."</td>
                                               <td>
                                               <div class=\"btn-group\">
                                                <button data-toggle=\"dropdown\" class=\"btn btn-primary dropdown-toggle\">Action <span class=\"caret\"></span></button>
											    <ul class=\"dropdown-menu\">
												  <li><a href=\"#\" data-toggle=\"modal\" data-target=\"#editmodal$sl\" >Edit</a></li>
												  <li><a href=\"#\" data-toggle=\"modal\" data-target=\"#lumodal$sl\" >Loading Unloading Point</a></li>
												  <li><a href=\"#\" data-toggle=\"modal\" data-target=\"#freight$sl\" >Freight Management</a></li>
												  <li><a href=\"#\"  >Delete</a></li>
                                                </ul>
											   </div>
                                               </td>
                                             </tr>";
                                         echo " <div class=\"modal fade\" id=\"editmodal$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Edit Route Master</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"".base_url()."Master/route_master\"  method=\"post\">
                                                  <div class=\"form-group\">
                                                  <label>Route Name</label>
                                                  <input type=\"hidden\" name=\"edit_route_id\" value=\"".$row->id."\" required>
                                                  <input class=\"form-control\" name=\"edit_route_name\" value=\"".$row->description."\" required>
                                                  </div>

                                                  <div class=\"form-group\">
                                                  <label>Company</label>
                                                  <select class=\"form-control\" name=\"edit_company\">
                                                  <option value=\"\"></option>";
                                                foreach($query1->result() as $row1){
                                                if($row1->id==$row->company_id){
                                                 echo "<option value=\"".$row1->id."\" selected>".$row1->company_name."</option>";
                                                }
                                                else{
                                                echo "<option value=\"".$row1->id."\">".$row1->company_name."</option>";
                                                 }
                                                }
                                               echo " </select>
                                                 </div>
                                                 <div class=\"form-group\">
                                                 <label>Total Distance (Km)</label>
                                                 <input class=\"form-control\" name=\"edit_route_distance\" value=\"".$row->route_distance."\"  required>
                                                 </div>
                                                 <button class=\"btn btn-primary\">Save Route</button>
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
                                       echo " <div  class=\"modal fade\" id=\"lumodal$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Loading & Unloading Point</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                               <p style=\"color:#a00\">*Do not Delete Point after booking</p>
                                               <div class=\"col-lg-12\"><label>Route Name</label> ".$row->description."</div>
                                               <div style=\"clear:both;\"></div>
                                               <form role=\"form\" action=\"".base_url()."Master/route_master\"  method=\"post\">


                                                  <div class=\"form-group col-lg-4\">
                                                  <label>Point Name</label>
                                                  <input type=\"hidden\" name=\"edit_route_id\" value=\"".$row->id."\" required>
                                                  <select class=\"form-control\" name=\"point_name\">
                                                  <option value=\"\"></option>";
                                                  foreach($query2->result() as $row2){
                                                  echo "<option value=\"".$row2->id."\">".$row2->address1."</option>";
                                                  }
                                                  echo " </select>
                                                 </div>
                                                 <div class=\"form-group col-lg-4\">
                                                  <label>Point Type</label>
                                                  <select class=\"form-control\" name=\"point_type\">
                                                  <option value=\"\"></option>
                                                  <option value=\"1\">Loading Point</option>
                                                  <option value=\"2\">Unloading Point</option>
                                                  </select>
                                                 </div>
                                                 <button class=\"btn btn-primary col-lg-4\" style=\"margin-top: 25px;\">Save Points</button>
                                               </form>
                                               <div style=\"clear:both;\"></div>
                                               <div class=\"col-lg-12\">
                                                  <div class=\"col-lg-4\" style=\"font-weight: 700;\">Point Name</div>
                                                  <div class=\"col-lg-4\" style=\"font-weight: 700;\">Type</div>
                                                  <div class=\"col-lg-4\" style=\"font-weight: 700;\">Action</div>";
                                                  foreach($query3->result() as $row3){
                                                   if($row3->route_id==$row->id){
                                                   if($row3->point_type==1){
                                                    $type="Loading Point";
                                                   }
                                                   elseif($row3->point_type==2){
                                                    $type="Unloading Point";
                                                   }
                                                  echo "<div class=\"col-lg-4\">".$row3->point_name."</div>
                                                        <div class=\"col-lg-4\">$type</div>
                                                        <div class=\"col-lg-4\"><a href=\"".base_url()."Master/route_master/point/".$row3->id."\">Delete</a></div>";
                                                  }
                                                  }
                                                  echo "
                                               </div>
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
                                       
                                       echo " <div  class=\"modal fade\" id=\"freight$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Freight Managment</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                               <div class=\"col-lg-12\"><label>Route Name</label> ".$row->description."</div>
                                               <div style=\"clear:both;\"></div>
                                               <form role=\"form\" action=\"".base_url()."Master/route_master\"  method=\"post\">


                                                  <div class=\"form-group col-lg-2\">
                                                  <label>Truck Type</label>
                                                  <input type=\"hidden\" name=\"edit_route_id\" value=\"".$row->id."\" required>
                                                  <select class=\"form-control\" name=\"truck_type\">
                                                  <option value=\"\"></option>";
                                                  foreach($query4->result() as $row4){
                                                  echo "<option value=\"".$row4->id."\">".$row4->truck_type."</option>";
                                                  }
                                                  echo " </select>
                                                 </div>
                                                 <div class=\"form-group col-lg-2\">
                                                  <label>Freight Amount</label>
                                                  <input class=\"form-control\" name=\"freight_amount\"  required>
                                                  </div>
                                                 <div class=\"form-group col-lg-3\">
                                                  <label>Non Refund Handling</label>
                                                  <input class=\"form-control\" name=\"non_refund_handling\"  required>
                                                  </div>
                                                  <div class=\"form-group col-lg-3\">
                                                  <label>Default Party Feight</label>
                                                  <input class=\"form-control\" name=\"party_freight\"  required>
                                                  </div>
                                                 <button class=\"btn btn-primary col-lg-2\" style=\"margin-top: 25px;\">Save</button>
                                               </form>
                                               <div style=\"clear:both;\"></div>
                                               <div class=\"col-lg-12\">
                                                  <div class=\"col-lg-3\" style=\"font-weight: 700;\">Truck Type</div>
                                                  <div class=\"col-lg-2\" style=\"font-weight: 700;\">Freight Amount</div>
                                                  <div class=\"col-lg-2\" style=\"font-weight: 700;\">Non Refund Handling</div>
                                                  <div class=\"col-lg-2\" style=\"font-weight: 700;\">Party Freight</div>
                                                  <div class=\"col-lg-3\" style=\"font-weight: 700;\">Action</div>
                                                  <div style=\"clear:both;\"></div>";
                                                  foreach($query5->result() as $row5){
                                                  if($row5->route_id==$row->id){
                                                  echo "<div class=\"col-lg-3\">".$row5->truck_type."</div>
                                                        <div class=\"col-lg-2\">".$row5->freight_amount."</div>
                                                        <div class=\"col-lg-2\">".$row5->non_refund_handling."</div>
                                                        <div class=\"col-lg-2\">".$row5->default_party_freight."</div>
                                                        <div class=\"col-lg-3\"><a target=\"_BLANK\" href=\"".base_url()."Master/route_freight_master/".$row5->id."\">Edit</a></div>";
                                                  }
                                                  }
                                                  echo "
                                               </div>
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

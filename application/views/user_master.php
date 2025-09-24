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
    <style>
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}

.switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}

.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}

input:checked + .slider {
  background-color: #2196F3;
}

input:focus + .slider {
  box-shadow: 0 0 1px #2196F3;
}

input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}

/* Rounded sliders */
.slider.round {
  border-radius: 34px;
}

.slider.round:before {
  border-radius: 50%;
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
                    <h1 class="page-header">User Master</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add User</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add User</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-md-6">
                                            <label>Employee</label>
                                            <select class="form-control" name="employee"  required>
                                              <option value="" selected disabled></option>
                                              <?php
                                               foreach($query1->result() as $row1){
                                                 echo "<option value=\"".$row1->id."\">".$row1->emp_name."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Company</label>
                                            <select class="form-control" name="company"  required>
                                              <option value="" selected disabled></option>
                                              <?php
                                               foreach($query2->result() as $row2){
                                                 echo "<option value=\"".$row2->id."\">".$row2->company_name."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Branch</label>
                                            <select class="form-control" name="branch"  required>
                                              <option value="" selected disabled></option>
                                              <?php
                                               foreach($query3->result() as $row3){
                                                 echo "<option value=\"".$row3->id."\">".$row3->branch."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Email ID</label>
                                            <input type="text" class="form-control" name="mail_id"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>User Type</label>
                                            <select class="form-control" name="user_type"  required>
                                               <option value="" selected disabled></option>
                                               <option value="admin">Admin</option>
                                               <option value="user">user</option>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Password</label>
                                            <input type="text" class="form-control" name="pass"  required>
                                          </div>

                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Add User</button>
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
                          User Master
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
                                        <th>Name</th>
                                        <th>Company</th>
                                        <th>Branch</th>
                                        <th>Email ID</th>
                                        <th>User Type</th>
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
                                               <td>".$row->emp_name."</td>
                                               <td>".$row->company_name."</td>
                                               <td>".$row->branch."</td>
                                               <td>".$row->email."</td>
                                               <td>".$row->user_type."</td>
                                               <td>";
                                         if($row->user_type!='admin'){
                                         if($row->status==0){
                                           echo "<button class=\"btn btn-info\" data-toggle=\"modal\" data-target=\"#userpermission$sl\"><i class=\"fa fa-key\" aria-hidden=\"true\"></i></button>
                                                 <button class=\"btn btn-warning\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button>
                                                 <a href=\"".base_url()."Master/user_master/block/".$row->id."\"><button class=\"btn btn-danger\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         else{
                                           echo "<a href=\"".base_url()."Master/user_master/unblock/".$row->id."\"><button class=\"btn btn-info\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-undo\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         }
                                         echo "</td>
                                             </tr>";
                                 echo "<div class=\"modal fade\" id=\"editvecexp$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Edit User</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Employee</label>
                                                 <input type=\"hidden\" class=\"form-control\" name=\"edit_id\" value=\"".$row->id."\"  required>
                                                 <select class=\"form-control\" name=\"edit_employee\"  required>
                                                 <option value=\"\" selected disabled></option>";
                                                 foreach($query1->result() as $row1){
                                                  if($row1->id==$row->emp_id){
                                                   echo "<option value=\"".$row1->id."\" selected>".$row1->emp_name."</option>";
                                                  }
                                                  else{
                                                   echo "<option value=\"".$row1->id."\">".$row1->emp_name."</option>";
                                                  }
                                                 }
                                           echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Company</label>
                                                 <select class=\"form-control\" name=\"edit_company\"  required>
                                                 <option value=\"\" selected disabled></option>";
                                                 foreach($query2->result() as $row2){
                                                  if($row2->id==$row->emp_id){
                                                   echo "<option value=\"".$row2->id."\" selected>".$row2->company_name."</option>";
                                                  }
                                                  else{
                                                   echo "<option value=\"".$row2->id."\">".$row2->company_name."</option>";
                                                  }
                                                 }
                                           echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Branch</label>
                                                 <select class=\"form-control\" name=\"edit_branch\"  required>
                                                 <option value=\"\" selected disabled></option>";
                                                 foreach($query3->result() as $row3){
                                                  if($row3->id==$row->emp_id){
                                                   echo "<option value=\"".$row3->id."\" selected>".$row3->branch."</option>";
                                                  }
                                                  else{
                                                   echo "<option value=\"".$row3->id."\">".$row3->branch."</option>";
                                                  }
                                                 }
                                           echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Email ID</label>

                                                 <input type=\"text\" class=\"form-control\" name=\"edit_mail_id\" value=\"".$row->email."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>User Type</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_user_type\" value=\"".$row->user_type	."\"  required>
                                                 </div>

                                                 <div style=\"clear:both;\"></div>
                                                 <button class=\"btn btn-primary\">Save User</button>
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
                                    echo "<div class=\"modal fade\" id=\"userpermission$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Change Permission</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">
                                                 <input type=\"hidden\" name=\"user_id\" value=\"".$row->id."\">
                                                 <div class=\"col-md-12\">";
                                                 foreach($query4->result() as $row4)
                                                 {
                                                  if($row4->user_id==$row->id){
                                               ?>
                                                    <div class="col-md-3">Master</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="master" value="1" <?php if($row4->master==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Route Access</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="route_access" value="1" <?php if($row4->route_access==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">Booking Truck</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="booking_truck" value="1" <?php if($row4->booking_truck==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Booking Followup</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="booking_followup" value="1" <?php if($row4->booking_followup==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">LR Manage</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="lr_manage" value="1" <?php if($row4->lr_manage==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Genrate Anexture</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="genrate_anexture" value="1" <?php if($row4->genrate_anexture==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">Genrate Invoice</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="genrate_invoice" value="1" <?php if($row4->genrate_invoice==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Booking History</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="booking_history" value="1" <?php if($row4->booking_history==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">Vechicle Managment</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="vechicle_managment" value="1" <?php if($row4->vechicle_managment==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Salary Managment</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="salary_managment" value="1" <?php if($row4->salary_managment==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">Bill Managment</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="bill_managment" value="1" <?php if($row4->bill_managment==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Reports</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="reports" value="1" <?php if($row4->reports==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">Ledger</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="ledger" value="1" <?php if($row4->ledger==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Transfer To Branch</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="transfer_to_branch" value="1" <?php if($row4->transfer_to_branch==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;\"></div>
                                                    <div class="col-md-3">Salary Withdraw</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="salary_withdraw" value="1" <?php if($row4->salary_withdraw==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div class="col-md-3">Expences Entry</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="expences_entry" value="1" <?php if($row4->expences_entry==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                                    <div style="clear:both;"></div>
                                                    <div class="col-md-3">Bank Transaction</div>
                                                    <div class="col-md-3"><label class="switch"><input type="checkbox" name="bank_transaction" value="1" <?php if($row4->bank_transaction==1){echo "checked";}?>><span class="slider round"></span></label></div>
                                           <?php
                                               }}
                                           echo "</div>

                                                 <div style=\"clear:both;\"></div>
                                                 <button class=\"btn btn-primary\" style=\"margin-left:40%;\" name=\"per_save\" value=\"1\">Save Permission</button>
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

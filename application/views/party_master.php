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
                    <h1 class="page-header">Party Master</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Party</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Party</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-md-6">
                                            <label>Party Name</label>
                                            <input type="text" class="form-control" name="party_name"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Address</label>
                                            <input type="text" class="form-control" name="address"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Contact</label>
                                            <input type="text" class="form-control" name="contact"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Alternate Contact</label>
                                            <input type="text" class="form-control" name="alt_contact"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Email ID</label>
                                            <input type="text" class="form-control" name="mail_id"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Account No</label>
                                            <input type="text" class="form-control" name="account_no"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Bank</label>
                                            <input type="text" class="form-control" name="bank"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>IFSC Code</label>
                                            <input type="text" class="form-control" name="IFSC"  required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Account Holder Name</label>
                                            <input type="text" class="form-control" name="holder_name"  required>
                                          </div>
                                          <div style="clear:both;"></div>
                                          <button class="btn btn-primary">Add Party</button>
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
                          Employee Master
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
                                        <th>Party Name</th>
                                        <th>Address</th>
                                        <th>Contact</th>
                                        <th>Alternate Contact</th>
                                        <th>Email ID</th>
                                        <th>Account Number</th>
                                        <th>Bank Name</th>
                                        <th>IFSC Code</th>
                                        <th>Account Holder</th>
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
                                               <td>".$row->party_name."</td>
                                               <td>".$row->address."</td>
                                               <td>".$row->phone."</td>
                                               <td>".$row->alt_phone."</td>
                                               <td>".$row->email."</td>
                                               <td>".$row->account_no."</td>
                                               <td>".$row->bank."</td>
                                               <td>".$row->IFSC."</td>
                                               <td>".$row->holder_name."</td>
                                               <td>";
                                         if($row->status==0){
                                           echo "<button class=\"btn btn-warning\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button>
                                                 <a href=\"".base_url()."Master/party_master/block/".$row->id."\"><button class=\"btn btn-danger\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-trash\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         else{
                                           echo "<a href=\"".base_url()."Master/party_master/unblock/".$row->id."\"><button class=\"btn btn-info\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-undo\" aria-hidden=\"true\"></i></button></a>";
                                         }
                                         echo "</td>
                                             </tr>";
                                          echo " <div class=\"modal fade\" id=\"editvecexp$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Edit Party</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">


                                                 <div class=\"form-group col-md-6\">
                                                 <label>Party Name</label>
                                                 <input type=\"hidden\" class=\"form-control\" name=\"edit_id\" value=\"".$row->id."\"  required>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_party_name\" value=\"".$row->party_name."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Address</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_address\" value=\"".$row->address	."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Contact</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_contact\" value=\"".$row->phone."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Alternate Contact</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_alt_contact\" value=\"".$row->alt_phone."\"  >
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Email ID</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_mail_id\" value=\"".$row->email."\"  >
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Account No</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_account_no\" value=\"".$row->account_no."\"  >
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Bank</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_bank\" value=\"".$row->bank."\" >
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>IFSC Code</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_IFSC\" value=\"".$row->IFSC."\" >
                                                 </div>
                                                 <div class=\"form-group col-md-6\">
                                                 <label>Account Holder Name</label>
                                                 <input type=\"text\" class=\"form-control\" name=\"edit_holder_name\" value=\"".$row->holder_name."\"  >
                                                 </div>
                                                 <div style=\"clear:both;\"></div>
                                                 <button class=\"btn btn-primary\">Save Party</button>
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

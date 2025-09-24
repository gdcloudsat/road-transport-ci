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
                    <h1 class="page-header">Anexture Particular Master</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <button type="button" class="btn btn-primary" style="float:right;" data-toggle="modal" data-target="#addvecexp">Add Particular</button>
                    <div class="modal fade" id="addvecexp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Particular</h4>
                                        </div>
                                        <div class="modal-body">
                                        <form role="form" action="" method="post">
                                          <div class="form-group col-md-12">
                                            <label>Particular Name</label>
                                            <input type="text" class="form-control" name="particular_name"  required>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Company Type</label>
                                            <select class="form-control" name="com_type"  required>
                                              <option value="">Select Type</option>
                                              <option value="P">Addtion</option>
                                              <option value="N">Deduction</option>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-12">
                                            <label>Party Type</label>
                                            <select class="form-control" name="party_type"  required>
                                              <option value="">Select Type</option>
                                              <option value="P">Addtion</option>
                                              <option value="N">Deduction</option>
                                            </select>
                                          </div>

                                          <button class="btn btn-primary">Add Particular</button>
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
                          Anexture Particular Master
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
                                        <th>Particular Name</th>
                                        <th>Company</th>
                                        <th>Party</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        if($row->com_type=='P'){
                                         $com_type="Addtion";
                                        }
                                        if($row->com_type=='N'){
                                         $com_type="Deduction";
                                        }
                                        if($row->party_type=='P'){
                                         $party_type="Addtion";
                                        }
                                        if($row->party_type=='N'){
                                         $party_type="Deduction";
                                        }
                                        echo "<tr >
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->particular_name."</td>
                                               <td>".$com_type."</td>
                                               <td>".$party_type."</td>
                                               <td>
                                                 <button class=\"btn btn-warning\" data-toggle=\"modal\" data-target=\"#editvecexp$sl\"><i class=\"fa fa-pencil-square-o\" aria-hidden=\"true\"></i></button>
                                               </td>
                                             </tr>";
                                 echo " <div class=\"modal fade\" id=\"editvecexp$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Edit Particular</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"\"  method=\"post\">
                                                 <div class=\"form-group col-md-12\">
                                                  <label>Particular Name</label>
                                                  <input type=\"hidden\" class=\"form-control\" name=\"edit_id\" value=\"".$row->id."\"  required>
                                                  <input class=\"form-control\" name=\"edit_particular_name\" value=\"".$row->particular_name."\"  required>
                                                 </div>
                                                 <div class=\"form-group col-md-12\">
                                                  <label>Company Type</label>
                                                  <select class=\"form-control\" name=\"edit_com_type\"  required>";
                                                     if($row->com_type=='P'){
                                                      echo "<option value=\"P\" selected>Addtion</option>
                                                            <option value=\"N\">Deduction</option>";
                                                     }
                                                     elseif($row->com_type=='N'){
                                                      echo "<option value=\"P\">Addtion</option>
                                                            <option value=\"N\" selected>Deduction</option>";
                                                     }
                                             echo "</select>
                                                 </div>
                                                 <div class=\"form-group col-md-12\">
                                                  <label>Party Type</label>
                                                  <select class=\"form-control\" name=\"edit_party_type\"  required>";
                                                     if($row->party_type=='P'){
                                                      echo "<option value=\"P\" selected>Addtion</option>
                                                            <option value=\"N\">Deduction</option>";
                                                     }
                                                     elseif($row->party_type=='N'){
                                                      echo "<option value=\"P\">Addtion</option>
                                                            <option value=\"N\" selected>Deduction</option>";
                                                     }
                                             echo "</select>
                                                 </div>

                                                 <button class=\"btn btn-primary\">Save Particular</button>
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

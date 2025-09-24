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
                    <h1 class="page-header">Bid List</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Bid List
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
                                        <th>User</th>
                                        <th>Party Freight</th>
                                        <th>Advance</th>
                                        <th>Driver Name</th>
                                        <th>Driver No</th>
                                        <th>Truck No</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                      $sl=1;
                                      foreach($query->result() as $row){
                                        $styl="";
                                        if($row->status==0){
                                        $sta="Not Selected";
                                        }
                                        elseif($row->status==1){
                                        $sta="Selected";
                                        }
                                        elseif($row->status==2){
                                        $sta="Details Submied";
                                        }
                                        elseif($row->status==3){
                                        $sta="Accepted";
                                        }
                                        elseif($row->status==4){
                                        $sta="Declined";
                                        }
                                        elseif($row->status==5){
                                        $sta="Get Entry Done";
                                        }
                                        elseif($row->status==6){
                                        $sta="Truck Verification Done";
                                        }
                                        elseif($row->status==7){
                                        $sta="Shifted To Booking";
                                        }
                                        echo "<tr style=\"$styl\">
                                               <td style=\"display:none;\">$sl</td>
                                               <td>".$row->transporter_name."</td>
                                               <td>".$row->party_freight."</td>
                                               <td>".$row->advance."</td>
                                               <td>".$row->driver_name."</td>
                                               <td>".$row->driver_no."</td>
                                               <td>".$row->truck_no."</td>
                                               <td>$sta</td>
                                               <td>";
                                               if($row->status==0){
                                               echo "<a href=\"".base_url()."Transport/bid_list/".$row->advt_id."/select/".$row->sl."\" target=\"_BLANK\"><button class=\"btn btn-info\"  >Select Bid</button></a>";
                                               }
                                               if($row->status==2){
                                               echo "<a href=\"".base_url()."Transport/bid_list/".$row->advt_id."/accept/".$row->sl."\" target=\"_BLANK\"><button class=\"btn btn-success\"  >Accept Bid</button></a>&nbsp;";
                                               echo "<a href=\"".base_url()."Transport/bid_list/".$row->advt_id."/reject/".$row->sl."\" target=\"_BLANK\"><button class=\"btn btn-danger\"  >Decline Bid</button></a>";
                                               }
                                         echo "</td>
                                             </tr>";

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

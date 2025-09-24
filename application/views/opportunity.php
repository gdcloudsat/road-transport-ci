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
    <script>
    function set_edit_option(id,name,client,client_address,client_contact,client_mail,notice,state,ad_source,ad_source_detail,date_submit,mode,sector,fnction,att,bid_sec,bid_ad,added_by,team)
    {

     document.getElementById("ten_id").innerHTML=id;
     document.getElementById("name").innerHTML=name;
     document.getElementById("client").innerHTML=client;
     document.getElementById("client_address").innerHTML=escape(client_address);
     document.getElementById("client_contact").innerHTML=client_contact;
     document.getElementById("client_mail").innerHTML=client_mail;
     document.getElementById("notice").innerHTML=notice;
     document.getElementById("state").innerHTML=state;
     document.getElementById("ad_source").innerHTML=ad_source;
     document.getElementById("ad_source_detail").innerHTML=ad_source_detail;
     document.getElementById("date_submit").innerHTML=date_submit;
     document.getElementById("mode").innerHTML=mode;
     document.getElementById("sector").innerHTML=sector;
     document.getElementById("fnction").innerHTML=fnction;
     
     document.getElementById("bid_sec").innerHTML=bid_sec;

     document.getElementById("bid_ad").innerHTML=bid_ad;
     document.getElementById("added_by").innerHTML=added_by;
     document.getElementById("team").innerHTML=team;

     if(att!='')
     {
     document.getElementById("document").innerHTML="<a href='<?php echo base_url(); ?>uploads/"+att+"' class='btn btn-info' download> <i class='fa fa-download'></i> Download</a>";
     }
    }
	function asgn_btn_disabled(val){
		document.getElementById("asgn_btn").disabled = true;
		document.forms["bid_asgn_frm"+val].submit();
	}
	function btn_disabled(val){
		document.getElementById("btn").disabled = true;
		document.forms["bid_frm"+val].submit();
	}
    </script>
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
   <?php
   if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['view']==1)
   {
   ?>
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Business Opportunity</h1>
                </div>
                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                     <?php
                      if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['adding']==1)
                      {
                     ?>
                       <a href="<?php base_url()?>opportunity/add_all_opp"><button type="button" class="btn btn-primary" style="float:right;" >Add New Opportunity</button></a>
                      <?php
                      }
                      ?>
                    <div class="panel panel-default">

                        <div class="panel-heading">
                          Opportunities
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
                                        <th>ID</th>
                                        <th>Tender</th>
                                        <th>Type</th>
                                        <th>Published</th>
                                        <th>Submit On</th>
                                        <th>Mode</th>
                                        <th>State</th>
                                        <th>Bid Advice</th>
                                        <th>Action</th>
                                        <th>Allocation</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    <?php
                                    $sl=1;
                                    foreach ($my_data as $row)
                                    {

                                     if(strtotime($row->date_added.' +48 hours') < strtotime('now'))
                                     {
                                     $clsprp="style=\"background:#dfd;\"";
                                     }
                                     else
                                     {
                                     $clsprp="";
                                     }
									 
                                    foreach($row->notice as $row1)
                                    {
                                    $notice=$row1->name;
									if(strlen($notice) > 8){
										$conty="...";
									}
									else{
										$conty="";
									}
                                    }
                                    $mode="";
                                    foreach($row->mode as $row1)
                                    {
                                    $mode=$row1->name;
                                    }
                                    $state="";
                                    foreach($row->state as $row1)
                                    {
                                    $state=$row1->name;
                                    }
                                    $country="";

                                    foreach($row->countrys as $row1)
                                    {
                                    $country=$row1->name;
                                    }
                                    foreach($row->ad_source as $row1)
                                    {
                                    $ad_source=$row1->name;
                                    }
                                    $added_user="";
                                    foreach($row->user as $row1)
                                    {
                                    $added_user=$row1->first_name;
                                    }
                                    $ad_source_detail="";
                                    foreach($row->ad_source_detail as $row1)
                                    {
                                    $ad_source_detail=$row1->name;
                                    }
                                    foreach($row->sector as $row1)
                                    {
                                    $sector=$row1->name;
                                    }
                                    foreach($row->fnction as $row1)
                                    {
                                    $fnction=$row1->name;
                                    }
                                    $client="";
                                    $client_address='';
                                    $client_contact='';
                                    $client_mail='';
                                    foreach($row->client as $row1)
                                    {

                                    $client=$row1->name;
                                    $client_address='';

                                    $client_contact=$row1->mobile;
                                    $client_mail=$row1->email;

                                    }
                                    $bid_advice="";
                                    $team="";
                                    foreach($row->bid_info as $row1)
                                    {
                                    $bid_advice =$row1->bid_advice;
                                    $team=$row1->team_lead;
                                    }
                                     $att=$row->attachment;
                                    echo "<tr $clsprp>
                                    <td style=\"display:none;\">$sl</td>
                                    <td>".$row->id."</td>
                                    <td style=\"max-width:100px;white-space: nowrap;overflow:hidden;\" title=\"".$row->name."\">".substr($row->name, 0, 10)."...<span style=\"display:none;\">$row->name</span></td>
                                    <td style=\"max-width:100px;white-space: nowrap;overflow:hidden;\" title=\"$notice\">".substr($notice, 0, 8)."$conty</td>
                                    <td style=\"max-width:100px;\">".date("d/m/Y", strtotime($row->date_added))."</td>
                                    <td style=\"max-width:100px;\">".date("d/m/Y", strtotime($row->date_submit))."</td>
                                    <td style=\"max-width:50px;white-space: nowrap;overflow:hidden;\" title=\"".$mode."\">".substr($mode, 0, 8)."...<span style=\"display:none;\">$mode</span></td>
                                    <td style=\"max-width:100px;white-space: nowrap;overflow:hidden;\" title=\"$state\">".substr($state, 0, 10)."...<span style=\"display:none;\">$state</span></td>
                                    <td style=\"max-width:70px;white-space: nowrap;overflow:hidden;\" title=\"".$row->remark."\">".substr($row->remark, 0, 10)."...<span style=\"display:none;\">$row->remark</span></td>
                                    <td style=\"max-width:70px;\">
                                       	<div class=\"btn-group\">
											  <button data-toggle=\"dropdown\" class=\"btn btn-primary dropdown-toggle\">Action <span class=\"caret\"></span></button>
											  <ul class=\"dropdown-menu\">
												<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#viewmodal\" onclick=\"set_edit_option('".$row->id."','".$row->name."','$client','$client_address','$client_contact','$client_mail','$notice','$state $country','$ad_source','$ad_source_detail','".date("d/m/Y", strtotime($row->date_submit))."','$mode','$sector','$fnction','$att','".$row->bid_security."','".$row->remark."','$added_user','$team')\">View</a></li>";
                                           if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['edit']==1)
                                           {
											echo "<li><a href=\"".base_url()."opportunity/edit_opp/".$row->id."\">Edit</a></li>";
										   }
										   if($_SESSION['mis_sutra_user_rankid']==1)
                                           {
											echo "<li><a href=\"".base_url()."opportunity/index/".$row->id."\">Delete</a></li>";
										   }


                                          if($_SESSION['mis_sutra_user_rankid']==1||$_SESSION['mis_sutra_user_rankid']==2)
                                          {
                                            echo "<li class=\"divider\"></li>";
											echo "<li><a href=\"#\" data-toggle=\"modal\" data-target=\"#viewadvicemodal$sl\">Add Bid Advice</a></li>";
                                          }
                                        echo "</ul>
											</div>

                                    </td>
                                    <td class=\"center\">
                                      <div class=\"btn-group tooltip-demo\" id=\"row2\">";
                                if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['assign']==1&&$_SESSION['mis_sutra_user_rankid']>=3)
                                {
                                 echo "<button type=\"button\"  data-placement=\"top\" title=\"Allocation\" class=\"btn btn-info\" data-toggle=\"modal\" data-target=\"#viewallocatemodaluser$sl\" ><i class=\"fa fa-external-link\"></i></button>";
                                }
                                if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['assign']==1&&$_SESSION['mis_sutra_user_rankid']==1||$_SESSION['mis_sutra_user_rankid']==2)
                                {
                                 echo "<button type=\"button\"  data-placement=\"top\" title=\"Allocation\" class=\"btn btn-info mygrpbtp1\" data-toggle=\"modal\" data-target=\"#viewallocatemodal$sl\" ><i class=\"fa fa-external-link\"></i></button>";
                                }

                               if($_SESSION['mis_sutra_user_rankid']==1||$_SESSION['mis_sutra_user_rankid']==2)
                                {
                                echo "<button type=\"button\"   data-placement=\"top\" title=\"Eligible\" class=\"btn btn-danger mygrpbtp2\" data-toggle=\"modal\" data-target=\"#viewelgmodal$sl\" ><i class=\"fa fa-exclamation-circle\"></i></button>";
                                }
                                echo "</div>
                                    </td>
                                    </tr>";
                                        echo " <div style=\"width:80%;margin-left:auto;margin-right:auto;\" class=\"modal fade\" id=\"viewadvicemodal$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div style=\"width:100%;\" class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">View & Add Advice</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"".base_url()."opportunity\" method=\"post\">
                                                 <div class=\"form-group\">
                                                   <label>Advice</label>
                                                   <textarea class=\"form-control\" name=\"advice\" >".$row->remark."</textarea>
                                                   <input type=\"hidden\" name=\"opp_sl\" value=\"".$row->id."\">
                                                 </div>


                                                 <button class=\"btn btn-primary\">Update Advice</button>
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
                                       
                                       
                                        echo " <div class=\"modal fade\" id=\"viewallocatemodaluser$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Select For Bidding</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"".base_url()."opportunity\" name=\"bid_frm$sl\" method=\"post\">
                                                 <div class=\"form-group col-md-12\">
                                                   <input type=\"hidden\" class=\"form-control\" style=\"width:100%;\" name=\"assigning_user\" value=\"".$_SESSION['mis_sutra_user_id']."\">
                                                 </div>
                                                   <input type=\"hidden\" name=\"opp_sl\" value=\"".$row->id."\">
                                                 <div class=\"form-group col-md-12\" style=\"text-align:center;\">
                                                 <button type=\"button\" class=\"btn btn-primary\" id=\"btn\" onclick=\"btn_disabled('$sl')\">Bid for this Opportunity</button>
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
                                       
                                       
                                       
                                       
                                    echo " <div class=\"modal fade\" id=\"viewallocatemodal$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Select For Bidding</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"".base_url()."opportunity\" name=\"bid_asgn_frm$sl\" method=\"post\">
                                                 <div class=\"form-group col-md-12\">
                                                   <label>Please select a Team</label>
                                                   <select class=\"form-control selectbox \" style=\"width:100%;\" name=\"assigning_user\">
													<option  disabled value=\"\" selected >select a Team</option>";
                                                    foreach ($query8->result() as $row8)
                                                    {
                                                        echo "<option value=\"".$row8->user_id."\">".$row8->first_name." ".$row8->last_name."</option>";
                                                    }
                                              echo "</select>

                                                 </div>
                                                   <input type=\"hidden\" name=\"opp_sl\" value=\"".$row->id."\">
                                                 <div class=\"form-group col-md-12\" style=\"text-align:center;\">
                                                 <button class=\"btn btn-primary\" id=\"asgn_btn\" onclick=\"asgn_btn_disabled('$sl')\">Assign</button>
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
                                       
                                       
                                        echo " <div style=\"width:80%;margin-left:auto;margin-right:auto;\" class=\"modal fade\" id=\"viewelgmodal$sl\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div style=\"width:100%;\" class=\"modal-dialog\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">Confirm Action</h4>
                                             </div>
                                             <div class=\"modal-body\">

                                               <form role=\"form\" action=\"".base_url()."opportunity\" method=\"post\">
                                                 <div class=\"form-group\">
                                                   <label>Are you sure to mark this as Not Eligible?</label>

                                                   <input type=\"hidden\" name=\"elg_id\" value=\"".$row->id."\">
                                                 </div>

                                                 <div class=\"form-group col-md-12\">
                                                 <button class=\"btn btn-primary\" name=\"elg\">Yes</button>
                                                 <a href=\"#\" class=\"btn btn-danger\" data-dismiss=\"modal\">No</a>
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
                                       
                                    $sl++;
                                    }

                                     echo " <div class=\"modal fade\" id=\"viewmodal\" tabindex=\"-1\" role=\"dialog\" aria-labelledby=\"myModalLabel\" aria-hidden=\"true\">
                                         <div class=\"modal-dialog modal-lg\">
                                           <div class=\"modal-content\">
                                             <div class=\"modal-header\">
                                               <button type=\"button\" class=\"close\" data-dismiss=\"modal\" aria-hidden=\"true\">&times;</button>
                                               <h4 class=\"modal-title\" id=\"myModalLabel\">View Opportunity</h4>
                                             </div>
                                             <div class=\"modal-body\">
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Tender ID</div>
                                                <div class=\"col-md-8\" id=\"ten_id\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Tender Name</div>
                                                <div class=\"col-md-8\" id=\"name\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Client Name</div>
                                                <div class=\"col-md-8\" id=\"client\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Client Address</div>
                                                <div class=\"col-md-8\" id=\"client_address\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Client Contact</div>
                                                <div class=\"col-md-8\" id=\"client_contact\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Client Mail Id</div>
                                                <div class=\"col-md-8\" id=\"client_mail\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Notice Type</div>
                                                <div class=\"col-md-8\" id=\"notice\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">State Country</div>
                                                <div class=\"col-md-8\" id=\"state\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Advertisement Source</div>
                                                <div class=\"col-md-8\" id=\"ad_source\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Advertisement Details</div>
                                                <div class=\"col-md-8\" id=\"ad_source_detail\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Date of Submission</div>
                                                <div class=\"col-md-8\" id=\"date_submit\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Submission Mode</div>
                                                <div class=\"col-md-8\" id=\"mode\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Bid Security Amount</div>
                                                <div class=\"col-md-8\" id=\"bid_sec\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Sector</div>
                                                <div class=\"col-md-8\" id=\"sector\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Function</div>
                                                <div class=\"col-md-8\" id=\"fnction\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Bid Advice</div>
                                                <div class=\"col-md-8\" id=\"bid_ad\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Added By</div>
                                                <div class=\"col-md-8\" id=\"added_by\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Team</div>
                                                <div class=\"col-md-8\" id=\"team\"></div>
                                               </div>
                                               <div class=\"row gp\">
                                                <div class=\"col-md-4\">Document</div>";
                                               if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['download']==1)
                                               {
                                               echo "<div class=\"col-md-8\" id=\"document\"></div>";
                                               }
                                               echo "</div>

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
        <?php
       }
       else
       {
        echo "
        <div class=\"row\">
          <div class=\"col-lg-12\">
             <h1 class=\"page-header\">You Are not Authorized to view this page.</h1>
          </div>
        </div>
       ";
       }
       ?>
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

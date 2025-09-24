<!DOCTYPE html>
<html lang="en">

<head><meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

    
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
    function set_edit_option(id,name,address,mobile,mail)
    {

     document.getElementById("client_sl").value=id;

     document.getElementById("edit_client").value=name;
     document.getElementById("edit_address").value=address;
     document.getElementById("edit_mobile").value=mobile;
     document.getElementById("edit_mail").value=mail;
    }
    function advt_type(val)
    {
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
        document.getElementById("advt_dtls_select").innerHTML= xmlhttp.responseText;
        if(val==1)
        {
        $('#add_advt_dtls_btn').attr('data-target','#advtnmodal');
        }
        else
        {
          $('#add_advt_dtls_btn').attr('data-target','#advtwmodal');
        }
        document.getElementById("advt_dtls_select").value="";
        $(document).ready(function() {
	      $(".selectbox").select2();
	     });
      }
      }

      xmlhttp.open("GET","<?php echo base_url(); ?>opportunity/set_advt_dtls/"+val,true);
      xmlhttp.send();
    }
    function set_client()
    {
      client=document.getElementById("client").value;
      address=document.getElementById("address").value;
      mobile=document.getElementById("mobile").value;
      mail=document.getElementById("mail").value;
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
        client_id= xmlhttp.responseText;
        var x = document.getElementById("client_select");
        var option = document.createElement("option");
        option.value = client_id;
        option.innerHTML = client;
        option.id = client;
        x.appendChild(option);
       document.getElementById(client).selected=true;
       $(document).ready(function() {
	      $(".selectbox").select2();
	     });
      }
      }
      xmlhttp.open("GET","<?php echo base_url(); ?>opportunity/add_client/"+client+"/"+address+"/"+mobile+"/"+mail,true);
      xmlhttp.send();
    }
    
    
    function set_newspaper()
    {
      newspaper=document.getElementById("newspaper").value;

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
        newspaper_id= xmlhttp.responseText;
        var x = document.getElementById("advt_dtls_select");
        var option = document.createElement("option");
        option.value = newspaper_id;
        option.innerHTML = newspaper;
        x.appendChild(option);
        document.getElementById("advt_dtls_select").value=newspaper_id;
         $(document).ready(function() {
	      $(".selectbox").select2();
	     });
      }
      }
      xmlhttp.open("GET","<?php echo base_url(); ?>opportunity/add_newspaper/"+newspaper,true);
      xmlhttp.send();
    }
    
    
    function set_website()
    {
      website=document.getElementById("website").value+".";
      website=website.replace("http://", "");
      website=website.replace("https://", "");
	  website1=document.getElementById("website").value;
      //alert("entry to function");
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
		//alert(xmlhttp.status);
      if (xmlhttp.readyState==4 && xmlhttp.status==200)
      {
        //alert(xmlhttp.responseText);
        website_id= xmlhttp.responseText;
        var x = document.getElementById("advt_dtls_select");
        var option = document.createElement("option");
        option.value = website_id;
        option.innerHTML = website1;
        x.appendChild(option);
        document.getElementById("advt_dtls_select").value=website_id;
         $(document).ready(function() {
	      $(".selectbox").select2();
	     });
      }
      }
	  //alert("<?php echo base_url(); ?>opportunity/add_website/"+encodeURIComponent(website));
      xmlhttp.open("GET","<?php echo base_url(); ?>opportunity/add_website/"+website,true);
      xmlhttp.send();
    }
    function set_state(val)
    {
		 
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
		//alert(xmlhttp.responseText); 
      document.getElementById("state_select").innerHTML = xmlhttp.responseText;
	  document.getElementById("state_select").value="";
      }
      }
      xmlhttp.open("GET","<?php echo base_url();?>opportunity/add_state/"+val,true);
      xmlhttp.send();
     /*if(val!=101)
     {
      document.getElementById("state_select").disabled=true;
     }
     else
     {
      document.getElementById("state_select").disabled=false;
     }*/
    }
    function open_client()
    {
     var myWindow = window.open("<?php echo base_url(); ?>opportunity/client_list", "myWindow", "width=1100,height=700");

    }
    </script>
    <style>
    select:required:invalid {
    color: #999;
    }
    option[value=””][disabled] {
    display: none;
    }
    option {
    color: #000;
    }
    </style>
</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
   <?php $this->load->view('head');?>

   <div id="page-wrapper">
   <?php
   if($_SESSION['mis_sutra_user_perm']['Businessopportunity']['adding']==1)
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

                    <div class="panel panel-default">

                        <div class="panel-heading">
                            Add Business Opportunities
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
                            <div class="modal fade" id="clientmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add New Client</h4>
                                        </div>
                                        <div class="modal-body">

                                          <?php
                                               foreach ($query8->result() as $row8)
                                               {
                                                echo "<div class=\"row\">";
                                                echo "<div class=\"col-md-3\">".$row8->name."</div>";
                                                echo "<div class=\"col-md-3\">".$row8->address."</div>";
                                                echo "<div class=\"col-md-3\">".$row8->mobile."</div>";
                                                echo "<div class=\"col-md-3\"></div>";
                                               // echo "<option value=\"".$row8->client_id."\">".$row8->name." ".$row8->address." ".$row8->mobile."</option>";
                                                echo "</div>";
                                               }
                                          ?>
                                          <div class="form-group">
                                            <label>Client Name</label>
                                            <input class="form-control" id="client" maxlength="200" required>
                                          </div>
                                          <div class="form-group">
                                            <label>Client Address</label>
                                            <textarea class="form-control" id="address"></textarea>
                                          </div>
                                          <div class="form-group">
                                            <label>Client Contact</label>
                                            <input class="form-control" id="mobile" maxlength="10">
                                          </div>
                                          <div class="form-group">
                                            <label>Client Mail</label>
                                            <input class="form-control" id="mail" maxlength="100">
                                          </div>
                                          <div class="form-group md-col-12" style="text-align:center;">
                                            <button class="btn btn-primary" onclick="set_client()" data-dismiss="modal">Add Client</button>
                                          </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            
                            
                            
                             <div class="modal fade" id="advtnmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add New Newspaper</h4>
                                        </div>
                                        <div class="modal-body">
                                          <div class="form-group">
                                            <label>Newspaper</label>
                                            <input class="form-control" id="newspaper" maxlength="30" required>
                                          </div>
                                          <div class="form-group md-col-12" style="text-align:center;">
                                            <button class="btn btn-primary" onclick="set_newspaper()" data-dismiss="modal">Add Newspaper</button>
                                          </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            
                            
                             <div class="modal fade" id="advtwmodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add New Website</h4>
                                        </div>
                                        <div class="modal-body">
                                          <div class="form-group">
                                            <label>Website (remove http:// or https:// from URL)</label>
                                            <input class="form-control" id="website" maxlength="30" required>
                                          </div>
                                          <div class="form-group md-col-12" style="text-align:center;">
                                            <button class="btn btn-primary" onclick="set_website()" data-dismiss="modal">Add Website</button>
                                          </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>
                                <!-- /.modal-dialog -->
                            </div>
                            
                            
                            <form role="form" action="<?php echo base_url(); ?>opportunity" method="post" enctype="multipart/form-data">
                                          <div class="form-group col-md-6">
                                            <label>Tender <span style="color:#f00;">*</span></label>
                                            <input class="form-control" name="adtender"  autocomplete="off" value="" placeholder="Name" required>
                                          </div>

                                          <div class="form-group col-md-6">
                                            <label>Client <span style="color:#f00;">*</span></label>
                                            <br/>
                                            <input style="float:left;width:90%;" class="form-control" id="client_name" name="client_name"  required disabled/>
                                            <input type="hidden" id="client_id" name="client_id" maxlength="30" required/>
                                            <button type="button" style="float:right;" data-dir="tooltip" data-placement="top" title="Add Client" class="btn btn-warning" onclick="open_client()"><i class="fa fa-plus"></i></button>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Type <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" name="notice" maxlength="30" required>
                                              <option value="" disabled selected>Select Type</option>
                                              <?php
                                               foreach ($query2->result() as $row2)
                                               {
                                                echo "<option value=\"".$row2->notice_id."\">".$row2->name."</option>";
                                                }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Country <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" name="country" onchange="set_state(this.value)" maxlength="30" required>
                                            <option disabled selected>Select Country</option>
                                              <?php
                                               foreach ($query->result() as $row)
                                               {
                                                echo "<option value=\"".$row->country_id."\">".$row->name."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>State </label>
                                            <select class="form-control selectbox" name="state" id="state_select" maxlength="30">
                                            <option value="" disabled selected>Select State</option>
                                              <?php
                                               /*foreach ($query1->result() as $row1)
                                               {
                                                echo "<option value=\"".$row1->state_id."\">".$row1->name."</option>";
                                               }*/
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Place of advertisement <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" name="place_add" onchange="advt_type(this.value)" maxlength="30" required>
                                            <option disabled selected value="">Select Place of Advertisement</option>
                                              <?php
                                                echo "<option value=\"1\">Newspaper</option>
                                                      <option value=\"2\">Website</option>";
                                              ?>
                                            </select>
                                          </div>

                                          <div class="form-group col-md-6" id="advt_dtls_div">
                                            <label>Advertisement Details <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" style="width:90%;" id="advt_dtls_select" name="ad_source_dtls" maxlength="30" required>
                                            <option disabled selected>Select Advertisement Details</option>
                                            </select>
                                            <button type="button" id="add_advt_dtls_btn" style="float:right;" data-dir="tooltip" data-placement="top" title="Add Advertisement" class="btn btn-warning" data-toggle="modal" data-target="#advtmodal"><i class="fa fa-plus"></i></button>
                                          </div>


                                          <div class="form-group col-md-6">
                                            <label>Amount (Rs.) <span style="color:#f00;">*</span></label>
                                            <input class="form-control" name="bid_security" autocomplete="off" placeholder="EMD/Bid Security (Rs.)" maxlength="30" value="" required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Submission Date <span style="color:#f00;">*</span></label>
                                            <input type="date" min="<?php echo date('Y-m-d')?>" class="form-control" name="sub_date" value="" maxlength="30" required>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Submission mode <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" name="mode" maxlength="30" required>
                                            <option disabled selected>Select Mode</option>
                                              <?php
                                               foreach ($query3->result() as $row3)
                                               {
                                                echo "<option value=\"".$row3->mode_id."\">".$row3->name."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Sector <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" name="sector" maxlength="30" required>
                                            <option disabled selected>Select Sector</option>
                                              <?php
                                               foreach ($query4->result() as $row4)
                                               {
                                                echo "<option value=\"".$row4->sector_id."\">".$row4->name."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Function <span style="color:#f00;">*</span></label>
                                            <select class="form-control selectbox" name="fnction" maxlength="30" required>
                                            <option disabled selected>Select Function</option>
                                              <?php
                                               foreach ($query5->result() as $row5)
                                               {
                                                echo "<option value=\"".$row5->function_id."\">".$row5->name."</option>";
                                               }
                                              ?>
                                            </select>
                                          </div>
                                          <div class="form-group col-md-6">
                                            <label>Attachment <span style="color:#f00;">*</span></label>
                                            <input type="file" class="form-control" name="attach" required>

                                          </div>


                                          <div class="form-group col-md-12" style="text-align:center;">
                                          <button class="btn btn-primary">Add Opportunity</button>
                                          </div>
                            </form>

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

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <script>
window.onload = function () {

var chart = new CanvasJS.Chart("chartContainer", {
	animationEnabled: true,
	title:{
		text: ""
	},
	axisY: {
		title: "",
		titleFontColor: "#4F81BC",
		lineColor: "#4F81BC",
		labelFontColor: "#4F81BC",
		tickColor: "#4F81BC"
	},
	axisY2: {
		title: "",
		titleFontColor: "#C0504E",
		lineColor: "#C0504E",
		labelFontColor: "#C0504E",
		tickColor: "#C0504E"
	},
	toolTip: {
		shared: true
	},
	legend: {
		cursor:"pointer",
		itemclick: toggleDataSeries
	},
	data: [{
		type: "column",
		name: "Balance",
		legendText: "Pending Payment",
		showInLegend: true,
		dataPoints:[
           <?php echo $chrt_str;?>
		]
	}]
});
chart.render();

function toggleDataSeries(e) {
	if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
		e.dataSeries.visible = false;
	}
	else {
		e.dataSeries.visible = true;
	}
	chart.render();
}

}
</script>
     <style>
     .bold_text{
      font-weight:bold;

     }
     .patch_data{
      margin-top:10px;
      margin-left:40px;
      margin-right:40px;
      color:#fff;
      padding-top:10px;
     }
     .bck_color_orange{
      background:linear-gradient(to right, #DA5B25 0%, #DF7344 100%);
      border-radius:4px;
     }
     .bck_color_green{
      background:linear-gradient(to right, #31A657 0%, #4ACA74 100%);
      border-radius:3px;
     }
     .bck_color_blue{
      background:linear-gradient(to right, #1461B6 0%, #1A78E1 100%);
      border-radius:4px;
     }
     .bck_color_light_blue{
      background:linear-gradient(to right, #0aa 0%, #0cc 100%);
      border-radius:4px;
     }
     .bck_color_light_purp{
      background:linear-gradient(to right, #7B1EC8 0%, #9639E1 100%);
      border-radius:4px;
     }
     .bck_color_light_ylw{
      background:linear-gradient(to right, #B17925 0%, #D3912C 100%);
      border-radius:4px;
     }
     .bck_color_light_clr1{
      background:linear-gradient(to right, #ca5670 0%, #ca5670 100%);
      border-radius:4px;
     }
     #notification_data td{
      padding:5px;
      border:1px solid #000;
      border-radius:3px;
     }
     #notification_data th{
      padding:5px;
      border:1px solid #000;
      border-radius:5px;
     }
     </style>
     <?php $this->load->view('header');?>


</head>

<body>
    <div id="wrapper">

        <!-- Navigation -->
        <?php $this->load->view('head');?>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Change Password</h1>
                </div>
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
                <form action="" method="post">
                <div class="col-lg-12 bold_text">
                   <div class="form-group col-lg-12">
                      <label>Old Password</label>
                      <input type="password" class="form-control" name="opass"/>
                   </div>
                   <div class="form-group col-lg-12">
                      <label>New Password</label>
                      <input type="password" class="form-control" name="npass"/>
                   </div>
                   <div class="form-group col-lg-12">
                      <label>Confirm Password</label>
                      <input type="password" class="form-control" name="cpass"/>
                   </div>
                   <div class="form-group col-lg-12">
                      <button class="btn btn-info" >Change Password</button>
                   </div>
                </div>
                </form>
            </div>
        </div>
    </div>
    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>





   <?php $this->load->view('foot');?>

</body>

</html>

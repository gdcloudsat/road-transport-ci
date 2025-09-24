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
    <?php
     if(isset($fuel_price_update)&&$fuel_price_update==0){
     ?>
     <div class="row" style="margin-top:300px;">
       <div class="col-lg-4"></div>
       <div class="col-lg-4">
         <form action="" method="post">
         <div class="form-group">
            <label>Fuel Price</label>
            <input type="text" class="form-control" name="fuel_price"  required>
            <small>Please Update Fuel Price To Continue To Dashboard</small>
         </div>
         <div class="form-group">
            <button class="btn btn-primary">Update Price</button>
         </div>
         </form>
       </div>
     </div>
     <?php
     }
     else{
    ?>
    <div id="wrapper">

        <!-- Navigation -->
        <?php $this->load->view('head');?>
        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12">
                    <h1 class="page-header">Dashboard</h1>
                </div>
                <div class="col-lg-12 bold_text">
                    <div class="col-lg-9 ">For The month of <?php echo date('M');?></div>
                    <div class="col-lg-3">Today <?php echo date('d-m-Y');?></div>
                </div>
                <div class="col-lg-6">
                <?php
                if(isset($q_att)){
                ?>
                <div class="col-lg-12" style="margin-top:20px;">
                   <table style="width:100%;" id="notification_data">
                       <tr>
                          <th colspan="13" style="text-align:center">Absent Report For Date <?php echo date('d-m-Y');?></th>
                       </tr>
                       <tr>
                          <th>Sl</th>
                          <th>Name</th>
                          <th>Status</th>

                       </tr>
                       <?php
                       $sl=1;
                       foreach($q_att->result() as $row_att){

                       ?>
                       <tr>
                          <td><?php echo $sl;?></td>
                          <td><?php echo $row_att->emp_name;?></td>
                          <td>Absent</td>

                       </tr>
                       <?php

                       $sl++;

                       }
                       if($sl==0){
                       echo "<tr><td style=\"color:#f00;font-weight:bold;\">No Attendance Done For Today</td></tr>";
                       }
                       ?>


                   </table>
                </div>
                <?php
                }
                ?>
                </div>
                <?php
                if(isset($q_not)||isset($q_not1)){
                ?>
                <div class="col-lg-6" style="margin-top:20px;">
                   <table style="width:100%;" id="notification_data">
                       <tr>
                          <th>Sl</th>
                          <th>Notification Details</th>
                       </tr>
                       <?php
                       $sl=1;
                       foreach($q_not->result() as $row_not){
                       ?>
                       <tr>
                          <td><?php echo $sl;?></td>
                          <td style="color:#f00;font-weight:bold;"><?php echo $row_not->info;?> will be expire on <?php echo $row_not->valid_upto;?></td>
                       </tr>
                       <?php
                       $sl++;
                       }
                       foreach($q_not1->result() as $row_not1){
                       ?>
                       <tr>
                          <td><?php echo $sl;?></td>
                          <td style="color:#f00;font-weight:bold;">Emi Payment Pening of amount <?php echo $row_not1->emi_amount;?>. Date: <?php echo $row_not1->emi_date;?></td>
                       </tr>
                       <?php
                       $sl++;
                       }
                       ?>

                   </table>
                </div>
                <?php
                }
                ?>
                <?php
                if(isset($query)){
                ?>
                <div class="col-lg-12" style="margin-top:20px;">
                   <table style="width:100%;" id="notification_data">
                       <tr>
                          <th colspan="13" style="text-align:center">Branch Report For Date <?php echo date('d-m-Y');?></th>
                       </tr>
                       <tr>
                          <th>Sl</th>
                          <th>Branch</th>
                          <th>Cash Transfer</th>
                          <th>Booking</th>
                          <th>Follow Up</th>
                          <th>Company Freight</th>
                          <th>Party Freight</th>
                          <th>Party Advance</th>
                          <th>Own V Exp</th>
                          <th>
                          <?php
                          if($_SESSION['mangala_user_type']=="admin"&&$_SESSION['mangala_user_type']=="superadmin"){
                          ?>
                          Profit/Loss
                          <?php
                          }
                          else{
                          echo "Expences";
                          }
                          ?>
                          </th>

                          <th>Closing</th>
                       </tr>
                       <?php
                       $sl=1;
                       foreach($query->result() as $row){
                       ?>
                       <tr>
                          <td><?php echo $sl;?></td>
                          <td><?php echo $row->branch;?></td>
                          <td><?php echo $row->cash_transfer;?></td>
                          <td><?php echo $row->booking;?></td>
                          <td><?php echo $row->followup;?></td>
                          <td><?php echo $row->companyfreight_sum;?></td>
                          <td><?php echo $row->party_freight_sum;?></td>
                          <td><?php echo $row->party_adv;?></td>
                          <td><?php echo $row->own_v_exp;?></td>
                          <td><?php
                          if($_SESSION['mangala_user_type']=="admin"&&$_SESSION['mangala_user_type']=="superadmin"){
                          echo $row->pl;
                          }
                          else{
                           echo $row->cash_transfer-$row->closing;
                          }
                          ?>

                          </td>

                          <td><?php echo $row->closing;?></td>
                       </tr>
                       <?php
                       $sl++;
                       }
                       ?>


                   </table>
                </div>
                <?php
                }
                ?>
                <div class="col-lg-6">
                <?php
                if(isset($q_party)){
                ?>
                <div class="col-lg-12" style="margin-top:20px;">
                   <table style="width:100%;" id="notification_data">
                       <tr>
                          <th colspan="13" style="text-align:center">Party Invoice Report</th>
                       </tr>
                       <tr>
                          <th>Sl</th>
                          <th>Name</th>
                          <th>Amount</th>
                          <th>Bill Date</th>

                       </tr>
                       <?php
                       $sl=1;
                       foreach($q_party->result() as $row_party){
                       if($row_party->date_diff>15){
                        $clr="color:#a00;";
                       }
                       else{
                        $clr="color:#000;";
                       }
                       ?>
                       <tr style="<?php echo $clr;?>">
                          <td><?php echo $sl;?></td>
                          <td><?php echo $row_party->party_name;?></td>
                          <td><?php echo $row_party->ttl_amt;?></td>
                          <td><?php echo $row_party->inv_date;?></td>

                       </tr>
                       <?php
                       
                       $sl++;
                       //}
                       }
                       ?>


                   </table>
                </div>
                <?php
                }
                ?>
                </div>
                <div class="col-lg-6">
                <?php
                if(isset($q_company)){
                ?>
                <div class="col-lg-12" style="margin-top:20px;">
                   <table style="width:100%;" id="notification_data">
                       <tr>
                          <th colspan="13" style="text-align:center">Company Invoice Report</th>
                       </tr>
                       <tr>
                          <th>Sl</th>
                          <th>Name</th>
                          <th>Amount</th>
                          <th>Bill Date</th>

                       </tr>
                       <?php
                       $sl=1;
                       foreach($q_company->result() as $row_company){
                       if($row_company->date_diff>15){
                        $clr="color:#a00;";
                       }
                       else{
                        $clr="color:#000;";
                       }
                       ?>
                       <tr style="<?php echo $clr;?>">
                          <td><?php echo $sl;?></td>
                          <td><?php echo $row_company->company_name;?></td>
                          <td><?php echo $row_company->ttl_amt;?></td>
                          <td><?php echo $row_company->anx_date;?></td>

                       </tr>
                       <?php

                       $sl++;

                       }
                       ?>


                   </table>
                </div>
                <?php
                }
                ?>
                </div>
                <div style="clear:both;"></div>

                <div class="col-lg-12" style="margin-top:20px;">
                   <div id="chartContainer" style="height: 370px; width: 100%;"></div>
                </div>

                <!-- /.col-lg-12 -->
            </div>
            <!-- /.row -->
        </div>
    </div>
    <?php
    }
    ?>
    <script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>





   <?php $this->load->view('foot');?>

</body>

</html>

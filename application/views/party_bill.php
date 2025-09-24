
<html>
<head>
<style>
div.b128{
 border-left: 1px black solid;
 height: 30px;
}
</style>
<style>
body{
  color:#0080FF;
  font-family:Calibri;
  font-size:13px;
}
 td{
 color:#0080FF;
 border:1px solid #000;
 font-size:13px;
}
span{
 color:#000;
 font-weight:bold;
}
.hd{
 font-weight:bold;
}
p{
 margin:0px;
}
</style>
</head>
<body>
<?php


////Define Function
function bar128($text) { // Part 1, make list of widths
 $char128asc=' !"#$%&\'()*+,-./0123456789:;<=>?@ABCDEFGHIJKLMNOPQRSTUVWXYZ[\]^_`abcdefghijklmnopqrstuvwxyz{|}~';
 $char128wid = array(
 '212222','222122','222221','121223','121322','131222','122213','122312','132212','221213', // 0-9
 '221312','231212','112232','122132','122231','113222','123122','123221','223211','221132', // 10-19
 '221231','213212','223112','312131','311222','321122','321221','312212','322112','322211', // 20-29
 '212123','212321','232121','111323','131123','131321','112313','132113','132311','211313', // 30-39
 '231113','231311','112133','112331','132131','113123','113321','133121','313121','211331', // 40-49
 '231131','213113','213311','213131','311123','311321','331121','312113','312311','332111', // 50-59
 '314111','221411','431111','111224','111422','121124','121421','141122','141221','112214', // 60-69
 '112412','122114','122411','142112','142211','241211','221114','413111','241112','134111', // 70-79
 '111242','121142','121241','114212','124112','124211','411212','421112','421211','212141', // 80-89
 '214121','412121','111143','111341','131141','114113','114311','411113','411311','113141', // 90-99
 '114131','311141','411131','211412','211214','211232','23311120' ); // 100-106
 $w = $char128wid[$sum = 104]; // START symbol
 $onChar=1;
 for($x=0;$x<strlen($text);$x++) // GO THRU TEXT GET LETTERS
 if (!( ($pos = strpos($char128asc,$text[$x])) === false )){ // SKIP NOT FOUND CHARS
 $w.= $char128wid[$pos];
 $sum += $onChar++ * $pos;
 }
 $w.= $char128wid[ $sum % 103 ].$char128wid[106]; //Check Code, then END
 //Part 2, Write rows
 $html="";
 for($x=0;$x<strlen($w);$x+=2) // code 128 widths: black border, then white space
 $html .= "<div class=\"b128\" style=\"float:left;border-left-width:{$w[$x]};width:{$w[$x+1]}\"></div>";
 return "$html";
}


foreach($query->result() as $row){
foreach($query1->result() as $row1){

$ttl_qty=0;
$ttl_wgt=0;
foreach($query2->result() as $row2){
if($row2->lr_id==$row->id){
$ttl_qty=$ttl_qty+$row2->quntity;
$ttl_wgt=$ttl_wgt+$row2->weight;
}}

?>
<table style="width:100%;">
 <tr>
   <td style="color:#0080FF;width:25%;">
      <div style="text-align:center;float:left;">
             <img src="<?php echo base_url();?>images/Logo.png" style="height: 30px;">
             <p class="hd">MAAMANGALA TRANSPORT</p>
             <p>2907,Budhanagar,Bhubaneswar-751006</p>
             <p>9777169169,9583504608</p>
             <p>GSTIN: 21AAUFM7632A1ZG</p>
      </div>
      <div style="text-align:center;float:right;">
              <?php echo bar128(stripcslashes($row->lr_no));?>
      </div>


   </td>
   <td style=";color:#0080FF;text-align:center;">
      <div style="text-align:center;float:left;">
             <img src="<?php echo base_url();?>images/Logo.png" style="height: 30px;">
             <p class="hd">MAAMANGALA TRANSPORT</p>
             <p>2907,Budhanagar,Bhubaneswar-751006</p>
             <p>9777169169,9583504608</p>
             <p>GSTIN: 21AAUFM7632A1ZG</p>
      </div>
      <div style="text-align:center;float:right;">
              <?php echo bar128(stripcslashes($row->lr_no));?>
      </div>
   </td>
 </tr>
 <tr>
   <td>
     <table style="width:100%;">
        <tr>
          <td>Date</td>
          <td colspan="2"><span><?php echo $row1->lr_date;?></span></td>

          <td>Lr No</td>
          <td><span><?php echo $row->lr_no;?> </span></td>
        </tr>
        <tr>
          <td>From</td>
          <td colspan="2"><span><?php echo $row1->loading_str;?></span></td>
          <td>To</td>
          <td><span><?php echo $row->unloading_point;?></span></td>
        </tr>
        <tr>
          <td colspan="2" rowspan="2">Truck No</td>
          <td rowspan="2"><span>
                          <?php
                           if($row1->own_party_truck==1){
                            echo $row1->own_truck_data;
                           }
                           else{
                            echo $row1->party_truck_number;
                           }
                          ?>
                          </span></td>
          <td>Fright</td>
          <td><span><?php if($row1->own_party_truck==2){echo $row1->party_freight;}?></span></td>
        </tr>
        <tr>
          <td>Adv</td>
          <td><span><?php if($row1->own_party_truck==2){echo $row1->advance;}?></span></td>
        </tr>
        <tr>
          <td colspan="2">Shipment No</td>
          <td><span><?php echo $row1->shipment_no;?></span></td>
          <td>Bal</td>
          <td><span><?php if($row1->own_party_truck==2){echo $row1->party_freight-$row1->advance;}?></span></td>
        </tr>
        <tr>
          <td colspan="2">Truck Type</td>
          <td><span><?php echo $row1->truck_type_data;?></span></td>
          <td colspan="2">Driver Name</td>
        </tr>
        <tr>
          <td colspan="2">OUM</td>
          <td><span></span></td>
          <td colspan="2"><span><?php echo $row1->driver_name;?></span></td>
        </tr>
        <tr>
          <td colspan="2">Qty</td>
          <td><span><?php echo $ttl_qty;?></span></td>
          <td colspan="2">Driver Mob No.</td>
        </tr>
        <tr>
          <td colspan="2">Weight</td>
          <td><span><?php echo $ttl_wgt;?></span></td>
          <td colspan="2"><span><?php echo $row1->driver_number;?></span></td>
        </tr>
        <tr>
          <td colspan="3">Transporter's Name</td>
          <td colspan="2">Driver's Signature</td>
        </tr>
        <tr>
          <td colspan="3"><span><?php echo $row1->party_name;?>&nbsp;</span></td>
          <td colspan="2"></td>
        </tr>
        <tr>
          <td colspan="2">Running Adv</td>
          <td><span><?php if($row1->own_party_truck==1){echo $row1->own_handling_charge+$row1->refundable_handling;}?></span></td>
          <td colspan="2">Remark</td>
        </tr>
        <tr>
          <td colspan="2">Fuel</td>
          <td><span><?php if($row1->own_party_truck==1){echo $row1->fuel_advance;}?></span></td>
          <td colspan="2" rowspan="3"></td>
        </tr>
        <tr>
          <td colspan="2">Others</td>
          <td><span><?php if($row1->own_party_truck==1){echo $row1->own_exp_charge;}?></span></td>

        </tr>
        <tr>
          <td colspan="2">Total</td>
          <td><span><?php if($row1->own_party_truck==1){echo $row1->own_handling_charge+$row1->refundable_handling+$row1->fuel_advance+$row1->own_exp_charge;}?></span></td>

        </tr>
        <tr>
          <td colspan="5">Declaration: Freight Slip is Compulsory submitted at office at the time of due payment.</td>

        </tr>
     </table>
   </td>
   <td>
      <table style="width:100%;" >
        <tr>
          <td>Address Of Delivery Office</td>
          <td>Booking Office</td>
          <td>&nbsp;</td>
        </tr>
        <tr>
          <td colspan="2">
             <table border="1" width="100%">
               <tr>
                 <td><span><?php echo $row->unloading_point;?></span></td>
                 <td>LR No</td>
                 <td><span><?php echo $row->lr_no;?></span></td>
               </tr>
               <tr>
                 <td>Consignor's Name & Address</td>
                 <td>Date</td>
                 <td><span><?php echo $row1->lr_date;?></span></td>
               </tr>
               <tr>
                 <td><span><?php
                              if($row1->company_name=="ITC LIMITED")
                              {echo "ITC Ltd - Geofast Floor Mill, Hatakarnda";}
                              if($row1->company_name=="TRUCKERS CHANDAKA")
                              {echo "Chandaka -Truckers India, Chandaka";}
                              if($row1->company_name=="TRUCKERS GOVINDPUR")
                              {echo "Govindpur - Truckers India, Govindpur";}
                              if($row1->company_name=="GEF INDIA (P) LTD")
                              {echo "Freedom -Gef India Ltd, Jagatpur";}
                           ?></span></td>
                 <td>CODE</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>Consignee Name & Address</td>
                 <td>FROM</td>
                 <td><span><?php echo $row1->loading_str;?></span></td>
               </tr>
               <tr>
                 <td><span><?php echo $row->unloading_point;?></span></td>
                 <td>TO</td>
                 <td><span><?php echo $row->unloading_point;?></span></td>
               </tr>
             </table>
          </td>
          <td rowspan="2">
             <table border="1" width="100%">
               <tr>
                 <td>Delivery Dt.</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>Delivery Time</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>Invoice No</td>
                 <td><span><?php echo $row1->shipment_no;?></span></td>
               </tr>
               <tr>
                 <td>VAT No</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>G.P. No</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>TO-PAY/PAID</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>To Be Billed</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>MR. No. & DT</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>BILL NO DT</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>INSTRUCTION</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>LORRY Ch No</td>
                 <td>&nbsp;</td>
               </tr>
               <tr>
                 <td>Way Bill Expiry</td>
                 <td><span><?php echo $row1->waybill_no;?></span></td>
               </tr>
               <tr>
                 <td colspan="2">Remark:</td>
               </tr>
             </table>
          </td>

        </tr>
        <tr>
          <td colspan="2">
             <table border="1" width="100%">
               <tr>
                 <td rowspan="2">Package</td>
                 <td rowspan="2">Description</td>
                 <td colspan="2">Weight(SWA)</td>
                 <td rowspan="2">RATE</td>
                 <td colspan="2">Amount</td>
               </tr>
               <tr>
                 <td>Declared</td>
                 <td>Changes</td>
                 <td>Rs.</td>
                 <td>P.</td>
               </tr>
               <?php
               $ttl_amt=0;
               foreach($query2->result() as $row2){
               if($row2->lr_id==$row->id){
               $ttl_amt=$ttl_amt+$row2->amount;
               ?>
               <tr>
                 <td><span><?php echo $row2->quntity;?></span></td>
                 <td><span><?php echo $row2->unit_name;?></span></td>
                 <td><span><?php echo $row2->weight;?></span></td>
                 <td></td>
                 <td><span><?php echo $row2->rate;?></span></td>
                 <td><span><?php echo $row2->amount;?></span></td>
                 <td></td>
               </tr>
               <?php
               }}
               ?>
             </table>
          </td>


        </tr><tr>
          <td colspan="3">
          <table style="width:100%;">
            <tr>
              <td>DECLARED VALUE Rs. <span><?php echo $ttl_amt;?></span></td>
              <td>TRUCK No. <span><?php
                           if($row1->own_party_truck==1){
                            echo $row1->own_truck_data;
                           }
                           else{
                            echo $row1->party_truck_number;
                           }
                          ?></span></td>


              <td>TIT Date <span><?php
              $tit_date = strtotime($row1->lr_date);
              $tit_date = strtotime("+$row->tit day", $tit_date);
              echo date('Y-m-d', $tit_date);
              ?></span></td>
              <td>TYPE <span><?php echo $row1->truck_type_data;?></span></td>
            </tr>
          </table>
          <table style="width:100%;">
            <tr>
              <td>N.B. I / WE have carefully read the conditions of the company stipulated on the Consigne's copy which
are binding on me/us and hereby declare that particulars furnished are correct and correspond to the
entries in our Books of Accounts. It is further noted that above company is not a common carriage
Signature of the Consignor of his Agent For Maa Mangala Transport</td>
              <td style="width:65%;">
                <table style="width:100%;">
                   <tr>
                     <td style="width:20%;">Arrival Date</td>
                     <td style="width:20%;"></td>
                     <td style="width:20%;">Arrival Time</td>
                     <td style="width:20%;"></td>
                     <td style="width:20%;">Unloading Amount</td>
                   </tr>
                   <tr>
                     <td>Unloading Date</td>
                     <td></td>
                     <td>Unloading Time</td>
                     <td></td>
                     <td></td>
                   </tr>
                   <tr>
                     <td colspan="3">Damages/Shortage Qty (CFC/Bags)</td>
                     <td></td>
                     <td></td>
                   </tr>
                   <tr>
                     <td>Remarks</td>
                     <td colspan="4"></td>
                   </tr>
                   <tr>
                     <td colspan="3"><br/>WD Stamp & Signature</td>
                     <td colspan="2"><br/>Signature of Driver</td>
                   </tr>
                </table>
              </td>

            </tr>
            <tr>
              <td><br/>Signature of the Consignor of his Agent</td>
              <td><br/>For Maa Mangala Transport</td>
            </tr>
          </table>
          </td>

        </tr>
      </table>

   </td>
 </tr>
</table>
<br/><br/><br/>
<?php
} }
?>
</body>
</html>

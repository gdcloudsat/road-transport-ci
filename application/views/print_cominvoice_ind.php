<!DOCTYPE html>
<html lang="en">

<head>

        <!-- DataTables CSS -->


    <style>
    body{
     font-family: "Helvetica Neue",Helvetica,Arial,sans-serif;
     font-size:12px;
    }
    p{
     font-weight:bold;
     margin:0px;
    }
    table{
     padding:10px;
    }
    th{
     color:#7571f9;
     text-align:left;
     font-weight:bold;
     font-size:13px;
     padding:5px;
    }
    td{
     padding:5px;
    }
     .gp{
      margin-top:10px;
     }
     .list{
      width:100%;
     }
     .list th{
      border:1px solid #7571f9;
     }
    </style>

</head>

<body>
<?php
if(isset($query)){
foreach($query->result() as $row){
?>
<table style="width:80%;margin-left:auto;margin-right:auto;border:1px solid #7571f9">
  <tr>
    <td style="text-align:right;color:#7571f9;" colspan="2">
        <img src="http://localhost/mangala/assets/images/tlogo.png" style="height: 30px;">
        <p class="hd">MAAMANGALA TRANSPORT</p>
        <p>2907,Budhanagar,Bhubaneswar-751006</p>
        <p>9777169169,9583504608</p>
        <p>GSTIN: 21AAUFM7632A1ZG</p>
    </td>
  </tr>
  <tr>
    <td style="text-align:center;color:#7571f9;" colspan="2">
        <h2>BILL OF SUPPLY</h2>
    </td>
  </tr>
  <tr>
    <td style="text-align:left;color:#7571f9;font-weight:bold;" >
        Invoice No: <?php echo $inv_no;?><br/>
        Invoice Date: <?php echo $row->anx_date;?><br/>
        Reverse Charge (Y/N): Y<br/>
        State: ODISHA
    </td>
    <td style="text-align:right;color:#7571f9;font-weight:bold;" >

        Consignor: AS PER ANNEXURE <br/>
        Vehicle number: As per Annexure <br/>
        Date of Supply: As per Annexure <br/>
        Place of Supply or Origin : ODISHA <br/>
    </td>
  </tr>
  <tr>
    <td style="text-align:center;color:#7571f9;font-weight:bold;" >
       Bill to Party
    </td>
    <td style="text-align:center;color:#7571f9;font-weight:bold;" >
        Consignee
    </td>
  </tr>
  <tr>
    <td style="text-align:left;color:#7571f9;font-weight:bold;" >
       Name: <?php echo $row->company_name;?> <br/>
       Address: C/O TRUCKERS INDIA CHANDAKA, 754005 <br/>
       GSTIN: 21AAACI5950L1ZM <br/>
       State: ODISHA

    </td>
    <td style="text-align:right;color:#7571f9;font-weight:bold;" >
        Name: As per Annexure  <br/>
        Address of Consignee / Delivery : As per Annexure  <br/>
        Place of Supply: As per Annexure   <br/>
        State: Odisha     <br/>

    </td>
  </tr>
  <tr>
    <td colspan="2">
      <table class="list">
        <tr>
          <th>LR No</th>
          <th>LR Date</th>
          <th>Unloading Point</th>
          <th>Shipment No</th>
          <th>Truck Number</th>
          <th>Particular</th>
          <th>Amount</th>
      </tr>
        <?php
        $sl=1;
        if(isset($query1)){
        $final_ttl=0;
        foreach($query1->result() as $row1){
        ?>
      <tr>
        <td><?php echo $row1->lr_str;?></td>
        <td><?php echo $row1->lr_date;?></td>
        <td><?php echo $row1->unloading_point;?></td>
        <td><?php echo $row1->shipment_no;?></td>
        <td><?php echo $row1->party_truck_number;?></td>
        <td><?php echo $row1->particular_name;?></td>
        <td><?php echo $row1->com_inv_amt;?></td>

      </tr>
       <?php
       $final_ttl=$final_ttl+$row1->com_inv_amt;
       $sl++;
       }}
       ?>
       <tr>

        <td colspan="6" style="text-align:center;">Total:</td>

        <td style="color:#7571f9;font-weight:bold;"><?php echo $final_ttl;?></td>
      </tr>
      </table>
    </td>
  </tr>
  <tr><td colspan="2"><br/><br/><br/><br/><div style="font-weight:bold;text-align:center;">This is a system generated invoice. So do not require any signature</div></td></tr>

</table>
<?php
}}
?>

</body>

</html>

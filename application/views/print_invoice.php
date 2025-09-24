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
        <h2>Party Bill</h2>
    </td>
  </tr>
  <tr>
    <td style="text-align:left;color:#7571f9;font-weight:bold;" >
        Invoice No: <?php echo $inv_no;?><br/><br/>
        Invoice Date: <?php echo $row->inv_date;?>
    </td>
    <td style="text-align:right;color:#7571f9;font-weight:bold;" >
        Party Name: <?php echo $row->party_name;?>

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
          <?php
          $i=0;
          foreach($query_parti->result() as $rw){
          echo "<th>".$rw->particular_name."</th>";
          $ttl_ary[$i]=0;
          $i++;
          }
          ?>
          <th>Balance</th>
      </tr>
        <?php
        $sl=1;
        if(isset($query1)){
        $final_ttl=0;
        foreach($query1->result() as $row1){
        $ttl=0;
        ?>
      <tr>
        <td><?php echo $row1->lr_str;?></td>
        <td><?php echo $row1->lr_date;?></td>
        <td><?php echo $row1->unloading_point;?></td>
        <td><?php echo $row1->shipment_no;?></td>
        <td><?php echo $row1->party_truck_number;?></td>
        <?php
        $i=0;
        foreach($query_parti->result() as $rw){
        $particular_name="col".$rw->id;
        $party_type=$rw->party_type;
        if($party_type=='P'){
        $ttl=$ttl+$row1->$particular_name;
        $ttl_ary[$i]=$ttl_ary[$i]+$row1->$particular_name;
        }
        if($party_type=='N'){
        $ttl=$ttl-$row1->$particular_name;
        $ttl_ary[$i]=$ttl_ary[$i]+$row1->$particular_name;
        }
        echo "<td>".$row1->$particular_name."</td>";
        $i++;
        }
        ?>
        <td style="text-align:right;"><?php echo $ttl;?></td>
      </tr>
       <?php
       $final_ttl=$final_ttl+$ttl;
       $sl++;
       }}
       ?>
       <tr>

        <td colspan="5" style="text-align:center;">Total:</td>
        <?php
        $i=0;
        foreach($query_parti->result() as $rw){

        echo "<td>".$ttl_ary[$i]."</td>";
        $i++;
        }
        ?>
        <td style="text-align:right;color:#7571f9;font-weight:bold;"><?php echo $final_ttl;?></td>
      </tr>
      </table>
    </td>
  </tr>
  <tr>
    <td style="text-align:center;color:#7571f9;" colspan="2">
        <h2>Payment Voucher</h2>
    </td>
  </tr>
  <tr>
    <td colspan="2">
      <table class="list">
        <tr>
          <th>Date</th>
          <th>Amount</th>
          <th>Remark</th>
          <th>Transaction Type</th>

      </tr>
        <?php
        $sl=1;
        if(isset($query2)){
        foreach($query2->result() as $row2){
        if($row2->tran_type==1){
         $type="Cash";
        }
        elseif($row2->tran_type==2){
         $type="NEFT/RTGS";
        }
        elseif($row2->tran_type==3){
         $type="Cheque";
        }
        ?>
      <tr>
        <td><?php echo $row2->date;?></td>
        <td><?php echo $row2->amount;?></td>
        <td><?php echo $row2->remark;?></td>
        <td><?php echo $type;?></td>
      </tr>
       <?php
       $sl++;
       }}
       ?>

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

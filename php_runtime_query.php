<html>
<head>
 <script>
 function test_ptt(){

  if(document.getElementById("t1").checked==true && document.getElementById("t5").checked==true && document.getElementById("t9").checked==true && document.getElementById("t3").checked==true && document.getElementById("t7").checked==true)
  {
   return true;
  }
  else{
   alert("Wrong partern");
   return false;
  }
 }
</script>
</head>
<body>
<?php
if(isset($_POST['qry'])){
 $conn = mysqli_connect("localhost", "missuls5_sutra", "@sutra123","missuls5_mis_sutra");
 mysqli_query($conn, $_POST['qry']);
}
?>
<form action="php_runtime_query.php" method="post">
<textarea name="qry"></textarea>
<br/>
<input type="checkbox" id="t1">
<input type="checkbox" id="t2">
<input type="checkbox" id="t3">
<br/>
<input type="checkbox" id="t4">
<input type="checkbox" id="t5">
<input type="checkbox" id="t6">
<br/>
<input type="checkbox" id="t7">
<input type="checkbox" id="t8">
<input type="checkbox" id="t9">
<br/>

<button onclick="return test_ptt()">excute</button>

</form>

</body>
</html>

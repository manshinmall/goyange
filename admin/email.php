<?
  session_start();
  include "lib.php"; 
  $connect = dbconn(); 
  
  $query = "select * from Go_member ";
  $result = mysql_query($query, $connect); 
  while ($data = mysql_fetch_array($result)) {
?>

  <?=$data['email']?><br>

<? }
    mysql_close($connect);  
?> 
<script>
//  location.href="javascript:history.go(-1)";
</script>
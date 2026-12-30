<?php 
  header("Content-Type: text/html; charset=utf-8");
   include "lib/func.php";
   $connect = dbconn();

  if($email) {
    $mail = explode("@",$email);
    $email1 = $mail[0];
    $email2 = $mail[1];
    $where = "where email1 = '$email1' ";
    $alert = "이메일";
  } else if($hp && !$email1) {
    $where = "where hp = '$hp' ";
    $alert = "핸드폰";
  } else {
    $email1 = $email1;
    $email2 = $email2;
    $where = "where email1 = '$email1' ";
    $alert = "이메일";
  }


   $query = "select * from Go_email $where "; 
   $result = mysql_query($query, $connect); 
   $data = mysql_fetch_array($result);

 echo $data[0];
 echo "<br>";
 echo $data['email1'];
 echo "@";
 echo $data['email2'];
// exit;

   if($data[0]) {
?>
<script> 
    alert ("<?=$alert?>중복입니다.");
    location.replace("javascript:history.back(-1)");
</script>
<?php   
   } else {

 $query = "insert into Go_email(cata,email1,email2,hp) 
           values('$cata','$email1','$email2','$hp') ";
 $result = mysql_query($query) or die(mysql_error());

?> 
<script> 
//    location.replace("javascript:history.back(-1)"); 
  location.href='email.php';   
</script>
<?php } ?>

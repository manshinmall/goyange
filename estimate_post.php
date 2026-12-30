<?php
//  session_start();   // 제일 먼저 들어와야 함
   include "lib/func.php";
   $connect = dbconn();

  $regdate = date("Y-m-d H:i:s");
  $query = "insert into Go_estimate (name,hp,email,memo,regdate) 
           values('$name','$hp','$email','$memo','$regdate') ";
  mysql_query($query, $connect); 


    $q = "insert into Go_msg(to_id,from_id,subject,memo,regdate) 
          values('bimchi','비회원','견적문의','$memo','$regdate') ";
    $r = mysql_query($q, $connect);


//이메일보내기
$Name = "Da Duder"; //senders name
$email = "goyange@goyang-e.com"; //senders e-mail adress
$recipient = "bimchi@hanmail.net"; //recipient
$mail_body = "The text for the mail..."; //mail body
$subject = "Subject for reviever"; //subject
$header = "From: ". $Name . " <" . $email . ">\r\n"; //optional headerfields

mail($recipient, $subject, $mail_body, $header); //mail command :)
?>



<script>
  alert ("감사합니다. 최대한 빠른 시간안에 답변드리겠습니다.");
  location.href="estimate_ok.php?cata=<?=$cata?>"
</script>


<?php 
   header("Content-Type: text/html; charset=euc-kr");
   include "../mobile/lib/func.php";
   $connect = dbconn();

   $query = "select * from Go_email where cata='영어학원' and email1 != ''"; 
   $result = mysql_query($query, $connect); 
   while($data = mysql_fetch_array($result)) {
     echo "{$data['email1']}@{$data['email2']},";
   }
?> 



<?php 
   include "lib/func.php"; 
   $connect = dbconn(); 


   exit; 

   $temp = file("zip_singsinghe.txt"); 
   $cnt = count($temp); 

   for($i=0;$i<$cnt;$i++){ 
     $tmp = explode(",",$temp[$i]); 
     $zipcode = $tmp[0]; 
     echo $tmp[0];
     exit;
     $sido = $tmp[1]; 
     $gugun = $tmp[2]; 
     $dong = $tmp[3]; 
     $bunji = $tmp[4]; 

     $query  = "insert into zipcode(zipcode, sido, gugun, dong, bunji) 
                values('$zipcode','$sido','$gugun','$dong','$bunji') "; 
      mysql_query($query, $connect); 

   } 

   echo " 우편번호 DB 추가 완료 ㅡㅡv "; 

?> 

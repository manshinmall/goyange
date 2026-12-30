<?php 
   include "lib/func.php";
   $connect = dbconn(); 


 if($id == "email") {
  $regdate = date("Y-m-d");
  $query = "update Go_email set count_email=count_email+$step, regdate='$regdate' where no='$no' "; 
  mysql_query($query, $connect); 
  }

 if($id == "hp") {
  $regdate = date(" Y-m-d [H:i:s] ");
  $query = "update Go_email set count_hp=count_hp+$step, regdate='$regdate' where no='$no' "; 
  mysql_query($query, $connect); 
  }

?> 
<script> 
    location.href='email.php?id=<?=$id?>&no=<?=$no?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>'; 
	//	location.href='javascript:history.go(-1)'; 
</script> 
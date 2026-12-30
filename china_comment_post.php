<?php 
   session_start();   // 제일 먼저 들어와야 함
   $session_id = session_id(); 

   include "lib/func.php";
   $connect = dbconn();


//  move_uploaded_file($upfile,"./upfile/".$upfile_name);
//  $upfile = $upfile_name;

    $regdate = date("Y-m-d H:i:s");
    $q = "insert into Go_china_comment(name,password,memo,parent,regdate) 
          values('$name','$password','$memo','$parent','$regdate') ";
    $r = mysql_query($q, $connect);

    $query = "update Go_china set comment=comment+1 where no='$parent'" ;
    mysql_query($query, $connect);

    mysql_close($connect); 	
?> 

<script> 
    location.replace('china_view.php?no=<?=$parent?>'); 
</script> 



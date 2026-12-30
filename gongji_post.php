<?php 
   session_start();   // 제일 먼저 들어와야 함
   $session_id = session_id(); 

   include "lib/func.php";
   $connect = dbconn();
?>

<html>
<head>
<script>
<!--

//-->
</script>
</head>


<body>

<?php 
//  move_uploaded_file($upfile,"./upfile/".$upfile_name);
//  $upfile = $upfile_name;

    $regdate = date("Y-m-d H:i:s");
    $cnt = 0 ;
    $count = $cnt + 1 ;
    $q = "insert into Go_gongji(cata,subject,memo,count,regdate) 
          values('$cata','$subject','$memo','$count','$regdate') ";
    $r = mysql_query($q, $connect);

    mysql_close($connect); 	
?> 

<script> 
//    alert ("주문이 접수되었습니다. 감사합니다.");
    location.href='gongji_list.php'; 
</script> 

</body>
</html>


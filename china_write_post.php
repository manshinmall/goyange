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

 if(!$top){
    $query = "select max(top) from Go_china" ;
    $result = mysql_query($query, $connect);
    $data = mysql_fetch_array($result);
    $top = $data[0]+1;
   }

 if($level != 0) { $cata=''; }

    $hit= 0 ;
    $regdate = date("Y-m-d H:i:s");
    $q = "insert into Go_china(name,cata,subject,memo,hit,top,level,regdate) 
          values('$name','$cata','$subject','$memo','$hit','$top','$level','$regdate') ";
    $r = mysql_query($q, $connect);

    mysql_close($connect); 	
?> 

<script> 
//    alert ("주문이 접수되었습니다. 감사합니다.");
    location.href='china_list.php'; 
</script> 

</body>
</html>


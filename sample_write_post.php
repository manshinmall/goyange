<? 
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

<? 
  move_uploaded_file($upfile,"./upfile/".$upfile_name);

  // 파일명 중복 체크
  $q3 = "select * from Go_sample where cata='$cata' ";
  $r3 = mysql_query($q3, $connect); 
  while($d3 = mysql_fetch_array($r3)){

   if($upfile_name == $d3['upfile']) {
?>
<script> 
    alert ("파일명중복!!");
    location.href='javascript:history.back()';
</script> 
<? exit; }
   } // while


//  $regdate = time(); 
//  $regdate = date("Y-m-d h:i:s");
  $upfile = $upfile_name;

  
  if (!$price) {
     $price = '별도문의';
   } else {
     $price = $price ;
   }
  $query = "insert into Go_sample(pum,cata,size1,size2,subject,memo,upfile,link) 
          values('$pum','$cata','$size1','$size2','$subject','$memo','$upfile','$link') ";

	    mysql_query($query, $connect); 

?> 

<? if($cata == "hyunsoo"){ ?>
<script> 
    alert ("등록완료!!");
    location.href='hyunsoo.php'; 
</script> 

<? } else { ?>

<script> 
    alert ("등록완료!!");
    location.href='jundan.php?cata=<?=$cata?>'; 
</script> 
<?}?>


</body>
</html>

<? 
    mysql_close($connect);
?>

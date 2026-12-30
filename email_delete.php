<?php 
   include "lib/func.php";
   $connect = dbconn(); 

// 삭제하기
  $query = "delete from Go_email where no='$no' "; 
  mysql_query($query, $connect);

  mysql_close($connect);
?>

<script> 
    location.href='email.php?id=<?=$id?>&no=<?=$no?>&start=<?=$start?>&Search_Text=<?=$Search_Text?><?=$href?>'; 
	//	location.href='javascript:history.go(-1)'; 
  //  parent.document.location.reload();
</script>
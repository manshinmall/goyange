<? 
session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

  session_start(); 

//   include "lib/func.php";
//   $connect = dbconn();

	$connect = mysql_connect("localhost","bimchi","ut7478") or die(mysql_error());
 	 mysql_select_db("bimchi",$connect);

	$query = "select member_id from Go_member";
	$result = mysql_query($query, $connect);
	$data = mysql_fetch_array($result);

// echo $data[0];
//   echo $_SESSION['member_id'];


// 관리자로 로그인시에만 삭제할 수 있게 하는 페이지
 if ($member_id == "bimchi") { 

  $query = "delete from Go_order_list where no='$no' "; 
   mysql_query($query, $connect); 

    mysql_close($connect);
  } else if ($data[0] == "{$_SESSION['member_id']}") {

  $query = "delete from Go_order_list where no='$no' "; 
   mysql_query($query, $connect); 

  } else {
?>
<script> 
  alert (" 삭제권한이 없습니다.");
  location.href='javascript:history.go(-1);'
</script>
<?
    }
?>

<script> 
      	location.href='myorderlist.php?start=<?=$start?>'; 
</script>



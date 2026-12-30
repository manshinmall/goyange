<!----------- 아이피차단 ----------------->
<?php 
  for ($j=0;$j<=255;$j++) {
  for ($i=0;$i<=255;$i++) {
  $deny_ips = array( 
      "194.8.$j.$i",
      "121.15.$j.$i",
      "222.255.$j.$i",
      "193.53.$j.$i"
      );

  $deny_user = 0;
  if (in_array ($HTTP_SERVER_VARS["REMOTE_ADDR"], $deny_ips)) {
  $deny_user = 1;
  }

  if($deny_user){
     echo("<script>location='http://www.naver.com';</script>");
  exit;
  }
 } }
?>
<!-----------// 아이피차단 ----------------->

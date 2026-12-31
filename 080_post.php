<?php 
if (is_dir('/home/bimchi/www/tmp') && is_writable('/home/bimchi/www/tmp')) @session_save_path('/home/bimchi/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

   session_start();
   $session_id = session_id(); 
  
   include "lib/func.php";
   $connect = dbconn();
?>



<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>

<body>

<?php 
  $regdate = date("Y-m-d H:i:s");
  $jumin = "$jumin1-$jumin2";
  $hp = "$hp1-$hp2-$hp3";
  $query = "insert into Go_080(cata,name,jumin,hp,email,yogum,telecom,maker,model,memo,regdate) 
          values('$cata','$name','$jumin','$hp','$email','$yogum','$telecom','$maker','$model','$memo','$regdate') ";

	    mysql_query($query, $connect); 


$_to = "smoney@paran.com";
$title = " $name 080개통신청 ";

$message = "$name \r\n";
$message .= "$jumin \r\n";
$message .= "$hp \r\n";
$message .= "$yogum \r\n";
$message .= "$telecom \r\n";
$message .= "$maker \r\n";
$message .= "$model \r\n";
$message .= "$memo \r\n";
$message .= "$regdate \r\n";

$from = "$email";
$mailheader = "From:$name <$from>\r\n";
$mailheader .= "Content-type: text/html;charset=utf-8";
mail($_to,$title,$message,$mailheader);

?> 


<script> 
    location.replace("080_post_ok.php"); 
</script> 

</body>
</html>


<?php 
    mysql_close($connect);
?>

<?php
if (is_dir('/home/dallant/www/tmp') && is_writable('/home/dallant/www/tmp')) @session_save_path('/home/dallant/www/tmp');
session_cache_limiter('nocache, must_revalidate');
session_cache_expire('180');

  session_start();   // 제일 먼저 들어와야 함

  header("Content-Type: text/html; charset=utf-8");

   include "lib/func.php";
   $connect = dbconn();

//  $regdate = time(); 
//  $regdate = date("Y-m-d h:i:s");
  move_uploaded_file($upfile,"./upfile/".$upfile_name);
  $upfile = $upfile_name;

  $query = "update Go_sample set
            pum='$pum',
            cata='$cata',
            size1='$size1',
            size2='$size2',
            subject='$subject',
            memo='$memo',
            upfile='$upfile',
            link='$link'
            where no='$no' ";

	mysql_query($query, $connect); 
?>


<?php
    mysql_close($connect);
?>

<script>
//   alert(" 변경사항이 수정되었습니다. ");
    location.href='sample_view.php?no=<?=$no?>' ;
 //    location.href='history.go(-1)';
</script>


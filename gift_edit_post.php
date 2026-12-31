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

 if($upfile || $delok == "ok") {

  move_uploaded_file($upfile,"./upfile_gift/".$upfile_name);
  $upfile = $upfile_name;

  $query = "update Go_gift set
            pum='$pum',
            cata='$cata',
            danjia='$danjia',
            memo='$memo',
            memo2='$memo2',
            memo3='$memo3',
            upfile='$upfile',
            link='$link'
            where no='$no' ";

	mysql_query($query, $connect); 
     @unlink("upfile_gift/$bf_upfile");

} else {

  $query = "update Go_gift set
            pum='$pum',
            cata='$cata',
            size='$size',
            danjia='$danjia',
            memo='$memo',
            memo2='$memo2',
            memo3='$memo3',
            link='$link',
            make='$make'
            where no='$no' ";

	mysql_query($query, $connect); 

}

?>


<?php
    mysql_close($connect);
?>

<?php if($cata == "ja" || $cata == "tissue" || $cata == "post" || $cata == "diary"){?>
<script>
    location.href='<?=$cata?>.php?no=<?=$no?>&cata=<?=$cata?>' ;
</script>
<?php } else if($cata == "tissue_gak"){?>
<script>
    location.href='tissue_gak.php?no=<?=$no?>&cata=<?=$cata?>' ;
</script>
<?php } else {?>
<script>
    location.href='gift_view.php?no=<?=$no?>' ;
</script>
<?php }?>

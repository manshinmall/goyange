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
  if($kind_code == "팜플렛") {
     $size_code = "$size_code / $page p";
     $paper_code = "표지($paper) 속지($paper2)" ;
     $color_code = $coting;
     $qty_code = $shuliang;
   }

  if($cata == "calendar") {

     if($kind_code == '[탁상달력] 세계의도시'){ $add1 = '100'; $add2 = '100'; $add3 = '100'; $add4 = '100'; $add5 = '100';}
     if($kind_code == '[탁상달력] 볼펜꽂이'){ $add1 = '700'; $add2 = '600'; $add3 = '600'; $add4 = '600'; $add5 = '550';}
     if($kind_code == '[탁상달력] 주간캘린더'){ $add1 = '900'; $add2 = '800'; $add3 = '800'; $add4 = '800'; $add5 = '800';}

     $design = '무료';
     $product_num = '1';
     $color_code = '칼라';
     if($qty_code < 50){Error("최소주문수량은 50개이상입니다.");}
     if($qty_code > 49 && $qty_code < 100){$price = $qty_code * (1800 + $add1);}
     if($qty_code > 99 && $qty_code < 300){$price = $qty_code * (1300 + $add2);}
     if($qty_code > 299 && $qty_code < 500){$price = $qty_code * (1050 + $add3);}
     if($qty_code > 499 && $qty_code < 1000){$price = $qty_code * (950 + $add4);}
     if($qty_code > 999){$price = $qty_code * (900 + $add5);}
  }
?>

<?php 
  // upfile 확장자구하기
  $filename = substr($upfile_name,-5); // 뒤에서 5개 문자 뽑아옵니다.
  $fn = explode(".",$filename); // .(dot)으로 구분합니다.
  $upfile_ext = $fn[1]; // .(dot)으로 구분하여 뒤에 확장자를 뽑아옵니다.

  // 해킹차단
  if($upfile_ext == "exe" || $upfile_ext == "php" || $upfile_ext == "dll" || $upfile_ext == "vbs" || $upfile_ext == "php3"){
?>
  <script>
     alert("그림파일(gif,jpg,tif) 및 워드파일(hwp,doc,txt) 등만 첨부하실 수 있습니다.");
     location.replace("javascript:history.back(1)");
  </script>

<?php exit; }
  $reg = time();
  $regdate = date("Y-m-d H:i:s");
  move_uploaded_file($upfile,"./attach/"."$reg.$upfile_ext");
  $upfile = $upfile_name;
  $upfile2 = "$reg.$upfile_ext";
  $query = "insert into Go_order_temp(session_id,kind_code,paper_code,color_code,size_code,product_num,qty_code,design,price,upfile,upfile2,chu1000,memo,regdate) 
          values('$session_id','$kind_code','$paper_code','$color_code','$size_code','$product_num','$qty_code','$design','$price','$upfile','$upfile2','$chu1000','$memo','$regdate') ";

	    mysql_query($query, $connect); 

?> 


<script> 
    location.replace("baguni.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.href="baguni.php?session_id=<?=$session_id?>";
</script> 

</body>
</html>


<?php 
    mysql_close($connect);
?>

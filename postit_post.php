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
  if($cata == "postit") {
     if($qty_code < 1000){Error("최소주문수량은 1,000개이상입니다.");}
     $paper_code = '300SW/모조';
     $design = '무료';
     $product_num = '1';
     $color_code = '칼라/먹1도';

    // 가격입력
     if($kind_code == '포스트잇_01 (60x80mm)'){
        $p1000_20 = 214; $p3000_20 = 204; $p5000_20 = 185;
        $p1000_30 = 253; $p3000_30 = 243; $p5000_30 = 214;
        $p1000_50 = 301; $p3000_50 = 282; $p5000_50 = 253;
     }
     if($kind_code == '포스트잇_02 (80x80mm)' || $kind_code == '포스트잇_03 (80x80mm)'){
        $p1000_20 = 262; $p3000_20 = 243; $p5000_20 = 224;
        $p1000_30 = 311; $p3000_30 = 291; $p5000_30 = 262;
        $p1000_50 = 359; $p3000_50 = 340; $p5000_50 = 311;
     }
     if($kind_code == '포스트잇_04 (106x80mm)' || $kind_code == '포스트잇_05 (106x80mm)'){
        $p1000_20 = 282; $p3000_20 = 263; $p5000_20 = 233;
        $p1000_30 = 340; $p3000_30 = 321; $p5000_30 = 282;
        $p1000_50 = 466; $p3000_50 = 437; $p5000_50 = 398;
     }
     if($kind_code == '포스트잇_06 (106x80mm)' || $kind_code == '포스트잇_07 (106x80mm)'){
        $p1000_20 = 282; $p3000_20 = 262; $p5000_20 = 243;
        $p1000_30 = 340; $p3000_30 = 321; $p5000_30 = 291;
        $p1000_50 = 447; $p3000_50 = 418; $p5000_50 = 388;
     }
     if($kind_code == '포스트잇_08 (131x80mm)'){
        $p1000_20 = 321; $p3000_20 = 301; $p5000_20 = 272;
        $p1000_30 = 398; $p3000_30 = 369; $p5000_30 = 340;
        $p1000_50 = 534; $p3000_50 = 505; $p5000_50 = 466;
     }
     if($kind_code == '포스트잇_09 (126x80mm)'){
        $p1000_20 = 311; $p3000_20 = 291; $p5000_20 = 272;
        $p1000_30 = 379; $p3000_30 = 359; $p5000_30 = 330;
        $p1000_50 = 495; $p3000_50 = 466; $p5000_50 = 427;
     }


    // 수량별 금액 자동 합계     
     if($qty_code > 999 && $qty_code < 3000) {
        $jio="p1000"."_"."$sokjishu";
     } else if($qty_code > 2999 && $qty_code < 5000) {
        $jio="p3000"."_"."$sokjishu";
     } else if($qty_code >= 5000) {
        $jio="p5000"."_"."$sokjishu";
     }

     $price = ${$jio} * $qty_code;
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
    location.replace("baguni_postit.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.replace("baguni.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.href="baguni.php?session_id=<?=$session_id?>";
</script> 

</body>
</html>


<?php 
    mysql_close($connect);
?>

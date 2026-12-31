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
  if($cata == "ja") {
     if($qty_code < 1000){Error("최소주문수량은 1,000개이상입니다.");}
     $product_num = '1';
     $color_code = '1도';

    // 가격입력
     if($kind_code == '12cm 사출자'){
        $p1000 = 146; $p3000 = 141; $p5000 = 136;
     }
     if($kind_code == '13cm 사출자'){
        $p1000 = 161; $p3000 = 156; $p5000 = 151;
     }
     if($kind_code == '책갈피자10cm' || $kind_code == '13cm사출자2'){
        $p1000 = 175; $p3000 = 170; $p5000 = 165;
     }
     if($kind_code == '12cm 연필책갈피자' || $kind_code == '15cm 사출자' || $kind_code == '16cm 사출자' || $kind_code == '17cm 사출자'){
        $p1000 = 194; $p3000 = 185; $p5000 = 175;
     }
     if($kind_code == '15cm 사출자 (2도)'){
        $p1000 = 224; $p3000 = 214; $p5000 = 204;
     }
     if($kind_code == '18cm 사출자' || $kind_code == '20cm 사출자'){
        $p1000 = 233; $p3000 = 224; $p5000 = 214;
     }
     if($kind_code == '18cm 사출자' || $kind_code == '20cm 포인트자'){
        $p1000 = 253; $p3000 = 243; $p5000 = 233;
     }
     if($kind_code == '사출자20cm(양날)' || $kind_code == '20cm 사출자2'){
        $p1000 = 262; $p3000 = 253; $p5000 = 243;
     }
     if($kind_code == '17cm 사출자(스티커인쇄)'){
        $p1000 = 301; $p3000 = 291; $p5000 = 282;
     }


    // 수량별 금액 자동 합계     
     if($qty_code > 999 && $qty_code < 3000) {
        $jio=$p1000;
     } else if($qty_code > 2999 && $qty_code < 5000) {
        $jio=$p3000;
     } else if($qty_code >= 5000) {
        $jio=$p5000;
     }

     $price = $jio * $qty_code;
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
    location.replace("baguni_ja.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.replace("baguni.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.href="baguni.php?session_id=<?=$session_id?>";
</script> 

</body>
</html>


<?php 
    mysql_close($connect);
?>

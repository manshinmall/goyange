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
  if($cata == "diary") {
     if($qty_code == "00"){Error("주문수량을 선택해주세요.");}
     $product_num = '1';

    // 가격입력
     if($size == '바f06-43' || $size == '바f06-42'){
        $p30 = 20000; $p100 = 19400; $p300 = 18800; $p500 = 18300;
     } else if($size == '바f06-39' || $size == '바f06-41'){
        $p30 = 18500; $p100 = 17800; $p300 = 17400; $p500 = 16800;
     }


    // 수량별 금액 자동 합계
     if($qty_code > 29 && $qty_code < 100) {
        $price = $qty_code * $p30;
     } else if($qty_code > 99 && $qty_code < 300) {
        $price = $qty_code * $p100;
     } else if($qty_code > 299 && $qty_code < 500) {
        $price = $qty_code * $p300;
     } else if($qty_code >= 500) {
        $price = $qty_code * $p500;
     }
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
  $size_code = $size;
  $query = "insert into Go_order_temp(session_id,kind_code,paper_code,color_code,size_code,product_num,qty_code,design,price,upfile,upfile2,chu1000,memo,regdate) 
          values('$session_id','$kind_code','$paper_code','$color_code','$size_code','$product_num','$qty_code','$design','$price','$upfile','$upfile2','$chu1000','$memo','$regdate') ";

	    mysql_query($query, $connect); 

?> 


<script> 
    location.replace("baguni_diary.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.replace("baguni.php?session_id=<?=$session_id?>&kind_code=<?=$kind_code?>&chu1000=<?=$chu1000?>"); 
//    location.href="baguni.php?session_id=<?=$session_id?>";
</script> 

</body>
</html>


<?php 
    mysql_close($connect);
?>

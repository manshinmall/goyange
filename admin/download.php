<?php
  $file = "../attach/$filename";

 // $filename = $attachfile;

 

if(file_exists($file)) { 

   header("Content-Type: doesn/matter");
   header("content-length: ". filesize("$file"));
   header("Content-Disposition: attachment; filename=$filename");
   header("Content-Transfer-Encoding: binary");
   header("Pragma: no-cache");
   header("Expires: 0");

 

  if(is_file("$file")) {
   $fp = fopen("$file", "r");

   if(!fpassthru($fp)) {
    fclose($fp);
   }
  }

 

 } else {
  echo "<Script> alert('not found'); history.go(-1); </Script>";
 }

?>

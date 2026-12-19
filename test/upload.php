<head>
  <script src="http://www.qtools.co.kr/modules/js/qupload_utf8.js" type="text/javascript"></script>

<script for="QUpload" event="OnInit()">
 Qupload.EnableUtf8(true);
</script>
<script for="QUpload" event="OnStart()">
   timer = setInterval(Progress, 100);
</script>
<script for="QUpload" event="OnClose()">
   clearInterval(timer);
</script>

</head>


<body>

 <table border=1>
   <tr><td>
<script> 
var TargetURL = "http://www.qtools.co.kr/sample/upload.php";
var MaxSize = (1024*1024)*100;
var MaxCount = 100;
QUploadInit(TargetURL, MaxSize, MaxCount, "460", "160");
</script>    
 </table>

   <tr><td> 
      <input type="button" name="Start" onclick="document.QUpload.Start(1)" value="전송시작">  
 </table>
</body>

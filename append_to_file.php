<?php
$filename = "myfile.txt";
$file = fopen($filename, "a");
$text = "Hello World " . date("H:i:s") . "\n";
fwrite($file, $text);
fclose($file);

echo "เขียนข้อมูลลงไฟล์แล้ว";
?>
<?php 
$myfile = fopen("newfile.txt", "a") or die("Unable to open file!");
$txt = "rr\n";
fwrite($myfile, $txt);
$txt = "gg\n";
fwrite($myfile, $txt);
fclose($myfile);
?>
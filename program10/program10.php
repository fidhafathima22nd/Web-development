<?php
$a=array("binshad"=>54,"shamas"=>50,"rishan"=>7,"sara"=>8);
echo "<h1>array before sorting </h1><br>";
print_r($a);
echo"<br>";
asort($a);
echo "<br> <h1> array after ascending sorting</h1> <br>";
print_r($a);
ksort($a);
echo "<br> <h1> array after descending sorting</h1> <br>";
print_r($a);
?>

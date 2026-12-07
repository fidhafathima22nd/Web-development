<?php
$arr=array(10,20,30,40,50);
$max=$arr[0];

foreach($arr as $value){
  if($value>$max){
     $max=$value;
     }
   }
   
echo"largestnumber=".$max;
?>

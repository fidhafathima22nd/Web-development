<?php
$indianplayers=array("Ms DHoni","sachin tendulkar","virat kohli","ravindra jadeja","mohammed shami");
echo "<table border='1'>
        <tr>
          <th>SL NO </th>
          <th>Player name</th>
        </tr>";
$i=1;
foreach($indianplayers as $players){
echo"<tr>
     <td>$i</td>
     <td>$player</td>
     </tr>
     $i++;
     }
     echo"</table>";
    ?> 
       

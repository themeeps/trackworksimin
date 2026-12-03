<?php
 $data = array('Plant 1','Plant 2','Plant 4','Plant 4D','Plant 5B','Plant 5C');
 
 
 for ($i=0;$i<count($data);$i++) {
    
    if($data[$i] == 'Plant 4D') { 
        $datas = "Plant 4";
        $datas_sub = substr($data[$i], strrpos($data[$i], " ") + 1);
    } else if ($data[$i] == 'Plant 5A' || $data[$i] == 'Plant 5B' || $data[$i] == 'Plant 5C') {
        $datas = "Plant 5";
        $datas_sub = substr($data[$i], strrpos($data[$i], " ") + 1);
    } else {
        $datas = $data[$i];
    }
    
    $array_list[] = $datas;
    $array_list_sub[] = $datas_sub;
 }
 
 $list = implode("','",$array_list);
 $list_sub = implode("','",$array_list_sub);
 
 echo "('".$list."') <br>";
 echo "('".$list_sub."') <br>";
 
 echo "<br>";

?>
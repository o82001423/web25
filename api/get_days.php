<?php include_once "db.php";

$movie=$Movie->find($_GET['movie']);
$ondate=strtotime($movie['ondate']);
$today=strtotime(date("Y-m-d"));

for($i=0;$i<3;$i++){
    if(strtotime("+$i days",$ondate)){
    $date=date("Y-m-d",strtotime("+$i days",$ondate));
    echo "<option value='$date'>$date</option>";
    }
}





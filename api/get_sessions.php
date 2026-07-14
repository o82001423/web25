<?php include_once "db.php";

$movie=$Movie->find($_GET['movie']);
$date=$_GET['date'];


$sess=[
    1=>'14:00-16:00',
    2=>'16:00-18:00',
    3=>'18:00-20:00',
    4=>'20:00-22:00',
    5=>'22:00-24:00',
];

$today=date("Y-m-d");
$hour=date("G");
if($date==$today && $hour>14){
    $start=ceil(($hour-13)/2)+1;
    // switch($hour){
    //     case "14":
    //     case "15":
    //         $start=2;
    //     break;
    //     case "16":
    //     case "17":
    //         $start=3;
    //     break;
    //     case "18":
    //     case "19":
    //          $start=4;
    //     break;
    //     case "20":
    //     case "21":
    //         $start=5;
    //     break;
    //     default:
    //         $start=0;
    // }

}else{
    $start=1;
}
echo $start;
 if($start!=0 && $start < 5){
for($i=$start;$i<=5;$i++){
    $qt=$Order->q("select sum(qt) as 'sum' from orders where movie='{$movie['name']}' AND day='$date' AND session='{$sess[$i]}'")[0]['sum'];
    echo "<option value='{$sess[$i]}'>";
    echo  "$sess[$i]";
    echo  "剩餘座位";
    echo   20-$qt;
    echo "</option>";
    }
    }else{
        echo "<option>本日已無場次</option>";
    }


<?php include_once "db.php";

$movies=['院線片01','院線片02','院線片03',];
$days=['2026-07-05','2026-07-06','2026-07-07',];
$sess=[
    "14:00~15:00",
    "15:00~16:00",
    "16:00~17:00",
    "17:00~18:00",
    "19:00~20:00",
];
for($i+1;$i<=10;$i++){
    $date=[];
    $data['no']=date("Ymd").sprintf("%04d",$i);
  
    $data['movie']=$movies[rand(0,2)];
    $data['day']=$days[rand(0,2)];
   
    $data['session']=$sess[rand(0,4)];
    $data['qt']=rand(0,4);
    $tmp=[];
    for($j=0;$j<$data['qt'];$j++){
        $tmp[]=rand(0,19);
    }
    $data['seats']=serialize($tmp);
    

    $Order->save($data);
}
<h3 class="ct">訂單請單</h3>

<div style="display: flex;text-align:center;justify-content:space-between;align-items: center;">
    <form action="./api/qDel.php" method="post">
        快速刪除:
        <input type="radio" name="tpye" id="date">依日前
        <input type="text" name="date" id="">
        <input type="radio" name="type" id="movie">依電影
        <select name="movie" id=""></select>
        <input type="sunmit" value="刪除">
    </form>
</div style="height:400px;overflow:aute">
<?php
$orders=$Order->all(" order by `on` desc");
foreach($orders as $order):
?>

<div style="display: flex;text-align:center;justify-content:space-between;align-items: center;">
    <div style="width: 14%;"><?= $order['on'] ?>訂單編號</div>
    <div style="width: 14%;"><?= $order['movie'] ?>電影名稱</div>
    <div style="width: 14%;"><?= $order['day'] ?>日期</div>
    <div style="width: 14%;"><?= $order['session'] ?>場次時間</div>
    <div style="width: 14%;"><?= $order['qt'] ?>訂購數量</div>
    <div style="width: 14%;">
        <?= $order['seat'] ?>訂購位置</div>
    <div style="width: 14%;"><?= $order['del'] ?>刪除</div>
</div>
<hr>
<div>
<?php endforeach; ?>
</div>
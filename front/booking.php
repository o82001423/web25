<style>
    .booking-form{
        width: 450px;
        margin: 20px auto;
        padding: 20px;
        background:#eee;
        border: 1px solid #ccc;
        border-collapse: collapse;
    }
    .booking-form tr:nth-child(even){
        background: #ccc;
    }
    .booking-form td{
        padding: 5px;
        border: 1px solid #ccc;
    }
    .booking-form td select{
    width: 98%;
    }
    .seats-block {
    width: 540px;
    height: 358px;
    margin: auto;
    background: url("./icon/03D04.png");
    box-sizing: border-box;
    padding: 18px 110px 0 110px;
    display: flex;
    flex-wrap: wrap;
}
.movie-info {
    width: 540px;
    margin: auto;
    box-sizing: border-box;
    padding: 10px 100px;
    background: #ddd;
}
.seat{
    width:64px;
    height:85px;
    text-align: center;
    position: relative;
}
.seat input{
    position: absolute;
    right: 5px;
    bottom: 5px;
}
.none{
    background: url("icon/03D02.png") no-repeat center;
}
.booked{
    background: url("icon/03D03.png") no-repeat center;
}
</style>

<H3 class="ct">線上訂票</H3>
<div id="BookingForm">
<table class="booking-form">
    <tr>
        <td style="width: 60px;">電影</td>
        <td>
            <select name="movie" id="movie"></select>
        </td>
    </tr>
    <tr>
        <td>日期</td>
        <td>
            <select name="date" id="date"></select>
        </td>
    </tr>
    <tr>
        <td>場次</td>
        <td>
            <select name="session" id="session"></select>
        </td>
    </tr>
</table>
<div class="ct">
    <button class='btn-submit' onclick="booking()">確定</button>
    <button class='btn-reset' onclick="getMovies()">重置</button>
</div>

</div>

<div id="Seats" style='display:none'>
</div>
<script>
    let movieId=(new URLSearchParams(location.search)).get('id');

    getMovies();

    $("#movie").on("change",function(){
        let id=$(this).val(); //取得當前電影選單的電影id
        getDays(id);
    })

    $("#date").on("change",function(){
        let movie=$("#movie").val(); //取得當前電影選單的電影id
        let date=$("#date").val();
        getSessions(movie,date);
    })

    function getMovies(){
        $.get("./api/get_movies.php",(movies)=>{
            $("#movie").html(movies)
            if(movieId!=null){
                $(`#movie option[value="${movieId}"]`).prop('selected',true)
            }

            let id=$("#movie").val()
            getDays(id)
        })
    }

    function getDays(movie){
        $.get("./api/get_days.php",{movie},(days)=>{
            $("#date").html(days)
            let date=$("#date").val();
            getSessions(movie,date);
            console.log(movie, date)
        })

    }

    function getSessions(movie,date){
        $.get("./api/get_sessions.php",{movie,date},(sessions)=>{
            $("#session").html(sessions);
        })
    }
    function booking(){
        let data={
            'movie':$("#movie option:selected").text(),
            'day':$("#date").val(),
            'session':$("#session").val()

        }
        $("#BookingForm").hide();
        $.get("./api/get_seats.php",data,(seats)=>{
            $("#Seats").html(seats)
            $(".seats-movie").text($data.movie);  
            $(".seats-date").text($data.day);
            $(".seats-session").text(data.session);
        })
        $("#Seats").show();
    }
    
    function showForm(){
        $("#BookingForm").show();
        $("#Seats").hide();
    }
    
</script>
<?php
    $music = [
        [
            "title" => "Lluna de Crema",
            "artist" => "Xerry",
            "duration" => "3:45",
            "img" => "https://i.scdn.co/image/ab67616d00001e02a47817e384ea48f61bb7e4e1"
        ],
        [
            "title" => "RUNNING IN THE 90'S",
            "artist" => "Max Coveri",
            "duration" => "4:43",
            "img" => "https://i.scdn.co/image/ab67616d00001e02c27e997313531dbc7b01b247"
        ]
    ];
?>
<style>
.music-card{
    height: 14.75rem;
    display: flex;
    .info{
        width: 7.375rem;
        height: 14.75rem;
        background: linear-gradient(135deg, #00198bff 0%, #482964ff 100%);
        border-radius: 0.625rem 0 0 0.625rem;
        z-index: 5;
        p{
            margin: 0.2rem 0.4rem;
            font-size: 0.625rem;
            color: #ffffff7c;
        }
        .artist{
            margin-top: 0.4rem;
            color: white;
            font-size: 0.938rem;
        }
    }
    .TimeCd{
        height: 14.75rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 0 0.625rem 0.625rem 0;
        p{
            font-size: 0.938rem;
            margin: 6% 0 0 55%;
        }
        .cd::before{
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-image: url('../images/cd.png');
            background-size: cover;
            background-position: center center;
            opacity: 0.4;
            z-index: 1;
        }
        .cd{
            margin-top: 0.48rem;
            margin-left: -3.125rem;
            position: relative;
            width: 10.5rem;
            height: 10.5rem;
            border-radius: 50%;
    
            background-size: cover;
            background-position: center center;
    
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 0;
        }
        .cd .inner-circle {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            z-index: 2;
            background-color: #6767aaff;
          }
    }
}

</style>

<?php
    foreach($music as $song){
        echo <<<HTML
            <div class="music-card">
                <div class="info">
                    <p class="artist">${song["title"]}</p>
                    <p>${song["artist"]}</p>
                </div>
                <div class="TimeCd">
                    <p>${song["duration"]}</p>
                    <div class="cd" style="background-image: url('${song["img"]}');">
                        <div class="inner-circle">
                        </div>
                    </div>
                </div>
            </div>
        HTML;
    }
?>

<!--
<div class="music-card">
    <div class="info">
        <p class="artist">Stronger</p>
        <p>Xerry</p>
    </div>
    <div class="TimeCd">
        <p>03:22</p>
        <div class="cd" style="background-image: url('https://i.scdn.co/image/ab67616d00001e02a0c4aceffba996cd030f964e');">
            <div class="inner-circle">
            </div>
        </div>
    </div>
</div>
<div class="music-card">
    <div class="info">
        <p class="artist">Stronger</p>
        <p>Xerry</p>
    </div>
    <div class="TimeCd">
        <p>03:22</p>
        <div class="cd" style="background-image: url('https://i.scdn.co/image/ab67616d00001e02a0c4aceffba996cd030f964e');">
            <div class="inner-circle">
            </div>
        </div>
    </div>
</div>
<div class="music-card">
    <div class="info">
        <p class="artist">Stronger</p>
        <p>Xerry</p>
    </div>
    <div class="TimeCd">
        <p>03:22</p>
        <div class="cd" style="background-image: url('https://i.scdn.co/image/ab67616d00001e02a0c4aceffba996cd030f964e');">
            <div class="inner-circle">
            </div>
        </div>
    </div>
</div>
<div class="music-card">
    <div class="info">
        <p class="artist">Stronger</p>
        <p>Xerry</p>
    </div>
    <div class="TimeCd">
        <p>03:22</p>
        <div class="cd" style="background-image: url('https://i.scdn.co/image/ab67616d00001e02a0c4aceffba996cd030f964e');">
            <div class="inner-circle">
            </div>
        </div>
    </div>
</div>
-->
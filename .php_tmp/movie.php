<?php
    $movies = [
        [
            "title" => "Interstellar",
            "artist" => "Christopher Nolan",
            "img" => "https://www.noviscore.com/sleeve200-interstellar-hans-zimmer.jpg"
        ],
        [
            "title" => "Inglourious Basterds",
            "artist" => "Quentin Tarantino",
            "img" => "https://storage.googleapis.com/scb22uploads/2009/09/76371e98-malditos-bastardos-2009-thumb-1030x579.jpeg"
        ]
    ];
?>
<style>
.movie-card{
    height: 14.75rem;
    display: flex;
    .info{
        width: 7.875rem;
        height: 14.75rem;
        background-color: #28252bff;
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
        padding-right: 0.5rem;
        background: #00051b6d;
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
            margin-top: 2.2rem;
            margin-left: 0.5rem;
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
            background-color: #262684ff;
          }
    }
}

</style>

<?php
    foreach($movies as $movie){
        echo <<<HTML
            <div class="movie-card">
                <div class="info">
                    <p class="artist">${movie["title"]}</p>
                    <p>${movie["artist"]}</p>
                </div>
                <div class="TimeCd">
                    <div class="cd" style="background-image: url('${movie["img"]}');">
                        <div class="inner-circle">
                        </div>
                    </div>
                </div>
            </div>
        HTML;
    }
?>
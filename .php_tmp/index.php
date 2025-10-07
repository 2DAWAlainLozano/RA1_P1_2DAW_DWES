<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Página Personal</title>
    <link rel="stylesheet" href="style.css">
    <script src="main.js" defer></script>
</head>
<body>
    <nav>
        <div id="bprofile">Perfil público</div>
        <div onclick="loadSection('music')">Música favorita</div>
        <div onclick="loadSection('peliculas')">Maratón de películas</div>
        <div onclick="loadSection('menu')">Menú favorito</div>
        <div onclick="loadSection('total_event_cost')">Coste total de un evento</div>
        <div onclick="loadSection('next_travel')">Próximo viaje</div>
    </nav>
    <section class="profile" id="profile">
        <?php include 'resources/profile.php';?>
    </section>

    <section class="music" id="music">
        <?php include 'resources/music.php';?>
    </section>

    <section class="peliculas" id="peliculas">
        <?php include 'resources/movie.php';?>
    </section>

    <section class="menu" id="menu">
        <?php include 'resources/menu.php';?>
    </section>

    <section class="total_event_cost" id="total_event_cost">
        <?php include 'resources/total_event_cost.php';?>
    </section>

    <section class="next_travel" id="next_travel">
        <?php include 'resources/next_travel.php';?>
    </section>

    <script>

    </script>
</body>
</html>
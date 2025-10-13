<?php
    $plato_principal = "Canelones de Espinacas y Ricotta";
    $precio = 12.50;
?>

<style>
    .menu-card {
        background: rgba(255, 107, 107, 0.3);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        max-width: 450px;
        margin: 50px auto;
    }

    .menu-card h1 {
        color: #fff;
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
    }

    .menu-item {
        margin: 20px 0;
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }

    .menu-label {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9em;
        margin-bottom: 5px;
    }

    .menu-value {
        color: #fff;
        font-size: 1.3em;
        font-weight: 500;
    }

    .price-value {
        font-size: 2em;
        font-weight: bold;
    }
</style>

<div class="menu-card">
    <h1>Menú Favorito</h1>
    
    <div class="menu-item">
        <div class="menu-label">Plato Principal</div>
        <div class="menu-value"><?php echo $plato_principal; ?></div>
    </div>

    <div class="menu-item">
        <div class="menu-label">Precio</div>
        <div class="menu-value price-value"><?php echo number_format($precio, 2, ',', '.'); ?>€</div>
    </div>
</div>
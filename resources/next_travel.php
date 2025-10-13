<?php
    $destino = "Japón";
    $dias = 14;
?>

<style>
    .travel-card {
        background: rgba(240, 147, 251, 0.3);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        max-width: 450px;
        margin: 50px auto;
    }

    .travel-card h1 {
        color: #fff;
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
    }

    .travel-message {
        margin: 25px 0;
        padding: 25px;
        background: rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        text-align: center;
    }

    .travel-message p {
        color: #fff;
        font-size: 1.2em;
        line-height: 1.6;
        margin: 0;
    }

    .travel-item {
        margin: 15px 0;
        padding: 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        text-align: center;
    }

    .travel-label {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9em;
        margin-bottom: 8px;
    }

    .travel-value {
        color: #fff;
        font-size: 1.5em;
        font-weight: bold;
    }
</style>

<div class="travel-card">
    <h1>Próximo Viaje</h1>

    <div class="travel-message">
        <p>Mi próximo viaje será a <strong><?php echo $destino; ?></strong>, durante <strong><?php echo $dias; ?> días</strong></p>
    </div>

    <div class="travel-item">
        <div class="travel-label">Destino</div>
        <div class="travel-value"><?php echo $destino; ?></div>
    </div>

    <div class="travel-item">
        <div class="travel-label">Duración</div>
        <div class="travel-value"><?php echo $dias; ?> días</div>
    </div>
</div>
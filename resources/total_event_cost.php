<?php
    $costes = [
        [
            "concepto" => "Inscripción al Evento",
            "precio" => 45.00
        ],
        [
            "concepto" => "Taller Adicional",
            "precio" => 25.00
        ]
    ];
    
    $total = 0;
    foreach($costes as $coste){
        $total += $coste["precio"];
    }
?>

<style>
    .event-card {
        background: rgba(102, 126, 234, 0.3);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        max-width: 450px;
        margin: 50px auto;
    }

    .event-card h1 {
        color: #fff;
        text-align: center;
        margin-bottom: 10px;
    }

    .event-subtitle {
        color: rgba(255, 255, 255, 0.8);
        text-align: center;
        margin-bottom: 30px;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.3);
    }

    .cost-item {
        margin: 15px 0;
        padding: 15px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
    }

    .cost-label {
        color: rgba(255, 255, 255, 0.9);
    }

    .cost-value {
        color: #fff;
        font-weight: 600;
    }

    .total-item {
        margin-top: 25px;
        padding: 20px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
    }

    .total-label {
        color: #fff;
        font-size: 1.2em;
        font-weight: bold;
    }

    .total-value {
        color: #fff;
        font-size: 1.5em;
        font-weight: bold;
    }
</style>

<div class="event-card">
    <h1>Coste Total de un Evento</h1>
    <p class="event-subtitle">FP DAW</p>

    <?php
        foreach($costes as $coste){
            echo <<<HTML
                <div class="cost-item">
                    <span class="cost-label">{$coste["concepto"]}</span>
                    <span class="cost-value">{$coste["precio"]}€</span>
                </div>
            HTML;
        }
    ?>

    <div class="total-item">
        <span class="total-label">Total</span>
        <span class="total-value"><?php echo $total; ?>€</span>
    </div>
</div>
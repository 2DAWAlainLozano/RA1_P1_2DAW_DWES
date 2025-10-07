<?php
    $name = "Alain Lozano";
    $age = 20;
    $location = "Barcelona, España";
    $occupation = "Desarrollador Web";
    $hobbies = "Programación, Fotografia, Gaming";
    $email = "alainlozgar@gmail.com";
    $profile_image = "./images/profile.avif";
?>

<style>
    .profile-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100%;
    }

    .profile-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 30px;
        max-width: 600px;
        width: 100%;
    }

    .profile-header {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255, 255, 255, 0.3);
        margin-bottom: 20px;
    }

    .profile-card h1 {
        color: #fff;
        margin-bottom: 30px;
        border-bottom: 3px solid rgba(255, 255, 255, 0.3);
        padding-bottom: 15px;
    }

    .profile-item {
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 8px;
    }

    .profile-label {
        color: #e0e0e0;
        font-size: 0.9em;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 5px;
    }

    .profile-value {
        color: #fff;
        font-size: 1.3em;
        font-weight: 500;
    }
</style>

<div class="profile-container">
    <div class="profile-card">
        <div class="profile-header">
            <img src="<?php echo $profile_image; ?>" alt="Foto de perfil" class="profile-image">
            <h1>Perfil Público</h1>
        </div>
    
    <div class="profile-item">
        <div class="profile-label">Nombre</div>
        <div class="profile-value"><?php echo $name; ?></div>
    </div>

    <div class="profile-item">
        <div class="profile-label">Edad</div>
        <div class="profile-value"><?php echo $age; ?> años</div>
    </div>

    <div class="profile-item">
        <div class="profile-label">Ubicación</div>
        <div class="profile-value"><?php echo $location; ?></div>
    </div>

    <div class="profile-item">
        <div class="profile-label">Ocupación</div>
        <div class="profile-value"><?php echo $occupation; ?></div>
    </div>

    <div class="profile-item">
        <div class="profile-label">Hobbies</div>
        <div class="profile-value"><?php echo $hobbies; ?></div>
    </div>

    <div class="profile-item">
        <div class="profile-label">Email</div>
        <div class="profile-value"><?php echo $email; ?></div>
    </div>
</div>
</div>
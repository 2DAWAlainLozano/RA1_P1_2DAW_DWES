# Portfolio Personal - Proyecto PHP

## Descripción del Proyecto

Este proyecto es una **actividad práctica de la asignatura Desarrollo de Aplicaciones en Entorno Servidor**, donde se trabajan conceptos fundamentales de PHP como variables, arrays, estructuras de control y generación dinámica de contenido HTML.

La aplicación consiste en un portfolio personal interactivo que presenta información organizada en diferentes secciones. Cada sección está implementada en un archivo PHP independiente que utiliza variables y arrays para generar contenido de forma dinámica.

### Conceptos de PHP implementados

- **Variables simples**: Para almacenar información básica (nombre, edad, precios, etc.)
- **Arrays asociativos**: Para estructurar datos complejos (canciones, películas, costes)
- **Bucles foreach**: Para iterar sobre arrays y generar HTML repetitivo
- **Interpolación de variables**: Inserción de variables PHP dentro de cadenas HTML
- **Funciones nativas**: Como `number_format()` para formatear números

### Estructura del Proyecto

```
proyecto-portfolio/
│
├── index.php                 # Página principal con navegación
├── script.js                 # Lógica JavaScript para cambiar secciones
├── styles.css               # Estilos globales
│
├── sections/                # Archivos PHP de cada sección
│   ├── profile.php          # Perfil personal con variables simples
│   ├── music.php            # Lista de música con array y foreach
│   ├── movie.php            # Lista de películas con array y foreach
│   ├── menu.php             # Menú de comida con variables
│   ├── total_event_cost.php # Cálculo de costes con array y foreach
│   └── next_travel.php      # Información de viaje con variables
│
└── images/                  # Recursos gráficos
    ├── profile.avif
    └── cd.png
```

---

## Instalación y Ejecución con XAMPP

### Requisitos Previos

- XAMPP
- Navegador web

### Paso 1: Descargar e Instalar XAMPP

1. Descarga XAMPP desde [https://www.apachefriends.org](https://www.apachefriends.org)
2. Ejecuta el instalador y sigue las instrucciones
3. Instala al menos los componentes **Apache** y **PHP**

### Paso 2: Configurar el Proyecto

1. Localiza la carpeta de instalación de XAMPP:
   - **Windows**: `C:\xampp\htdocs\`
   - **Linux**: `/opt/lampp/htdocs/`
   - **Mac**: `/Applications/XAMPP/htdocs/`

2. Copia la carpeta completa del proyecto dentro de `htdocs/`:
   ```
   htdocs/
   └── portfolio/
       ├── index.php
       ├── script.js
       ├── styles.css
       ├── sections/
       └── images/
   ```

### Paso 3: Iniciar el Servidor Apache

1. Abre el **Panel de Control de XAMPP**
2. Busca el módulo **Apache** en la lista
3. Haz clic en el botón **Start**
4. Espera a que el estado cambie a "Running" (normalmente aparece en verde)

### Paso 4: Acceder a la Aplicación

1. Abre tu navegador web
2. Escribe en la barra de direcciones:
   ```
   http://localhost/portfolio
   ```
3. Presiona Enter

La aplicación debería cargarse mostrando la sección de perfil por defecto.

---

## Secciones del Proyecto

### 1. Perfil Personal (`profile.php`)

Muestra información personal básica utilizando variables PHP simples.

**Variables utilizadas:**
```php
$name = "Alain Lozano";
$age = 20;
$location = "Barcelona, España";
$occupation = "Desarrollador Web";
$hobbies = "Programación, Fotografia, Gaming";
$email = "alainlozgar@gmail.com";
```

---

### 2. Música Favorita (`music.php`)

Lista de canciones favoritas usando un array asociativo y bucle foreach.

**Arrays:**
```php
$music = [
    [
        "title" => "Lluna de Crema",
        "artist" => "Xerry",
        "duration" => "3:45",
        "img" => "url_imagen"
    ],
    // más canciones...
];
```

**Bucle foreach:**
```php
foreach($music as $song){
    echo <<<HTML
        <div class="music-card">
            <div class="info">
                <p class="artist">${song["title"]}</p>
                <p>${song["artist"]}</p>
            </div>
            <!-- más HTML... -->
        </div>
    HTML;
}
```

---

### 3. Películas Favoritas (`movie.php`)

Similar a música, pero con películas y directores.

**Estructura de datos:**
```php
$movies = [
    [
        "title" => "Interstellar",
        "artist" => "Christopher Nolan",
        "img" => "url_imagen"
    ],
    // más películas...
];
```

---

### 4. Menú Favorito (`menu.php`)

Muestra un plato principal con su precio formateado.

**Variables:**
```php
$plato_principal = "Canelones de Espinacas y Ricotta";
$precio = 12.50;
```

**Formateo de precio:**
```php
echo number_format($precio, 2, ',', '.') . '€';
// Resultado: 12,50€
```

---

### 5. Coste Total de Evento (`total_event_cost.php`)

Calcula el coste total de un evento sumando inscripción y taller.

**Array de costes:**
```php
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
```

**Cálculo del total:**
```php
$total = 0;
foreach($costes as $coste){
    $total += $coste["precio"];
}
```

**Generación HTML:**
```php
foreach($costes as $coste){
    echo <<<HTML
        <div class="cost-item">
            <span class="cost-label">{$coste["concepto"]}</span>
            <span class="cost-value">{$coste["precio"]}€</span>
        </div>
    HTML;
}
```

---

### 6. Próximo Viaje (`next_travel.php`)

Información sobre el próximo destino de vacaciones.

**Variables:**
```php
$destino = "Japón";
$dias = 14;
```

**Mensaje generado:**
```php
echo "Mi próximo viaje será a $destino, durante $dias días";
```

---

## Navegación entre Secciones

La navegación se gestiona mediante JavaScript sin recargar la página:

```javascript
let default_section = 'profile';
let temp_section = default_section;

function loadSection(section){
    document.getElementById(temp_section).style.display = 'none';
    document.getElementById(section).style.display = 'flex';
    temp_section = section;
}
```

---

## Tecnologías Utilizadas

- **PHP 8.x**: Lenguaje de programación del lado del servidor
- **HTML5**: Estructura de las páginas
- **CSS3**: Estilos y diseño visual
- **JavaScript ES6**: Navegación dinámica entre secciones

---

## Autor

**Alain Lozano**
- Email: alainlozgar@gmail.com
- Ubicación: Barcelona, España
- Ocupación: Desarrollador Web

---

## Contexto Académico

Proyecto realizado para la asignatura **Desarrollo de Aplicaciones en Entorno Servidor** del ciclo formativo de Desarrollo de Aplicaciones Web (DAW). 
<?php
// Incluimos la conexión
require_once 'assets/php/connection.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="title" content="Cuerpo - JavaFit">
    <meta name="description" content="JavaFit te ayuda a crear rutinas de entrenamiento personalizadas, seguir tu progreso y mantener un estilo de vida saludable. Ideal para quienes buscan mejorar su condición física y bienestar diario.">
    <meta name="keywords" content="fitness, planificador de entrenamiento, salud, ejercicio, nutrición, dieta, gimnasio, entrenamiento personalizado, pérdida de peso, musculación, bienestar, actividad física, rutinas de ejercicio, motivación fitness, estilo de vida saludable">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">
    <title>Cuerpo</title>
    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/cuerpo.css">
</head>
<body>
    <?php include 'header.php'; ?>
    
    <main>
        <div class="body-map">
            <img src="assets/img/cuerpo.avif" alt="Cuerpo humano" usemap="#cuerpo">
            <div class="highlight"></div>
            <map name="cuerpo">
            <!-- HOMBROS -->
            <area shape="poly" coords="117,151,145,156,123,196,104,209,100,175" href="#" alt="Hombro derecho frontal" title="Hombro derecho">
            <area shape="poly" coords="277,151,250,158,268,185,276,202,291,208,295,174" href="#" alt="Hombro izquierdo frontal" title="Hombro izquierdo">

            <!-- PECTORALES -->
            <area shape="poly" coords="168,158,141,171,134,195,151,214,178,213,192,201,194,170" href="#" alt="Pectoral izquierdo" title="Pectoral izquierdo">
            <area shape="poly" coords="200,170,220,157,246,165,263,185,247,210,219,215,202,200" href="#" alt="Pectoral derecho" title="Pectoral derecho">

            <!-- ABDOMEN -->
            <area shape="poly" coords="197,209,168,222,168,298,183,343,210,343,226,300,226,223" href="#" alt="Abdomen" title="Abdomen">

            <!-- OBLICUOS -->
            <area shape="poly" coords="239,219,230,230,230,294,244,285,244,253,250,235" href="#" alt="Oblicuo izquierdo" title="Oblicuo izquierdo">
            <area shape="poly" coords="155,218,144,232,150,251,150,286,163,294,164,227" href="#" alt="Oblicuo derecho" title="Oblicuo derecho">

            <!-- BÍCEPS -->
            <area shape="poly" coords="264,195,259,225,286,277,296,240,290,211" href="#" alt="Bíceps izquierdo" title="Bíceps izquierdo">
            <area shape="poly" coords="129,199,103,218,98,253,110,276,127,252,135,219" href="#" alt="Bíceps derecho" title="Bíceps derecho">

            <!-- ANTEBRAZOS -->
            <area shape="poly" coords="304,256,289,281,271,264,291,357,311,321" href="#" alt="Antebrazo izquierdo" title="Antebrazo izquierdo">
            <area shape="poly" coords="91,254,104,281,123,267,103,358,81,322" href="#" alt="Antebrazo derecho" title="Antebrazo derecho">

            <!-- PIERNAS -->
            <area shape="poly" coords="244,331,266,403,263,495,214,503,203,417" href="#" alt="Pierna izquierda frontal" title="Cuádriceps izquierdo">
            <area shape="poly" coords="151,331,128,406,131,493,180,501,192,417" href="#" alt="Pierna derecha frontal" title="Cuádriceps derecho">

            <!-- TIBIALES / GEMELOS FRONTALES -->
            <area shape="poly" coords="222,530,218,567,233,602,240,642,263,638,272,555,262,527" href="#" alt="Pierna inferior izquierda frontal" title="Tibial anterior izquierdo">
            <area shape="poly" coords="134,526,123,558,132,637,154,641,163,597,176,567,172,529" href="#" alt="Pierna inferior derecha frontal" title="Tibial anterior derecho">

            <!-- TRAPECIO -->
            <area shape="poly" coords="174,116,197,130,221,116,265,142,198,157,129,143" href="#" alt="Trapecio delantero" title="Trapecio parte frontal">

            <!-- ==================== VISTA POSTERIOR ==================== -->

            <!-- TRAPECIO / ESPALDA SUPERIOR -->
            <area shape="poly" coords="546,90,530,115,483,143,498,149,537,140,552,115,569,140,609,148,620,143,572,115,559,90" href="#" alt="Trapecio" title="Trapecio / Espalda superior">

            <!-- DELTOIDES POSTERIORES -->
            <area shape="poly" coords="478,146,501,163,489,187,457,205,453,189,462,156" href="#" alt="Deltoide posterior izquierdo" title="Deltoide posterior izquierdo">
            <area shape="poly" coords="627,144,601,162,616,186,647,205,652,187,644,154" href="#" alt="Deltoide posterior derecho" title="Deltoide posterior derecho">

            <!-- TRÍCEPS -->
            <area shape="poly" coords="618,191,611,222,624,256,641,268,627,228,648,266,655,248,648,207" href="#" alt="Tríceps izquierdo" title="Tríceps izquierdo">
            <area shape="poly" coords="486,196,456,209,449,247,458,268,475,231,467,268,480,257,495,223" href="#" alt="Tríceps derecho" title="Tríceps derecho">

            <!-- DORSALES / ESPALDA MEDIA -->
            <area shape="poly" coords="552,130,538,145,496,171,490,197,528,306,551,312,577,306,614,197,608,171,566,145" href="#" alt="Dorsal ancho" title="Dorsal ancho">

            <!-- GLÚTEOS -->
            <area shape="poly" coords="500,321,526,316,547,347,550,385,506,407,501,396,494,358" href="#" alt="Glúteo izquierdo" title="Glúteo izquierdo">
            <area shape="poly" coords="604,321,579,316,558,347,556,385,597,407,604,396,612,356" href="#" alt="Glúteo derecho" title="Glúteo derecho">

            <!-- PIERNAS POSTERIORES -->
            <area shape="poly" coords="549,392,497,412,485,467,490,515,507,486,524,527,537,505,543,444" href="#" alt="Isquiotibial izquierdo" title="Isquiotibial izquierdo">
            <area shape="poly" coords="556,393,563,443,568,503,580,529,597,484,615,519,621,465,608,410" href="#" alt="Isquiotibial derecho" title="Isquiotibial derecho">

            <!-- GEMELOS -->
            <area shape="poly" coords="497,512,508,538,521,520,531,563,507,630,486,594,484,541" href="#" alt="Gemelo izquierdo" title="Gemelo izquierdo">
            <area shape="poly" coords="611,513,597,539,585,522,574,563,599,634,618,594,620,540" href="#" alt="Gemelo derecho" title="Gemelo derecho">

            <!-- ANTEBRAZOS POSTERIORES -->
            <area shape="poly" coords="448,252,458,272,478,263,460,346,445,363,434,302" href="#" alt="Antebrazo posterior izquierdo" title="Antebrazo posterior izquierdo">
            <area shape="poly" coords="621,261,644,350,660,361,669,293,660,255,646,271" href="#" alt="Antebrazo posterior derecho" title="Antebrazo posterior derecho">
            </map>
        </div>
        <div class="image-map-wrapper" style="position:relative;display:inline-block;">
            <img id="cuerpo-img" src="assets/img/cuerpo.avif" alt="Cuerpo Humano" usemap="#cuerpo" style="display:block;max-width:100%;height:auto;">
            <canvas id="cuerpo-canvas" style="position:absolute;left:0;top:0;pointer-events:none;"></canvas>
        </div>

        <div style="margin-top:8px;">
            <label style="font-size:0.9rem"><input id="toggle-outline" type="checkbox" checked> Mostrar contornos</label>
        </div>
    </main>

    <script src="assets/js/cuerpo.js"></script>

    <?php include 'footer.php'; ?>
</body>
</html>
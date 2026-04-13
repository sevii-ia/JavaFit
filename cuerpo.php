<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa Muscular - JavaFit</title>

    <meta name="description" content="Explora el mapa muscular interactivo de JavaFit y descubre los principales grupos musculares del cuerpo humano para mejorar tu conocimiento fitness.">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Sebastian, Israel, Alejandro, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="Mapa Muscular - JavaFit">
    <meta property="og:description" content="Explora el mapa muscular interactivo de JavaFit y descubre los principales grupos musculares del cuerpo humano para mejorar tu conocimiento fitness.">
    <meta property="og:image" content="assets/img/cuerpo.avif">
    <meta property="og:locale" content="es_ES">

    <link rel="icon" href="assets/img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/cuerpo.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <div class="cuerpo-header">
            <h1>Mapa Muscular</h1>
            <p>Pasa el cursor sobre un músculo para identificarlo</p>
        </div>

        <div class="cuerpo-layout">

            <div class="cuerpo-map-wrap">
                <div class="image-map-wrapper">
                    <img src="assets/img/cuerpo.avif" alt="Cuerpo Humano" usemap="#cuerpo">
                    <canvas></canvas>
                </div>

                <map name="cuerpo">
                    <area shape="poly" coords="117,151,145,156,123,196,104,209,100,175" href="#" title="Hombro derecho">
                    <area shape="poly" coords="277,151,250,158,268,185,276,202,291,208,295,174" href="#"
                        title="Hombro izquierdo">
                    <area shape="poly" coords="168,158,141,171,134,195,151,214,178,213,192,201,194,170" href="#"
                        title="Pectoral izquierdo">
                    <area shape="poly" coords="200,170,220,157,246,165,263,185,247,210,219,215,202,200" href="#"
                        title="Pectoral derecho">
                    <area shape="poly" coords="197,209,168,222,168,298,183,343,210,343,226,300,226,223" href="#"
                        title="Abdomen">
                    <area shape="poly" coords="239,219,230,230,230,294,244,285,244,253,250,235" href="#"
                        title="Oblicuo izquierdo">
                    <area shape="poly" coords="155,218,144,232,150,251,150,286,163,294,164,227" href="#"
                        title="Oblicuo derecho">
                    <area shape="poly" coords="264,195,259,225,286,277,296,240,290,211" href="#"
                        title="Bíceps izquierdo">
                    <area shape="poly" coords="129,199,103,218,98,253,110,276,127,252,135,219" href="#"
                        title="Bíceps derecho">
                    <area shape="poly" coords="304,256,289,281,271,264,291,357,311,321" href="#"
                        title="Antebrazo izquierdo">
                    <area shape="poly" coords="91,254,104,281,123,267,103,358,81,322" href="#"
                        title="Antebrazo derecho">
                    <area shape="poly" coords="244,331,266,403,263,495,214,503,203,417" href="#"
                        title="Cuádriceps izquierdo">
                    <area shape="poly" coords="151,331,128,406,131,493,180,501,192,417" href="#"
                        title="Cuádriceps derecho">
                    <area shape="poly" coords="222,530,218,567,233,602,240,642,263,638,272,555,262,527" href="#"
                        title="Tibial anterior izquierdo">
                    <area shape="poly" coords="134,526,123,558,132,637,154,641,163,597,176,567,172,529" href="#"
                        title="Tibial anterior derecho">
                    <area shape="poly" coords="174,116,197,130,221,116,265,142,198,157,129,143" href="#"
                        title="Trapecio">
                    <area shape="poly"
                        coords="546,90,530,115,483,143,498,149,537,140,552,115,569,140,609,148,620,143,572,115,559,90"
                        href="#" title="Trapecio / Espalda superior">
                    <area shape="poly" coords="478,146,501,163,489,187,457,205,453,189,462,156" href="#"
                        title="Deltoide posterior izquierdo">
                    <area shape="poly" coords="627,144,601,162,616,186,647,205,652,187,644,154" href="#"
                        title="Deltoide posterior derecho">
                    <area shape="poly" coords="618,191,611,222,624,256,641,268,627,228,648,266,655,248,648,207" href="#"
                        title="Tríceps izquierdo">
                    <area shape="poly" coords="486,196,456,209,449,247,458,268,475,231,467,268,480,257,495,223" href="#"
                        title="Tríceps derecho">
                    <area shape="poly"
                        coords="552,130,538,145,496,171,490,197,528,306,551,312,577,306,614,197,608,171,566,145"
                        href="#" title="Dorsal ancho">
                    <area shape="poly" coords="500,321,526,316,547,347,550,385,506,407,501,396,494,358" href="#"
                        title="Glúteo izquierdo">
                    <area shape="poly" coords="604,321,579,316,558,347,556,385,597,407,604,396,612,356" href="#"
                        title="Glúteo derecho">
                    <area shape="poly" coords="549,392,497,412,485,467,490,515,507,486,524,527,537,505,543,444" href="#"
                        title="Isquiotibial izquierdo">
                    <area shape="poly" coords="556,393,563,443,568,503,580,529,597,484,615,519,621,465,608,410" href="#"
                        title="Isquiotibial derecho">
                    <area shape="poly" coords="497,512,508,538,521,520,531,563,507,630,486,594,484,541" href="#"
                        title="Gemelo izquierdo">
                    <area shape="poly" coords="611,513,597,539,585,522,574,563,599,634,618,594,620,540" href="#"
                        title="Gemelo derecho">
                    <area shape="poly" coords="448,252,458,272,478,263,460,346,445,363,434,302" href="#"
                        title="Antebrazo posterior izquierdo">
                    <area shape="poly" coords="621,261,644,350,660,361,669,293,660,255,646,271" href="#"
                        title="Antebrazo posterior derecho">
                </map>
            </div>

            <aside class="cuerpo-info">
                <div class="cuerpo-info-idle">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>
                    <p>Pasa el cursor sobre un músculo para ver su nombre</p>
                </div>
                <div class="cuerpo-info-active" hidden>
                    <span class="cuerpo-muscle-label">Músculo</span>
                    <strong class="cuerpo-muscle-name"></strong>
                </div>

                <div class="cuerpo-toggle">
                    <label class="cuerpo-toggle-label">
                        <input class="outline-toggle" type="checkbox" checked>
                        <span>Mostrar contornos</span>
                    </label>
                </div>
            </aside>
        </div>

        <div class="cuerpo-tooltip" hidden></div>
    </main>

    <script src="assets/js/cuerpo.js"></script>
    <?php include 'footer.php'; ?>
</body>

</html>
<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('body.title') ?></title>

    <meta name="description" content="<?= t('body.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin, Hector">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('body.title') ?>">
    <meta property="og:description" content="<?= t('body.meta_desc') ?>">
    <meta property="og:image" content="assets/img/cuerpo.webp">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/cuerpo.css?v=<?= filemtime('assets/css/cuerpo.css') ?>">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <section class="cuerpo-header">
            <h1><?= t('body.h1') ?></h1>
            <p><?= t('body.subtitle') ?></p>
        </section>

        <section class="cuerpo-layout">
            <section class="cuerpo-map-wrap">
                <figure class="image-map-wrapper">
                    <img src="assets/img/cuerpo.webp" alt="<?= t('body.img_alt') ?>">
                    <canvas></canvas>
                </figure>

                <map name="cuerpo">
                    <!-- ===== VISTA FRONTAL ===== -->
                    <area target="_blank" alt="Pectoral" title="Pectoral" href="https://javafit.pp.ua/ej-pectorales"
                        coords="174,157,141,168,130,189,153,216,237,217,264,193,248,165,218,157" shape="poly">

                    <area target="_blank" alt="Abdomen" title="Abdomen" href="https://javafit.pp.ua/ej-abdomen"
                        coords="194,216,146,222,150,292,167,341,228,343,245,290,249,221" shape="poly">

                    <area target="_blank" alt="Hombro derecho" title="Hombro derecho"
                        href="https://javafit.pp.ua/ej-hombros"
                        coords="119,149,105,155,99,174,97,189,100,205,105,207,123,195,132,179,141,169,146,161,145,152,133,150"
                        shape="poly">

                    <area target="_blank" alt="Hombro izquierdo" title="Hombro izquierdo"
                        href="https://javafit.pp.ua/ej-hombros"
                        coords="253,153,267,153,277,149,287,155,293,166,297,180,299,192,297,204,292,208,275,203,263,192,253,170,248,160"
                        shape="poly">

                    <area target="_blank" alt="Bíceps derecho" title="Bíceps derecho"
                        href="https://javafit.pp.ua/ej-biceps"
                        coords="103,211,96,217,92,248,99,269,105,280,124,260,131,236,138,201,130,191" shape="poly">

                    <area target="_blank" alt="Bíceps izquierdo" title="Bíceps izquierdo"
                        href="https://javafit.pp.ua/ej-biceps"
                        coords="263,191,275,203,293,211,299,225,301,249,299,264,288,278,269,260,261,234,260,198"
                        shape="poly">

                    <area target="_blank" alt="Antebrazo derecho" title="Antebrazo derecho"
                        href="https://javafit.pp.ua/ej-antebrazos"
                        coords="90,251,83,282,79,310,92,346,104,360,110,336,119,311,123,294,121,280,125,262,107,277"
                        shape="poly">

                    <area target="_blank" alt="Antebrazo izquierdo" title="Antebrazo izquierdo"
                        href="https://javafit.pp.ua/ej-antebrazos"
                        coords="302,252,312,269,312,285,317,307,312,327,302,347,290,361,288,339,279,316,273,293,275,281,270,263,287,279"
                        shape="poly">

                    <area target="_blank" alt="Cuádriceps derecho" title="Cuádriceps derecho"
                        href="https://javafit.pp.ua/ej-piernas"
                        coords="150,348,147,364,137,378,129,402,127,427,126,450,131,491,135,495,146,487,155,486,161,497,171,502,181,499,185,458,189,438,183,406,174,384,168,362,165,352,158,340"
                        shape="poly">

                    <area target="_blank" alt="Cuádriceps izquierdo" title="Cuádriceps izquierdo"
                        href="https://javafit.pp.ua/ej-piernas"
                        coords="260,378,267,412,268,441,267,469,264,491,258,494,250,489,246,473,240,474,240,483,237,493,227,501,215,504,211,491,211,472,209,458,206,439,210,408,220,384,226,362,230,344,235,337,243,341,249,362"
                        shape="poly">

                    <area target="_blank" alt="Gemelo derecho" title="Gemelo derecho"
                        href="https://javafit.pp.ua/ej-gemelos"
                        coords="134,529,123,546,122,560,124,576,126,595,129,614,131,629,132,638,142,639,150,640,156,634,159,616,165,598,175,575,178,557,176,537,172,527"
                        shape="poly">

                    <area target="_blank" alt="Gemelo izquierdo" title="Gemelo izquierdo"
                        href="https://javafit.pp.ua/ej-gemelos"
                        coords="223,528,218,551,219,570,226,589,234,607,238,626,239,644,254,646,263,638,265,617,268,593,273,568,269,545,262,527"
                        shape="poly">

                    <!-- ===== VISTA POSTERIOR ===== -->
                    <!-- Áreas pequeñas ANTES que las grandes que las solapan -->

                    <area target="_blank" alt="Trapecios" title="Trapecios" href="https://javafit.pp.ua/ej-espalda"
                        coords="542,95,548,91,552,98,556,90,563,98,572,113,591,124,610,135,622,146,609,149,579,144,567,142,556,132,547,132,538,139,521,144,504,147,489,147,484,141,509,127,528,118,535,108"
                        shape="poly">

                    <area target="_blank" alt="Deltoide posterior derecho" title="Deltoide posterior derecho"
                        href="https://javafit.pp.ua/ej-hombros"
                        coords="474,150,462,157,458,174,454,192,458,204,470,196,486,188,493,177,495,164,487,154"
                        shape="poly">
                    <area target="_blank" alt="Deltoide posterior izquierdo" title="Deltoide posterior izquierdo"
                        href="https://javafit.pp.ua/ej-hombros"
                        coords="629,150,615,157,607,167,611,183,622,189,635,196,645,203,650,199,653,190,651,177,647,165,643,154"
                        shape="poly">
                    <area target="_blank" alt="Triceps derecho" title="Triceps derecho" href="https://javafit.pp.ua/ej-triceps"
                        coords="488,190,474,195,460,204,454,214,451,226,450,238,450,249,454,258,457,267,463,269,473,266,480,260,487,243,491,234,497,224"
                        shape="poly">
                    <area target="_blank" alt="Triceps izquierdo" title="Triceps izquierdo" href="https://javafit.pp.ua/ej-triceps"
                        coords="618,189,630,194,641,199,649,205,653,215,655,228,657,241,657,248,653,263,646,269,638,268,629,264,625,255,621,243,614,233,611,224"
                        shape="poly">
                    <!-- Espalda al final: área grande, va después de las pequeñas que solapa -->
                    <area target="_blank" alt="Espalda" title="Espalda" href="https://javafit.pp.ua/ej-espalda"
                        coords="505,148,494,153,494,166,489,191,496,216,502,242,506,254,506,290,524,306,535,304,543,313,549,318,558,314,568,304,574,306,588,302,600,291,600,256,608,236,612,212,617,194,616,187,609,179,609,168,612,155,602,148,577,144,553,140,532,142"
                        shape="poly">

                    <!-- Gemelos posteriores antes que piernas (solapamiento en zona rodilla) -->
                    <area target="_blank" alt="Gemelo posterior derecho" title="Gemelo posterior derecho"
                        href="https://javafit.pp.ua/ej-gemelos"
                        coords="497,511,490,523,486,533,482,544,477,559,478,572,481,588,483,606,486,622,486,637,486,648,497,631,502,604,504,611,504,620,505,629,508,635,514,614,519,599,525,585,531,568,531,555,528,542,524,525,520,516,516,508"
                        shape="poly">

                    <area target="_blank" alt="Gemelo posterior izquierdo" title="Gemelo posterior izquierdo"
                        href="https://javafit.pp.ua/ej-gemelos"
                        coords="584,519,581,534,577,548,575,564,577,575,582,587,588,601,592,615,594,627,596,635,602,623,602,608,607,617,608,626,613,639,617,646,618,624,619,610,622,594,625,577,626,559,625,546,620,531,614,516,604,509"
                        shape="poly">

                    <area target="_blank" alt="Piernas posteriores" title="Piernas posteriores"
                        href="https://javafit.pp.ua/ej-piernas"
                        coords="496,356,509,347,524,340,537,335,544,340,549,347,553,355,558,345,562,337,571,335,582,338,589,343,598,348,606,354,610,360,614,375,617,392,621,407,623,422,624,435,623,455,620,491,616,511,616,520,606,510,597,497,592,503,586,513,582,528,572,516,568,502,566,478,563,454,561,435,557,420,554,405,552,395,550,411,547,426,544,443,541,460,540,479,537,503,532,516,528,527,524,532,519,518,512,502,507,490,502,494,496,512,489,524,487,506,485,488,482,466,482,448,481,428,482,411,487,388,490,370"
                        shape="poly">
                </map>
            </section>

            <aside class="cuerpo-info">
                <section class="cuerpo-info-idle">
                    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#334155" stroke-width="1.5">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" />
                        <path d="M12 8v4M12 16h.01" />
                    </svg>
                    <p><?= t('body.hover_hint') ?></p>
                </section>
                <section class="cuerpo-info-active" hidden>
                    <span class="cuerpo-muscle-label"><?= t('body.muscle_label') ?></span>
                    <strong class="cuerpo-muscle-name"></strong>
                </section>
                <p class="cuerpo-toggle">
                    <label class="cuerpo-toggle-label">
                        <input class="outline-toggle" type="checkbox" checked>
                        <span><?= t('body.show_outline') ?></span>
                    </label>
                </p>
            </aside>
        </section>

        <span class="cuerpo-tooltip" hidden></span>
    </main>

    <!-- imageMapResizer ELIMINADO: causaba doble escalado con scaleCoords() en cuerpo.js -->
    <script src="assets/js/cuerpo.js?v=<?= filemtime('assets/js/cuerpo.js') ?>"></script>
    <?php include 'footer.php'; ?>
</body>

</html>

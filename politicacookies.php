<?php
require_once 'assets/php/connection.php';
?>
<!DOCTYPE html>
<html lang="<?= t('html.lang') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= t('cookies.title') ?></title>

    <meta name="description" content="<?= t('cookies.meta_desc') ?>">
    <meta name="robots" content="index, follow">
    <meta name="author" content="Vsevolod Zyabkin">

    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= t('cookies.title') ?>">
    <meta property="og:description" content="<?= t('cookies.meta_desc') ?>">
    <meta property="og:image" content="assets/img/favicon/web-app-manifest-512x512.png">

    <?php include 'assets/php/favicon.php'; ?>
    <link rel="stylesheet" href="assets/css/reset.css">
    <link rel="stylesheet" href="assets/css/politicaprivacidad.css">
    <link rel="stylesheet" href="assets/css/politicacookies.css">
</head>

<body>
    <?php include 'header.php'; ?>

    <main>
        <section>
            <h1><?= t('cookies.h1') ?></h1>
            <p><strong><?= t('cookies.updated') ?></strong></p>
        </section>

        <section>
            <h2><?= t('cookies.s1.h') ?></h2>
            <p><?= t('cookies.s1.p') ?></p>
        </section>

        <section>
            <h2><?= t('cookies.s2.h') ?></h2>
            <p><?= t('cookies.s2.p') ?></p>
            <section class="cookie-table-wrap">
                <table class="cookie-table">
                    <thead>
                        <tr>
                            <th><?= t('cookies.s2.th_name') ?></th>
                            <th><?= t('cookies.s2.th_type') ?></th>
                            <th><?= t('cookies.s2.th_purp') ?></th>
                            <th><?= t('cookies.s2.th_dur') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td data-label="<?= t('cookies.s2.th_name') ?>"><code>PHPSESSID</code></td>
                            <td data-label="<?= t('cookies.s2.th_type') ?>"><?= t('cookies.s2.r1_type') ?></td>
                            <td data-label="<?= t('cookies.s2.th_purp') ?>"><?= t('cookies.s2.r1_purp') ?></td>
                            <td data-label="<?= t('cookies.s2.th_dur') ?>"><?= t('cookies.s2.r1_dur') ?></td>
                        </tr>
                        <tr>
                            <td data-label="<?= t('cookies.s2.th_name') ?>"><code>javafit-cookies</code></td>
                            <td data-label="<?= t('cookies.s2.th_type') ?>"><?= t('cookies.s2.r2_type') ?></td>
                            <td data-label="<?= t('cookies.s2.th_purp') ?>"><?= t('cookies.s2.r2_purp') ?></td>
                            <td data-label="<?= t('cookies.s2.th_dur') ?>"><?= t('cookies.s2.r2_dur') ?></td>
                        </tr>
                        <tr>
                            <td data-label="<?= t('cookies.s2.th_name') ?>"><code>javafit-theme</code></td>
                            <td data-label="<?= t('cookies.s2.th_type') ?>"><?= t('cookies.s2.r3_type') ?></td>
                            <td data-label="<?= t('cookies.s2.th_purp') ?>"><?= t('cookies.s2.r3_purp') ?></td>
                            <td data-label="<?= t('cookies.s2.th_dur') ?>"><?= t('cookies.s2.r3_dur') ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </section>

        <section>
            <h2><?= t('cookies.s3.h') ?></h2>
            <p><?= t('cookies.s3.p') ?></p>
        </section>

        <section>
            <h2><?= t('cookies.s4.h') ?></h2>
            <p><?= t('cookies.s4.p') ?></p>
        </section>

        <section>
            <h2><?= t('cookies.s5.h') ?></h2>
            <p><?= t('cookies.s5.p') ?></p>
            <ul>
                <li><?= t_raw('cookies.s5.li1') ?></li>
                <li><?= t_raw('cookies.s5.li2') ?></li>
                <li><?= t_raw('cookies.s5.li3') ?></li>
                <li><?= t_raw('cookies.s5.li4') ?></li>
            </ul>
        </section>

        <section>
            <h2><?= t('cookies.s6.h') ?></h2>
            <p><?= t('cookies.s6.p') ?></p>
        </section>

        <section>
            <h2><?= t('cookies.s7.h') ?></h2>
            <p><?= t('cookies.s7.p') ?> <a href="mailto:contacto.javafit@gmail.com">contacto.javafit@gmail.com</a>.</p>
        </section>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>

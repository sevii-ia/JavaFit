<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

if (empty($_SESSION['bloqueado']) || $_SESSION['bloqueado'] == 0) {
    header('Location: index.php');
    exit();
}

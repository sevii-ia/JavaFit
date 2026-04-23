<?php
/* Author: Vsevolod Zyabkin */
require_once __DIR__ . '/connection.php';

$nivelAcceso = $_SESSION['plan_ejercicios'] ?? 'ninguno';

$ejercicios = [
    ['slug' => 'abdomen',    'nivel' => 'ninguno'],
    ['slug' => 'biceps',     'nivel' => 'ninguno'],
    ['slug' => 'gemelos',    'nivel' => 'ninguno'],
    ['slug' => 'piernas',    'nivel' => 'basico'],
    ['slug' => 'espalda',    'nivel' => 'basico'],
    ['slug' => 'pectorales', 'nivel' => 'basico'],
    ['slug' => 'hombros',    'nivel' => 'completo'],
    ['slug' => 'triceps',    'nivel' => 'completo'],
];

function tieneAcceso(string $nivelEjercicio, string $nivelUsuario): bool {
    $jerarquia = ['ninguno' => 0, 'basico' => 1, 'completo' => 2];
    return ($jerarquia[$nivelUsuario] ?? 0) >= ($jerarquia[$nivelEjercicio] ?? 99);
}

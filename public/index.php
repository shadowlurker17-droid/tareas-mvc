<?php
declare(strict_types=1);
session_name('TAREAS_MVC'); session_start();
require __DIR__.'/../src/Modelo/Tarea.php';
require __DIR__.'/../src/Modelo/ModeloTareas.php';
require __DIR__.'/../src/Controlador/ControladorTareas.php';
$modelo = new ModeloTareas($_SESSION);
(new ControladorTareas($modelo))->ejecutar();
